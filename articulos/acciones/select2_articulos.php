<?php
require_once "../../includes/conex.php";

$conexion = new mysqli(BD_HOST, BD_USER, BD_PSW, BD_NAME);
if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}
mysqli_set_charset($conexion, "utf8");

// Obtener el término de búsqueda si existe
$searchTerm = isset($_GET['q']) ? $_GET['q'] : '';
$mostrarStock = isset($_GET['mostrar_stock']) ? $_GET['mostrar_stock'] : '';
$subalmacen = isset($_GET['subalmacen']) ? $_GET['subalmacen'] : '';

$stock = "";
$articulos = array();
// Consulta para obtener los articulos
if ($mostrarStock != '') {
    // Consulta original para obtener los articulos y la cantidad de stock
    if ($searchTerm != '') {
        $sql = "SELECT a.id_articulo, a.descripcion1, 
                       IFNULL(s.cantidad, 0) AS cantidad
                FROM articulos a
                LEFT JOIN stock s ON s.id_articulo = a.id_articulo 
                                 AND s.id_sub_almacen = ? 
                                 AND s.id_almacen = 1
                WHERE a.descripcion1 LIKE ? OR a.obs LIKE ?";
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
                WHERE 1=1";
        $stmt = $conexion->prepare($sql);
        $stmt->bind_param("s", $subalmacen);
    }

    $stmt->execute();
    $resultado = $stmt->get_result();

    if ($resultado->num_rows > 0) {
        while ($row = $resultado->fetch_assoc()) {
            $stock = 'Stock: ' . $row["cantidad"];
            $articulos[] = array("id" => $row["id_articulo"], "text" => $row["descripcion1"] . ' | ' . $stock);
        }
    }
} else {
    if ($searchTerm != '') {
        $sql = "SELECT id_articulo, descripcion1 FROM articulos WHERE descripcion1 LIKE ? OR obs LIKE ?";
        $stmt = $conexion->prepare($sql);
        $searchTerm = "%$searchTerm%";
        $stmt->bind_param("ss", $searchTerm, $searchTerm);
    } else {
        $sql = "SELECT * FROM articulos";
        $stmt = $conexion->prepare($sql);
    }

    $stmt->execute();
    $resultado = $stmt->get_result();

    if ($resultado->num_rows > 0) {
        // Obtener datos de cada fila
        while ($row = $resultado->fetch_assoc()) {
            $articulos[] = array("id" => $row["id_articulo"], "text" => $row["descripcion1"] . ' ' . $stock);
        }
    }
}

$conexion->close();

// Devolver los datos en formato JSON
echo json_encode($articulos);