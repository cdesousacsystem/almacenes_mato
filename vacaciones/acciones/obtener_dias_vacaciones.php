<?php
require_once '../../includes/conex.php';

$conex = mysqli_connect(BD_HOST, BD_USER, BD_PSW, BD_NAME);

if (!$conex) {
    die("Error de conexión: " . mysqli_connect_error());
}
mysqli_set_charset($conex, "utf8");

$id_usuario = $_POST['id_usuario'];

$sql = "SELECT dias_vacaciones FROM usuarios WHERE id_usuario = ?";
$stmt = $conex->prepare($sql);
$stmt->bind_param("i", $id_usuario);
$stmt->execute();
$stmt->bind_result($dias_vacaciones);

if ($stmt->fetch()) {
    echo $dias_vacaciones;
} else {
    echo "0"; // o algún mensaje de error
}

$stmt->close();
$conex->close();
