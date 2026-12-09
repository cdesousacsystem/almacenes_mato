<?php
require_once "../../includes/conex.php";

$conexion = new mysqli(BD_HOST, BD_USER, BD_PSW, BD_NAME);
if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}

$descripcion = $_REQUEST["descripcion"];
$coste = $_REQUEST["coste"];
$pvp1 = $_REQUEST["pvp1"];
$proveedor = $_REQUEST["proveedor"];

$sql = "INSERT INTO articulos(descripcion1, precio_compra, pvp1) 
        VALUES ('$descripcion', '$coste', '$pvp1')";

$result = $conexion->query($sql);
if ($result) {
    $id_articulo = $conexion->insert_id;
    $sql_proveedor = "INSERT INTO articulos_proveedores (id_articulo, codigo_proveedor, coste, defecto) VALUES ('$id_articulo', '$proveedor', '$coste', 's')";
    $result_proveedor = $conexion->query($sql_proveedor);

    echo json_encode(["success" => true, "message" => "Artículo creado correctamente", "id_articulo" => $id_articulo,
        "descripcion" => $descripcion, "coste" => $coste, "precio" => $pvp1]);
} else {
    echo json_encode(["success" => false, "title" => "Error al crear el artículo", "message" => $conexion->error]);
}