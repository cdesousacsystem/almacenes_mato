<?php
$codigo_barras = $_REQUEST['codigo_barras'];
?>
<form enctype="multipart/form-data" id="form_crear_articulo">
    <div class="card p-3">
        <div class="row">
            <div class="col-md-6 mb-3">
                <label for="codigo_barra" class="form-label">Código de barras:</label>
                <input type="text" class="form-control" id="codigo_barra" name="codigo_barra"
                       value="<?= $codigo_barras; ?>" readonly>
            </div>
            <div class="col-md-12">
                <label for="descripcion" class="form-label">Descripción <span class="required">* </span>:</label>
                <input type="text" class="form-control" id="descripcion" name="descripcion">
            </div>
            <hr class="mt-3 mb-3">
            <div class="col-md-12">
                <label for="select-articulo" class="form-label">Buscar artículo:</label>
                <select class="form-select" id="select-articulo" data-placeholder="Elija un articulo"
                        onchange="asignarCodigo(this.value)">
                </select>
            </div>
        </div>
    </div>
</form>