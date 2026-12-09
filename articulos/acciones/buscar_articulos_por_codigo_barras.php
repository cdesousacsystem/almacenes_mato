<?php
require_once "../../includes/conex.php";
$codigo = $_POST['codigo'];
$subAlmacen = isset($_POST['subalmacen']) ? $_POST['subalmacen'] : 0; // Asegúrate de que este valor sea un entero
$conStock = isset($_POST['conStock']) ? $_POST['conStock'] : 'no';
// El filtro de stock se aplicará en la consulta principal usando EXISTS
$conexion = new mysqli(BD_HOST, BD_USER, BD_PSW, BD_NAME);
if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}
mysqli_set_charset($conexion, "utf8");

// Usar una consulta JOIN para obtener los datos necesarios en una sola consulta
if ($conStock === 'si') {
    // Filtrar solo artículos con stock mayor a 0
    $sql = "SELECT a.id_articulo, a.cod_barra, a.descripcion1, a.pvp1, a.precio_compra, 
                (SELECT s.cantidad 
                 FROM stock s 
                 WHERE s.id_articulo = a.id_articulo 
                   AND s.id_almacen = 1 
                   AND s.id_sub_almacen = $subAlmacen 
                 LIMIT 1) AS cantidad
            FROM articulos a
            WHERE a.cod_barra LIKE '$codigo%'
              AND EXISTS (
                  SELECT 1 
                  FROM stock s 
                  WHERE s.id_articulo = a.id_articulo 
                    AND s.id_almacen = 1 
                    AND s.id_sub_almacen = $subAlmacen 
                    AND s.cantidad > 0
              )
            LIMIT 20";
} else {
    // No filtrar por stock
    $sql = "SELECT a.id_articulo, a.cod_barra, a.descripcion1, a.pvp1, a.precio_compra, 
                (SELECT s.cantidad 
                 FROM stock s 
                 WHERE s.id_articulo = a.id_articulo 
                   AND s.id_almacen = 1 
                   AND s.id_sub_almacen = $subAlmacen 
                 LIMIT 1) AS cantidad
            FROM articulos a
            WHERE a.cod_barra LIKE '$codigo%'
            LIMIT 20";
}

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
