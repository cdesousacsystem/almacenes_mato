<?php
require_once "../../includes/conex.php";

// Establecer la conexión con la base de datos
$conexion = new mysqli(BD_HOST, BD_USER, BD_PSW, BD_NAME);
if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}
mysqli_set_charset($conexion, "utf8");

// Obtener el ID del articulo desde la petición
$id = $_REQUEST['id'];

// Asegurarse de que el ID esté debidamente escapado para evitar inyecciones SQL
$id = $conexion->real_escape_string($id);

// Crear la consulta SQL para obtener los datos del articulo
$sql = "SELECT articulos.id_articulo, descripcion1, precio_compra, pvp1, cod_barra,COALESCE(SUM(stock.cantidad), 0) AS stock 
        FROM articulos 
        LEFT JOIN stock ON articulos.id_articulo = stock.id_articulo 
        WHERE articulos.id_articulo LIKE '$id' 
        GROUP BY articulos.id_articulo, descripcion1, cod_barra";
$resultado = $conexion->query($sql);

// Preparar el array para almacenar los datos del articulo
$articulo = array();

if ($resultado->num_rows > 0) {
    // Obtener los datos del articulo
    $articulo = $resultado->fetch_assoc();
} else {
    // Si no se encuentra el articulo, devolver un array vacío o un mensaje de error
    $articulo['error'] = "Articulo no encontrado";
}

// Devolver los datos del articulo como JSON
header('Content-Type: application/json');
echo json_encode($articulo);

// Cerrar la conexión con la base de datos
$conexion->close();
?>