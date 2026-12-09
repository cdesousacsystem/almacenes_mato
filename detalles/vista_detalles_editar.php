<div class="container_contactos p-3">
    <?php if ($cerrado == 'si' || (isset($estado) && $estado != 'abierto')) {
        $bloqueado = 'disabled';
        $invisible = 'style="display:none;"';
        $display = 'display:none';
        $estado2 = 'cerrado';
        ?>
        <!-- EJECUTAMOS UN SCRIPT PARA ELIMINAR LOS BOTONES QUE SE GENERAN -->

        <?php
    } else {
        $bloqueado = '';
        $invisible = '';
        $display = '';
        $estado2 = 'abierto';
    } ?>

    <div class="row">
        <div class="col-md-12" <?php echo $invisible; ?>>
            <input type="hidden" id="estado_para_detalles_e" value="<?php echo $estado2; ?>">
            <label for="select-articulo_e" class="form-label">Artículo</label>
            <label for="check_stock_e" class="form-check-label">(Con stock)</label>
            <input type="checkbox" id="check_stock_e" class="form-check-input">
            <div class="row align-items-end mb-2">
                <div class="col-md-9 mb-2">
                    <select class="form-select" id="select-articulo_e" onchange="completarDetalle(false, this.value)"
                            data-placeholder="Elija un articulo"></select>
                </div>
                <div class="col-md-1 mb-2">
                    <button type="button" class="btn btn-info w-100" id="btn-ver-articulo-e" title="Ver articulo"
                            onclick="verArticulo(event, null)"><i class="fa-solid fa-eye"></i></button>
                </div>
                <div class="col-md-1 mb-2">
                    <button type="button" class="btn btn-dark w-100" title="Código barras"
                            onclick="mostrarInputCodBarra(event)"><i class="fa-solid fa-barcode"></i>
                    </button>
                </div>
                <div class="col-md-6" id="div_cod_barras" style="display: none;">
                    <input type="text" class="form-control" id="cod_barra_e"
                           placeholder="Introduzca el código de barras"
                           onchange="buscarDetallePorCodigoBarras(false);">
                </div>
            </div>
        </div>
        <div class="row g-3 align-items-end" id="fila_nuevo_detalle_e"
             onkeydown="manejarTeclaDetalle(event, false)"
             style="padding: 0 !important;margin: 0 !important;<?php echo $display; ?>">
            <input type="hidden" id="id_articulo_e">
            <input type="hidden" id="tipo_articulo_e">
            <div class="col-md-3 mb-3">
                <label for="descripcion_articulo_e" class="form-label">Descripción</label>
                <input type="text" class="form-control" id="descripcion_articulo_e" maxlength="255">
            </div>
            <div class="col-md-2 mb-3" style="display: none;">
                <label for="unidad_venta_e" class="form-label">Unidad de venta:</label>
                <select class="form-select" id="unidad_venta_e" onchange="recalcularImporteDetalle(false)">
                    <option value="unidad">Unidad</option>
                    <option value="caja" disabled>Caja</option>
                </select>
                <input type="hidden" id="unidades_caja_e" value="0">
                <input type="hidden" id="multiplicador_e" value="1">
            </div>
            <div class="col-md-1 mb-3">
                <label for="cantidad_articulo_e" class="form-label">Cantidad</label>
                <input type="number" class="form-control" id="cantidad_articulo_e"
                       onkeyup="calcimp('cantidad_articulo_e','precio_articulo_e','dto_articulo_e','importe_articulo_e');">
                <input type="hidden" id="kilos_unidad">
            </div>
            <div class="col-md-1 mb-3">
                <label for="coste_articulo_e" class="form-label">Coste</label>
                <input type="number" class="form-control" id="coste_articulo_e" value="0"
                       onchange="calcimp('cantidad_articulo_e','precio_articulo_e','dto_articulo_e','importe_articulo_e');">
            </div>
            <div class="col-md-1 mb-3">
                <label for="precio_articulo_e" class="form-label">Precio</label>
                <input type="number" class="form-control" id="precio_articulo_e">
            </div>
            <div class="col-md-1 mb-3">
                <label for="dto_articulo_e" class="form-label">Dto. (%):</label>
                <div class="input-group">
                    <input type="number" class="form-control" id="dto_articulo_e"
                           aria-describedby="basic-addon2"
                           onChange="suma2(false);" value="0">
                </div>
            </div>
            <div class="col-md-1 mb-3">
                <label for="importe_articulo_e" class="form-label">Importe</label>
                <input type="number" class="form-control" id="importe_articulo_e"
                       onfocus="calcimp('cantidad_articulo_e','precio_articulo_e','dto_articulo_e','importe_articulo_e');"
                       readonly>
            </div>
            <div class="col-md-1 mb-3" style="margin-top: 1.6rem !important;">
                <button type="button" class="btn btn-primary" id="btn-add-detalle_e"
                        onclick="addDetalle(event, false)"><i
                            class="fa fa-plus"></i>
                </button>
            </div>
        </div>
        <div class="col-md-12">
            <div style="overflow: auto;max-height: 300px;border: 1px solid #000000ff;">
                <table class="table">
                    <!-- ponemos el head flotante para que siga con el scrooll -->
                    <thead style="position: sticky; top: 0; background-color: #bdbdbdce;z-index: 1;">
                    <tr>
                        <th scope="col" style="background-color: #bdbdbdce;">Desc.</th>
                        <th scope="col" style="background-color: #bdbdbdce;">Cant.</th>
                        <th scope="col" style="background-color: #bdbdbdce;text-align:right">Coste</th>
                        <th scope="col" style="background-color: #bdbdbdce;text-align:right">Precio</th>
                        <th scope="col" style="background-color: #bdbdbdce;text-align:right">% dto.</th>
                        <th scope="col" style="background-color: #bdbdbdce;text-align:right">Importe</th>
                        <th scope="col" style="background-color: #bdbdbdce;"></th>
                    </tr>
                    </thead>
                    <tbody id="div_detalle_e" style="border: 1px solid #afafafff;"></tbody>
                </table>
                <!--calculo automatico de total de costo , total del valor, total de beneficio y desglose iva -->

            </div>
            <div class="row">
                <div class="col-md-2 offset-md-6">
                    <label for="total_costo_e" class="form-label">Total Costo</label>
                    <input type="text" class="form-control form-control-sm" id="total_costo_e" readonly>
                </div>
                <div class="col-md-2">
                    <label for="total_valor_e" class="form-label">Total Valor</label>
                    <input type="text" class="form-control form-control-sm" id="total_valor_e" readonly>
                </div>
                <div class="col-md-2">
                    <label for="total_beneficio_e" class="form-label">Total Beneficio</label>
                    <input type="text" class="form-control form-control-sm" id="total_beneficio_e" readonly>
                </div>
                <div class="col-md-2" style="display: none;">
                    <label for="total_iva_e" class="form-label">Total IVA</label>
                    <input type="hidden" name="total_iva_detalle" class="form-control form-control-sm" id="total_iva_e"
                           readonly>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Modal Ver Historico -->
<div class="modal fade" id="modal_historico_articulo" tabindex="-1" aria-labelledby="exampleModalLabel"
     aria-hidden="true"
     style="background-color: rgba(255,255,255,0.8)">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Ventas anteriores del artículo</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="body_modal_historico_articulo">
            </div>
            <div class="modal-footer">
                <div class="w-100" style="display: flex; justify-content: space-between">
                    <button type="button" class="btn btn-danger" data-bs-dismiss="modal"><i
                                class="fa-solid fa-xmark"></i>&nbsp;Cancelar
                    </button>
                    <button type="button" class="btn btn-success" onclick="comprobarDatosArticuloRapido(event)"><i
                                class="fa-solid fa-floppy-disk"></i>&nbsp;Guardar
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
