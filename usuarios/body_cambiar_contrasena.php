<?php
$idUsuario = $_REQUEST['id_usuario'];
$clave = $_REQUEST['clave'];
?>

<form enctype="multipart/form-data" id="form_cambiar_contrasena">
    <input type="hidden" name="usuario" id="usuario" value="<?php echo $idUsuario; ?>">
    <input type="hidden" name="clave" id="clave" value="<?php echo $clave; ?>">
    <div class="row">
        <div class="col-md-12 mb-3">
            <label for="clave_nueva" class="form-label">Nueva contraseña:</label>
            <input type="password" class="form-control" id="clave_nueva" name="clave_nueva">
        </div>
        <div class="col-md-12 mb-3">
            <label for="repetir_clave_nueva" class="form-label">Repetir nueva contraseña:</label>
            <input type="password" class="form-control" id="repetir_clave_nueva" name="repetir_clave_nueva">
        </div>
    </div>
</form>