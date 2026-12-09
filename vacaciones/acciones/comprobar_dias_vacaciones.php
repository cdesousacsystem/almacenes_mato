<?php
session_start();
require_once '../../includes/conex.php';
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
$conex = mysqli_connect(BD_HOST, BD_USER, BD_PSW, BD_NAME);

if (!$conex) {
    die("Error de conexión: " . mysqli_connect_error());
}
mysqli_set_charset($conex, "utf8");

$id_usuario = $_POST['id_usuario'] ?? 0;
$id = $_POST['id_vacaciones'] ?? null;
$hoy = date('Y-m-d');

$criterios = "";
if ($id !== null) {
    $criterios .= " AND id != ?";
    $query = "SELECT fecha_inicio, fecha_fin FROM vacaciones 
              WHERE estado = 'confirmada' 
              AND id_usuario = ? 
              AND fecha_fin >= ? 
              $criterios";

    $stmt = $conex->prepare($query);
    $stmt->bind_param("isi", $id_usuario, $hoy, $id);
} else {
    $query = "SELECT fecha_inicio, fecha_fin FROM vacaciones 
              WHERE estado = 'confirmada' 
              AND id_usuario = ? 
              AND fecha_fin >= ?";

    $stmt = $conex->prepare($query);
    $stmt->bind_param("is", $id_usuario, $hoy);
}

$stmt->execute();
$stmt->bind_result($fecha_inicio, $fecha_fin);

$vacaciones = [];

while ($stmt->fetch()) {
    $inicio = new DateTime($fecha_inicio);
    $fin = new DateTime($fecha_fin);
    $intervalo = new DateInterval('P1D');
    $periodo = new DatePeriod($inicio, $intervalo, $fin->modify('+1 day')); // incluye la fecha fin

    foreach ($periodo as $fecha) {
        $vacaciones[] = $fecha->format('Y-m-d');
    }
}

echo json_encode(['vacaciones' => $vacaciones]);

$stmt->close();
$conex->close();
