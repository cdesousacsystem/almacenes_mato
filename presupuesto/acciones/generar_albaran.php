<?php
session_start();
require_once "../../includes/conex.php";
require_once "../../includes/funciones.php";

if ($conex->connect_error) {
    die("Error de conexión: " . $conex->connect_error);
}
mysqli_set_charset($conex, "utf8");

$id_presupuesto = (int)($_POST['id_presupuesto'] ?? 0);
date_default_timezone_set('Europe/Madrid');
$fecha = date('Y-m-d');
$hora = date('H:i:s');

// Escapa un valor para meterlo entre comillas en el SQL (descripciones con apóstrofos, etc.)
function valorSql($conex, $valor)
{
    return mysqli_real_escape_string($conex, (string)($valor ?? ''));
}

$sql = "SELECT * FROM presupuestos WHERE id_presupuesto = '$id_presupuesto'";
$resultado = mysqli_query($conex, $sql);
$fila = $resultado ? mysqli_fetch_array($resultado) : null;
if (!$fila) {
    echo json_encode(['success' => false, 'message' => 'No se encuentra el presupuesto']);
    exit;
}

// Evitamos generar dos albaranes del mismo presupuesto (doble clic, dos ventanas abiertas...)
$sqlYaConvertido = "SELECT id_albaran FROM convertidos WHERE id_presupuesto = '$id_presupuesto' AND id_albaran IS NOT NULL LIMIT 1";
$resultadoYaConvertido = mysqli_query($conex, $sqlYaConvertido);
if ($resultadoYaConvertido && mysqli_num_rows($resultadoYaConvertido) > 0) {
    echo json_encode(['success' => false, 'message' => 'Este presupuesto ya tiene un albarán generado']);
    exit;
}

$codigo_cliente = valorSql($conex, $fila['codigo_cliente']);
$id_almacen = valorSql($conex, $fila['id_almacen']);
$id_sub_almacen = valorSql($conex, $fila['id_sub_almacen']);
$tarifa = valorSql($conex, $fila['tarifa_activa']);
$forma_pago = valorSql($conex, $fila['forma_pago']);
$id_vendedor = valorSql($conex, $fila['id_vendedor']);
$iva = valorSql($conex, $fila['iva']);
$total = valorSql($conex, $fila['total']);
$vmat = valorSql($conex, $fila['vmat']);
$vmano = valorSql($conex, $fila['vmano']);
$vdto = valorSql($conex, $fila['vdto']);
$viva = valorSql($conex, $fila['viva']);
$vrecargos = valorSql($conex, $fila['vrecargos']);
$vbase = valorSql($conex, $fila['vbase']);
// El albarán se crea hoy, así que va al ejercicio actual (igual que el alta normal de albaranes)
$ejercicio = date('Y');

//COMPROBAMOS EL ULTIMO NUMERO ANTES DE INSERTAR (misma numeración que gestion_albaranes/acciones/crear_albaran.php)
$sqlUltimoNumero = "SELECT numero_albaran FROM albaranes ORDER BY numero_albaran DESC LIMIT 1";
$resultadoUltimoNumero = $conex->query($sqlUltimoNumero);
if ($resultadoUltimoNumero && $resultadoUltimoNumero->num_rows > 0) {
    $filaUltimoNumero = $resultadoUltimoNumero->fetch_assoc();
    $ultimoNumero = $filaUltimoNumero['numero_albaran'] + 1;
} else {
    $ultimoNumero = 1;
}

$sql_albaran = "INSERT INTO albaranes (
                       numero_albaran, fecha, hora, codigo_cliente, id_almacen, id_sub_almacen, tarifa_activa,
                       forma_pago, id_vendedor, iva, ejercicio_contable, estado, notas, total,
                       contado, vmat, vmano, vdto, viva, vrecargos, vbase
                ) VALUES (
                       '$ultimoNumero', '$fecha', '$hora', '$codigo_cliente', '$id_almacen', '$id_sub_almacen', '$tarifa',
                       '$forma_pago', '$id_vendedor', '$iva', '$ejercicio', 'abierto', '', '$total',
                       0, '$vmat', '$vmano', '$vdto', '$viva', '$vrecargos', '$vbase'
                )";

if (mysqli_query($conex, $sql_albaran)) {
    $id_albaran = mysqli_insert_id($conex);

    $sql_convertidos = "INSERT INTO convertidos (id_presupuesto, id_albaran) VALUES ('$id_presupuesto', '$id_albaran')";
    $resultado_convertidos = mysqli_query($conex, $sql_convertidos);

    $sql_update_p = "UPDATE presupuestos SET estado = 'cerrado' WHERE id_presupuesto = '$id_presupuesto'";
    $resultado_update_p = mysqli_query($conex, $sql_update_p);

    $sql_detalles_p = "SELECT * FROM presupuestos_det WHERE id_presupuesto = '$id_presupuesto' ORDER BY id_presupuesto_det";
    $resultado_detalles_p = mysqli_query($conex, $sql_detalles_p);
    $lineasConError = 0;
    while ($fila_detalles_p = mysqli_fetch_array($resultado_detalles_p)) {
        $sql_insertar = "INSERT INTO albaranes_det (id_albaran, id_articulo, codigo_articulo, descripcion, coste,
                           cantidad, precio_uni, dto, importe, iva)
                         VALUES ('$id_albaran',
                         '" . valorSql($conex, $fila_detalles_p['id_articulo']) . "',
                         '" . valorSql($conex, $fila_detalles_p['codigo_articulo']) . "',
                         '" . valorSql($conex, $fila_detalles_p['descripcion']) . "',
                         '" . valorSql($conex, $fila_detalles_p['coste']) . "',
                         '" . valorSql($conex, $fila_detalles_p['cantidad']) . "',
                         '" . valorSql($conex, $fila_detalles_p['precio_uni']) . "',
                         '" . valorSql($conex, $fila_detalles_p['dto']) . "',
                         '" . valorSql($conex, $fila_detalles_p['importe']) . "',
                         '" . valorSql($conex, $fila_detalles_p['iva']) . "')";
        if (!mysqli_query($conex, $sql_insertar)) {
            $lineasConError++;
        }
    }

    if ($lineasConError > 0) {
        echo json_encode(['success' => false, 'id_albaran' => $id_albaran,
            'message' => "Se ha generado el albarán, pero no se han podido copiar $lineasConError línea(s). Revíselo."]);
    } else {
        echo json_encode(['success' => true, 'id_albaran' => $id_albaran]);
    }
} else {
    echo json_encode(['success' => false, 'message' => $conex->error]);
}
