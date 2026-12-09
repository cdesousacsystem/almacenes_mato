<?php
require_once "../includes/conex.php";

$idPedido = $_REQUEST['id_pedido'];

$sql = "SELECT codigo_proveedor FROM pedidos WHERE id_pedido = '$idPedido'";
$resultado = mysqli_query($conex, $sql);
$row = mysqli_fetch_array($resultado);
$codigo_proveedor = $row['codigo_proveedor'];

$sql_proveedor = "SELECT email FROM proveedores WHERE id = '$codigo_proveedor'";
$resultado_proveedor = mysqli_query($conex, $sql_proveedor);
$row_proveedor = mysqli_fetch_array($resultado_proveedor);
$email_proveedor = $row_proveedor['email'];
?>
<form enctype="multipart/form-data" id="form_envio_correo">
    <input type="hidden" name="id_pedido" value="<?php echo $idPedido; ?>">
    <input type="hidden" name="numero_pedido" value="<?php echo $idPedido; ?>">
    <input type="hidden" name="tipo" value="pedido">
    <div class="card p-3">
        <div class="row">
            <div class="col-md-6 offset-3">
                <h5 class="text-center">Envío de pedido número <?php echo $idPedido; ?>.</h5>
                <h5 class="text-center">Confirmar/modificar correo de destinatario.</h5>
                <br>
                <input type="email" id="email" name="email" class="form-control" value="<?php echo $email_proveedor; ?>">
            </div>
        </div>
    </div>
</form>