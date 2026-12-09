<hr>
<div class="row">
    <div class="col-md-12 mb-3">
        <label for="id_articulo_e" class="form-label">Artículo</label>
        <label for="check_stock_e" class="form-check-label">(Con stock)</label>
        <input type="checkbox" id="check_stock_e" class="form-check-input" checked>
        <select class="form-select" id="id_articulo_e" name="id_articulo" onchange="completarDatosArticulo(false, this.value)"
                data-placeholder="Elija un articulo">
        </select>
    </div>
    <div class="col-md-4 mb-3">
        <label for="cod_barra_e" class="form-label">Codigo de Barras :</label>
        <input type="text" class="form-control" id="cod_barra_e" name="cod_barra"
               oninput="if(this.value != 0)sugerirArticuloPorCodigoB(false); if(this.value === '') sugerirArticuloPorCodigoB(false);">
    </div>
    <div id="suggestions_e" class="suggestions-box" style="display: none; max-height: 200px; overflow-y: auto;">
        <table class="table table-hover">
            <tbody id="suggestions-list_e" class="suggestions-list"></tbody>
        </table>
    </div>
    <div class="col-md-5 mb-3">
        <label for="descripcion1_e" class="form-label">Descripcion :</label>
        <input type="text" class="form-control" id="descripcion1_e" name="descripcion1" readonly>
    </div>
    <div class="col-md-3 mb-3">
        <label for="stock_e" class="form-label">Stock :</label>
        <input type="text" class="form-control" id="stock_e" name="stock" readonly>
    </div>
    <div class="col-md-3 mb-3">
        <label for="coste_e" class="form-label">Coste :</label>
        <input type="text" class="form-control" id="coste_e" name="coste">
    </div>
    <div class="col-md-3 mb-3">
        <label for="pvp_e" class="form-label">PVP :</label>
        <input type="text" class="form-control" id="pvp_e" name="pvp">
    </div>
    <div class="col-md-3 mb-3">
        <label for="cantidad_e" class="form-label">Cantidad :</label>
        <input type="text" class="form-control" id="cantidad_e" name="cantidad">
    </div>
    <div class="col-md-2 mb-3" style="margin-top: 2.0rem !important;">
        <button class="btn btn-primary" onclick="addArticulo(event, false)"><i class="fa fa-plus"></i>
        </button>
    </div>
    <table class="table">
        <thead>
        <tr>
            <th>Codigo de Barras</th>
            <th>Descripción</th>
            <th>Stock</th>
            <th>Coste</th>
            <th>PVP</th>
            <th>Cantidad</th>
            <th>Acciones</th>
        </tr>
        </thead>
        <tbody id="div_articulos_e">
        </tbody>
    </table>
</div>