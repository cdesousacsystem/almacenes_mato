<?php
require_once "../includes/conex.php";
if ($conex->connect_error) {
    die("Error de conexión: " . $conex->connect_error);
}
mysqli_set_charset($conex, "utf8");

$idFactura = $_REQUEST['idFactura'];
//traemos toda la informacion de facturas
$sqlFactura = "SELECT * FROM facturas_rect WHERE id_factura = '$idFactura'";
$resultadoFactura = $conex->query($sqlFactura);
$row = $resultadoFactura->fetch_array();
$estado = $row['estado'];
$numeroFactura = $row['numero_factura'];
?>
<form enctype="multipart/form-data" id="form_editar_factura">
    <input type="hidden" name="id_factura" value="<?= $row['id_factura'] ?>">
    <input type="hidden" id="id_factura_e" name="id_factura_e" value="<?= $row['id_factura'] ?>">

    <label for="numero_factura" class="form-label">Nº Factura:</label>
    <input type="text" id="numero_factura" name="numero_factura" value="<?= $numeroFactura ?>" readonly>

    <input type="hidden" name="menu" value="no">
    <input type="hidden" id="codigo_cliente" value="<?= $row['codigo_cliente'] ?>">
    <input type="hidden" id="forma_pago" value="<?= $row['forma_pago'] ?>">
    <input type="hidden" id="iva_e" value="<?= $row['iva'] ?>">
    <input type="hidden" id="id_almacen_e" value="<?= $row['id_almacen'] ?>">
    <input type="hidden" id="id_sub_almacen_e" value="<?= $row['id_sub_almacen'] ?>">
    <input type="hidden" id="vendedor" value="<?= $row['id_vendedor'] ?>">
    <input type="hidden" id="tipo_documento" value="factura_r">
    <input type="hidden" id="id_documento" value="<?= $row['id_factura'] ?>">

    <div class="card">
        <div class="card-body">
            <div class="row">
                <div class="col-md-4 mb-1">
                    <label for="select-cliente_e" class="form-label">
                        <button type="button" class="btn btn-sm btn" style="padding: 0;"
                                id="abrir_ficha_cliente_e"
                                onclick="abrirFichaCliente(<?= $row['codigo_cliente'] ?>)"><i
                                    class="fa fa-user"></i>
                        </button>
                        Cliente <span class="required">* </span>:
                    </label>
                    <select class="form-select form-select-sm" name="codigo_cliente" id="select-cliente_e"
                            data-placeholder="Elija un cliente"
                            onchange="autorellenarCamposCliente(this.value,false)">
                    </select>
                </div>
                <div class="col-md-2 mb-1">
                    <label for="fecha_e" class="form-label">Fecha <span class="required">* </span>:</label>
                    <input type="date" class="form-control form-control-sm" name="fecha" id="fecha_e"
                           value="<?= $row['fecha'] ?>">
                </div>
                <div class="col-md-2 mb-1">
                    <label for="select-iva_e" class="form-label">IVA:</label>
                    <div class="input-group">
                        <select class="form-select form-select-sm" id="select-iva_e" name="iva"
                                data-placeholder="Elija IVA" onchange="calcularTotalDocumento()">
                        </select>
                        <label class="input-group-text" for="inputGroupSelect02"><i
                                    class="fa-solid fa-percent"></i></label>
                    </div>
                </div>
                <div class="col-md-2 mb-1">
                    <label for="cif_e" class="form-label">CIF:</label>
                    <input type="text" class="form-control form-control-sm" name="cif" id="cif_e">
                </div>
                <div class="col-md-2 mb-1">
                    <label for="telefono_e" class="form-label">Telefono:</label>
                    <input type="text" class="form-control form-control-sm" name="telefono" id="telefono_e">
                </div>
                <div class="col-md-2 mb-1">
                    <label for="select-vendedor_e" class="form-label">Vendedor:</label>
                    <select name="id_vendedor" class="form-select form-select-sm" id="select-vendedor_e"
                            data-placeholder="Elija un Vendedor">
                    </select>
                </div>
                <div class="col-md-2 mb-1">
                    <label for="select-forma-pago_e" class="form-label">Forma pago:</label>
                    <select name="forma_pago" id="select-forma-pago_e" class="form-select form-select-sm"
                            data-placeholder="Elija una Forma de pago">
                    </select>
                </div>
                <div class="col-md-2 mb-1">
                    <label for="estado_e" class="form-label">Estado:</label>
                    <select name="estado" id="estado_e" class="form-select">
                        <option value="abierto" <?= ($estado == 'abierto' ? 'selected' : '') ?>>Borrador
                        </option>
                        <option value="cerrado" <?= ($estado == 'cerrado' ? 'selected' : '') ?>>Factura</option>
                    </select>
                </div>
                <div class="col-md-2 mb-1">
                    <label for="tarifa_activa_e" class="form-label">Tarifa:</label>
                    <select name="tarifa_activa" class="form-select form-select-sm" id="tarifa_activa_e">
                        <option value="1" <?= ($row['tarifa_activa'] == '1' ? 'selected' : '') ?>>1</option>
                        <option value="2" <?= ($row['tarifa_activa'] == '2' ? 'selected' : '') ?>>2</option>
                        <option value="3" <?= ($row['tarifa_activa'] == '3' ? 'selected' : '') ?>>3</option>
                        <option value="4" <?= ($row['tarifa_activa'] == '4' ? 'selected' : '') ?>>4</option>
                        <option value="5" <?= ($row['tarifa_activa'] == '5' ? 'selected' : '') ?>>5</option>
                    </select>
                </div>
                <div class="col-md-2 mb-1">
                    <label for="select-almacen_e" class="form-label">Almacen <span
                                class="required">* </span>:</label>
                    <select class="form-select" id="select-almacen_e" name="id_almacen"
                            data-placeholder="Elija un almacén">
                    </select>
                </div>
                <div class="col-md-2 mb-1">
                    <label for="select-sub_almacen_e" class="form-label">Sub Almacen <span
                                class="required">* </span>:</label>
                    <select class="form-select" id="select-sub_almacen_e" name="id_sub_almacen"
                            data-placeholder="Elija un sub almacén">
                    </select>
                </div>
                <div class="col-md-5 mb-2">
                    <label for="notas_e" class="form-label">Notas:</label>
                    <textarea class="form-control" id="notas_e" name="notas"
                              rows="1"><?= $row["notas"]; ?></textarea>
                </div>
                <div class="col-md-2 mb-1" style="margin-top: 1.6rem !important;">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" value="s" id="recibo_e"
                               name="recibo" <?= ($row['recibo'] == 's' ? 'checked' : '') ?>>
                        <label class="form-check-label" for="recibo_e">
                            Pagada
                        </label>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <br>
    <!-- Tab panes -->
    <div class="tab-content" id="myTabContent">
        <input type="hidden" name="detalles" id="detalles">
        <div class="mt-3">
            <div class="accordion-body">
                <?php include "../detalles/vista_detalles_editar.php"; ?>
            </div>
        </div>
        <div class="col-xl-4 col-lg-5 col-md-7 ms-auto">
            <div class="border rounded-2 bg-light p-3">
                <div class="d-flex align-items-center justify-content-between border-bottom pb-2 mb-2">
                    <span class="fw-semibold text-uppercase small text-muted">Resumen del documento</span>
                    <i class="fa-solid fa-calculator text-secondary"></i>
                </div>
                <div class="d-flex align-items-center gap-3 py-1">
                    <label for="ma10_e" class="form-label mb-0 flex-grow-1">Subtotal</label>
                    <input type="number" class="form-control form-control-sm text-end bg-white" id="ma10_e"
                           name="vmat"
                           readonly>
                </div>
                <div class="d-flex align-items-center gap-3 py-1">
                    <label for="dto10_e" class="form-label mb-0 flex-grow-1">Descuentos</label>
                    <input type="number" class="form-control form-control-sm text-end bg-white" id="dto10_e"
                           name="vdto"
                           readonly>
                </div>
                <div class="d-flex align-items-center gap-3 py-1">
                    <label for="base10_e" class="form-label mb-0 flex-grow-1">Base imponible</label>
                    <input type="number" class="form-control form-control-sm text-end bg-white" id="base10_e"
                           name="vbase"
                           readonly>
                </div>
                <div class="d-flex align-items-center gap-3 py-1">
                    <label for="tiva10_e" class="form-label mb-0 flex-grow-1">IVA</label>
                    <input type="number" class="form-control form-control-sm text-end bg-white" id="tiva10_e"
                           name="viva"
                           readonly>
                </div>
                <div class="d-flex align-items-center gap-3 py-1">
                    <label for="recargos_e" class="form-label mb-0 flex-grow-1">Recargos</label>
                    <input type="number" class="form-control form-control-sm text-end bg-white" id="recargos_e"
                           name="recargos"
                           readonly>
                    <input type="hidden" id="porcentaje_recargos_e">
                </div>
                <div class="d-flex align-items-center gap-3 border-top mt-2 pt-3">
                    <label for="tot10_e" class="form-label mb-0 flex-grow-1 fw-bold">TOTAL</label>
                    <input type="number" class="form-control text-end fw-bold bg-white" id="tot10_e"
                           name="total"
                           readonly>
                </div>
            </div>
        </div>
    </div>
</form>
