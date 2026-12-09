<div class="container_contactos p-3">
    <div class="row">
        <div class="col-md-12 mb-3">
            <label for="select-articulo" class="form-label">Artículo</label>
            <label for="check_stock" class="form-check-label">(Con stock)</label>
            <input type="checkbox" id="check_stock" class="form-check-input" checked>
            <select class="form-select" id="select-articulo" onchange="completarDetalle(true, this.value)" data-placeholder="Elija un articulo">
            </select>
            <br>
            <hr>
        </div>
        <input type="hidden" id="id_articulo">
        <div class="col-md-4 mb-3">
            <label for="descripcion_articulo" class="form-label">Descripción</label>
            <input type="text" class="form-control" id="descripcion_articulo">
        </div>
        <div class="col-md-3 mb-3">
            <label for="unidad_venta" class="form-label">Unidad de venta:</label>
            <select class="form-select" id="unidad_venta" onchange="recalcularImporteDetalle(true)">
                <option value="vunidad">Unidad</option>
                <option value="caja" disabled>Caja</option>
            </select>
            <input type="hidden" id="unidades_caja" value="0">
            <input type="hidden" id="multiplicador" value="1">
        </div>
        <div class="col-md-3 mb-3">
            <label for="cantidad_articulo" class="form-label">Cantidad</label>
            <input type="text" class="form-control" id="cantidad_articulo" onkeyup="calcimp('cantidad_articulo','precio_articulo','dto_articulo','importe_articulo');">
        </div>
        <div class="col-md-2 mb-3">
            <label for="coste_articulo" class="form-label">Coste</label>
            <input type="text" class="form-control" id="coste_articulo" onchange="calcimp('cantidad_articulo','precio_articulo','dto_articulo','importe_articulo');">
        </div>
        <div class="col-md-3 mb-3">
            <label for="precio_articulo" class="form-label">Precio</label>
            <input type="text" class="form-control" id="precio_articulo">
        </div>
        <div class="col-md-3 mb-3">
            <label for="dto_articulo" class="form-label">Descuento:</label>
            <div class="input-group mb-3">
                <input type="text" class="form-control" id="dto_articulo" aria-describedby="basic-addon2" onChange="suma2(true);">
                <span class="input-group-text" id="basic-addon2"><i class="fa-solid fa-percent"></i></span>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <label for="importe_articulo" class="form-label">Importe</label>
            <input type="text" class="form-control" id="importe_articulo" onfocus="calcimp('cantidad_articulo','precio_articulo','dto_articulo','importe_articulo');" readonly>
        </div>
        <div class="col-md-1 mb-3" style="margin-top: 1.6rem !important;">
            <button class="btn btn-primary" onclick="addDetalle(event, true),calcularTotales(true), calcularTotalPagar(true)"><i class="fa fa-plus"></i>
            </button>
        </div>
        <div class="col-md-12 mb-5">
            <div>
                <table class="table">
                    <thead>
                    <tr>
                        <th scope="col">Desc.</th>
                        <th scope="col">U.venta</th>
                        <th scope="col">Cant.</th>
                        <th scope="col">Coste</th>
                        <th scope="col">Precio</th>
                        <th scope="col">% dto.</th>
                        <th scope="col">Importe</th>
                        <th scope="col">Acciones</th>
                    </tr>
                    </thead>
                    <tbody id="div_detalle"></tbody>
                </table>
                 <!--calculo automatico de total de costo , total del valor, total de beneficio y desglose iva -->
                 <div class="row">
                    <div class="col-md-3">
                        <label for="total_costo_e" class="form-label">Total Costo</label>
                        <input type="text" class="form-control" id="total_costo" readonly>
                    </div>
                    <div class="col-md-3">
                        <label for="total_valor_e" class="form-label">Total Valor</label>
                        <input type="text" class="form-control" id="total_valor" readonly>
                    </div>
                    <div class="col-md-3">
                        <label for="total_beneficio_e" class="form-label">Total Beneficio</label>
                        <input type="text" class="form-control" id="total_beneficio" readonly>
                    </div>
                    <div class="col-md-3">
                        <label for="total_iva_e" class="form-label">Total IVA</label>
                        <input type="text" class="form-control" id="total_iva" readonly>
                </div>
                </div>
            </div>
        </div>
    </div>
</div>
