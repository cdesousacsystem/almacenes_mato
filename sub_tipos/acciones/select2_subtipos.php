<?php
require_once "../../includes/conex.php";

$conexion = new mysqli(BD_HOST, BD_USER, BD_PSW, BD_NAME);
if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}
mysqli_set_charset($conexion, "utf8");

// Obtener el término de búsqueda si existe
$searchTerm = isset($_GET['q']) ? $_GET['q'] : '';

// Obtener el id de la tipo si existe
$idTipo = isset($_GET['id_tipo']) ? $_GET['id_tipo'] : '';

$sql = "SELECT id_sub_tipo, nombre FROM sub_tipo WHERE 1=1";

// Añadir filtro de búsqueda si existe
if ($searchTerm != '') {
    $sql .= " AND nombre LIKE ?";
}

// Añadir filtro de tipo si existe
if ($idTipo != '') {
    $sql .= " AND id_tipo = ?";
}

$stmt = $conexion->prepare($sql);

// Bind de parámetros dependiendo de si existen
if ($searchTerm != '' && $idTipo != '') {
    $searchTerm = "%$searchTerm%";
    $stmt->bind_param("ss", $searchTerm, $idTipo);
} elseif ($searchTerm != '') {
    $searchTerm = "%$searchTerm%";
    $stmt->bind_param("s", $searchTerm);
} elseif ($idTipo != '') {
    $stmt->bind_param("s", $idTipo);
}

$stmt->execute();
$resultado = $stmt->get_result();

$subTipos = array();

if ($resultado->num_rows > 0) {
    // Obtener datos de cada fila
    while ($row = $resultado->fetch_assoc()) {
        $subTipos[] = array("id" => $row["id_sub_tipo"], "text" => $row["nombre"]);
    }
}

$conexion->close();

// Devolver los datos en formato JSON
echo json_encode($subTipos);