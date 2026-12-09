<?php
require_once "../../includes/conex.php";

// El filtro de stock se aplicará en la consulta principal usando EXISTS
$conexion = new mysqli(BD_HOST, BD_USER, BD_PSW, BD_NAME);
if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}
mysqli_set_charset($conexion, "utf8");

$codigo = $_POST['codigo'];

$sql = "SELECT * FROM articulos WHERE cod_barra = '$codigo'";
$resultado = $conexion->query($sql);
if ($resultado->num_rows > 0) {
    $fila = $resultado->fetch_assoc();
    $descripcion = $fila['descripcion1'];

    echo json_encode(['existe' => true, 'articulo' => $descripcion]);
} else {
    echo json_encode(['existe' => false]);
}