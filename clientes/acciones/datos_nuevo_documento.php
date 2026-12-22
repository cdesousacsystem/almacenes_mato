<?php
// Datos comunes para crear un presupuesto, albarán o factura desde la ficha del cliente
// (botones "Nuevo Presupuesto", "Nuevo Albarán" y "Nueva Factura").
// Usa los mismos valores por defecto que el botón "Nuevo" de cada listado.

/**
 * Devuelve ['ok' => true, ...datos] o ['ok' => false, 'message' => '...'].
 */
function datosNuevoDocumentoCliente($conex, $codigoCliente, $documento)
{
    $codigo = mysqli_real_escape_string($conex, trim((string)$codigoCliente));
    if ($codigo === '') {
        return ['ok' => false, 'message' => 'No se ha indicado el cliente.'];
    }

    $resCliente = mysqli_query($conex, "SELECT * FROM clientes WHERE codigo_cliente = '$codigo' LIMIT 1");
    $cliente = $resCliente ? mysqli_fetch_assoc($resCliente) : null;
    if (!$cliente) {
        return ['ok' => false, 'message' => 'No se encuentra el cliente.'];
    }
    if (($cliente['bloquear_ventas'] ?? '') === 's') {
        return ['ok' => false, 'message' => "El cliente está bloqueado, no se puede crear $documento."];
    }

    // clientes.iva guarda el id del tipo de IVA; si no corresponde a ninguno, 21 % como en el formulario normal
    $iva = 21;
    $idIva = (int)$cliente['iva'];
    if ($idIva > 0) {
        $resIva = mysqli_query($conex, "SELECT valor FROM tipos_iva WHERE id_iva = '$idIva' LIMIT 1");
        $filaIva = $resIva ? mysqli_fetch_assoc($resIva) : null;
        if ($filaIva) {
            $iva = (float)$filaIva['valor'];
        }
    }

    // Tarifa del cliente si es una de las que hay (1 a 3); si no, la 1
    $tarifa = (int)$cliente['tarifa'];
    if ($tarifa < 1 || $tarifa > 3) {
        $tarifa = 1;
    }

    // Almacén 1 y su primer subalmacén, como el formulario "Nuevo"
    $idAlmacen = 1;
    $resSub = mysqli_query($conex, "SELECT id_sub_almacen FROM sub_almacenes WHERE id_almacen = '$idAlmacen' ORDER BY id_sub_almacen LIMIT 1");
    $filaSub = $resSub ? mysqli_fetch_assoc($resSub) : null;

    return [
        'ok' => true,
        'codigo_cliente' => $codigo,
        'iva' => $iva,
        'tarifa' => $tarifa,
        'forma_pago' => mysqli_real_escape_string($conex, (string)$cliente['forma_pago']),
        // Igual que al elegir el cliente en "Nuevo albarán": con crédito → contado
        'contado' => ((string)$cliente['credito'] === '' ? 0 : 1),
        'id_almacen' => $idAlmacen,
        'id_sub_almacen' => $filaSub ? (int)$filaSub['id_sub_almacen'] : 0,
        'id_vendedor' => (int)($_SESSION['login_id'] ?? 0),
        'fecha' => date('Y-m-d'),
        'ejercicio' => date('Y'),
    ];
}

/** Siguiente número de una columna (el más alto + 1), como hacen los botones "Nuevo". */
function siguienteNumeroDocumento($conex, $tabla, $columna)
{
    $res = mysqli_query($conex, "SELECT MAX($columna) AS ultimo FROM $tabla");
    $fila = $res ? mysqli_fetch_assoc($res) : null;
    return ((int)($fila['ultimo'] ?? 0)) + 1;
}
