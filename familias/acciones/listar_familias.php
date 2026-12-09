<?php
require_once "../../includes/conex.php";

$conexion = new mysqli(BD_HOST, BD_USER, BD_PSW, BD_NAME);
if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}
mysqli_set_charset($conexion, "utf8");
//consulta para obtener los datos de la familia junto con el nombre de su gama
$sql = "SELECT f.id_familia,
        f.descripcion AS descripcion,
        f.nombre AS nombre,
        g.nombre AS gama
        FROM 
        familias f
        INNER JOIN 
        gamas g
        ON f.id_gama = g.id_gama;
";

$resultado = $conexion->query($sql);

$data = array();


if ($resultado->num_rows > 0) {
    while ($row = $resultado->fetch_assoc()) {
        $data[] = $row;
    }
}


$conexion->close();

echo json_encode(array("data" => $data));
?>