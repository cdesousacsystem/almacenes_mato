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
$pedido = $_GET['pedido'] ?? null;  // Obtener el valor de 'pedido' si existe
$codigo_proveedor = $_GET['proveedor'] ?? null;  // Obtener el código del proveedor del request

// Asegurarse de que el ID esté debidamente escapado para evitar inyecciones SQL
$id = $conexion->real_escape_string($id);

if ($pedido == 'si') {
    // Si 'pedido' es igual a 'si', modificamos la consulta
    $sql = "SELECT descripcion1, precio_compra, id_articulo, vunidad, vcaja, vpalet,
            (SELECT ap.coste FROM articulos_proveedores ap
             WHERE ap.id_articulo = articulos.id_articulo
             AND ap.codigo_proveedor = '$codigo_proveedor') AS coste
            FROM articulos 
            WHERE id_articulo = '$id'";
} else {
    // Si 'pedido' no es igual a 'si', dejamos la consulta original
    $sql = "SELECT descripcion1, pvp1,pvp2,pvp3,pvp4,pvp5, id_articulo, precio_compra, vunidad, vcaja, vpalet
            FROM articulos 
            WHERE id_articulo = '$id'";
}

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