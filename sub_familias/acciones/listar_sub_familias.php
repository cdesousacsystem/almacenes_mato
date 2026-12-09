<?php
require_once "../../includes/conex.php";

$conexion = new mysqli(BD_HOST, BD_USER, BD_PSW, BD_NAME);
if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}
mysqli_set_charset($conexion, "utf8");

$sql = "SELECT sf.id_sub_familia,
        sf.nombre AS nombre,
        f.nombre AS familia
        FROM 
        sub_familia sf
        INNER JOIN 
        familias f
        ON sf.id_familia = f.id_familia;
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