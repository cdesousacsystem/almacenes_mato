<?php
require_once "../includes/conex.php";

$idAlbaran = $_REQUEST['id_albaran'];
$sql = "SELECT * FROM albaranes WHERE id_albaran = '$idAlbaran'";
$result = $conex->query($sql);
$row = $result->fetch_array();
//obtenemos el codigo cliente
$sqlCliente = "SELECT * FROM clientes WHERE codigo_cliente = '" . $row['codigo_cliente'] . "'";
$resultCliente = $conex->query($sqlCliente);
$rowCliente = $resultCliente->fetch_array();
$emailCliente = $rowCliente['email'];
?>
<form enctype="multipart/form-data" id="form_envio_correo">
    <input type="hidden" name="id_albaran" value="<?php echo $idAlbaran; ?>">
    <input type="hidden" name="numero_albaran" value="<?php echo $row['numero_albaran']; ?>">
    <input type="hidden" name="tipo" value="albaran">
    <div class="card p-3">
        <div class="row">
            <div class="col-md-6 offset-3">
                <h5 class="text-center">Envío de albarán número <?php echo $row['numero_albaran']; ?>.</h5>
                <h5 class="text-center">Confirmar/modificar correo de destinatario.</h5>
                <h6 class="text-center"><input class="form-check-input" type="checkbox" value="1" name="ficha_tecnica"
                                               checked>&nbsp;Añadir ficha técnica de artículos</h6>
                <br>
                <input type="email" id="email" name="email" class="form-control" value="<?php echo $emailCliente; ?>">
            </div>
        </div>
    </div>
</form>