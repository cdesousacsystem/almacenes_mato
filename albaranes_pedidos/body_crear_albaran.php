<form enctype="multipart/form-data" id="form_crear_albaran_pedido">
    <div class="card p-3">
        <div class="row">
            <div class="col-md-4">
                <label for="select-proveedor-2" class="form-label">Proveedor <span class="required">*</span>:</label>
                <select class="form-select" id="select-proveedor-2" name="proveedor"
                        data-placeholder="Busque un proveedor"></select>
            </div>
            <div class="col-md-4">
                <label for="numero_albaran" class="form-label">Numero <span class="required">* </span>:</label>
                <input type="text" class="form-control" id="numero_albaran" name="numero_albaran">
            </div>
            <div class="col-md-4">
                <label for="fecha" class="form-label">Fecha <span class="required">* </span>:</label>
                <input type="date" class="form-control" id="fecha" name="fecha">
            </div>
            <div class="col-md-12 mt-2">
                <div class="alert alert-info" role="alert" style="font-size: 1.5em">
                    <i class="fa-solid fa-circle-info"></i>&nbsp;&nbsp;Rellene los campos obligatorios y clique en
                    'Guardar' para poder insertar lineas
                </div>
            </div>
        </div>
    </div>
</form>
