<?php
require_once "../../includes/conex.php";

$conexion = new mysqli(BD_HOST, BD_USER, BD_PSW, BD_NAME);
if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}
mysqli_set_charset($conexion, "utf8");

// Obtener el término de búsqueda si existe
$searchTerm = isset($_GET['q']) ? $_GET['q'] : '';

// Consulta para obtener los clientes
if ($searchTerm != '') {
    $sql = "SELECT codigo_cliente, nombre_fiscal,bloquear_ventas, avisos, cliente_credito FROM clientes WHERE nombre_fiscal LIKE ? OR obs LIKE ? ORDER BY nombre_fiscal";
    $stmt = $conexion->prepare($sql);
    $searchTerm = "%$searchTerm%";
    $stmt->bind_param("ss", $searchTerm, $searchTerm);
} else {
    $sql = "SELECT * FROM clientes ORDER BY nombre_fiscal";
    $stmt = $conexion->prepare($sql);
}

$stmt->execute();
$resultado = $stmt->get_result();

$clientes = array();

if ($resultado->num_rows > 0) {
    // Obtener datos de cada fila
    while($row = $resultado->fetch_assoc()) {
        $clientes[] = array("id" => $row["codigo_cliente"],
            "text" => $row["nombre_fiscal"],
            "bloquear_ventas" => $row["bloquear_ventas"],
            "avisos" => $row["avisos"],
            "cliente_credito" => $row["cliente_credito"]);
    }
}

$conexion->close();

// Devolver los datos en formato JSON
echo json_encode($clientes);