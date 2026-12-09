<?php
require_once "../../includes/conex.php";
require_once "../../includes/funciones.php";

$conexion = new mysqli(BD_HOST, BD_USER, BD_PSW, BD_NAME);
if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}
mysqli_set_charset($conexion, "utf8");

$sql = "
    SELECT 
        t.*, 
        sa_destino.nombre AS nombre_almacen_destino, 
        sa_origen.nombre AS nombre_almacen_origen
    FROM 
        traspaso AS t
    LEFT JOIN 
        sub_almacenes AS sa_destino ON t.almacen_destino = sa_destino.id_sub_almacen
    LEFT JOIN 
        sub_almacenes AS sa_origen ON t.almacen_origen = sa_origen.id_sub_almacen
";


$resultado = $conexion->query($sql);
$data = array();

if ($resultado->num_rows > 0) {
    while ($row = $resultado->fetch_assoc()) {
        $row['fecha'] = formatearFechaDmy($row['fecha']);
        $data[] = $row;
    }
}

$conexion->close();

echo json_encode(array("data" => $data));
?>