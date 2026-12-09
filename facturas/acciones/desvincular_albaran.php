<?php
require_once '../../includes/conex.php';

header('Content-Type: application/json; charset=utf-8');
mysqli_set_charset($conex, 'utf8');

function responderDesvinculacion(bool $success, string $message = '', array $datos = []): void
{
    echo json_encode(array_merge([
        'success' => $success,
        'message' => $message
    ], $datos), JSON_UNESCAPED_UNICODE);
    exit;
}

function crearClaveLineaAlbaran(array $linea): string
{
    return json_encode([
        (int)$linea['id_articulo'],
        trim((string)$linea['descripcion']),
        number_format((float)$linea['coste'], 4, '.', ''),
        number_format((float)$linea['cantidad'], 2, '.', ''),
        number_format((float)$linea['precio_uni'], 4, '.', ''),
        number_format((float)$linea['dto'], 2, '.', ''),
        number_format((float)$linea['importe'], 4, '.', ''),
        number_format((float)$linea['iva'], 2, '.', '')
    ]);
}

$idConvertido = filter_input(INPUT_POST, 'id_convertido', FILTER_VALIDATE_INT);
$idAlbaran = filter_input(INPUT_POST, 'id_albaran', FILTER_VALIDATE_INT);
$idFactura = filter_input(INPUT_POST, 'id_factura', FILTER_VALIDATE_INT);

if (!$idConvertido || !$idAlbaran || !$idFactura) {
    responderDesvinculacion(false, 'Los datos recibidos no son correctos.');
}

$conex->begin_transaction();

try {
    $stmtConvertido = $conex->prepare(
        'SELECT id_presupuesto, id_albaran
         FROM convertidos
         WHERE id = ? AND id_factura = ? AND id_albaran = ?
         FOR UPDATE'
    );
    if (!$stmtConvertido) {
        throw new RuntimeException('No se ha podido comprobar el vínculo del albarán.');
    }

    $stmtConvertido->bind_param('iii', $idConvertido, $idFactura, $idAlbaran);
    if (!$stmtConvertido->execute()) {
        throw new RuntimeException('No se ha podido comprobar el vínculo del albarán.');
    }
    $convertido = $stmtConvertido->get_result()->fetch_assoc();
    $stmtConvertido->close();

    if (!$convertido) {
        throw new RuntimeException('El albarán ya no está vinculado a esta factura.');
    }

    $stmtFactura = $conex->prepare(
        'SELECT iva, codigo_cliente FROM facturas WHERE id_factura = ? FOR UPDATE'
    );
    if (!$stmtFactura) {
        throw new RuntimeException('No se ha podido comprobar la factura.');
    }
    $stmtFactura->bind_param('i', $idFactura);
    if (!$stmtFactura->execute()) {
        throw new RuntimeException('No se ha podido comprobar la factura.');
    }
    $factura = $stmtFactura->get_result()->fetch_assoc();
    $stmtFactura->close();

    if (!$factura) {
        throw new RuntimeException('No se ha encontrado la factura.');
    }

    $stmtAlbaranes = $conex->prepare(
        'SELECT id_albaran FROM convertidos WHERE id_factura = ? ORDER BY id ASC FOR UPDATE'
    );
    if (!$stmtAlbaranes) {
        throw new RuntimeException('No se han podido consultar los albaranes vinculados.');
    }
    $stmtAlbaranes->bind_param('i', $idFactura);
    if (!$stmtAlbaranes->execute()) {
        throw new RuntimeException('No se han podido consultar los albaranes vinculados.');
    }
    $resultadoAlbaranes = $stmtAlbaranes->get_result();
    $idsAlbaranes = [];
    while ($albaran = $resultadoAlbaranes->fetch_assoc()) {
        $idsAlbaranes[] = (int)$albaran['id_albaran'];
    }
    $stmtAlbaranes->close();

    if (empty($idsAlbaranes)) {
        throw new RuntimeException('La factura no tiene albaranes vinculados.');
    }

    $idsAlbaranesSql = implode(',', array_unique($idsAlbaranes));
    $sqlDetallesAlbaranes = "SELECT *
        FROM albaranes_det
        WHERE id_albaran IN ($idsAlbaranesSql)
        ORDER BY id_albaran_det ASC
        FOR UPDATE";
    $resultadoDetallesAlbaranes = $conex->query($sqlDetallesAlbaranes);
    if (!$resultadoDetallesAlbaranes) {
        throw new RuntimeException('No se han podido consultar las líneas de los albaranes.');
    }

    $lineasAlbaranesPorClave = [];
    $totalLineasAlbaran = 0;
    while ($detalleAlbaran = $resultadoDetallesAlbaranes->fetch_assoc()) {
        $clave = crearClaveLineaAlbaran($detalleAlbaran);
        $idAlbaranDetalle = (int)$detalleAlbaran['id_albaran'];
        $lineasAlbaranesPorClave[$clave][] = $idAlbaranDetalle;

        if ($idAlbaranDetalle === $idAlbaran) {
            $totalLineasAlbaran++;
        }
    }

    $stmtDetallesFactura = $conex->prepare(
        'SELECT * FROM facturas_det WHERE id_factura = ? ORDER BY id_factura_det ASC FOR UPDATE'
    );
    if (!$stmtDetallesFactura) {
        throw new RuntimeException('No se han podido consultar las líneas de la factura.');
    }
    $stmtDetallesFactura->bind_param('i', $idFactura);
    if (!$stmtDetallesFactura->execute()) {
        throw new RuntimeException('No se han podido consultar las líneas de la factura.');
    }

    $resultadoDetallesFactura = $stmtDetallesFactura->get_result();
    $idsDetallesEliminar = [];
    while ($detalleFactura = $resultadoDetallesFactura->fetch_assoc()) {
        $clave = crearClaveLineaAlbaran($detalleFactura);

        if (empty($lineasAlbaranesPorClave[$clave])) {
            continue;
        }

        $idAlbaranOrigen = array_shift($lineasAlbaranesPorClave[$clave]);
        if ($idAlbaranOrigen === $idAlbaran) {
            $idsDetallesEliminar[] = (int)$detalleFactura['id_factura_det'];
        }
    }
    $stmtDetallesFactura->close();

    if (count($idsDetallesEliminar) !== $totalLineasAlbaran) {
        throw new RuntimeException(
            'Las líneas procedentes del albarán han cambiado y no se pueden identificar con seguridad.'
        );
    }

    if (!empty($idsDetallesEliminar)) {
        $idsDetallesSql = implode(',', $idsDetallesEliminar);
        $sqlEliminarDetalles = "DELETE FROM facturas_det
            WHERE id_factura = $idFactura AND id_factura_det IN ($idsDetallesSql)";

        if (!$conex->query($sqlEliminarDetalles) || $conex->affected_rows !== count($idsDetallesEliminar)) {
            throw new RuntimeException('No se han podido quitar todas las líneas del albarán.');
        }
    }

    if ($convertido['id_presupuesto'] === null) {
        $stmtActualizarConvertido = $conex->prepare('DELETE FROM convertidos WHERE id = ?');
    } else {
        $stmtActualizarConvertido = $conex->prepare('UPDATE convertidos SET id_factura = NULL WHERE id = ?');
    }

    if (!$stmtActualizarConvertido) {
        throw new RuntimeException('No se ha podido actualizar el vínculo del albarán.');
    }
    $stmtActualizarConvertido->bind_param('i', $idConvertido);
    if (!$stmtActualizarConvertido->execute() || $stmtActualizarConvertido->affected_rows !== 1) {
        throw new RuntimeException('No se ha podido actualizar el vínculo del albarán.');
    }
    $stmtActualizarConvertido->close();

    $stmtTotales = $conex->prepare(
        'SELECT
            COALESCE(SUM(cantidad * precio_uni), 0) AS total_materiales,
            COALESCE(SUM((cantidad * precio_uni) * (dto / 100)), 0) AS total_descuentos
         FROM facturas_det
         WHERE id_factura = ?'
    );
    if (!$stmtTotales) {
        throw new RuntimeException('No se han podido recalcular los totales de la factura.');
    }
    $stmtTotales->bind_param('i', $idFactura);
    if (!$stmtTotales->execute()) {
        throw new RuntimeException('No se han podido recalcular los totales de la factura.');
    }
    $totales = $stmtTotales->get_result()->fetch_assoc();
    $stmtTotales->close();

    $porcentajeRecargo = 0.0;
    $stmtRecargo = $conex->prepare('SELECT recargo FROM clientes WHERE codigo_cliente = ? LIMIT 1');
    if (!$stmtRecargo) {
        throw new RuntimeException('No se ha podido obtener el recargo de la factura.');
    }
    $codigoCliente = (int)$factura['codigo_cliente'];
    $stmtRecargo->bind_param('i', $codigoCliente);
    if (!$stmtRecargo->execute()) {
        throw new RuntimeException('No se ha podido obtener el recargo de la factura.');
    }
    $cliente = $stmtRecargo->get_result()->fetch_assoc();
    $porcentajeRecargo = (float)($cliente['recargo'] ?? 0);
    $stmtRecargo->close();

    $totalMateriales = (float)$totales['total_materiales'];
    $totalDescuentos = (float)$totales['total_descuentos'];
    $baseImponible = $totalMateriales - $totalDescuentos;
    $importeIva = $baseImponible * ((float)$factura['iva'] / 100);
    $importeRecargo = $baseImponible * ($porcentajeRecargo / 100);
    $totalFactura = $baseImponible + $importeIva + $importeRecargo;

    $stmtActualizarFactura = $conex->prepare(
        'UPDATE facturas
         SET total = ?, vbase = ?, viva = ?, vrecargos = ?, vdto = ?, vmat = ?
         WHERE id_factura = ?'
    );
    if (!$stmtActualizarFactura) {
        throw new RuntimeException('No se han podido actualizar los totales de la factura.');
    }
    $stmtActualizarFactura->bind_param(
        'ddddddi',
        $totalFactura,
        $baseImponible,
        $importeIva,
        $importeRecargo,
        $totalDescuentos,
        $totalMateriales,
        $idFactura
    );
    if (!$stmtActualizarFactura->execute() || $stmtActualizarFactura->affected_rows > 1) {
        throw new RuntimeException('No se han podido actualizar los totales de la factura.');
    }
    $stmtActualizarFactura->close();

    $conex->commit();

    responderDesvinculacion(true, 'Albarán desvinculado correctamente.', [
        'total_materiales' => number_format($totalMateriales, 2, '.', ''),
        'total_descuentos' => number_format($totalDescuentos, 2, '.', ''),
        'base_imponible' => number_format($baseImponible, 2, '.', ''),
        'iva' => number_format($importeIva, 2, '.', ''),
        'recargo' => number_format($importeRecargo, 2, '.', ''),
        'total' => number_format($totalFactura, 2, '.', '')
    ]);
} catch (Throwable $error) {
    $conex->rollback();
    responderDesvinculacion(
        false,
        $error instanceof RuntimeException
            ? $error->getMessage()
            : 'No se ha podido desvincular el albarán.'
    );
}
