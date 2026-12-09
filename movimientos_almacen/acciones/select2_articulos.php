<?php
require_once "../../includes/conex.php";

$conexion = new mysqli(BD_HOST, BD_USER, BD_PSW, BD_NAME);
if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}
mysqli_set_charset($conexion, "utf8");

// Obtener el término de búsqueda si existe
$searchTerm = isset($_GET['q']) ? $_GET['q'] : '';
$subalmacen = isset($_GET['subalmacen']) ? $_GET['subalmacen'] : '';
$conStock = isset($_GET['con_stock']) ? $_GET['con_stock'] : '';
$filtroStock = '';
// Verificar si se solicita filtrar por stock (acepta 'true', '1', 1, o true)
if ($conStock === 'true' || $conStock === '1' || $conStock === 1 || $conStock === true) {
    $filtroStock = " AND s.cantidad > 0";
}

$articulos = array();

// Consulta original para obtener los articulos y la cantidad de stock
if ($searchTerm != '') {
    $sql = "SELECT a.id_articulo, a.descripcion1, 
                   IFNULL(s.cantidad, 0) AS cantidad
            FROM articulos a
            LEFT JOIN stock s ON s.id_articulo = a.id_articulo 
                             AND s.id_sub_almacen = ? 
                             AND s.id_almacen = 1
            WHERE a.descripcion1 LIKE ? OR a.obs LIKE ? $filtroStock ORDER BY a.descripcion1";
    $searchTermLike = "%$searchTerm%";
    $stmt = $conexion->prepare($sql);
    $stmt->bind_param("sss", $subalmacen, $searchTermLike, $searchTermLike);
} else {
    $sql = "SELECT a.id_articulo, a.descripcion1, 
                   IFNULL(s.cantidad, 0) AS cantidad
            FROM articulos a
            LEFT JOIN stock s ON s.id_articulo = a.id_articulo 
                             AND s.id_sub_almacen = ? 
                             AND s.id_almacen = 1
            WHERE 1=1 $filtroStock ORDER BY a.descripcion1";
    $stmt = $conexion->prepare($sql);
    $stmt->bind_param("s", $subalmacen);
}

$stmt->execute();
$resultado = $stmt->get_result();

if ($resultado->num_rows > 0) {
    while ($row = $resultado->fetch_assoc()) {
        $articulos[] = array(
            "id" => $row["id_articulo"],
            "text" => $row["descripcion1"],
            "stock" => $row["cantidad"]
        );
    }
}

$conexion->close();

echo json_encode($articulos);