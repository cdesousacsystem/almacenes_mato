<input type="hidden" name="proveedores">
<div class="row">
    <div class="col-md-4 mb-3">
        <label for="select-proveedor" class="form-label">Proveedor:</label>
        <select class="form-select" id="select-proveedor" data-placeholder="Busque un proveedor">
        </select>
    </div>
    <div class="col-md-4 mb-3">
        <label for="coste_prov" class="form-label">Coste:</label>
        <input type="text" class="form-control" id="coste_prov">
    </div>
    <div class="col-md-2 mb-3" style="margin-top: 2.0rem !important;">
        <div class="form-check">
            <input class="form-check-input" type="checkbox" value="s" id="defecto">
            <label class="form-check-label" for="defecto">
                Por defecto
            </label>
        </div>
    </div>
    <div class="col-md-2 mb-3" style="margin-top: 2.0rem !important;">
        <button class="btn btn-primary" onclick="addProveedor(event, true)"><i class="fa fa-plus"></i></button>
    </div>
    <div class="col-md-12">
        <div>
            <table class="table">
                <thead>
                <tr>
                    <th scope="col">Proveedor</th>
                    <th scope="col">Coste</th>
                    <th scope="col">Acciones</th>
                </tr>
                </thead>
                <tbody id="div_proveedores"></tbody>
            </table>
        </div>
    </div>
</div>