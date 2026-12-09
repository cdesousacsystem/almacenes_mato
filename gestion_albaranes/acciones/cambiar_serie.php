<?php
require_once "../../includes/conex.php";
require_once "../../includes/funciones.php";

$conexion = new mysqli(BD_HOST, BD_USER, BD_PSW, BD_NAME);
if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}
mysqli_set_charset($conexion, "utf8");

$id_albaran = $_POST['id_albaran'];
$delegacion = $_POST['delegacion'];
$serie = $_POST['serie'];

//COGEMOS LOS DATOS ACTUALES DEL ALBARAN
$sql_albaran = "SELECT id_serie, id_almacen, id_sub_almacen FROM albaranes WHERE id_albaran = '$id_albaran'";
$result_albaran = $conexion->query($sql_albaran);
$row_albaran = $result_albaran->fetch_assoc();
$id_serie = $row_albaran['id_serie'];
$id_almacen_old = $row_albaran['id_almacen'];
$id_sub_almacen_old = $row_albaran['id_sub_almacen'];

//COMPROBAMOS LOS DATOS NUEVOS
$sqlSerieVenta = "SELECT id FROM series_venta WHERE id_delegacion = '$delegacion'";
$resultSerieVenta = $conexion->query($sqlSerieVenta);
$rowSerieVenta = $resultSerieVenta->fetch_assoc();
$id_serie_nueva = $rowSerieVenta['id'];

$sql_almacen = "SELECT id_almacen FROM almacenes WHERE id_delegacion = '$delegacion'";
$resultado_almacen = $conexion->query($sql_almacen);
$row_almacen = $resultado_almacen->fetch_assoc();
$id_almacen_nuevo = $row_almacen['id_almacen'];

$sql_sub_almacen = "SELECT id_sub_almacen FROM sub_almacenes WHERE id_almacen = '$id_almacen_nuevo' AND tipo = '$serie'";
$resultado_sub_almacen = $conexion->query($sql_sub_almacen);
$row_sub_almacen = $resultado_sub_almacen->fetch_assoc();
$id_sub_almacen_nuevo = $row_sub_almacen['id_sub_almacen'];

if ($id_serie == $id_serie_nueva && $id_almacen_old == $id_almacen_nuevo && $id_sub_almacen_old == $id_sub_almacen_nuevo) {
    echo json_encode(['success' => false, 'message' => "La serie no puede ser igual a la original"]);
} else {
    //MIRAMOS EL NUMERO NUEVO
    $sqlUltimoNumero = "SELECT numero_albaran FROM albaranes WHERE id_serie = '$id_serie_nueva'
                            AND id_sub_almacen = '$id_sub_almacen_nuevo' ORDER BY numero_albaran DESC LIMIT 1";
    $resultadoUltimoNumero = $conexion->query($sqlUltimoNumero);
    if ($resultadoUltimoNumero->num_rows > 0) {
        $filaUltimoNumero = $resultadoUltimoNumero->fetch_assoc();
        $ultimoNumero = $filaUltimoNumero['numero_albaran'] + 1;
    } else {
        $ultimoNumero = 1;
    }

    $sql_update = "UPDATE albaranes SET numero_albaran = '$ultimoNumero', id_serie = '$id_serie_nueva',
                   id_almacen = '$id_almacen_nuevo', id_sub_almacen = '$id_sub_almacen_nuevo' 
                   WHERE id_albaran = '$id_albaran'";
    $result_update = $conexion->query($sql_update);

    if ($result_update) {
        $sql_serie = "SELECT serie_albaran_$serie AS serie FROM series_venta WHERE id = '$id_serie_nueva'";
        $result_serie = $conexion->query($sql_serie);
        $row_serie = $result_serie->fetch_assoc();
        $nuevo_numero = $row_serie['serie'] . "-" . $ultimoNumero;

        //CAMBIAMOS EL STOCK DE ESOS ARTICULOS
        $sql_detalles = "SELECT id_articulo, cantidad FROM albaranes_det WHERE id_albaran = '$id_albaran'";
        $result_detalles = $conexion->query($sql_detalles);
        while ($row_detalles = $result_detalles->fetch_assoc()) {
            $id_articulo = $row_detalles['id_articulo'];
            $cantidad = $row_detalles['cantidad'];

            //Devolvemos esa cantidad al almacen antiguo
            $sql_stock = "UPDATE stock set cantidad = (cantidad + $cantidad) WHERE id_articulo = '$id_articulo' 
                                         AND id_almacen = '$id_almacen_old' and id_sub_almacen = '$id_sub_almacen_old'";
            $result_stock = $conexion->query($sql_stock);

            // Verifica si el registro existe en la tabla stock con los nuevos datos
            $sqlCheckStock = "SELECT COUNT(*) as count FROM stock 
                                    WHERE id_articulo = '$id_articulo' 
                                    AND id_almacen = '$id_almacen_nuevo' 
                                    AND id_sub_almacen = '$id_sub_almacen_nuevo'";
            $resultCheckStock = $conexion->query($sqlCheckStock);
            $rowCheckStock = $resultCheckStock->fetch_assoc();

            if ($rowCheckStock['count'] > 0) {
                // Si el registro existe, actualiza la cantidad
                $sqlStock = "UPDATE stock SET cantidad = cantidad - '$cantidad' WHERE id_articulo = '$id_articulo'
                            AND id_almacen = '$id_almacen_nuevo'
                            AND id_sub_almacen = '$id_sub_almacen_nuevo'";
                $resultStock = $conexion->query($sqlStock);
            } else {
                // Si el registro no existe, inserta un nuevo registro con cantidad inicial 0
                $sqlInsertStock = "INSERT INTO stock (
                            id_articulo, 
                            id_almacen, 
                            id_sub_almacen, 
                            cantidad
                        ) VALUES (
                            '$id_articulo', 
                            '$id_almacen_nuevo', 
                            '$id_sub_almacen_nuevo', 
                            0
                        )";
                $resultInsertStock = $conexion->query($sqlInsertStock);

                // Luego actualiza la cantidad
                $sqlStock = "UPDATE stock SET cantidad = cantidad - '$cantidad'
                            WHERE id_articulo = '$id_articulo'
                            AND id_almacen = '$id_almacen_nuevo'
                            AND id_sub_almacen = '$id_sub_almacen_nuevo'";
                $resultStock = $conexion->query($sqlStock);
            }
        }

        echo json_encode(['success' => true, 'message' => "Nuevo número: " . $nuevo_numero]);
    } else {
        echo json_encode(['success' => false, 'message' => $conexion->error]);
    }
}