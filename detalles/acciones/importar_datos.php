<?php
session_start();
require_once "../../includes/conex.php";
require_once "../../includes/funciones.php";

mysqli_set_charset($conex, "utf8");

$tipo = $_POST['tipo'];
$id_documento = $_POST['id_documento'];
$documento_importar = $_POST['documento_importar'];
$numero_importar = $_POST['numero_importar'];
$total_nuevo = 0;

switch ($documento_importar) {
    case 'albaran':
        $bd_origen = "albaranes";
        $bdet_origen = "albaranes_det";
        $idbd_origen = "id_albaran";
        $numbd_origen = "numero_albaran";
        $idbdet_origen = "id_albaran_det";
        break;

    case 'factura_simplificada':
        $bd_origen = "facturas_simplificadas";
        $bdet_origen = "facturas_simplificadas_det";
        $idbd_origen = "id_factura";
        $numbd_origen = "numero_factura";
        $idbdet_origen = "id_factura_det";
        break;

    case 'factura':
        $bd_origen = "facturas";
        $bdet_origen = "facturas_det";
        $idbd_origen = "id_factura";
        $numbd_origen = "numero_factura";
        $idbdet_origen = "id_factura_det";
        break;

    case 'factura_r':
        $bd_origen = "facturas_rect";
        $bdet_origen = "facturas_rect_det";
        break;

    case 'presupuesto':
        $bd_origen = "presupuestos";
        $bdet_origen = "presupuestos_det";
        $idbd_origen = "id_presupuesto";
        $numbd_origen = "numero_presupuesto";
        $idbdet_origen = "id_presupuesto_det";
        break;
}

$tipo_factura = "";
switch ($tipo) {
    case 'albaran':
        $bd_destino = "albaranes";
        $bdet_destino = "albaranes_det";
        $idbd_destino = "id_albaran";
        $numbd_destino = "numero_albaran";
        $idbdet_destino = "id_albaran_det";
        $sql_ultimo_numero = "SELECT numero_albaran FROM albaranes WHERE id_general = '1' ORDER BY numero_albaran DESC LIMIT 1";
        break;

    case 'factura_simplificada':
        $bd_destino = "facturas_simplificadas";
        $bdet_destino = "facturas_simplificadas_det";
        $idbd_destino = "id_factura";
        $numbd_destino = "numero_factura";
        $idbdet_destino = "id_factura_det";
        $sql_ultimo_numero = "SELECT numero_factura FROM facturas_simplificadas WHERE id_general = '1' ORDER BY numero_factura DESC LIMIT 1";
        break;

    case 'factura':
        $bd_destino = "facturas";
        $bdet_destino = "facturas_det";
        $idbd_destino = "id_factura";
        $numbd_destino = "numero_factura";
        $idbdet_destino = "id_factura_det";
        $sql_ultimo_numero = "SELECT numero_factura FROM facturas ORDER BY numero_factura DESC LIMIT 1";
        $tipo_factura = "FA-";
        break;

    case 'presupuesto':
        $bd_destino = "presupuestos";
        $bdet_destino = "presupuestos_det";
        $idbd_destino = "id_presupuesto";
        $numbd_destino = "numero_presupuesto";
        $idbdet_destino = "id_presupuesto_det";
        $sql_ultimo_numero = "SELECT numero_presupuesto FROM presupuestos ORDER BY numero_presupuesto DESC LIMIT 1";
        break;

    case 'factura_r':
        $bd_destino = "facturas_rect";
        $bdet_destino = "facturas_rect_det";
        $idbd_destino = "id_factura";
        $numbd_destino = "numero_factura";
        $idbdet_destino = "id_factura_det";
        $sql_ultimo_numero = "SELECT numero_factura FROM facturas_rect ORDER BY numero_factura DESC LIMIT 1";
        $tipo_factura = "FR-";
        break;
}

$sql_origen = "SELECT * FROM $bd_origen WHERE $numbd_origen = '$numero_importar'";
$result_origen = mysqli_query($conex, $sql_origen);
if (mysqli_num_rows($result_origen) > 0) {
    $fila = mysqli_fetch_array($result_origen);
    $fecha = date('Y-m-d');
    $id = $fila[$idbd_origen];
    $codigo_cliente = $fila['codigo_cliente'];
    $id_almacen = $fila['id_almacen'];
    $id_sub_almacen = $fila['id_sub_almacen'];
    $tarifa_activa = $fila['tarifa_activa'];
    $forma_pago = $fila['forma_pago'];
    $id_vendedor = $_SESSION['login_id'];
    $iva = $fila['iva'];
    $ejercicio_contable = date('Y');
    $estado = "abierto";
    $notas = $fila['notas'];
    $valorar = $fila['valorar'];
    $despla = $fila['despla'];
    $total = $fila['total'];
    $id_general = $fila['id_general'];
    $cdespla = $fila['cdespla'];
    $vdespla = $fila['vdespla'];
    $nada = $fila['nada'];
    $recargos_texto = $fila['recargos_texto'];
    $recargos_valor = $fila['recargos_valor'];
    $valor_cobrado = 0;
    $vmat = $fila['vmat'];
    $vmano = $fila['vmano'];
    $vdto = $fila['vdto'];
    $viva = $fila['viva'];
    $vbase = $fila['vbase'];

    $resultadoUltimoNumero = mysqli_query($conex, $sql_ultimo_numero);
    $filaUltimoNumero = $resultadoUltimoNumero->fetch_assoc();
    if ($tipo_factura != "") {
        $numero = explode("-", $filaUltimoNumero[$numbd_destino]);
        $ultimoNumero = $numero[1] + 1;
        $ultimoNumero = $tipo_factura . $ultimoNumero;
    } else {
        $ultimoNumero = $filaUltimoNumero[$numbd_destino] + 1;
    }

    if ($id_documento == 0) {
        $sql_insertar = "
        INSERT INTO $bd_destino (
                           $numbd_destino,
                           fecha,
                           codigo_cliente,
                           id_almacen,
                           id_sub_almacen,
                           tarifa_activa,
                           forma_pago,
                           id_vendedor,
                           iva,
                           ejercicio_contable,
                           estado,
                           notas,
                           valorar,
                           despla,
                           total,
                           id_general,
                           cdespla,
                           vdespla,
                           nada,
                           recargos_texto,
                           recargos_valor,
                           valor_cobrado,
                           vmat,
                           vmano,
                           vdto,
                           viva,
                           vbase
        ) VALUES (
                  '$ultimoNumero',
                  '$fecha',
                  '$codigo_cliente',
                  '$id_almacen',
                  '$id_sub_almacen',
                  '$tarifa_activa',
                  '$forma_pago',
                  '$id_vendedor',
                  '$iva',
                  '$ejercicio_contable',
                  '$estado',
                  '$notas',
                  '$valorar',
                  '$despla',
                  '$total',
                  '$id_general',
                  '$cdespla',
                  '$vdespla',
                  '$nada',
                  '$recargos_texto',
                  '$recargos_valor',
                  '$valor_cobrado',
                  '$vmat',
                  '$vmano',
                  '$vdto',
                  '$viva',
                  '$vbase'
        )";
        $resultado_insertar = mysqli_query($conex, $sql_insertar);
    } else {
        $resultado_insertar = true;
    }
    if ($resultado_insertar) {
        if ($id_documento == 0) {
            $id_nuevo = mysqli_insert_id($conex);
            $nueva_ventana = true;
        } else {
            $id_nuevo = $id_documento;
            $nueva_ventana = false;
        }

        $sql_detalles = "SELECT * FROM $bdet_origen WHERE $idbd_origen = '$id'";
        $result_detalles = mysqli_query($conex, $sql_detalles);
        while ($fila_detalles = mysqli_fetch_array($result_detalles)) {
            if ($fila_detalles['id_articulo'] != 0 && $fila_detalles['tipoa'] != 'm') {
                $sql_pvp = "SELECT pvp1 FROM articulos WHERE id_articulo = '" . $fila_detalles['id_articulo'] . "'";
                $result_pvp = mysqli_query($conex, $sql_pvp);
                $fila_pvp = mysqli_fetch_array($result_pvp);
                $pvp1 = $fila_pvp['pvp1'];
            } else {
                $pvp1 = $fila_detalles['precio_uni'];
            }
            $dto = $fila_detalles['dto'];
            $dto2 = $fila_detalles['dto2'] ?? 0;
            $dto3 = $fila_detalles['dto3'] ?? 0;
            $precio_con_dto = $pvp1;
            foreach ([$dto, $dto2, $dto3] as $descuento) {
                if ((float)$descuento !== 0.0) {
                    $precio_con_dto -= $precio_con_dto * ((float)$descuento / 100);
                }
            }

            $importe = $precio_con_dto * $fila_detalles['cantidad'];
            $total_nuevo += $importe;

            $sql_insertar_detalle = "INSERT INTO $bdet_destino (
                   $idbd_destino,
                   id_articulo,
                   lote,
                   descripcion,
                   coste,
                   univen,
                   cantidad,
                   precio_uni,
                   dto,
                   dto2,
                   dto3,
                   importe,
                   tarifa,
                   iva,
                   fabricante,
                   codigo_fabricante,
                   tipoa,
                   quitar,
                   linea,
                   lorigen,
                   idorigen
                ) VALUES (
                          '$id_nuevo',
                          '" . $fila_detalles['id_articulo'] . "',
                          '" . $fila_detalles['lote'] . "',
                          '" . $fila_detalles['descripcion'] . "',
                          '" . $fila_detalles['coste'] . "',
                          '" . $fila_detalles['univen'] . "',
                          '" . $fila_detalles['cantidad'] . "',
                          '$pvp1',
                          '$dto',
                          '$dto2',
                          '$dto3',
                          '$importe',
                          '" . $fila_detalles['tarifa'] . "',
                          '$iva',
                          '" . $fila_detalles['fabricante'] . "',
                          '" . $fila_detalles['codigo_fabricante'] . "',
                          '" . $fila_detalles['tipoa'] . "',
                          '" . $fila_detalles['quitar'] . "',
                          '" . $fila_detalles['linea'] . "',
                          '" . $fila_detalles['lorigen'] . "',
                          '" . $fila_detalles['idorigen'] . "'
                )";
            $resultado_insertar_detalle = mysqli_query($conex, $sql_insertar_detalle);

            if ($tipo != 'presupuesto') {
                //Cogemos el id_sub_almacen en caso de que solo hayamos importado lineas
                if ($id_documento != 0) {
                    $sqlSub = "SELECT id_sub_almacen FROM $bd_destino WHERE $idbd_destino = '$id_nuevo'";
                    $resSub = $conex->query($sqlSub);
                    $filaSub = $resSub->fetch_array();
                    $id_sub_almacen = $filaSub['id_sub_almacen'];
                }

                $sqlCheckStock = "SELECT COUNT(*) as count FROM stock 
                                    WHERE id_articulo = '" . $fila_detalles['id_articulo'] . "' 
                                    AND id_almacen = '1' 
                                    AND id_sub_almacen = '$id_sub_almacen'";
                $resultCheckStock = $conex->query($sqlCheckStock);
                $rowCheckStock = $resultCheckStock->fetch_assoc();

                if ($rowCheckStock['count'] > 0) {
                    // Si el registro existe, actualiza la cantidad
                    $sqlStock = "UPDATE stock SET
                            cantidad = cantidad - '" . $fila_detalles['cantidad'] . "'
                            WHERE id_articulo = '" . $fila_detalles['id_articulo'] . "'
                            AND id_almacen = '1'
                            AND id_sub_almacen = '$id_sub_almacen'";
                    $resultStock = $conex->query($sqlStock);
                } else {
                    // Si el registro no existe, inserta un nuevo registro con cantidad inicial 0
                    $sqlInsertStock = "INSERT INTO stock (
                            id_articulo, 
                            id_almacen, 
                            id_sub_almacen, 
                            cantidad
                        ) VALUES (
                            '" . $fila_detalles['id_articulo'] . "', 
                            '1', 
                            '$id_sub_almacen', 
                            0
                        )";
                    $resultInsertStock = $conex->query($sqlInsertStock);

                    // Luego actualiza la cantidad
                    $sqlStock = "UPDATE stock SET
                            cantidad = cantidad - '" . $fila_detalles['cantidad'] . "'
                            WHERE id_articulo = '" . $fila_detalles['id_articulo'] . "'
                            AND id_almacen = '1'
                            AND id_sub_almacen = '$id_sub_almacen'";
                    $resultStock = $conex->query($sqlStock);
                }
            }
        }

        $total_con_iva = $total_nuevo * (1 + ($iva / 100));

        $sqlTotal = "UPDATE $bd_destino SET total='$total_con_iva' WHERE $idbd_destino='$id_nuevo'";
        $resTotal = mysqli_query($conex, $sqlTotal);

        if ($resultado_insertar_detalle && $resTotal) {
            echo json_encode(['success' => true, 'id' => $id_nuevo, 'tipo' => $tipo, 'nueva_ventana' => $nueva_ventana]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Algo ha salido mal.']);
        }
    }
} else {
    echo json_encode(['success' => false, 'message' => 'No existe un documento con ese número.']);
}
