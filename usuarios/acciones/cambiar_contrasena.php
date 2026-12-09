<?php
require_once "../../includes/conex.php";
require_once "../../includes/funciones.php";

$conexion = new mysqli(BD_HOST, BD_USER, BD_PSW, BD_NAME);
if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}
mysqli_set_charset($conexion, "utf8");

$idUsuario = $_REQUEST['usuario'];
$claveNueva = $_REQUEST['clave_nueva'];
$repetirClaveNueva = $_REQUEST['repetir_clave_nueva'];

if ($claveNueva == $repetirClaveNueva) {
    $claveNueva = hash_password($claveNueva);

    $sql = "UPDATE usuarios SET clave = '$claveNueva' WHERE id_usuario = '$idUsuario'";
    $resultado = mysqli_query($conexion, $sql);
    if ($resultado) {
        echo json_encode(array('success' => true, 'message' => 'Clave actualizada correctamente'));
    }
} else {
    echo json_encode(array('success' => false, 'message' => 'La nueva clave no coincide'));
}

?>