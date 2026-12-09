<div class="p-3" style="max-height: 500px !important; overflow-x: auto;">
    <?php if ((isset($estado) && $estado != 'abierto')) {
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
            <label for="check_proveedor" class="form-check-label fw-bold">(Solo atrículos del proveedor)</label>
            <input type="checkbox" id="check_proveedor" class="form-check-input">
            <div class="row align-items-end mb-2">
                <div class="col-md-11">
                    <select class="form-select" id="select-articulo_e" onchange="completarDetallePedido(false)"
                            data-placeholder="Elija un articulo"></select>
                </div>
                <div class="col-md-1">
                    <button type="button" class="btn btn-info w-100" id="btn-ver-articulo-e"
                            onclick="verArticulo(event, null)"><i class="fa-solid fa-eye"></i></button>
                </div>
            </div>
        </div>
        <div class="row g-3 align-items-end" style="padding: 0 !important;margin: 0 !important;<?php echo $display; ?>">
            <input type="hidden" id="id_articulo_e">
            <div class="col-md mb-3">
                <label for="descripcion_articulo_e" class="form-label">Descripción</label>
                <input type="text" class="form-control" id="descripcion_articulo_e" maxlength="255">
            </div>
            <div class="col-md-1 mb-3">
                <label for="cantidad_articulo_e" class="form-label">Cantidad</label>
                <input type="number" class="form-control" id="cantidad_articulo_e"
                       onkeyup="calcimp('cantidad_articulo_e','coste_articulo_e','dto_articulo_e','importe_articulo_e');">
            </div>
            <div class="col-md-1 mb-3">
                <label for="coste_articulo_e" class="form-label">Coste</label>
                <input type="number" class="form-control" id="coste_articulo_e" value="0"
                       onchange="calcimp('cantidad_articulo_e','coste_articulo_e','dto_articulo_e','importe_articulo_e');">
            </div>
            <div class="col-md-1 mb-3">
                <label for="dto_articulo_e" class="form-label">Dto.(%)</label>
                <div class="input-group">
                    <input type="number" class="form-control" id="dto_articulo_e"
                           aria-describedby="basic-addon2"
                           onChange="suma2(false);" value="0">
                </div>
            </div>
            <div class="col-md-1 mb-3">
                <label for="importe_articulo_e" class="form-label">Importe</label>
                <input type="number" class="form-control" id="importe_articulo_e"
                       onfocus="calcimp('cantidad_articulo_e','coste_articulo_e','dto_articulo_e','importe_articulo_e');"
                       readonly>
            </div>
            <div class="col-md-1 mb-3" style="margin-top: 1.6rem !important;">
                <button class="btn btn-primary"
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
                        <th scope="col" style="background-color: #bdbdbdce;text-align:right">% dto.</th>
                        <th scope="col" style="background-color: #bdbdbdce;text-align:right">Importe</th>
                        <th scope="col" style="background-color: #bdbdbdce;"></th>
                    </tr>
                    </thead>
                    <tbody id="div_detalle_e" style="border: 1px solid #afafafff;"></tbody>
                </table>
                <!--calculo automatico de total de costo , total del valor, total de beneficio y desglose iva -->

            </div>
        </div>
    </div>
</div>
