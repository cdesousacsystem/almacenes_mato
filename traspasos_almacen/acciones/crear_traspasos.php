<?php
require_once "../../includes/conex.php";

$conexion = new mysqli(BD_HOST, BD_USER, BD_PSW, BD_NAME);
if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}
mysqli_set_charset($conexion, "utf8");

$almacen_origen = $_REQUEST["almacen_origen"];
$almacen_destino = $_REQUEST["almacen_destino"];
$fecha = $_REQUEST["fecha"];
// $nota = $_REQUEST["nota"];

// Decodificar la cadena JSON recibida en 'articulos' para convertirla en un array de PHP
$articulos = json_decode($_REQUEST["articulos"], true);

$sqlInsertar = $conexion->prepare("INSERT INTO traspaso (almacen_origen, almacen_destino, fecha) VALUES (?, ?, ?)");
$id_general = 1;
$sqlInsertar->bind_param("sss", $almacen_origen, $almacen_destino, $fecha);
$sqlInsertar->execute();
$ultimoId = $sqlInsertar->insert_id;

if (count($articulos) > 0) {
    foreach ($articulos as $articulo) {
        $cod_barra = $conexion->real_escape_string($articulo['cod_barra']);
        $descripcion1 = $conexion->real_escape_string($articulo['descripcion1']);
        $stock = intval($articulo['stock']);
        $cantidad = intval($articulo['cantidad']);

        $sql = $conexion->prepare("SELECT id_articulo FROM articulos WHERE cod_barra = ?");
        $sql->bind_param("s", $cod_barra);
        $sql->execute();
        $resultArticulo = $sql->get_result();
        if ($articuloDet = $resultArticulo->fetch_array(MYSQLI_ASSOC)) {

            $id_articulo = $articuloDet['id_articulo'];

            $sqlInsertarArticulo = $conexion->prepare("INSERT INTO traspaso_det (id_traspaso, id_articulo, descripcion, stock, cantidad_traspasada) VALUES (?, ?, ?, ?, ?)");
            $sqlInsertarArticulo->bind_param("iisii", $ultimoId, $id_articulo, $descripcion1, $stock, $cantidad);
            $sqlInsertarArticulo->execute();

            $sqlver = "select count(id_stock) as num from stock
                   where id_articulo='$id_articulo'
                   and id_almacen='1'
                   and id_sub_almacen='$almacen_destino'
                   ";
            $resver = mysqli_query($conex, $sqlver);//(mysqli_error());
            $filaver = mysqli_fetch_array($resver);
            if ($filaver['num'] == 0) {
                $sqlin = "insert into stock
                   (
                    id_articulo,
                    id_almacen,
                    id_sub_almacen,
                    cantidad
                   )
                   values
                   (
                    '$id_articulo',
                     '1',
                     '$almacen_destino',
                     '0'
                    )
                   ";
                $resin = mysqli_query($conex, $sqlin);//("error1".mysqli_error());
            }
            $sql3 = "update stock
                 set cantidad=(cantidad -" . $cantidad . ")
                  where id_articulo='$id_articulo'
                   and id_almacen='1'
                   and id_sub_almacen='$almacen_origen'
                  limit 1";
            //echo $sql3;
            $qry3 = mysqli_query($conex, $sql3);//("error2".mysqli_error());
            $sql3 = "update stock
                 set cantidad=(cantidad +" . $cantidad . ")
                  where id_articulo='$id_articulo'
                   and id_almacen='1'
                   and id_sub_almacen='$almacen_destino'
                  limit 1";
            //echo $sql3;
            $qry3 = mysqli_query($conex, $sql3);
        }
    }
}

// Cerrar la conexión
$conexion->close();

echo json_encode(['success' => true, 'ultimoId' => $ultimoId]);
?>