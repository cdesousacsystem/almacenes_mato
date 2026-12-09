<form enctype="multipart/form-data" id="form_crear_sub_tipo">
    <div class="card p-3">
        <div class="row">
            <div class="col-md-12 mb-3">
                <label for="nombre" class="form-label">Nombre <span class="required">* </span>:</label>
                <input type="text" class="form-control" id="nombre" name="nombre">
            </div>
            <div class="col-md-12 mb-3">
                <label for="select-tipo" class="form-label">Tipo <span class="required">* </span>:</label>
                <select class="form-select" id="select-tipo" name="tipo" data-placeholder="Elija un tipo">
                </select>
            </div>
            <div class="col-md-12">
                <label for="descripcion" class="form-label">Descripción:</label>
                <textarea class="form-control" id="descripcion" name="descripcion" rows="3"></textarea>
            </div>
        </div>
    </div>
</form>