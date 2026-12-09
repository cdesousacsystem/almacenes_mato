<?php
require_once "../../includes/conex.php";

$conexion = new mysqli(BD_HOST, BD_USER, BD_PSW, BD_NAME);
if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}
mysqli_set_charset($conexion, "utf8");

$idArticulo = $_REQUEST['id_articulo'];

$sql=mysqli_query($conexion,"delete from articulos where id_articulo='$idArticulo' limit 1");

$sql=mysqli_query($conexion,"delete from articulos_equivalentes where id_articulo='$idArticulo' or id_articulo2='$idArticulo'  ");
$sql=mysqli_query($conexion,"delete from articulos_equivalentes2 where id_articulo='$idArticulo' or id_articulo2='$idArticulo'  ");

$sql=mysqli_query($conexion,"delete from articulos_proveedores where id_articulo='$idArticulo'");

// Ruta de la imagen del artículo
$rutaImagen = "../img_art/" . $idArticulo . ".jpg";

// Ruta de la carpeta de documentos del artículo
$rutaCarpetaDocumentos = "../documentos/" . $idArticulo;

// Eliminar la imagen del artículo
if (file_exists($rutaImagen)) {
    if (!unlink($rutaImagen)) {
        echo json_encode(array('success' => false, 'message' => 'Error al eliminar la imagen del artículo.'));
    }
}

// Eliminar la carpeta de documentos del artículo
if (is_dir($rutaCarpetaDocumentos)) {
    if (!eliminarDirectorio($rutaCarpetaDocumentos)) {
        echo json_encode(array('success' => false, 'message' => 'Error al eliminar la carpeta de documentos del artículo.'));
    }
}

echo json_encode(array('success' => true, 'message' => '¡Articulo eliminado correctamente!'));

function eliminarDirectorio($dir) {
    if (!is_dir($dir)) {
        return false;
    }

    $files = array_diff(scandir($dir), array('.', '..'));

    foreach ($files as $file) {
        $filePath = $dir . DIRECTORY_SEPARATOR . $file;
        if (is_dir($filePath)) {
            eliminarDirectorio($filePath);
        } else {
            unlink($filePath);
        }
    }

    return rmdir($dir);
}
?>