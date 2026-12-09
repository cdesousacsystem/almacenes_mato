<?php
require_once '../../includes/conex.php';

$conex = mysqli_connect(BD_HOST, BD_USER, BD_PSW, BD_NAME);

if (!$conex) {
    die("Error de conexión: " . mysqli_connect_error());
}
mysqli_set_charset($conex, "utf8");

$id_horario = $_POST['id_horario'];

$sql = "SELECT horas_lunes, horas_martes, horas_miercoles, horas_jueves, horas_viernes, horas_sabado, horas_domingo
        FROM horarios WHERE id = $id_horario";
$result = $conex->query($sql);

echo json_encode($result->fetch_assoc());