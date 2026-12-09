<?php
require_once "../../includes/conex.php";

$conexion = new mysqli(BD_HOST, BD_USER, BD_PSW, BD_NAME);
if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}
mysqli_set_charset($conexion, "utf8");

$idUsuario = $_REQUEST['id_usuario'];

$sql=mysqli_query($conexion,"delete from usuarios where id_usuario='$idUsuario' limit 1");

// Ruta de la imagen del artículo
$rutaImagen = "../img_usu/" . $idUsuario . ".jpg";

// Eliminar la imagen del artículo
if (file_exists($rutaImagen)) {
    if (!unlink($rutaImagen)) {
        echo json_encode(array('success' => false, 'message' => 'Error al eliminar la imagen del usuario.'));
    }
}

echo json_encode(array('success' => true, 'message' => '¡Usuario eliminado correctamente!'));

?>