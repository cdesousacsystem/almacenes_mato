<?php
session_start();
include '../../includes/conex.php';
include '../../includes/funciones.php';

$conex = mysqli_connect(BD_HOST, BD_USER, BD_PSW, BD_NAME);

if (!$conex) {
    die("Error de conexión: " . mysqli_connect_error());
}
mysqli_set_charset($conex, "utf8");

$id = $_POST['id'];
$fechas = $_POST['fechas'];
$dias_seleccionados = $_POST['dias_seleccionados'];

$fechas_separadas = explode("-", $fechas);
$fecha_inicio = formatearFechaYmd2(trim($fechas_separadas[0]));
$fecha_fin = formatearFechaYmd2(trim($fechas_separadas[1]));

$sql = "UPDATE vacaciones SET fecha_inicio = '$fecha_inicio', fecha_fin = '$fecha_fin', dias_seleccionados = '$dias_seleccionados' WHERE id = '$id'";
$resultado = mysqli_query($conex, $sql);