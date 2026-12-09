<?php
require_once "../includes/conex.php";

$idFactura = $_REQUEST['id_factura'];
$sql = "SELECT * FROM facturas WHERE id_factura = '$idFactura'";
$result = $conex->query($sql);
$row = $result->fetch_array();
$estadoFactura = $row['estado'];
if ($estadoFactura == 'abierto'){
    $numeroFactura = $row['numero_borrador'];
    $textoEstado = " (Borrador) ";
    $tipo = "factura_borrador";
}else{
    $numeroFactura = $row['numero_factura'];
    $textoEstado = " ";
    $tipo = "factura";
}

$sqlCorreo = "SELECT email FROM clientes WHERE codigo_cliente = '" . $row['codigo_cliente'] . "'";
$resultCorreo = $conex->query($sqlCorreo);
$rowCorreo = $resultCorreo->fetch_array();
$email = $rowCorreo['email'];

?>
<form enctype="multipart/form-data" id="form_envio_correo">
    <input type="hidden" name="id_factura" value="<?php echo $idFactura; ?>">
    <input type="hidden" name="numero_factura" value="<?php echo $numeroFactura; ?>">
    <input type="hidden" name="tipo" value="<?php echo $tipo; ?>">
    <div class="card p-3">
        <div class="row">
            <div class="col-md-6 offset-3">
                <h5 class="text-center">Envío de factura <?php echo $textoEstado?> número <?php echo $numeroFactura; ?>.</h5>
                <h5 class="text-center">Confirmar/modificar correo de destinatario.</h5>
                <br>
                <input type="email" id="email" name="email" class="form-control" value="<?php echo $email ?>">
            </div>
        </div>
    </div>
</form>