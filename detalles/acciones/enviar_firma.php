<?php
session_start();
require_once "../../includes/conex.php";
require_once "../../includes/funciones.php";

mysqli_set_charset($conex, "utf8");

$id = $_REQUEST['id_documento'];
$numero = $_REQUEST['numero_documento'];
$tipo = $_REQUEST['tipo'];
$puesto = $_SESSION['login_id'];

$sql = "INSERT INTO capturas (documento, id_documento, numero_documento, puesto) 
        VALUES ('$tipo', '$id', '$numero', '$puesto')";
$resultado = mysqli_query($conex, $sql);

if (!$resultado) {
    echo json_encode(["success" => false]);
} else {
    echo json_encode(["success" => true]);
}