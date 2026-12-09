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
$idFamilia = isset($_GET['id_familia']) ? $_GET['id_familia'] : '';

$sql = "SELECT id_sub_familia, nombre FROM sub_familia WHERE 1=1";

// Añadir filtro de búsqueda si existe
if ($searchTerm != '') {
    $sql .= " AND nombre LIKE ?";
}

// Añadir filtro de familia si existe
if ($idFamilia != '') {
    $sql .= " AND id_familia = ?";
}

$stmt = $conexion->prepare($sql);

// Bind de parámetros dependiendo de si existen
if ($searchTerm != '' && $idFamilia != '') {
    $searchTerm = "%$searchTerm%";
    $stmt->bind_param("ss", $searchTerm, $idFamilia);
} elseif ($searchTerm != '') {
    $searchTerm = "%$searchTerm%";
    $stmt->bind_param("s", $searchTerm);
} elseif ($idFamilia != '') {
    $stmt->bind_param("s", $idFamilia);
}

$stmt->execute();
$resultado = $stmt->get_result();

$subFamilias = array();

if ($resultado->num_rows > 0) {
    // Obtener datos de cada fila
    while ($row = $resultado->fetch_assoc()) {
        $subFamilias[] = array("id" => $row["id_sub_familia"], "text" => $row["nombre"]);
    }
}

$conexion->close();

// Devolver los datos en formato JSON
echo json_encode($subFamilias);