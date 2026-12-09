<?php
require_once "../../includes/conex.php";

$id_movimiento = $_REQUEST["id_movimiento"];
$almacen_origen = $_REQUEST["almacen_origen"];
$fecha = $_REQUEST["fecha"];
$nota = $_REQUEST["nota"];
$cerrado = $_REQUEST["cerrado"];

// Decodificar la cadena JSON recibida en 'articulos' para convertirla en un array de PHP
$articulos = json_decode($_REQUEST["articulos"], true);

$sqlActualizar = $conex->prepare("UPDATE movimientos SET almacen_origen = ?, fecha = ?, nota = ?, cerrado = ?, id_general = ? WHERE id_movimiento = ?");
$id_general = 1;
$sqlActualizar->bind_param("isssii", $almacen_origen, $fecha, $nota, $cerrado, $id_general, $id_movimiento);
$sqlActualizar->execute();

if (count($articulos) > 0) {
    foreach ($articulos as $articulo) {
        $cod_barra = $conex->real_escape_string($articulo['cod_barra']);
        $descripcion1 = $conex->real_escape_string($articulo['descripcion1']);
        $stock = intval($articulo['stock']);
        $cantidad = intval($articulo['cantidad']);

        $sql = $conex->prepare("SELECT id_articulo, pvp1, precio_compra FROM articulos WHERE cod_barra = ?");
        $sql->bind_param("s", $cod_barra);
        $sql->execute();
        $resultArticulo = $sql->get_result();
        if ($articuloDet = $resultArticulo->fetch_array(MYSQLI_ASSOC)) {
            $id_articulo = $articuloDet['id_articulo'];
            $pvp = floatval($articuloDet['pvp1']);
            $coste = floatval($articuloDet['precio_compra']);

            if (!(isset($articulo['id']) && !empty($articulo['id']))) {
                $sqlInsertarArticulo = $conex->prepare("INSERT INTO movimientos_det (id_movimiento, id_articulo, descripcion, stock, cantidad_traspasada, coste, pvp) VALUES (?, ?, ?, ?, ?, ?, ?)");
                $sqlInsertarArticulo->bind_param("issiidd", $id_movimiento, $id_articulo, $descripcion1, $stock, $cantidad, $coste, $pvp);
                $sqlInsertarArticulo->execute();
            }

            if ($cerrado == 'si') {
                $sqlver = "select count(id_stock) as num from stock
                   where id_articulo='" . $id_articulo . "'
                   and id_almacen='1'
                   and id_sub_almacen='$almacen_origen'";
                $resver = mysqli_query($conex, $sqlver);
                $filaver = mysqli_fetch_array($resver);

                if ($filaver['num'] == 0) {
                    $sqlStock = $conex->prepare("INSERT INTO stock (id_articulo, id_almacen, id_sub_almacen, cantidad) VALUES (?, ?, ?, ?)");
                    $id_almacen = 1;
                    $sqlStock->bind_param("iiii", $id_articulo, $id_almacen, $almacen_origen, $cantidad);
                } else {
                    $sqlStock = $conex->prepare("UPDATE stock SET cantidad = (cantidad + ?) WHERE id_articulo = ? and id_almacen = ? AND id_sub_almacen = ?");
                    $id_almacen = 1;
                    $sqlStock->bind_param("iiii", $cantidad, $id_articulo, $id_almacen, $almacen_origen);
                }
                $sqlStock->execute();
            }
        }
    }
}

// Cerrar la conexión
$conex->close();

echo json_encode(['success' => true, 'id_movimiento' => $id_movimiento, "cerrado" => $cerrado]);
?>