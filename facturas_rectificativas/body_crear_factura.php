<?php
session_start();
require_once "../includes/conex.php";
if ($conex->connect_error) {
    die("Error de conexión: " . $conex->connect_error);
}
mysqli_set_charset($conex, "utf8");

// //obtenemos el ultimo numero de factura
$sqlUltimoNumero = "SELECT numero_factura FROM facturas_rect ORDER BY numero_factura DESC LIMIT 1";
$resultadoUltimoNumero = $conex->query($sqlUltimoNumero);
$re = $resultadoUltimoNumero->fetch_assoc();

if ($re == null || $re['numero_factura'] == null) {
    $re1 = 1;
} else {
    $re1 = $re['numero_factura'] + 1;
}?>
<form enctype="multipart/form-data" id="form_crear_factura">
    <input type="hidden" id="numero_factura" name="numero_factura" value="<?php echo $re1 ?>">
    <input type="hidden" id="id_vendedor" value="<?php echo $_SESSION['login_id'];?>">
    <input type="hidden" id="id_almacen" value="1">
    <input type="hidden" id="id_sub_almacen" value="1">
    <input type="hidden" id="iva" value="21">

    <div id="avisos"></div>

    <div class="card">
        <div class="card-body">
            <div class="row">
                <div class="col-md-4 mb-1">
                    <label for="select-cliente" class="form-label">Cliente <span class="required">* </span>:</label>
                    <select class="form-select form-select-sm" name="codigo_cliente" id="select-cliente"
                            data-placeholder="Elija un cliente" onchange="autorellenarCamposCliente(this.value,true)">
                    </select>
                </div>
                <div class="col-md-2 mb-1">
                    <label for="fecha" class="form-label">Fecha <span class="required">* </span>:</label>
                    <input type="date" class="form-control form-control-sm" name="fecha" id="fecha" size="10" maxlength="10"
                           value="<?php echo date('Y-m-d') ?>">
                </div>
                <div class="col-md-2 mb-1">
                    <label for="select-iva" class="form-label">IVA:</label>
                    <div class="input-group">
                        <select class="form-select form-select-sm" id="select-iva" name="iva" data-placeholder="Elija IVA" onchange="">
                        </select>
                        <label class="input-group-text" for="inputGroupSelect02"><i
                                    class="fa-solid fa-percent"></i></label>
                    </div>
                </div>
                <div class="col-md-2 mb-1">
                    <label for="cif" class="form-label">CIF:</label>
                    <input type="text" class="form-control form-control-sm" name="cif" id="cif" size="10">
                </div>
                <div class="col-md-2 mb-1">
                    <label for="telefono" class="form-label">Telefono:</label>
                    <input type="text" class="form-control form-control-sm" name="telefono" id="telefono" size="12">
                </div>
                <div class="col-md-2 mb-1">
                    <label for="select-vendedor" class="form-label">Vendedor:</label>
                    <select name="id_vendedor" class="form-select form-select-sm" id="select-vendedor"
                            data-placeholder="Elija un Vendedor">
                    </select>
                </div>
                <div class="col-md-2 mb-1">
                    <label for="select-forma-pago" class="form-label">Forma pago:</label>
                    <select name="forma_pago" id="select-forma-pago" class="form-select form-select-sm"
                            data-placeholder="Elija una Forma de pago">
                    </select>
                </div>
                <div class="col-md-2 mb-1">
                    <label for="estado" class="form-label">Estado:</label>
                    <select name="estado" id="estado" class="form-select form-select-sm">
                        <option value="abierto" selected>Abierto</option>
                    </select>
                </div>
                <div class="col-md-2 mb-1">
                    <label for="tarifa_activa" class="form-label">Tarifa:</label>
                    <select name="tarifa_activa" id="tarifa_activa" class="form-select form-select-sm">
                        <option value="1" selected>1</option>
                        <option value="2">2</option>
                        <option value="3">3</option>
                        <option value="4">4</option>
                        <option value="5">5</option>
                    </select>
                </div>
                <div class="col-md-2 mb-1">
                    <label for="select-almacen" class="form-label">Almacen <span class="required">* </span>:</label>
                    <select class="form-select" id="select-almacen" name="id_almacen"
                            data-placeholder="Elija un almacén">
                    </select>
                </div>
                <div class="col-md-2 mb-1">
                    <label for="select-sub_almacen" class="form-label">Sub Almacen <span
                                class="required">* </span>:</label>
                    <select class="form-select" id="select-sub_almacen" name="id_sub_almacen"
                            data-placeholder="Elija un sub almacén">
                    </select>
                </div>
                <div class="col-md-5 mb-2">
                    <label for="notas" class="form-label">Notas:</label>
                    <textarea class="form-control" id="notas" name="notas" rows="1"></textarea>
                </div>
                <div class="col-md-2 mb-1" style="margin-top: 1.6rem !important;">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" value="s" id="recibo"
                               name="recibo" disabled>
                        <label class="form-check-label" for="recibo">
                            Pagada
                        </label>
                    </div>
                </div>
            </div>
            <!-- Tab panes -->
            <div class="tab-content" id="myTabContent">
                <input type="hidden" name="detalles" id="detalles">
                <div class="accordion" id="accordionExample">
                    <div class="alert alert-info" role="alert" style="font-size: 1.5em">
                        <i class="fa-solid fa-circle-info"></i>&nbsp;&nbsp;Rellene los campos obligatorios y clique en
                        'Guardar' para poder insertar lineas
                    </div>
                </div>
                <div class="col-xl-4 col-lg-5 col-md-7 ms-auto">
                    <div class="border rounded-2 bg-light p-3">
                        <div class="d-flex align-items-center justify-content-between border-bottom pb-2 mb-2">
                            <span class="fw-semibold text-uppercase small text-muted">Resumen del documento</span>
                            <i class="fa-solid fa-calculator text-secondary"></i>
                        </div>
                        <div class="d-flex align-items-center gap-3 py-1">
                            <label for="ma10" class="form-label mb-0 flex-grow-1">Subtotal</label>
                            <input type="number" class="form-control form-control-sm text-end bg-white" id="ma10" name="vmat"
                                   readonly>
                        </div>
                        <div class="d-flex align-items-center gap-3 py-1">
                            <label for="dto10" class="form-label mb-0 flex-grow-1">Descuentos</label>
                            <input type="number" class="form-control form-control-sm text-end bg-white" id="dto10" name="vdto"
                                   readonly>
                        </div>
                        <div class="d-flex align-items-center gap-3 py-1">
                            <label for="base10" class="form-label mb-0 flex-grow-1">Base imponible</label>
                            <input type="number" class="form-control form-control-sm text-end bg-white" id="base10" name="vbase"
                                   readonly>
                        </div>
                        <div class="d-flex align-items-center gap-3 py-1">
                            <label for="tiva10" class="form-label mb-0 flex-grow-1">IVA</label>
                            <input type="number" class="form-control form-control-sm text-end bg-white" id="tiva10" name="viva"
                                   readonly>
                        </div>
                        <div class="d-flex align-items-center gap-3 border-top mt-2 pt-3">
                            <label for="tot10" class="form-label mb-0 flex-grow-1 fw-bold">TOTAL</label>
                            <input type="number" class="form-control text-end fw-bold bg-white" id="tot10" name="total" readonly>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</form>
