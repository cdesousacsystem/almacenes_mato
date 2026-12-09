<?php
require_once "../../includes/conex.php";

$conexion = new mysqli(BD_HOST, BD_USER, BD_PSW, BD_NAME);
if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}
if(!isset($_REQUEST['almacen_origen'])){
    echo json_encode(['success' => 'false', 'msg' => 'No se ha seleccionado un almacén de origen']);
    exit();
}
mysqli_set_charset($conexion, "utf8");

$almacen_origen = $_REQUEST["almacen_origen"];
$fecha = $_REQUEST["fecha"];
$nota = $_REQUEST["nota"];
$cerrado = $_REQUEST["cerrado"];

// Decodificar la cadena JSON recibida en 'articulos' para convertirla en un array de PHP
$articulos = json_decode($_REQUEST["articulos"], true);
if($articulos == null) {
    $articulos = [];
}

$sqlInsertar = $conexion->prepare("INSERT INTO movimientos (almacen_origen, fecha, nota, cerrado, id_general) VALUES (?, ?, ?, ?, ?)");
$id_general = 1;
$sqlInsertar->bind_param("isssi", $almacen_origen, $fecha, $nota, $cerrado, $id_general);
$sqlInsertar->execute();
$ultimoId = $sqlInsertar->insert_id;

if (count($articulos) > 0) {
    foreach ($articulos as $articulo) {
        $cod_barra = $conexion->real_escape_string($articulo['cod_barra']);
        $descripcion1 = $conexion->real_escape_string($articulo['descripcion1']);
        $stock = intval($articulo['stock']);
        $cantidad = intval($articulo['cantidad']);

        $sql = $conexion->prepare("SELECT id_articulo, pvp1, precio_compra FROM articulos WHERE cod_barra = ?");
        $sql->bind_param("s", $cod_barra);
        $sql->execute();
        $resultArticulo = $sql->get_result();
        if ($articuloDet = $resultArticulo->fetch_array(MYSQLI_ASSOC)) {

            $id_articulo = $articuloDet['id_articulo'];
            $pvp = floatval($articuloDet['pvp1']);
            $coste = floatval($articuloDet['precio_compra']);

            $sqlInsertarArticulo = $conexion->prepare("INSERT INTO movimientos_det (id_movimiento, id_articulo, descripcion, stock, cantidad_traspasada, coste, pvp) VALUES (?, ?, ?, ?, ?, ?, ?)");
            $sqlInsertarArticulo->bind_param("issiidd", $ultimoId, $id_articulo, $descripcion1, $stock, $cantidad, $coste, $pvp);
            $sqlInsertarArticulo->execute();

            if ($cerrado == 'si') {
                $sqlver = "select count(id_stock) as num from stock
                   where id_articulo='" . $id_articulo . "'
                   and id_almacen='1'
                   and id_sub_almacen='$almacen_origen'";
                $resver = mysqli_query($conexion, $sqlver);
                $filaver = mysqli_fetch_array($resver);

                if ($filaver['num'] == 0) {
                    $sqlStock = $conexion->prepare("INSERT INTO stock (id_articulo, id_almacen, id_sub_almacen, cantidad) VALUES (?, ?, ?, ?)");
                    $id_almacen = 1;
                    $sqlStock->bind_param("iiii", $id_articulo, $id_almacen, $almacen_origen, $cantidad);
                } else {
                    $sqlStock = $conexion->prepare("UPDATE stock SET cantidad = (cantidad + ?) WHERE id_articulo = ? and id_almacen = ? AND id_sub_almacen = ?");
                    $id_almacen = 1;
                    $sqlStock->bind_param("iiii", $cantidad, $id_articulo, $id_almacen, $almacen_origen);
                }
                $sqlStock->execute();
            }
        }
    }
}

// Cerrar la conexión
$conexion->close();

echo json_encode(['success' => true, 'ultimoId' => $ultimoId]);
?>