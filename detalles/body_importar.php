<?php
$tipo = $_REQUEST['tipo'];
$id_documento = isset($_REQUEST['id_documento']) ? $_REQUEST['id_documento'] : 0;
?>
<form enctype="multipart/form-data" id="form_importar_datos">
    <input type="hidden" name="tipo" value="<?php echo $tipo; ?>">
    <input type="hidden" name="id_documento" value="<?php echo $id_documento; ?>">
    <div class="card p-3">
        <div class="row">
            <div class="col-md-6">
                <label for="documento_importar" class="form-label">Documento a importar:</label>
                <select name="documento_importar" id="documento_importar" class="form-select">
                    <option value="presupuesto" selected>Presupuesto</option>
                    <option value="albaran">Albarán</option>
                    <option value="factura_simplificada">Factura Simplificada</option>
                    <option value="factura">Factura</option>
                    <option value="factura_r">Factura Rectificativa</option>
                </select>
            </div>
            <div class="col-md-6">
                <label for="numero_importar" class="form-label">Nº documento:</label>
                <input type="text" class="form-control" id="numero_importar" name="numero_importar">
            </div>
        </div>
    </div>
</form>
