<?php
require_once "../../includes/conex.php";
require_once "../../includes/funciones.php";

$tipo = $_POST['tipoDocumento'] ?? '';
$idCliente = $_POST['id_cliente'] ?? '';

$data = [];

if ($tipo == '' || $idCliente == '') {
    echo json_encode(["data" => []]);
    exit;
}

// 🔹 MAPEO DE TABLAS
switch ($tipo) {
    case 'albaran':
        $bd = "albaranes";
        $bdet = "albaranes_det";
        $idbd = "id_albaran";
        $numnd = "numero_albaran";
        break;

    case 'nota':
        $bd = "notas_cliente";
        $bdet = "notas_cliente_det";
        $idbd = "id_nota";
        $numnd = "numero_nota";
        break;

    case 'factura_simplificada':
        $bd = "facturas_simplificadas";
        $bdet = "facturas_simplificadas_det";
        $idbd = "id_factura";
        $numnd = "numero_factura";
        break;

    case 'factura_a':
        $bd = "facturas";
        $bdet = "facturas_det";
        $idbd = "id_factura";
        $numnd = "numero_factura";
        break;

    case 'factura_b':
        $bd = "facturas_b";
        $bdet = "facturas_b_det";
        $idbd = "id_factura";
        $numnd = "numero_factura";
        break;

    case 'factura_c':
        $bd = "facturas_c";
        $bdet = "facturas_c_det";
        $idbd = "id_factura";
        $numnd = "numero_factura";
        break;

    case 'factura_s':
        $bd = "facturas_s";
        $bdet = "facturas_s_det";
        $idbd = "id_factura";
        $numnd = "numero_factura";
        break;

    case 'factura_r':
        $bd = "facturas_rect";
        $bdet = "facturas_rect_det";
        $idbd = "id_factura";
        $numnd = "numero_factura";
        break;

    case 'presupuesto':
        $bd = "presupuestos";
        $bdet = "presupuestos_det";
        $idbd = "id_presupuesto";
        $numnd = "numero_presupuesto";
        break;

    case 'pedido_cliente':
        $bd = "pedidos_clientes";
        $bdet = "pedidos_clientes_det";
        $idbd = "id_pedido_cliente";
        $numnd = "numero_pedido";
        break;

    case 'factura_proforma':
        $bd = "facturas_proforma";
        $bdet = "facturas_proforma_det";
        $idbd = "id_factura";
        $numnd = "numero_factura";
        break;

    default:
        echo json_encode(["data" => []]);
        exit;
}

// 🔹 QUERY OPTIMIZADA (JOIN directamente)
$sql = "
    SELECT 
        det.descripcion,
        det.cantidad,
        det.precio_uni,
        cab.$numnd AS numero_venta,
        cab.fecha,
        cab.estado,
        cab.$idbd
    FROM $bd cab
    INNER JOIN $bdet det ON cab.$idbd = det.$idbd
    WHERE cab.codigo_cliente = '$idCliente'
    ORDER BY cab.fecha DESC
";

$result = $conex->query($sql);

while ($row = $result->fetch_assoc()) {
    $id_documento = $row[$idbd];
    $estado = $row["estado"];

    $data[] = [
        "descripcion"     => $row['descripcion'],
        "numero_venta"    => "<a href='#' onclick='verDocumento(\"$tipo\", $id_documento, \"$estado\")'>" . $row['numero_venta'] . "</a>",
        "fecha"           => "<div><span style='display: none'>" . $row['fecha'] . "</span>" . formatearFechaDmy($row['fecha']) . "</div>",
        "cantidad"        => number_format($row['cantidad'], 2, ',', '.'),
        "precio"          => number_format($row['precio_uni'], 2, ',', '.')
    ];
}

echo json_encode(["data" => $data]);