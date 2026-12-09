<?php
require_once "../../includes/conex.php";

$conexion = new mysqli(BD_HOST, BD_USER, BD_PSW, BD_NAME);
if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}
mysqli_set_charset($conexion, "utf8");

$id = $_REQUEST['id_cliente'];
$idActual = $_REQUEST['id_cliente_actual'];

// Primero, selecciona todos los datos de la tabla 'clientes_articulos' donde 'codigo_cliente' es igual a $id
$sqlSelect = "SELECT * FROM clientes_articulos WHERE codigo_cliente = '$id'";
$resultadoSelect = mysqli_query($conexion, $sqlSelect);

// Si no encuentra datos, manda un mensaje
if (mysqli_num_rows($resultadoSelect) == 0) {
    echo json_encode(array('success' => false, 'message' => 'Ese cliente no tiene descuentos asignados'));
}

// Si encuentra datos, los añade a la base de datos pero con 'codigo_cliente' siendo $idActual
while ($row = mysqli_fetch_assoc($resultadoSelect)) {
    $idArticulo = $row['id_articulo'];
    $dto = $row['dto'];
    $valor = $row['dto_valor'];
    $sqlInsert = "INSERT INTO clientes_articulos (codigo_cliente, id_articulo, dto, dto_valor) VALUES ('$idActual', '$idArticulo', '$dto', '$valor')";
    mysqli_query($conexion, $sqlInsert);
}

// Selecciona los datos recién insertados
$sqlSelectNuevos = "SELECT * FROM clientes_articulos WHERE codigo_cliente = '$idActual'";
$resultadoSelectNuevos = mysqli_query($conexion, $sqlSelectNuevos);

$arrayDtoArticulos = array();

while ($dtoArticulo = mysqli_fetch_array($resultadoSelectNuevos)) {
    $sqlNombre = "SELECT descripcion1 FROM articulos WHERE id_articulo = '" . $dtoArticulo['id_articulo'] . "'";
    $resultadoNombre = mysqli_query($conexion, $sqlNombre);
    $rowNombre = mysqli_fetch_array($resultadoNombre);

    $itemDtoArticulo = [
        "id" => $dtoArticulo['id'],
        "id_articulo" => $dtoArticulo['id_articulo'],
        "nombre" => $rowNombre['descripcion1'],
        "dto" => $dtoArticulo['dto'],
        "valor" => $dtoArticulo['dto_valor'],
    ];

    $arrayDtoArticulos[] = $itemDtoArticulo;
}

echo json_encode(array('success' => true, 'message' => 'Descuentos copiados correctamente', 'data' => $arrayDtoArticulos));
?>