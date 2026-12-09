<?php
require_once '../../includes/conex.php';

$conex = mysqli_connect(BD_HOST, BD_USER, BD_PSW, BD_NAME);

if (!$conex) {
    die("Error de conexión: " . mysqli_connect_error());
}
mysqli_set_charset($conex, "utf8");

$id_usuario = $_POST['id_usuario'];

$sql = "SELECT tipo_vacaciones, id_horario FROM usuarios WHERE id_usuario = ?";
$stmt = $conex->prepare($sql);
$stmt->bind_param("i", $id_usuario);
$stmt->execute();

// Vincula las variables para recibir los resultados
$stmt->bind_result($tipo_vacaciones, $id_horario);

$response = [];

if ($stmt->fetch()) {
    $response = [
        'tipo_vacaciones' => $tipo_vacaciones,
        'id_horario' => $id_horario
    ];
}

echo json_encode($response);

$stmt->close();
$conex->close();
