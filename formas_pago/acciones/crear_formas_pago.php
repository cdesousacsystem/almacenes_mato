<?php
require_once "../../includes/conex.php";

$conexion = new mysqli(BD_HOST, BD_USER, BD_PSW, BD_NAME);
if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}
mysqli_set_charset($conexion, "utf8");

$nombre = $_REQUEST["nombre"];
$veces = $_REQUEST["veces"];
$p1 = !isset($_REQUEST["p1"]) ? $_REQUEST["p1"] : 0;
$p2 = !isset($_REQUEST["p2"]) ? $_REQUEST["p2"] : 0;
$p3 = !isset($_REQUEST["p3"]) ? $_REQUEST["p3"] : 0;
$p4 = !isset($_REQUEST["p4"]) ? $_REQUEST["p4"] : 0;
$p5 = !isset($_REQUEST["p5"]) ? $_REQUEST["p5"] : 0;
$p6 = !isset($_REQUEST["p6"]) ? $_REQUEST["p6"] : 0;


$sqlInsertar = "INSERT INTO formas_pago (nombre, veces, p1, p2, p3, p4, p5, p6) VALUES ('$nombre',$veces,$p1,$p2,$p3,$p4,$p5,$p6)";

$resultInsertar = mysqli_query($conexion, $sqlInsertar);


if ($resultInsertar) {
    // Obtener el ID del último registro insertado
    $ultimoId = strval(mysqli_insert_id($conexion));
    // Enviar la respuesta como JSON
    echo json_encode(['success' => true, 'ultimoId' => $ultimoId]);
} else {
    // En caso de error, también puedes enviar un mensaje de error
    echo json_encode(['success' => false, 'message' => 'Error al insertar forma de pago.']);
}