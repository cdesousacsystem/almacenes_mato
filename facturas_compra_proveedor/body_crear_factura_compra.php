<form enctype="multipart/form-data" id="form_insertar_pagos">
    <input type="hidden" name="registros_albaranes" id="registros_albaranes">
    <div class="row">
        <div class="col-md-12">
            <div class="card p-3">
                <h5 class="card-title">Previsiones de pago para la factura de proveedor</h5>
                <div class="row">
                    <div class="col-md-2 mb-3">
                        <label class="form-label" for="num_factura">Nº Factura <span class="required">* </span>:</label>
                        <input type="text" class="form-control" name="num_factura" id="num_factura">
                    </div>
                    <div class="col-md-3 mb-2">
                        <label for="serie" class="form-label">Serie:</label>
                        <select class="form-select" id="serie" name="serie">
                            <option value="1">General</option>
                            <option value="2">Abono</option>
                            <option value="3">Interno</option>
                            <option value="4">Envío tiendas</option>
                        </select>
                    </div>
                    <div class="col-md-3 mb-3">
                        <label class="form-label" for="fecha_factura">Fecha Factura <span
                                    class="required">* </span>:</label>
                        <input type="date" class="form-control" name="fecha_factura" id="fecha_factura">
                    </div>
                    <div class="col-md-4 mb-3">
                        <label for="select-proveedor" class="form-label">Proveedor <span
                                    class="required">* </span>:</label>
                        <select class="form-select" name="proveedor" id="select-proveedor"
                                data-placeholder="Elija un proveedor">
                        </select>
                    </div>
                    <div class="col-md-3 mb-3">
                        <label class="form-label" for="concepto">Concepto:</label>
                        <input type="text" class="form-control" name="concepto" id="concepto">
                    </div>
                    <div class="col-md-3 mb-3">
                        <label class="form-label" for="num_vencimientos">Nº Vencimientos:</label>
                        <input type="number" class="form-control" id="num_vencimientos"
                               onchange="mostrarVencimientos(true)">
                    </div>
                    <div class="col-md-3 mb-3">
                        <label class="form-label" for="total">TOTAL:</label>
                        <input type="number" class="form-control" name="total" id="total"
                               onchange="rellenarVencimientos(true)">
                    </div>
                    <div class="col-md-3 mb-3 d-flex align-items-end">
                        <button type="button" class="btn btn-primary" onclick="modalAlbaranesProveedor(true)">
                            <i class="fa-solid fa-file-invoice"></i>&nbsp;Añadir albaranes
                        </button>
                    </div>
                </div>
                <div class="row">
                    <?php for ($i = 1; $i <= 6; $i++) { ?>
                        <div class="row vencimiento" id="vencimiento_<?php echo $i; ?>" style="display:none;">
                            <div class="col-md-4 mb-3">
                                <label class="form-label" for="fecha_vencimiento_<?php echo $i; ?>">
                                    Fecha vencimiento <?php echo $i; ?>:
                                </label>
                                <input type="date" class="form-control" name="fecha_vencimiento_<?php echo $i; ?>"
                                       id="fecha_vencimiento_<?php echo $i; ?>">
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label" for="valor_<?php echo $i; ?>">Valor:</label>
                                <input type="number" class="form-control" name="valor_<?php echo $i; ?>"
                                       id="valor_<?php echo $i; ?>">
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label" for="fecha_pago_<?php echo $i; ?>">
                                    Pago efectuado en:
                                </label>
                                <input type="date" class="form-control" name="fecha_pago_<?php echo $i; ?>"
                                       id="fecha_pago_<?php echo $i; ?>">
                            </div>
                        </div>
                    <?php } ?>
                </div>
            </div>
        </div>
    </div>
</form>
