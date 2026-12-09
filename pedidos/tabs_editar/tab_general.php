<div class="row">
    <div class="col-md-6 mb-2">
        <label for="select-proveedor-2_e" class="form-label">Proveedor <span class="required">*</span>:</label>
        <select class="form-select" id="select-proveedor-2_e" name="proveedor" <?php echo $disabled; ?>
                data-placeholder="Busque un proveedor"></select>
    </div>
    <div class="col-md-3 mb-2">
        <label for="fecha_pedido_e" class="form-label">Fecha pedido <span class="required">*</span>:</label>
        <input type="date" class="form-control" id="fecha_pedido_e" name="fecha_pedido" <?php echo $disabled; ?>
               value="<?php echo $row['fecha']; ?>">
    </div>
    <div class="col-md-3 mb-2">
        <label for="select-iva_e" class="form-label">IVA <span class="required">*</span>:</label>
        <div class="input-group">
            <select class="form-select" id="select-iva_e" name="iva"
                    data-placeholder="Elija IVA" <?php echo $disabled; ?> onchange="calcularTotalDocumento()">
            </select>
            <label class="input-group-text" for="inputGroupSelect02"><i class="fa-solid fa-percent"></i></label>
        </div>
    </div>
    <div class="col-md-4 mb-2">
        <label for="select-almacen_e" class="form-label">Almacén <span class="required">*</span>:</label>
        <select name="almacen" class="form-select" id="select-almacen_e"
                data-placeholder="Elija un Almacen" <?php echo $disabled; ?>>
        </select>
    </div>
    <div class="col-md-4 mb-2">
        <label for="select-sub_almacen_e" class="form-label">Sub Almacén <span class="required">*</span>:</label>
        <select name="sub_almacen" class="form-select" id="select-sub_almacen_e"
                data-placeholder="Elija un Almacen" <?php echo $disabled; ?>>
        </select>
    </div>
    <div class="col-md-4 mb-2">
        <input type="hidden" name="estado_anterior" value="<?php echo $row['estado']; ?>">
        <label for="estado_e" class="form-label">Estado pedido:</label>
        <select name="estado" class="form-select" id="estado_e" <?php echo $disabled; ?>>
            <option value="abierto" <?php echo $estado1; ?>>Abierto</option>
            <option value="enviado" <?php echo $estado2; ?>>Enviado</option>
            <option value="r" <?php echo $estado3; ?> disabled>Recibido</option>
        </select>
    </div>
    <div class="col-md mb-2">
        <div class="form-check">
            <input class="form-check-input" type="checkbox" value="1" id="mostrar_nota_e"
                   name="mostrar_nota" <?php echo $checked_notas; ?>>
            <label class="form-check-label" for="mostrar_nota_e">
                Mostrar nota en impresion
            </label>
        </div>
    </div>
    <?php if ($botonFinal != "") { ?>
        <div class="col-md-6 mb-2" style="align-self: end">
            <?php echo $botonFinal ?>
        </div>
    <?php } ?>
    <div class="col-md-12">
        <label for="notas_e" class="form-label">Notas:</label>
        <textarea class="form-control" id="notas_e" name="notas" rows="1"><?php echo $row['obs']; ?></textarea>
    </div>
    <div class="col-md-12 mb-2">
        <?php include '../detalles/vista_detalles_pedidos_editar.php' ?>
    </div>
    <div class="col-xl-4 col-lg-5 col-md-7 ms-auto">
        <div class="border rounded-2 bg-light p-3">
            <div class="d-flex align-items-center justify-content-between border-bottom pb-2 mb-2">
                <span class="fw-semibold text-uppercase small text-muted">Resumen del documento</span>
                <i class="fa-solid fa-calculator text-secondary"></i>
            </div>
            <div class="d-flex align-items-center gap-3 py-1">
                <label for="ma10_e" class="form-label mb-0 flex-grow-1">Subtotal</label>
                <input type="number" class="form-control form-control-sm text-end bg-white" id="ma10_e" name="vmat"
                       readonly>
            </div>
            <div class="d-flex align-items-center gap-3 py-1">
                <label for="dto10_e" class="form-label mb-0 flex-grow-1">Descuentos</label>
                <input type="number" class="form-control form-control-sm text-end bg-white" id="dto10_e" name="vdto"
                       readonly>
            </div>
            <div class="d-flex align-items-center gap-3 py-1">
                <label for="base10_e" class="form-label mb-0 flex-grow-1">Base imponible</label>
                <input type="number" class="form-control form-control-sm text-end bg-white" id="base10_e" name="vbase"
                       readonly>
            </div>
            <div class="d-flex align-items-center gap-3 py-1">
                <label for="tiva10_e" class="form-label mb-0 flex-grow-1">IVA</label>
                <input type="number" class="form-control form-control-sm text-end bg-white" id="tiva10_e" name="viva"
                       readonly>
            </div>
            <div class="d-flex align-items-center gap-3 border-top mt-2 pt-3">
                <label for="tot10_e" class="form-label mb-0 flex-grow-1 fw-bold">TOTAL</label>
                <input type="number" class="form-control text-end fw-bold bg-white" id="tot10_e" name="total" readonly>
            </div>
        </div>
    </div>
</div>
