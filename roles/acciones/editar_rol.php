<?php
require_once "../../includes/conex.php";


mysqli_set_charset($conex, "utf8");

$id = $_REQUEST["id"];
$nombre = $_REQUEST["nombre"];
$descripcion = $_REQUEST["descripcion"];
$permisos = $_REQUEST["permisos"];


$sqlInsertar = "UPDATE roles SET nombre='$nombre', descripcion='$descripcion' WHERE id ='$id'";

$resultInsertar = mysqli_query($conex, $sqlInsertar);

//comprobamos si viene algun permiso
if (isset($permisos)) {
    //borramos los permisos anteriores
    $sqlBorrar = "DELETE FROM roles_permisos WHERE rol_id = $id";
    $resultBorrar = mysqli_query($conex, $sqlBorrar);
    //insertamos los nuevos permisos
    foreach ($permisos as $permiso) {
        $sqlInsertar = "INSERT INTO roles_permisos (rol_id, permiso_id) VALUES ($id, $permiso)";
        $resultInsertarRol = mysqli_query($conex, $sqlInsertar);
    }
    if (!$resultInsertarRol) {
        echo json_encode(['success' => false, 'mensaje' => "Error al actualizar los permisos"]);
        exit;
    }
} else{
    //borramos los permisos anteriores
    $sqlBorrar = "DELETE FROM roles_permisos WHERE rol_id = $id";
    $resultBorrar = mysqli_query($conex, $sqlBorrar);
}

if (!$resultInsertar) {
    echo json_encode(['success' => false, 'mensaje' => "Error al actualizar el rol"]);
    exit;
}

else{
    echo json_encode(['success' => true, 'mensaje' => "Rol actualizado correctamente", 'id' => $id]);
    exit;
}