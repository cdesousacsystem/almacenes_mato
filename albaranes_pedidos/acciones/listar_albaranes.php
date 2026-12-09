<?php
require_once "../../includes/conex.php";
require_once "../../includes/funciones.php";

$conexion = new mysqli(BD_HOST, BD_USER, BD_PSW, BD_NAME);
if ($conexion->connect_error) {
    die("Error de conexion: " . $conexion->connect_error);
}
mysqli_set_charset($conexion, "utf8");

$sql = "SELECT
            ap.id,
            ap.numero_albaran,
            ap.total_albaran,
            ap.fecha,
            ap.id_pedido,
            COALESCE(p.numero_pedido, '') AS numero_pedido,
            pr.nombre_fiscal AS proveedor
        FROM albaranes_pedidos ap
        LEFT JOIN pedidos p ON ap.id_pedido = p.id_pedido
        LEFT JOIN proveedores pr ON ap.codigo_proveedor = pr.id
        ORDER BY ap.fecha DESC, ap.id DESC";
$resultado = $conexion->query($sql);

$data = array();

if ($resultado && $resultado->num_rows > 0) {
    while ($row = $resultado->fetch_assoc()) {
        $row['fecha'] = $row['fecha'] != '0000-00-00' ? "<span style='display: none'>" . $row['fecha'] . "</span>" . formatearFechaDmy($row['fecha']) : '';
        $row['total_albaran'] = number_format((float)$row['total_albaran'], 2);
        $data[] = $row;
    }
}

$conexion->close();

echo json_encode(array("data" => $data));
?>
