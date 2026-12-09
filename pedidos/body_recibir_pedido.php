<?php
require_once "../includes/conex.php";

if ($conex->connect_error) {
    die("Error de conexión: " . $conex->connect_error);
}
mysqli_set_charset($conex, "utf8");

$idPedido = $_REQUEST['id_pedido'];
$idProveedor = $_REQUEST['id_proveedor'];

$sql_pedido = "SELECT numero_pedido, total, id_sub_almacen FROM pedidos WHERE id_pedido = '$idPedido'";
$result_pedido = $conex->query($sql_pedido);
$row_pedido = $result_pedido->fetch_array();
$numero_pedido = $row_pedido['numero_pedido'];
$total = $row_pedido['total'];
$id_sub_almacen = $row_pedido['id_sub_almacen'];

$sql = "SELECT * FROM pedidos_det WHERE id_pedido='$idPedido'";
$result = $conex->query($sql);
$cont = 0;
$num = 0;
?>
<form enctype="multipart/form-data" id="form_recibir_pedido">
    <input type="hidden" name="id" value="<?php echo $idPedido; ?>">
    <input type="hidden" name="id_prov" value="<?php echo $idProveedor; ?>">
    <div class="card p-3">
        <div class="row">
            <div class="col-md-3">
                <h6>Recibir artículos del pedido: <b><?php echo $numero_pedido; ?></b></h6>
            </div>
            <div class="col-md-2" style="display: flex; justify-content: center">
                <button type="button" class="btn btn-success" onclick="recibirPedido(event)">Recibir marcados</button>
            </div>
            <div class="col-md-3" style="align-self: center">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" value="s" id="apvp" name="apvp">
                    <label class="form-check-label" for="apvp">
                        Cambiar coste
                    </label>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-2" style="margin-top: 1.6rem !important;">
                <div class="form-check" style="font-size: 1.2em;">
                    <input class="form-check-input" type="checkbox" value="s" id="add_albaran" name="add_albaran" checked>
                    <label class="form-check-label" for="add_albaran">
                        Añadir albarán
                    </label>
                </div>
            </div>
            <div class="col-md-4">
                <label for="numero_albaran_p" class="form-label">Número albarán:</label>
                <input type="text" class="form-control" id="numero_albaran_p" name="numero_albaran_p">
            </div>
            <div class="col-md-4">
                <label for="fecha_albaran_p" class="form-label">Fecha albarán:</label>
                <input type="date" class="form-control" id="fecha_albaran_p" name="fecha_albaran_p">
            </div>
            <div class="col-md-2">
                <label for="total_p" class="form-label">Total base imponible:</label>
                <input type="number" class="form-control" id="total_p" name="total_p" value="<?php echo round($total, 2); ?>" readonly>
            </div>
            <div class="col-md-12 mt-3">
                <table class="table table-bordered">
                    <thead>
                    <tr>
                        <th scope="col">Artículo</th>
                        <th scope="col">Descuento</th>
                        <th scope="col">Costes</th>
                        <th scope="col">Pedidos</th>
                        <th scope="col">Recibidos</th>
                        <th scope="col">Recibir</th>
                        <th scope="col">#</th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php
                    while ($row = $result->fetch_array()) {
                        $sql13 = "select * from articulos where id_articulo = '" . $row['id_articulo'] . "'";
                        $result13 = mysqli_query($conex, $sql13);
                        $filasd = mysqli_fetch_array($result13);
                        $descripcion = $filasd['descripcion1'];
                        $precio2 = ($row['importe'] / $row['cantidad']);
                        $precio = $row['importe'] / $row['cantidad'];
                        $precioorig = $filasd['precio_compra'];

                        if ($cont == 0) {
                            $color = "#cecece";
                            $cont = 1;
                        } else {
                            $color = "#bcbcbc";
                            $cont = 0;
                        }

                        echo "
                        <tr bgcolor='$color' class='fila-recibir-pedido'>
                            <td align='left'>
                                $descripcion
                            </td>
                            <td align='center'>
                                <input type='number' class='form-control' readonly name='dto_" . $num . "' size='5' value='" . $row['dto'] . "'>
                            </td>
                            <td align='left'>
                                <font color='blue'>Actual: " . number_format($precioorig, 2, ',', '.') . "</font><br>Nuevo:<br><input type='number' class='form-control' name='precio_" . $num . "' size='5' value='" . $precio . "'>
                            </td>
                            <td align='center'>
                            " . $row['cantidad'] . "
                            </td>
                            <td align='center'>
                            " . $row['cantidad_recibido'] . "
                            </td>
                            <td align='center'>";

                        if ($row['fecha_recepcion'] == "0000-00-00" || $row['cantidad'] > $row['cantidad_recibido']) {
                            $cantidad_restante = $row['cantidad'] - $row['cantidad_recibido'];
                            echo "<input type='number' class='form-control cantidad-recibir-pedido' name='cantidad_" . $num . "' size='5' value='" . $cantidad_restante . "' min='0' max='" . $cantidad_restante . "' step='1' data-precio-unitario='" . $precio . "'>";
                        } else {
                            echo "<br>" . $row['cantidad_recibido'];
                        }

                        echo "
                        </td>
                        <td align='center'>
                            <input type='hidden' name='idd_$num' value='" . $row['id_pedido_det'] . "'>
                            <input type='hidden' name='mat_$num' value='" . $filasd['id_articulo'] . "'>";

                        if ($row['fecha_recepcion'] == "0000-00-00" || $row['cantidad'] > $row['cantidad_recibido'])
                            echo "<input type='checkbox' class='item-recibir-pedido' name='item_" . $num . "' value='si' checked><br>&nbsp;&nbsp;&nbsp; ";
                        else
                            echo "Rec.</td></tr>";

                        echo "<input type='hidden' name='num' value='" . $num . "'>";
                        $num++;
                    }
                    ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</form>
<script>
    function normalizarNumeroRecibirPedido(valor) {
        return parseFloat(String(valor || '0').replace(',', '.')) || 0;
    }

    function recalcularTotalRecibirPedido() {
        let total = 0;

        $('#form_recibir_pedido .fila-recibir-pedido').each(function () {
            const fila = $(this);
            const item = fila.find('.item-recibir-pedido');
            const cantidadInput = fila.find('.cantidad-recibir-pedido');

            if (!item.length || !cantidadInput.length || !item.is(':checked')) {
                return;
            }

            const cantidad = normalizarNumeroRecibirPedido(cantidadInput.val());
            const precioUnitario = normalizarNumeroRecibirPedido(cantidadInput.data('precio-unitario'));
            total += cantidad * precioUnitario;
        });

        $('#total_p').val(total.toFixed(2));
    }

    $(document)
        .off('change.recibirPedidoTotal input.recibirPedidoTotal', '#form_recibir_pedido .cantidad-recibir-pedido, #form_recibir_pedido .item-recibir-pedido')
        .on('change.recibirPedidoTotal input.recibirPedidoTotal', '#form_recibir_pedido .cantidad-recibir-pedido, #form_recibir_pedido .item-recibir-pedido', recalcularTotalRecibirPedido);

    recalcularTotalRecibirPedido();
</script>
