<form enctype="multipart/form-data" id="form_crear_tipo_iva">
    <div class="card p-3">
        <div class="row">
            <div class="col-md-12">
                <label for="descripcion" class="form-label">Descripción:</label>
                <textarea class="form-control" id="descripcion" name="descripcion" rows="3"></textarea>
            </div>
            <div class="col-md-12 mb-3">
                <label for="valor" class="form-label">Valor <span class="required">* </span>:</label>
                <input type="number" class="form-control" id="valor" name="valor" step=0.01 min="0">
            </div>
            <div class="col-md-12 mb-3">
                <label for="recargo" class="form-label">Recargo <span class="required">* </span>:</label>
                <input type="number" class="form-control" id="recargo" name="recargo" step=0.01 min="0">
            </div>
        </div>
    </div>
</form>