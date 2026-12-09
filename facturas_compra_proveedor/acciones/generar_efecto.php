<?php
require_once "../../includes/conex.php";

mysqli_set_charset($conex, "utf8");
header('Content-Type: application/json; charset=utf-8');

function responderGeneracionEfectosProveedor($success, $message, $registros = [])
{
    echo json_encode([
        'success' => $success,
        'message' => $message,
        'registros' => $registros
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    responderGeneracionEfectosProveedor(false, 'Método de petición no válido.');
}

$idFactura = isset($_POST['id']) ? (int)$_POST['id'] : 0;
$pagosRecibidos = $_POST['pagos_pendientes'] ?? [];

if ($idFactura <= 0) {
    responderGeneracionEfectosProveedor(false, 'La factura seleccionada no es válida.');
}

if (!is_array($pagosRecibidos)) {
    $pagosRecibidos = [$pagosRecibidos];
}

$pagosSeleccionados = [];
foreach ($pagosRecibidos as $numeroPago) {
    $numeroPago = (int)$numeroPago;

    if ($numeroPago < 1 || $numeroPago > 6) {
        responderGeneracionEfectosProveedor(false, 'Se ha recibido un pago no válido.');
    }

    $pagosSeleccionados[$numeroPago] = $numeroPago;
}

$pagosSeleccionados = array_values($pagosSeleccionados);
sort($pagosSeleccionados, SORT_NUMERIC);

if (empty($pagosSeleccionados)) {
    responderGeneracionEfectosProveedor(false, 'No se han seleccionado pagos para generar efectos.');
}

date_default_timezone_set('Europe/Madrid');
$anioEfecto = date('y');
$fechaHistorico = date('Y-m-d');
$observacionesHistorico = 'Alta del efecto desde factura de compra de proveedor';
$patronNumeroEfecto = '^' . $anioEfecto . '\\.[0-9]{3}\\.[0-9]{3}$';
$tipoEfecto = 'p';
$registrosGenerados = [];

$conex->begin_transaction();

try {
    $sqlFactura = "SELECT *
                   FROM pagos_facturas_proveedor
                   WHERE id = ?
                   LIMIT 1
                   FOR UPDATE";
    $stmtFactura = $conex->prepare($sqlFactura);

    if (!$stmtFactura) {
        throw new RuntimeException('No se ha podido preparar la consulta de la factura.');
    }

    $stmtFactura->bind_param('i', $idFactura);

    if (!$stmtFactura->execute()) {
        throw new RuntimeException('No se ha podido consultar la factura seleccionada.');
    }

    $resultadoFactura = $stmtFactura->get_result();
    $factura = $resultadoFactura->fetch_assoc();
    $stmtFactura->close();

    if (!$factura) {
        throw new RuntimeException('No se ha encontrado la factura seleccionada.');
    }

    $numeroFactura = $factura['numero_factura'];
    $codigoProveedor = (int)$factura['codigo_proveedor'];
    $serie = (int)$factura['serie'];

    foreach ($pagosSeleccionados as $numeroPago) {
        $fechaPago = $factura['fecha_pago_' . $numeroPago];
        $valorPago = (float)$factura['valor_pago_' . $numeroPago];
        $contabilizado = (int)$factura['contabilizado_' . $numeroPago];

        if ($contabilizado !== 0) {
            throw new RuntimeException("El pago $numeroPago ya está contabilizado.");
        }

        if ($valorPago <= 0 || !$fechaPago || $fechaPago === '0000-00-00') {
            throw new RuntimeException("Los datos del pago $numeroPago no son válidos.");
        }
    }

    $sqlEfectosExistentes = "SELECT COUNT(*) AS cantidad,
                                    COALESCE(MAX(orden), 0) AS ultima_orden,
                                    COALESCE(MAX(ordenes_totales), 0) AS ordenes_totales
                             FROM efectos
                             WHERE id_factura = ?
                               AND tipo = ?
                             FOR UPDATE";
    $stmtEfectosExistentes = $conex->prepare($sqlEfectosExistentes);

    if (!$stmtEfectosExistentes) {
        throw new RuntimeException('No se ha podido comprobar si la factura ya tiene efectos.');
    }

    $stmtEfectosExistentes->bind_param('is', $idFactura, $tipoEfecto);

    if (!$stmtEfectosExistentes->execute()) {
        throw new RuntimeException('No se han podido consultar los efectos existentes.');
    }

    $efectosExistentes = $stmtEfectosExistentes->get_result()->fetch_assoc();
    $stmtEfectosExistentes->close();

    $cantidadExistente = (int)$efectosExistentes['cantidad'];
    $ultimaOrden = max(
        $cantidadExistente,
        (int)$efectosExistentes['ultima_orden'],
        (int)$efectosExistentes['ordenes_totales']
    );
    $ordenesTotales = $ultimaOrden + count($pagosSeleccionados);

    if ($cantidadExistente > 0) {
        $sqlActualizarOrdenes = "UPDATE efectos
                                 SET ordenes_totales = ?
                                 WHERE id_factura = ?
                                   AND tipo = ?";
        $stmtActualizarOrdenes = $conex->prepare($sqlActualizarOrdenes);

        if (!$stmtActualizarOrdenes) {
            throw new RuntimeException('No se ha podido preparar la actualización de los efectos existentes.');
        }

        $stmtActualizarOrdenes->bind_param('iis', $ordenesTotales, $idFactura, $tipoEfecto);

        if (!$stmtActualizarOrdenes->execute()) {
            throw new RuntimeException('No se han podido actualizar las órdenes totales de los efectos existentes.');
        }

        $stmtActualizarOrdenes->close();
    }

    $sqlUltimoEfecto = "SELECT numero_efecto
                        FROM efectos
                        WHERE numero_efecto REGEXP ?
                        ORDER BY CAST(REPLACE(SUBSTRING(numero_efecto, 4), '.', '') AS UNSIGNED) DESC
                        LIMIT 1
                        FOR UPDATE";
    $stmtUltimoEfecto = $conex->prepare($sqlUltimoEfecto);

    if (!$stmtUltimoEfecto) {
        throw new RuntimeException('No se ha podido calcular el siguiente número de efecto.');
    }

    $stmtUltimoEfecto->bind_param('s', $patronNumeroEfecto);

    if (!$stmtUltimoEfecto->execute()) {
        throw new RuntimeException('No se ha podido consultar el último número de efecto.');
    }

    $ultimoNumeroEfecto = null;
    $stmtUltimoEfecto->bind_result($ultimoNumeroEfecto);
    $stmtUltimoEfecto->fetch();
    $stmtUltimoEfecto->close();

    $siguienteCorrelativo = $ultimoNumeroEfecto === null
        ? 1
        : (int)str_replace('.', '', substr($ultimoNumeroEfecto, 3)) + 1;

    $sqlInsertarEfecto = "INSERT INTO efectos (
                            id_factura,
                            tipo,
                            numero_factura,
                            codigo_proveedor,
                            numero_efecto,
                            vencimiento,
                            orden,
                            ordenes_totales,
                            serie,
                            banco,
                            fecha_entrega,
                            cuenta_enlace,
                            nominal,
                            gasto,
                            cobrado,
                            pendiente_cobro
                         ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
    $stmtInsertarEfecto = $conex->prepare($sqlInsertarEfecto);

    if (!$stmtInsertarEfecto) {
        throw new RuntimeException('No se ha podido preparar la generación de efectos.');
    }

    foreach ($pagosSeleccionados as $posicion => $numeroPago) {
        if ($siguienteCorrelativo > 999999) {
            throw new RuntimeException("Se ha alcanzado el límite de efectos para el año $anioEfecto.");
        }

        $vencimiento = $factura['fecha_pago_' . $numeroPago];
        $nominal = (float)$factura['valor_pago_' . $numeroPago];
        $pendienteCobro = $nominal;
        $numeroEfecto = sprintf(
            '%s.%03d.%03d',
            $anioEfecto,
            intdiv($siguienteCorrelativo, 1000),
            $siguienteCorrelativo % 1000
        );
        $orden = $ultimaOrden + $posicion + 1;
        $banco = 0;
        $fechaEntrega = '0000-00-00';
        $cuentaEnlace = '';
        $gasto = 0.0;
        $cobrado = 0.0;

        $stmtInsertarEfecto->bind_param(
            'ississiiiissdddd',
            $idFactura,
            $tipoEfecto,
            $numeroFactura,
            $codigoProveedor,
            $numeroEfecto,
            $vencimiento,
            $orden,
            $ordenesTotales,
            $serie,
            $banco,
            $fechaEntrega,
            $cuentaEnlace,
            $nominal,
            $gasto,
            $cobrado,
            $pendienteCobro
        );

        if (!$stmtInsertarEfecto->execute()) {
            throw new RuntimeException("No se ha podido guardar el efecto del pago $numeroPago.");
        }

        $idEfecto = $stmtInsertarEfecto->insert_id;
        $ordenHistorico = $orden . ' de ' . $ordenesTotales;
        $sqlInsertarHistorico = "INSERT INTO historico_efectos (
                                    id_efecto,
                                    fecha,
                                    orden,
                                    importe,
                                    observaciones
                                 ) VALUES (?, ?, ?, ?, ?)";
        $stmtInsertarHistorico = $conex->prepare($sqlInsertarHistorico);

        if (!$stmtInsertarHistorico) {
            throw new RuntimeException('No se ha podido preparar el histórico del efecto.');
        }

        $stmtInsertarHistorico->bind_param(
            'issds',
            $idEfecto,
            $fechaHistorico,
            $ordenHistorico,
            $nominal,
            $observacionesHistorico
        );

        if (!$stmtInsertarHistorico->execute()) {
            throw new RuntimeException("No se ha podido guardar el histórico del pago $numeroPago.");
        }

        $stmtInsertarHistorico->close();

        $registrosGenerados[] = [
            'id_factura' => $idFactura,
            'numero_factura' => $numeroFactura,
            'codigo_proveedor' => $codigoProveedor,
            'numero_efecto' => $numeroEfecto,
            'numero_pago' => $numeroPago,
            'orden' => $orden,
            'ordenes_totales' => $ordenesTotales,
            'nominal' => $nominal,
            'pendiente_cobro' => $pendienteCobro,
            'fecha_pago' => $vencimiento,
            'serie_factura' => $serie
        ];

        $siguienteCorrelativo++;
    }

    $stmtInsertarEfecto->close();

    $camposContabilizados = [];
    $condicionesContabilizados = [];
    foreach ($pagosSeleccionados as $numeroPago) {
        $campoContabilizado = 'contabilizado_' . $numeroPago;
        $camposContabilizados[] = "$campoContabilizado = 1";
        $condicionesContabilizados[] = "$campoContabilizado = 0";
    }

    $sqlActualizarPagos = "UPDATE pagos_facturas_proveedor
                           SET " . implode(', ', $camposContabilizados) . "
                           WHERE id = ?
                             AND " . implode(' AND ', $condicionesContabilizados);
    $stmtActualizarPagos = $conex->prepare($sqlActualizarPagos);

    if (!$stmtActualizarPagos) {
        throw new RuntimeException('No se ha podido preparar la contabilización de los pagos.');
    }

    $stmtActualizarPagos->bind_param('i', $idFactura);

    if (!$stmtActualizarPagos->execute() || $stmtActualizarPagos->affected_rows !== 1) {
        throw new RuntimeException('No se han podido marcar los pagos como contabilizados.');
    }

    $stmtActualizarPagos->close();
    $conex->commit();

    responderGeneracionEfectosProveedor(
        true,
        count($registrosGenerados) . ' efecto(s) generado(s) correctamente.',
        $registrosGenerados
    );
} catch (Throwable $error) {
    $conex->rollback();
    responderGeneracionEfectosProveedor(false, $error->getMessage());
}
