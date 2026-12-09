<div class="p-3">
    <div class="row">
        <div class="col-md-12 mb-4">
            <div class="input-group mb-3">
                <select id="tipoDocumento" class="form-select">
                    <option value="">Seleccione tipo documento</option>
                    <option value="presupuesto">Presupuesto</option>
                    <option value="pedido_cliente">Pedido cliente</option>
                    <option value="albaran">Albarán</option>
                    <option value="nota">Nota</option>
                    <option value="factura_proforma">Factura proforma</option>
                    <option value="factura_simplificada">Factura simplificada</option>
                    <option value="factura_a">Factura A</option>
                    <option value="factura_b">Factura B</option>
                    <option value="factura_c">Factura C</option>
                    <option value="factura_s">Factura S</option>
                    <option value="factura_r">Factura rectificativa</option>
                </select>

                <button type="button" class="btn btn-primary" onclick="iniciarTablaArticulos(event, <?= $idCliente; ?>)">
                    Buscar
                </button>
            </div>

            <table class="table table-bordered" id="tablaDocumentos">
                <thead>
                <tr>
                    <th>Descripción</th>
                    <th>Nº Venta</th>
                    <th>Fecha</th>
                    <th>Cantidad</th>
                    <th>Precio</th>
                </tr>
                </thead>
                <tbody></tbody>
            </table>

        </div>
    </div>
</div>