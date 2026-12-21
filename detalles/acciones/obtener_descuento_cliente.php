<?php
// Devuelve el descuento que corresponde a un cliente para un artículo.
// Se aplica solo el más concreto, por este orden:
//   1. Descuento del artículo (ficha del cliente > Descuentos): en % o en euros menos por unidad.
//   2. Descuento de la familia del artículo (ficha del cliente > Descuentos), en %.
//   3. Descuento general del cliente (ficha del cliente > Otros), en %.
// Los descuentos 1 y 2 dejan de aplicarse después de la "Caducidad de descuentos" del cliente.
require_once '../../includes/conex.php';

header('Content-Type: application/json; charset=utf-8');

function responderDescuento($datos)
{
    echo json_encode($datos);
    exit;
}

$id_cliente = mysqli_real_escape_string($conex, trim($_POST['id_cliente'] ?? ''));
$id_articulo = (int)($_POST['id_articulo'] ?? 0);
$fecha = trim($_POST['fecha'] ?? '');
if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $fecha)) {
    $fecha = date('Y-m-d');
}

if ($id_cliente === '' || $id_articulo <= 0) {
    responderDescuento(['success' => false]);
}

$resCliente = mysqli_query($conex, "SELECT dto_cli, caducidad FROM clientes WHERE codigo_cliente = '$id_cliente' LIMIT 1");
$cliente = $resCliente ? mysqli_fetch_assoc($resCliente) : null;
if (!$cliente) {
    responderDescuento(['success' => false]);
}

// Sin fecha de caducidad, los descuentos de artículo y familia no caducan
$caducidad = $cliente['caducidad'] ?? '';
$descuentosVigentes = ($caducidad === '' || $caducidad === null || $caducidad === '0000-00-00' || $fecha <= $caducidad);

if ($descuentosVigentes) {
    // 1. Descuento del artículo
    $resArticulo = mysqli_query($conex, "SELECT dto, dto_valor FROM clientes_articulos
                                         WHERE codigo_cliente = '$id_cliente' AND id_articulo = '$id_articulo'
                                         ORDER BY id DESC LIMIT 1");
    $dtoArticulo = $resArticulo ? mysqli_fetch_assoc($resArticulo) : null;
    if ($dtoArticulo) {
        if ((float)$dtoArticulo['dto'] > 0) {
            responderDescuento(['success' => true, 'origen' => 'articulo', 'dto' => (float)$dtoArticulo['dto']]);
        }
        if ((float)$dtoArticulo['dto_valor'] > 0) {
            responderDescuento(['success' => true, 'origen' => 'articulo', 'descuento_euros' => (float)$dtoArticulo['dto_valor']]);
        }
    }

    // 2. Descuento de la familia del artículo
    $resFamilia = mysqli_query($conex, "SELECT cf.dto FROM articulos a
                                        INNER JOIN clientes_familias cf ON cf.id_familia = a.familia
                                        WHERE a.id_articulo = '$id_articulo' AND cf.codigo_cliente = '$id_cliente'
                                        ORDER BY cf.id DESC LIMIT 1");
    $dtoFamilia = $resFamilia ? mysqli_fetch_assoc($resFamilia) : null;
    if ($dtoFamilia && (float)$dtoFamilia['dto'] > 0) {
        responderDescuento(['success' => true, 'origen' => 'familia', 'dto' => (float)$dtoFamilia['dto']]);
    }
}

// 3. Descuento general del cliente (no caduca)
if ((float)$cliente['dto_cli'] > 0) {
    responderDescuento(['success' => true, 'origen' => 'general', 'dto' => (float)$cliente['dto_cli']]);
}

responderDescuento(['success' => false]);
