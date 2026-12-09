<?php
session_start();
require_once "includes/conex.php";
require_once "includes/funciones.php";

$conexion = new mysqli(BD_HOST, BD_USER, BD_PSW, BD_NAME);
if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}
mysqli_set_charset($conexion, "utf8");

$claveNueva = hash_password('admin');

$sql = "UPDATE usuarios SET clave = '$claveNueva' WHERE id_usuario = '1'";
$resultado = mysqli_query($conexion, $sql);

if ($resultado) {
    echo "Clave actualizada";
}