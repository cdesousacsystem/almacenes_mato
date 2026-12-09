<?php
session_start();
require_once "../../includes/conex.php";
require_once "../../includes/funciones.php";

mysqli_set_charset($conex, "utf8");
header('Content-Type: application/json');

$fecha_factura = $_REQUEST["fecha_factura"] ?? date('Y-m-d');
if ($fecha_factura === '') {
    $fecha_factura = date('Y-m-d');
}
$albaranes = $_REQUEST["albaranes"] ?? [];

if (!is_array($albaranes)) {
    $albaranes = [$albaranes];
}

$albaranes = array_values(array_unique(array_filter(array_map('intval', $albaranes))));

if (empty($albaranes)) {
    echo json_encode(['success' => false, 'message' => 'No se han indicado albaranes para facturar.']);
    exit;
}

$albaranesIn = implode(',', $albaranes);

function recalcularTotalFactura($conex, $id_factura, $idsAlbaranes)
{
    // Los totales del albaran incluyen los descuentos encadenados del cliente.
    $sqlTotales = "SELECT
        COALESCE(SUM(vmat), 0) AS total_materiales,
        COALESCE(SUM(vdto), 0) AS total_descuentos,
        COALESCE(SUM(vbase), 0) AS base_imponible,
        COALESCE(SUM(viva), 0) AS iva,
        COALESCE(SUM(vrecargos), 0) AS recargo,
        COALESCE(SUM(total), 0) AS total
        FROM albaranes WHERE id_albaran IN ($idsAlbaranes)";
    $resultadoTotales = $conex->query($sqlTotales);
    if (!$resultadoTotales) {
        throw new Exception('Error al sumar los totales de los albaranes: ' . $conex->error);
    }

    $totales = $resultadoTotales->fetch_assoc();
    $total_materiales = $totales['total_materiales'];
    $total_descuentos = $totales['total_descuentos'];
    $base_imponible = $totales['base_imponible'];
    $iva_importe = $totales['iva'];
    $recargo_importe = $totales['recargo'];
    $total_con_iva = $totales['total'];

    $sqlUpdate = "UPDATE facturas SET 
        total = '$total_con_iva',
        vbase = '$base_imponible',
        viva = '$iva_importe',
        vrecargos = '$recargo_importe',
        vdto = '$total_descuentos',
        vmat = '$total_materiales'
        WHERE id_factura = '$id_factura'";
    if (!$conex->query($sqlUpdate)) {
        throw new Exception('Error al actualizar los totales de la factura ' . $id_factura . ': ' . $conex->error);
    }

    return [
        'total_materiales' => $total_materiales,
        'total_descuentos' => $total_descuentos,
        'base_imponible' => $base_imponible,
        'iva' => $iva_importe,
        'recargo' => $recargo_importe,
        'total' => $total_con_iva
    ];
}

try {
    $conex->begin_transaction();

    // BUSCAMOS EL ALMACEN Y EL SUB ALMACEN POR DELEGACION
    $sql_almacen = "SELECT id_almacen FROM almacenes WHERE id_almacen = '1'";
    $resultado_almacen = $conex->query($sql_almacen);
    $row_almacen = $resultado_almacen ? $resultado_almacen->fetch_assoc() : null;

    if (!$row_almacen) {
        throw new Exception('No se ha encontrado almacen para la delegacion indicada.');
    }

    $id_almacen = $row_almacen['id_almacen'];

    $sql_sub_almacen = "SELECT id_sub_almacen FROM albaranes WHERE id_albaran IN ($albaranesIn) LIMIT 1";

    $resultado_sub_almacen = $conex->query($sql_sub_almacen);
    $row_sub_almacen = $resultado_sub_almacen ? $resultado_sub_almacen->fetch_assoc() : null;

    if (!$row_sub_almacen) {
        throw new Exception('No se ha encontrado sub almacen para crear la factura.');
    }

    $id_sub_almacen = $row_sub_almacen['id_sub_almacen'];

    // La numeracion de factura es global: se toma el ultimo numero y se suma uno.
    $sqlUltimoNumero = "SELECT MAX(numero_factura) + 1 AS siguiente_numero FROM facturas";
    $resultadoUltimoNumero = $conex->query($sqlUltimoNumero);
    if ($resultadoUltimoNumero && $resultadoUltimoNumero->num_rows > 0) {
        $filaUltimoNumero = $resultadoUltimoNumero->fetch_assoc();
        $ultimoNumero = intval($filaUltimoNumero['siguiente_numero'] ?? 1);
    } else {
        $ultimoNumero = 1;
    }
    $sqlAlbaranes = "SELECT * FROM albaranes WHERE id_albaran IN ($albaranesIn) ORDER BY codigo_cliente, id_albaran";
    $resultadoAlbaranes = $conex->query($sqlAlbaranes);

    if (!$resultadoAlbaranes || $resultadoAlbaranes->num_rows === 0) {
        throw new Exception('No se han encontrado los albaranes indicados.');
    }

    $facturas = [];
    $clienteAnterior = null;
    $id_factura = null;

    while ($albaran = $resultadoAlbaranes->fetch_assoc()) {
        $codigo_cliente = $albaran['codigo_cliente'];

        if ($clienteAnterior !== $codigo_cliente || $id_factura === null) {
            $tarifa_activa = $albaran['tarifa_activa'];
            $forma_pago = $albaran['forma_pago'];
            $id_vendedor = $albaran['id_vendedor'];
            $iva = $albaran['iva'];

            if (empty($codigo_cliente) || !isset($iva) || empty($id_sub_almacen)) {
                throw new Exception('Faltan datos obligatorios para crear la factura del cliente ' . $codigo_cliente . '.');
            }

            $fecha = $conex->real_escape_string($fecha_factura);
            $notas = '';
            $estado = 'cerrado';

            $sqlFactura = "INSERT INTO facturas (
                numero_factura,
                numero_borrador,
                fecha,
                codigo_cliente,
                id_almacen,
                id_sub_almacen,
                tarifa_activa,
                forma_pago,
                id_vendedor,
                iva,
                estado,
                notas
            ) VALUES (
                '$ultimoNumero',
                '0',
                '$fecha',
                '$codigo_cliente',
                '$id_almacen',
                '$id_sub_almacen',
                '$tarifa_activa',
                '$forma_pago',
                '$id_vendedor',
                '$iva',
                '$estado',
                '$notas'
            )";

            if (!$conex->query($sqlFactura)) {
                throw new Exception('Error al crear la factura: ' . $conex->error);
            }

            $id_factura = mysqli_insert_id($conex);
            $facturas[$codigo_cliente] = [
                'id_factura' => $id_factura,
                'codigo_cliente' => $codigo_cliente,
                'numero_factura' => $ultimoNumero,
                'iva' => $iva,
                'albaranes' => []
            ];

            $ultimoNumero++;
            $clienteAnterior = $codigo_cliente;
        }

        $facturas[$codigo_cliente]['albaranes'][] = intval($albaran['id_albaran']);
    }

    foreach ($facturas as $codigo_cliente => $factura) {
        $id_factura = intval($factura['id_factura']);
        $idsGrupo = implode(',', $factura['albaranes']);

        $sqlDetalles = "INSERT INTO facturas_det (
            id_factura,
            id_articulo,
            descripcion,
            coste,
            cantidad,
            precio_uni,
            dto,
            importe,
            iva
        )
        SELECT
            '$id_factura',
            id_articulo,
            descripcion,
            coste,
            cantidad,
            precio_uni,
            dto,
            importe,
            iva
        FROM albaranes_det
        WHERE id_albaran IN ($idsGrupo)";

        if (!$conex->query($sqlDetalles)) {
            throw new Exception('Error al insertar detalles de la factura ' . $id_factura . ': ' . $conex->error);
        }

        $facturas[$codigo_cliente]['totales'] = recalcularTotalFactura($conex, $id_factura, $idsGrupo);

        foreach ($factura['albaranes'] as $id_albaran) {
            $sqlConvertido = "INSERT INTO convertidos (id_factura, id_albaran) VALUES ('$id_factura', '$id_albaran')";
            if (!$conex->query($sqlConvertido)) {
                throw new Exception('Error al insertar convertido del albaran ' . $id_albaran . ': ' . $conex->error);
            } else {
                $sqlCerrar = "UPDATE albaranes SET estado = 'cerrado' WHERE id_albaran = '$id_albaran'";
                $conex->query($sqlCerrar);
            }
        }
    }

    $conex->commit();

    $facturasGeneradas = array_values($facturas);
    $cantidadFacturas = count($facturasGeneradas);
    $primeraFactura = $facturasGeneradas[0]['numero_factura'];
    $ultimaFactura = $facturasGeneradas[$cantidadFacturas - 1]['numero_factura'];

    echo json_encode([
        'success' => true,
        'message' => 'Facturas generadas: ' . $cantidadFacturas
            . ', desde ' . $primeraFactura
            . ' hasta ' . $ultimaFactura,
        'facturas' => $facturasGeneradas
    ]);
} catch (Exception $e) {
    $conex->rollback();

    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}
?>
