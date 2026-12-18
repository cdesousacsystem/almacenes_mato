<?php
require_once "../includes/conex.php";
if ($conex->connect_error) {
    die("Error de conexión: " . $conex->connect_error);
}
mysqli_set_charset($conex, "utf8");

$idAlbaran = $_REQUEST['idAlbaran'];

$sqlAlbaran = "SELECT * FROM albaranes WHERE id_albaran = '$idAlbaran'";
$resultadoAlbaran = $conex->query($sqlAlbaran);
$row = $resultadoAlbaran->fetch_array();

$abierto = "";
$cerrado = "";

$estado = $row['estado'];

if ($estado == "abierto") {
    $abierto = "selected";
} else {
    $cerrado = "selected";
}

$id_sub_almacen = $row['id_sub_almacen'];
$numero_albaran = $row['numero_albaran'];

ob_start(); // Inicia el almacenamiento en buffer
include "../detalles/vista_detalles_editar.php"; // Incluye el archivo
$detallesContenido = ob_get_clean(); // Obtiene el contenido y limpia el buffer
$html_content = '
<form enctype="multipart/form-data" id="form_editar_albaran">
    <input type="hidden" id="id_albaran" name="id_albaran" value="' . $row['id_albaran'] . '">
    <input type="hidden" id="id_albaran_e" name="id_albaran_e" value="' . $row['id_albaran'] . '">
    <label for="numero_albaran" class="form-label">Nº Albaran </span>:</label>
    <input type="text" id="numero_albaran" name="numero_albaran" value="' . $numero_albaran . '" readonly>
    <label for="fecha_e" class="form-label">Fecha </span>:</label>
    <input type="date" name="fecha" id="fecha_e" value="' . $row['fecha'] . '" readonly>
    <label for="hora_e" class="form-label">Hora </span>:</label>
    <input type="time" name="hora" id="hora_e" value="' . $row['hora'] . '" readonly>
    <input type="hidden" name="menu" value="no">
    <input type="hidden" id="codigo_cliente" value="' . $row['codigo_cliente'] . '">
    <input type="hidden" id="id_almacen_e" value="' . $row['id_almacen'] . '">
    <input type="hidden" id="id_sub_almacen_e" value="' . $id_sub_almacen . '">
    <input type="hidden" id="id_vendedor_e" value="' . $row['id_vendedor'] . '">
    <input type="hidden" id="iva_e" value="' . $row['iva'] . '">
    <input type="hidden" id="forma_pago" value="' . $row['forma_pago'] . '">
    <input type="hidden" id="tipo_documento" value="albaran">
    <input type="hidden" id="id_documento" value="' . $row['id_albaran'] . '">

    <div id="avisos"></div>

    <div class="card">
        <div class="card-body">
            <div class="row">
                <div class="col-md-4 mb-2">
                    <label for="select-cliente_e" class="form-label">Cliente <span class="required">* </span>:</label>
                    <select class="form-select form-select-sm" name="codigo_cliente" id="select-cliente_e" data-placeholder="Elija un cliente" onchange="autorellenarCamposCliente(this.value,false)">
                    </select>
                </div>
                <div class="col-md-2 mb-2">
                    <label for="iva" class="form-label">IVA:</label>
                    <select class="form-select form-select-sm" id="select-iva_e" name="iva" data-placeholder="Elija IVA">
                    </select>
                </div>
                <div class="col-md-3 mb-2">
                    <label for="cif" class="form-label">CIF:</label>
                    <input type="text" class="form-control form-control-sm" name="cif" id="cif_e">
                </div>
                <div class="col-md-3 mb-2">
                    <label for="telefono" class="form-label">Telefono:</label>
                    <input type="text" class="form-control form-control-sm" name="telefono" id="telefono_e">
                </div>
                <div class="col-md-3 mb-2">
                    <label for="select-almacen_e" class="form-label">Almacen <span class="required">* </span>:</label>
                    <select class="form-select" id="select-almacen_e" name="id_almacen"
                            data-placeholder="Elija un almacén">
                    </select>
                </div>
                <div class="col-md-3 mb-2">
                    <label for="select-sub_almacen_e" class="form-label">Sub Almacen <span class="required">* </span>:</label>
                    <select class="form-select" id="select-sub_almacen_e" name="id_sub_almacen"
                            data-placeholder="Elija un sub almacén">
                    </select>
                </div>
                <div class="col-md-3 mb-2">
                    <label for="id_vendedor_e" class="form-label">Vendedor:</label>
                    <select name="id_vendedor" class="form-select form-select-sm" id="select-vendedor_e" data-placeholder="Elija un Vendedor">
                    </select>
                </div>
                <div class="col-md-3 mb-2">
                    <label for="select-forma-pago_e" class="form-label">Forma pago:</label>
                    <select name="forma_pago" id="select-forma-pago_e" class="form-select form-select-sm">
                    </select>
                </div>
                <div class="col-md-2 mb-2">
                    <label for="estado_e" class="form-label">Estado albaran:</label>
                    <select name="estado" id="estado_e" class="form-select form-select-sm">
                        <option value="abierto" ' . $abierto . '>Abierto</option>
                        <option value="cerrado" ' . $cerrado . '>Cerrado</option>
                    </select>
                </div>
                <div class="col-md-2 mb-2" style="font-size: 1.3em;">
                    <label class="form-label"><b>Contado:</b></label>
                    <div style="display: flex; align-items: center; gap: 10px;">
                         <label for="valorar_si">SI</label>
                        <input type="radio" name="contado" id="contado_si" value="1" ' . ($row['contado'] == '1' ? 'checked' : '') . '>
                        <label for="valorar_no">NO</label>
                        <input type="radio" name="contado" id="contado_no" value="0" ' . ($row['contado'] == '0' ? 'checked' : '') . '>
                    </div>
                </div>
                <div class="col-md-2 mb-2" style="font-size: 1.3em;"
                     title="Al imprimir o enviar el albarán, los precios salen con IVA incluido y solo el total">
                    <label class="form-label"><b>IVA incluido:</b></label>
                    <div style="display: flex; align-items: center; gap: 10px;">
                        <label for="iva_incluido_si_e">SI</label>
                        <input type="radio" name="iva_incluido" id="iva_incluido_si_e" value="1" ' . ($row['iva_incluido'] == '1' ? 'checked' : '') . '>
                        <label for="iva_incluido_no_e">NO</label>
                        <input type="radio" name="iva_incluido" id="iva_incluido_no_e" value="0" ' . ($row['iva_incluido'] != '1' ? 'checked' : '') . '>
                    </div>
                </div>
                <div class="col-md-2 mb-2">
                    <label for="tarifa_activa_e" class="form-label">Tarifa:</label>
                    <select name="tarifa_activa" class="form-select form-select-sm" id="tarifa_activa_e">
                        <option value="" ' . (empty($row['tarifa_activa']) ? 'selected' : '') . '>No seleccionada</option>
                        <option value="1" ' . ($row['tarifa_activa'] == '1' ? 'selected' : '') . '>1</option>
                        <option value="2" ' . ($row['tarifa_activa'] == '2' ? 'selected' : '') . '>2</option>
                        <option value="3" ' . ($row['tarifa_activa'] == '3' ? 'selected' : '') . '>3</option>
                        <option value="4" ' . ($row['tarifa_activa'] == '4' ? 'selected' : '') . '>4</option>
                        <option value="5" ' . ($row['tarifa_activa'] == '5' ? 'selected' : '') . '>5</option>
                    </select>
                </div>
                <div class="col-md-6 mb-2">
                    <label for="notas_e" class="form-label">Notas:</label>
                    <textarea class="form-control" id="notas_e" name="notas" rows="1">' . $row["notas"] . '</textarea>
                </div>
            </div>
            <!-- Tab panes -->
            <div class="tab-content" id="myTabContent">
                <input type="hidden" name="detalles" id="detalles">
                <div class="mt-3">
                    <div class="accordion-body">
                            ' . $detallesContenido . '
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
                            <input type="number" class="form-control form-control-sm text-end bg-white" id="ma10_e" name="vmat"
                                   value="' . round((float)$row['vmat'], 2) . '" readonly>
                        </div>
                        <div class="d-flex align-items-center gap-3 py-1">
                            <label for="dto10_e" class="form-label mb-0 flex-grow-1" id="label_dto_e">Descuentos</label>
                            <input type="number" class="form-control form-control-sm text-end bg-white" id="dto10_e" name="vdto"
                                    value="' . round((float)$row['vdto'], 2) . '" readonly>
                        </div>
                        <div class="d-flex align-items-center gap-3 py-1">
                            <label for="base10_e" class="form-label mb-0 flex-grow-1">Base imponible</label>
                            <input type="number" class="form-control form-control-sm text-end bg-white" id="base10_e" name="vbase"
                                    value="' . round((float)$row['vbase'], 2) . '" readonly>
                        </div>
                        <div class="d-flex align-items-center gap-3 py-1">
                            <label for="tiva10_e" class="form-label mb-0 flex-grow-1">IVA</label>
                            <input type="number" class="form-control form-control-sm text-end bg-white" id="tiva10_e" name="viva"
                                    value="' . round((float)$row['viva'], 2) . '" readonly>
                        </div>
                        <div class="d-flex align-items-center gap-3 py-1">
                            <label for="recargos_e" class="form-label mb-0 flex-grow-1">Recargos</label>
                            <input type="number" class="form-control form-control-sm text-end bg-white" id="recargos_e" name="recargos"
                                    value="' . round((float)$row['vrecargos'], 2) . '" readonly>
                            <input type="hidden" id="porcentaje_recargos_e">
                        </div>
                        <div class="d-flex align-items-center gap-3 border-top mt-2 pt-3">
                            <label for="tot10_e" class="form-label mb-0 flex-grow-1 fw-bold">TOTAL</label>
                            <input type="number" class="form-control text-end fw-bold bg-white" id="tot10_e" name="total"
                             value="' . round((float)$row['total'], 2) . '" readonly>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</form>';
echo json_encode(['htmlContent' => $html_content, 'estado' => $estado]);
