<?php
require_once "../../includes/conex.php";

$conexion = new mysqli(BD_HOST, BD_USER, BD_PSW, BD_NAME);
if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}
mysqli_set_charset($conexion, "utf8");

// Usar una consulta JOIN para obtener los datos necesarios en una sola consulta
$sql = "SELECT id_articulo, cod_barra, descripcion1, pvp1, ubicacion FROM articulos";

$resultado = $conexion->query($sql);

$data = array();

if ($resultado->num_rows > 0) {
    while ($row = $resultado->fetch_assoc()) {
        // Formatear el pvp1
        $row['pvp1'] = number_format($row['pvp1'], 2);
        $data[] = $row;
    }
}

$conexion->close();

echo json_encode(array("data" => $data));
?>
