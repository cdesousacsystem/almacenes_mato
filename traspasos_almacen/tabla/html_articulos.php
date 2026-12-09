<hr>
<div class="row">
    <div class="col-md-12 mb-3">
        <label for="id_articulo" class="form-label">Artículo</label>
        <label for="check_stock" class="form-check-label">(Con stock)</label>
        <input type="checkbox" id="check_stock" class="form-check-input" checked>
        <select class="form-select" id="id_articulo" name="id_articulo" onchange="completarDatosArticulo(true, this.value)"
                data-placeholder="Elija un articulo">
        </select>
    </div>
    <div class="col-md-4 mb-3">
        <label for="cod_barra" class="form-label">Codigo de Barras :</label>
        <input type="text" class="form-control" id="cod_barra" name="cod_barra"
               oninput="if(this.value != 0)sugerirArticuloPorCodigoB(true); if(this.value === '') sugerirArticuloPorCodigoB(true);">
    </div>
    <div id="suggestions" class="suggestions-box" style="display: none; max-height: 200px; overflow-y: auto;">
        <table class="table table-hover">
            <tbody id="suggestions-list" class="suggestions-list"></tbody>
        </table>
    </div>
    <div class="col-md-4 mb-3">
        <label for="descripcion1" class="form-label">Descripcion :</label>
        <input type="text" class="form-control" id="descripcion1" readonly>
    </div>
    <div class="col-md-4 mb-3">
        <label for="stock" class="form-label">Stock :</label>
        <input type="text" class="form-control" id="stock" readonly>
    </div>
    <div class="col-md-3 mb-3">
        <label for="cantidad" class="form-label">Cantidad :</label>
        <input type="text" class="form-control" id="cantidad">
    </div>
    <div class="col-md-2 mb-3" style="margin-top: 2.0rem !important;">
        <button class="btn btn-primary" onclick="addArticulo(event, true)"><i class="fa fa-plus"></i>
        </button>
    </div>
    <div class="col-md-12">
        <table class="table">
            <thead>
            <tr>
                <th>Codigo de Barras</th>
                <th>Descripción</th>
                <th>Stock</th>
                <th>Cantidad</th>
                <th>Acciones</th>
            </tr>
            </thead>
            <tbody id="div_articulos">
            </tbody>
        </table>
    </div>
</div>