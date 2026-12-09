<?php
require_once "../../includes/conex.php";

$conexion = new mysqli(BD_HOST, BD_USER, BD_PSW, BD_NAME);
if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}
mysqli_set_charset($conexion, "utf8");

$sql = "SELECT 
            id_movimiento, 
            sub_almacenes.nombre AS almacen_origen, 
            nota, 
            fecha, 
            cerrado,
            CASE 
                WHEN cerrado = 'si' THEN 'cerrado'
                ELSE 'abierto'
            END AS estado
        FROM movimientos 
        LEFT JOIN sub_almacenes ON movimientos.almacen_origen = sub_almacenes.id_sub_almacen 
        ORDER BY id_movimiento";

$resultado = $conexion->query($sql);
$data = array();

if ($resultado->num_rows > 0) {
    while ($row = $resultado->fetch_assoc()) {
        $data[] = $row;
    }
}

$conexion->close();

echo json_encode(array("data" => $data));
?>