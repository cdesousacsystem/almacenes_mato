<?php
require_once "../../includes/conex.php";

$conexion = new mysqli(BD_HOST, BD_USER, BD_PSW, BD_NAME);
if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}
mysqli_set_charset($conexion, "utf8");

// Obtener el término de búsqueda si existe
$searchTerm = isset($_GET['q']) ? $_GET['q'] : '';

// Obtener el id de la gama si existe
$idGama = isset($_GET['id_gama']) ? $_GET['id_gama'] : '';

$sql = "SELECT id_familia, nombre FROM familias WHERE 1=1";

// Añadir filtro de búsqueda si existe
if ($searchTerm != '') {
    $sql .= " AND nombre LIKE ?";
}

// Añadir filtro de gama si existe
if ($idGama != '') {
    $sql .= " AND id_gama = ?";
}

$stmt = $conexion->prepare($sql);

// Bind de parámetros dependiendo de si existen
if ($searchTerm != '' && $idGama != '') {
    $searchTerm = "%$searchTerm%";
    $stmt->bind_param("ss", $searchTerm, $idGama);
} elseif ($searchTerm != '') {
    $searchTerm = "%$searchTerm%";
    $stmt->bind_param("s", $searchTerm);
} elseif ($idGama != '') {
    $stmt->bind_param("s", $idGama);
}

$stmt->execute();
$resultado = $stmt->get_result();

$familias = array();

if ($resultado->num_rows > 0) {
    // Obtener datos de cada fila
    while($row = $resultado->fetch_assoc()) {
        $familias[] = array("id" => $row["id_familia"], "text" => $row["nombre"]);
    }
}

$conexion->close();

// Devolver los datos en formato JSON
echo json_encode($familias);