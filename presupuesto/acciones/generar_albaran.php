<?php
session_start();
require_once "../../includes/conex.php";
require_once "../../includes/funciones.php";

if ($conex->connect_error) {
    die("Error de conexión: " . $conex->connect_error);
}
mysqli_set_charset($conex, "utf8");

$id_presupuesto = $_POST['id_presupuesto'];
date_default_timezone_set('Europe/Madrid');
$fecha = date('Y-m-d');
$hora = date('H:i:s');

$sql = "SELECT * FROM presupuestos WHERE id_presupuesto = '$id_presupuesto'";
$resultado = mysqli_query($conex, $sql);
$fila = mysqli_fetch_array($resultado);
$id_serie = $fila['id_serie'];
$codigo_cliente = $fila['codigo_cliente'];
$id_almacen = $fila['id_almacen'];
$id_sub_almacen = $fila['id_sub_almacen'];
$tarifa = $fila['tarifa_activa'];
$forma_pago = $fila['forma_pago'];
$id_vendedor = $fila['id_vendedor'];
$id_representante = $fila['id_representante'];
$iva = $fila['iva'];
$ejercicio = $fila['ejercicio_contable'];
$total = $fila['total'];
$vmat = $fila['vmat'];
$vmano = $fila['vmano'];
$vdto = $fila['vdto'];
$viva = $fila['viva'];
$vrecargos = $fila['vrecargos'];
$vbase = $fila['vbase'];

//SACAMOS DATOS AUXILIARES DEL CLIENTE
$sql_cliente = "SELECT id_repartidor, id_ruta, contado FROM clientes WHERE codigo_cliente = '$codigo_cliente'";
$resultado_cliente = mysqli_query($conex, $sql_cliente);
$fila_cliente = mysqli_fetch_array($resultado_cliente);
$id_repartidor = $fila_cliente['id_repartidor'];
$id_ruta = $fila_cliente['id_ruta'];
$contado = $fila_cliente['contado'];

//COMPROBAMOS EL ULTIMO NUMERO ANTES DE INSERTAR
$sqlUltimoNumero = "SELECT numero_albaran FROM albaranes WHERE id_serie = '$id_serie' AND id_sub_almacen = '$id_sub_almacen'
                                     ORDER BY numero_albaran DESC LIMIT 1";
$resultadoUltimoNumero = $conex->query($sqlUltimoNumero);
if ($resultadoUltimoNumero->num_rows > 0) {
    $filaUltimoNumero = $resultadoUltimoNumero->fetch_assoc();
    $ultimoNumero = $filaUltimoNumero['numero_albaran'] + 1;
} else {
    $ultimoNumero = 1;
}

$sql_albaran = "INSERT INTO albaranes (
                       id_serie, numero_albaran, fecha, hora, codigo_cliente, id_almacen, id_sub_almacen, tarifa_activa,
                       forma_pago, id_vendedor, id_representante, iva, ejercicio_contable, estado, notas, total,
                       contado, id_ruta_reparto, id_repartidor, n_bultos, peso, vmat, vmano, vdto, viva, vrecargos,
                       vbase) VALUES ('$id_serie', '$ultimoNumero', '$fecha', '$hora', '$codigo_cliente', '$id_almacen',
                                      '$id_sub_almacen', '$tarifa', '$forma_pago', '$id_vendedor', '$id_representante',
                                      '$iva', '$ejercicio', 'abierto', '', '$total', '$contado', '$id_ruta', 
                                      '$id_repartidor', 0, 0, '$vmat', '$vmano', '$vdto', '$viva', '$vrecargos', '$vbase')";

if (mysqli_query($conex, $sql_albaran)) {
    $id_albaran = mysqli_insert_id($conex);

    $sql_convertidos = "INSERT INTO convertidos (id_presupuesto, id_albaran) VALUES ('$id_presupuesto', '$id_albaran')";
    $resultado_convertidos = mysqli_query($conex, $sql_convertidos);

    $sql_update_p = "UPDATE presupuestos SET estado = 'cerrado' WHERE id_presupuesto = '$id_presupuesto'";
    $resultado_update_p = mysqli_query($conex, $sql_update_p);

    $sql_detalles_p = "SELECT * FROM presupuestos_det WHERE id_presupuesto = '$id_presupuesto'";
    $resultado_detalles_p = mysqli_query($conex, $sql_detalles_p);
    while ($fila_detalles_p = mysqli_fetch_array($resultado_detalles_p)) {
        $sql_insertar = "INSERT INTO albaranes_det (id_albaran, id_articulo, descripcion, coste,
                           cantidad, precio_uni, dto, importe, iva) 
                         VALUES ('$id_albaran', '" . $fila_detalles_p['id_articulo'] . "',
                         '" . $fila_detalles_p['descripcion'] . "', '" . $fila_detalles_p['coste'] . "', '" . $fila_detalles_p['cantidad'] . "',
                         '" . $fila_detalles_p['precio_uni'] . "', '" . $fila_detalles_p['dto'] . "', '" . $fila_detalles_p['importe'] . "',
                         '" . $fila_detalles_p['iva'] . "')";
        $resultado_insertar = mysqli_query($conex, $sql_insertar);
    }

    echo json_encode(['success' => true, 'id_albaran' => $id_albaran]);
} else {
    echo json_encode(['success' => false, 'message' => $conex->error]);
}