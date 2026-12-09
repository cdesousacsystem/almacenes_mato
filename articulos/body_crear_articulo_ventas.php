<form enctype="multipart/form-data" id="form_crear_articulo_rapido">
    <div class="card p-3">
        <div class="row">
            <div class="col-md-8 mb-3">
                <label for="descripcion" class="form-label">Descripcion <span
                        class="required">* </span>:</label>
                <input type="text" class="form-control" id="descripcion" name="descripcion">
            </div>
            <div class="col-md-6">
                <label for="select-proveedor" class="form-label">Proveedor:</label>
                <select class="form-select" id="select-proveedor" name="proveedor" data-placeholder="Busque un proveedor">
                </select>
            </div>
            <div class="col-md-3">
                <label for="coste" class="form-label">Coste:</label>
                <input type="text" class="form-control" id="coste" name="coste">
            </div>
            <div class="col-md-3">
                <label for="pvp1" class="form-label">Pvp:</label>
                <input type="text" class="form-control" id="pvp1" name="pvp1">
            </div>
        </div>
    </div>
</form>