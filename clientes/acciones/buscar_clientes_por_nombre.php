<?php
require_once "../../includes/conex.php";

$conexion = new mysqli(BD_HOST, BD_USER, BD_PSW, BD_NAME);
if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}
mysqli_set_charset($conexion, "utf8");

$nombre = $_POST["nombre"];

$sql = "SELECT * FROM clientes WHERE clientes.nombre_fiscal LIKE '%$nombre%'";

$resultado = $conexion->query($sql);

$data = array();

if ($resultado->num_rows > 0) {
    while ($row = $resultado->fetch_assoc()) {
        $data[] = $row;
    }
}

$conexion->close();

echo json_encode(array("data" => $data));