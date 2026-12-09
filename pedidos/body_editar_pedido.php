<?php
require_once "../includes/conex.php";
//CONTROL DE ERRORES 
// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
// error_reporting(E_ALL);
if ($conex->connect_error) {
    die("Error de conexión: " . $conex->connect_error);
}
mysqli_set_charset($conex, "utf8");

$idPedido = $_REQUEST['id_pedido'];
$estado1 = "";
$estado2 = "";
$estado3 = "";

$sql = "SELECT * FROM pedidos WHERE id_pedido = '$idPedido'";
$result = $conex->query($sql);
$row = $result->fetch_array();

if ($row['mostrar_nota'] == "1") {
    $checked_notas = "checked";
}

$estado = $row['estado'];
$disabled = "";

switch ($estado) {
    case 'abierto':
        $estado1 = "selected";
        break;
    case 'enviado':
        $estado2 = "selected";
        break;
    case 'r':
        $estado3 = "selected";
        break;
}

$botonRecibirPedido = '';
$botonPedidoParcial = '';
$botonNuevoPedidoGenerado = '';
$botonGenerarNuevoPedido = '';

if ($estado != 'abierto') {
    $disabled = "disabled";

    $sql3 = "select sum(cantidad_recibido)as num from pedidos_det where id_pedido='" . $idPedido . "' and estado='r'";
    $res3 = mysqli_query($conex, $sql3);
    $fila3 = mysqli_fetch_array($res3);
    $total_recibido = $fila3['num'];

    $sql31 = "select sum(cantidad)as num from pedidos_det where id_pedido='" . $idPedido . "'";
    $res31 = mysqli_query($conex, $sql31);
    $fila31 = mysqli_fetch_array($res31);
    $total_pedido = $fila31['num'];

    $sql32 = "select count('id_pedido') as num, id_pedido, numero_pedido from pedidos where origen='p" . $idPedido . "'";
    $res32 = mysqli_query($conex, $sql32);
    $fila32 = mysqli_fetch_array($res32);

    if ($total_recibido < $total_pedido) {
        if ($fila32['num'] == 0) {
            $botonRecibirPedido = '<button class="btn btn-primary m-1" type="button" onclick="modalRecibirPedido(event, ' . $idPedido . ', ' . $row['codigo_proveedor'] . ')"><i class="fas fa-truck"></i>&nbsp;Recibir pedido</button>';
        }

        if ($total_recibido != 0) {
            $botonPedidoParcial = '<button class="btn btn-info m-1" type="button" onclick="modalPedidoParcial(event, ' . $idPedido . ')"><i class="fa-solid fa-eye"></i>&nbsp;Pedido recibido parcial</button>';
        }
    }
}

$botonFinal = $botonRecibirPedido . ' ' . $botonPedidoParcial . ' ' . $botonNuevoPedidoGenerado . ' ' . $botonGenerarNuevoPedido;
?>
<form enctype="multipart/form-data" id="form_editar_pedido">
    <input type="hidden" id="id_pedido" name="id_pedido" value="<?= $row['id_pedido'] ?>">
    <input type="hidden" id="codigo_proveedor" value="<?= $row['codigo_proveedor'] ?>">
    <input type="hidden" id="almacen_e" value="<?= $row['id_almacen'] ?>">
    <input type="hidden" id="id_sub_almacen_e" value="<?= $row['id_sub_almacen'] ?>">
    <input type="hidden" id="iva_e" value="<?= $row['iva'] ?>">
    <input type="hidden" id="tipo_documento" value="pedido">
    <input type="hidden" id="id_documento" value="<?= $row['id_pedido'] ?>">

    <label for="numero_pedido" class="form-label">Nº Pedido:</label>
    <input type="text" id="numero_pedido" name="numero_pedido" value="<?= $row['numero_pedido'] ?>" readonly>

    <ul class="nav nav-tabs" id="myTab" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link active" id="datos-generales-tab_e" data-bs-toggle="tab"
                    data-bs-target="#datos-generales_e" type="button" role="tab" aria-controls="datos-generales_e"
                    aria-selected="true">GENERAL
            </button>
        </li>
    </ul>
    <div class="tab-content" id="myTabContent">
        <div class="tab-pane fade show active p-3" id="datos-generales_e" role="tabpanel"
             aria-labelledby="datos-generales-tab_e">
            <?php include "tabs_editar/tab_general.php"; ?>
        </div>
    </div>
</form>
