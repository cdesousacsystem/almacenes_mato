<?php
require_once "../../includes/conex.php";

$conexion = new mysqli(BD_HOST, BD_USER, BD_PSW, BD_NAME);
if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}
mysqli_set_charset($conexion, "utf8");

// Obtener el término de búsqueda si existe
$searchTerm = isset($_GET['q']) ? $_GET['q'] : '';

// Obtener el id de la familia si existe
$idAlmacen = isset($_GET['id_almacen']) ? $_GET['id_almacen'] : '';

$sql = "SELECT id_sub_almacen, nombre FROM sub_almacenes WHERE 1=1";

// Añadir filtro de búsqueda si existe
if ($searchTerm != '') {
    $sql .= " AND nombre LIKE ?";
}

// Añadir filtro de familia si existe
if ($idAlmacen != '') {
    $sql .= " AND id_almacen = ?";
}

$stmt = $conexion->prepare($sql);

// Bind de parámetros dependiendo de si existen
if ($searchTerm != '' && $idAlmacen != '') {
    $searchTerm = "%$searchTerm%";
    $stmt->bind_param("ss", $searchTerm, $idAlmacen);
} elseif ($searchTerm != '') {
    $searchTerm = "%$searchTerm%";
    $stmt->bind_param("s", $searchTerm);
} elseif ($idAlmacen != '') {
    $stmt->bind_param("s", $idAlmacen);
}

$stmt->execute();
$resultado = $stmt->get_result();

$subAlmacenes = array();

if ($resultado->num_rows > 0) {
    // Obtener datos de cada fila
    while ($row = $resultado->fetch_assoc()) {
        $subAlmacenes[] = array("id" => $row["id_sub_almacen"], "text" => $row["nombre"]);
    }
}

$conexion->close();

// Devolver los datos en formato JSON
echo json_encode($subAlmacenes);