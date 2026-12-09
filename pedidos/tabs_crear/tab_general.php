<div class="row">
    <div class="col-md-5 mb-3">
        <label for="select-proveedor-2" class="form-label">Proveedor <span class="required">*</span>:</label>
        <select class="form-select" id="select-proveedor-2" name="proveedor"
                data-placeholder="Busque un proveedor"></select>
    </div>
    <div class="col-md-1 mb-3" style="margin-top: 1.6rem !important;">
        <button class="btn btn-success" type="button" onclick="modalNuevoProveedor(event)"><i class="fa-solid fa-user-plus"></i></button>
    </div>
    <div class="col-md-3 mb-3">
        <label for="fecha_pedido" class="form-label">Fecha pedido <span class="required">*</span>:</label>
        <input type="date" class="form-control" id="fecha_pedido" name="fecha_pedido"
               value="<?php echo date('Y-m-d'); ?>">
    </div>
    <div class="col-md-3 mb-3">
        <label for="select-iva" class="form-label">IVA <span class="required">* </span> :</label>
        <div class="input-group">
            <select class="form-select" id="select-iva" name="iva" data-placeholder="Elija IVA" onchange="">
            </select>
            <label class="input-group-text" for="inputGroupSelect02"><i
                        class="fa-solid fa-percent"></i></label>
        </div>
    </div>
    <div class="col-md-4 mb-3">
        <label for="select-almacen" class="form-label">Almacén <span class="required">*</span>:</label>
        <select name="almacen" class="form-select" id="select-almacen" data-placeholder="Elija un Almacen">
        </select>
    </div>
    <div class="col-md-4 mb-3">
        <label for="select-sub_almacen" class="form-label">Sub Almacén <span class="required">*</span>:</label>
        <select name="sub_almacen" class="form-select" id="select-sub_almacen" data-placeholder="Elija un Almacen">
        </select>
    </div>
    <div class="col-md-4 mb-3">
        <label for="estado" class="form-label">Estado pedido:</label>
        <select name="estado" class="form-select" id="estado">
            <option value="abierto" selected>Abierto</option>
            <option value="enviado" disabled>Enviado</option>
            <option value="r" disabled>Recibido</option>
        </select>
    </div>
    <div class="col-md-12 mb-3">
        <div class="form-check">
            <input class="form-check-input" type="checkbox" value="1" id="mostrar_nota"
                   name="mostrar_nota" checked>
            <label class="form-check-label" for="mostrar_nota">
                Mostrar nota en impresion
            </label>
        </div>
    </div>
    <div class="col-md-12 mb-3">
        <label for="notas" class="form-label">Notas:</label>
        <textarea class="form-control" id="notas" name="notas" rows="3"></textarea>
    </div>
    <div class="col-md-12">
        <div class="alert alert-info" role="alert">
            <i class="fa-solid fa-circle-info"></i>&nbsp;&nbsp;Rellene los campos obligatorios y clique
            en
            'Guardar' para poder insertar lineas
        </div>
    </div>
</div>