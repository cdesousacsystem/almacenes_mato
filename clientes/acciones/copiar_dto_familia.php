<?php
require_once "../../includes/conex.php";

$conexion = new mysqli(BD_HOST, BD_USER, BD_PSW, BD_NAME);
if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}
mysqli_set_charset($conexion, "utf8");

$id = $_REQUEST['id_cliente'];
$idActual = $_REQUEST['id_cliente_actual'];

// Primero, selecciona todos los datos de la tabla 'clientes_familias' donde 'codigo_cliente' es igual a $id
$sqlSelect = "SELECT * FROM clientes_familias WHERE codigo_cliente = '$id'";
$resultadoSelect = mysqli_query($conexion, $sqlSelect);

// Si no encuentra datos, manda un mensaje
if (mysqli_num_rows($resultadoSelect) == 0) {
    echo json_encode(array('success' => false, 'message' => 'Ese cliente no tiene descuentos asignados'));
}

// Si encuentra datos, los añade a la base de datos pero con 'codigo_cliente' siendo $idActual
while ($row = mysqli_fetch_assoc($resultadoSelect)) {
    $idFamilia = $row['id_familia'];
    $dto = $row['dto'];
    $valor = $row['dto_valor'];
    $sqlInsert = "INSERT INTO clientes_familias (codigo_cliente, id_familia, dto) VALUES ('$idActual', '$idFamilia', '$dto')";
    mysqli_query($conexion, $sqlInsert);
}

// Selecciona los datos recién insertados
$sqlSelectNuevos = "SELECT * FROM clientes_familias WHERE codigo_cliente = '$idActual'";
$resultadoSelectNuevos = mysqli_query($conexion, $sqlSelectNuevos);

$arrayDtoFamilias = array();

while ($dtoFamilia = mysqli_fetch_array($resultadoSelectNuevos)) {
    $sqlNombre = "SELECT nombre FROM familias WHERE id_familia = '" . $dtoFamilia['id_familia'] . "'";
    $resultadoNombre = mysqli_query($conexion, $sqlNombre);
    $rowNombre = mysqli_fetch_array($resultadoNombre);

    $itemDtoFamilia = [
        "id" => $dtoFamilia['id'],
        "id_familia" => $dtoFamilia['id_familia'],
        "nombre" => $rowNombre['nombre'],
        "dto" => $dtoFamilia['dto'],
    ];

    $arrayDtoFamilias[] = $itemDtoFamilia;
}

echo json_encode(array('success' => true, 'message' => 'Descuentos copiados correctamente', 'data' => $arrayDtoFamilias));
?>