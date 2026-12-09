<?php
require_once "../includes/conex.php";

$idPresupuesto = $_REQUEST['id_presupuesto'];
$tipo = $_REQUEST['tipo'];
$sql = "SELECT * FROM presupuestos WHERE id_presupuesto = '$idPresupuesto'";
$result = $conex->query($sql);
$row = $result->fetch_array();
//obtenemos el codigo cliente
$sqlCliente = "SELECT * FROM clientes WHERE codigo_cliente = '" . $row['codigo_cliente'] . "'";
$resultCliente = $conex->query($sqlCliente);
$rowCliente = $resultCliente->fetch_array();
$emailCliente = $rowCliente['email'];


?>
<form enctype="multipart/form-data" id="form_envio_correo">
    <input type="hidden" name="id_presupuesto" value="<?php echo $idPresupuesto; ?>">
    <input type="hidden" name="numero_presupuesto" value="<?php echo $row['numero_presupuesto']; ?>">
    <input type="hidden" name="tipo" value="<?php echo $tipo; ?>">
    <div class="card p-3">
        <div class="row">
            <div class="col-md-6 offset-3">
                <h5 class="text-center">Envío de <?php echo $tipo; ?> número <?php echo $row['numero_presupuesto']; ?>.</h5>
                <h5 class="text-center">Confirmar/modificar correo de destinatario.</h5>
                <br>
                <input type="email" id="email" name="email" class="form-control" value="<?php echo $emailCliente; ?>">
            </div>
        </div>
    </div>
</form>