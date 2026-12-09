<?php
// Verificar si se ha proporcionado una URL de archivo
if (isset($_POST['urlArchivo'])) {
    // Obtener la URL del archivo del parámetro POST
    $urlArchivo = '../'.$_POST['urlArchivo'];

    // Verificar si el archivo existe y es accesible
    if (file_exists($urlArchivo)) {
        // Intentar eliminar el archivo
        if (unlink($urlArchivo)) {
            // El archivo se eliminó correctamente
            echo json_encode(array('success' => true, 'message' => 'Archivo eliminado exitosamente.'));
        } else {
            // No se pudo eliminar el archivo
            echo json_encode(array('success' => false, 'message' => 'No se pudo eliminar el archivo.'));
        }
    } else {
        // El archivo no existe o no es accesible
        echo json_encode(array('success' => false, 'message' => 'El archivo no existe o no es accesible.'));
    }
} else {
    // No se proporcionó la URL del archivo
    echo json_encode(array('success' => false, 'message' => 'No se proporcionó la URL del archivo.'));
}
?>