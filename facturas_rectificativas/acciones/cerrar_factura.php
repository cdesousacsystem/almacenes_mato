<?php
session_start();
require_once "../../includes/conex.php";
require_once "../../includes/funciones.php";
//control de errores

if ($conex->connect_error) {
    die("Error de conexión: " . $conex->connect_error);
}
mysqli_set_charset($conex, "utf8");
$id = $_POST['id_factura'];
    $sql = "UPDATE facturas_rect SET
                estado = 'cerrado'
            WHERE id_factura = '{$id}'";
    $resultActualizar = $conex->query($sql);

    if ($resultActualizar) {
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false, 'error' => $conex->error]);
    }


