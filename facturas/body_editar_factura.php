<?php
require_once "../includes/conex.php";
if ($conex->connect_error) {
    die("Error de conexión: " . $conex->connect_error);
}
mysqli_set_charset($conex, "utf8");

$idFactura = (int)($_REQUEST['idFactura'] ?? 0);

$sqlFactura = "SELECT * FROM facturas WHERE id_factura = '$idFactura'";
$resultadoFactura = $conex->query($sqlFactura);
$row = $resultadoFactura->fetch_array();

$abierto = "";
$cerrado = "";
$estado = $row['estado'];
$cliente = $row['codigo_cliente'];

if ($estado == "abierto") {
    $abierto = "selected";
} else {
    $cerrado = "selected";
}

$id_sub_almacen = $row['id_sub_almacen'];

$albaranesVinculados = [];
$stmtAlbaranesVinculados = $conex->prepare(
    "SELECT
        c.id AS id_convertido,
        c.id_albaran,
        a.numero_albaran
     FROM convertidos c
     INNER JOIN albaranes a ON a.id_albaran = c.id_albaran
     WHERE c.id_factura = ?
     ORDER BY c.id ASC"
);

if ($stmtAlbaranesVinculados) {
    $stmtAlbaranesVinculados->bind_param('i', $idFactura);
    if ($stmtAlbaranesVinculados->execute()) {
        $resultadoAlbaranesVinculados = $stmtAlbaranesVinculados->get_result();
        $albaranesVinculados = $resultadoAlbaranesVinculados->fetch_all(MYSQLI_ASSOC);
    }
    $stmtAlbaranesVinculados->close();
}

//select para cobros
$sqlCobros = "SELECT * FROM cobros_facturas WHERE id_factura = '$idFactura'";
$resultCobros = $conex->query($sqlCobros);
$rowCobros = $resultCobros->fetch_array();

//si viene vacio poner ""
if (empty($rowCobros)) {
    $rowCobros = [
            'fecha_cobro_1' => '',
            'valor_cobro_1' => '',
            'recibido1' => '',
            'fecha_cobro_2' => '',
            'valor_cobro_2' => '',
            'recibido2' => '',
            'fecha_cobro_3' => '',
            'valor_cobro_3' => '',
            'recibido3' => '',
            'fecha_cobro_4' => '',
            'valor_cobro_4' => '',
            'recibido4' => '',
            'fecha_cobro_5' => '',
            'valor_cobro_5' => '',
            'recibido5' => '',
            'fecha_cobro_6' => '',
            'valor_cobro_6' => '',
            'recibido6' => ''
    ];
}
?>
<form enctype="multipart/form-data" id="form_editar_factura">
    <input type="hidden" name="id_factura" value="<?php echo $row['id_factura'] ?>">
    <input type="hidden" id="id_factura_e" name="id_factura_e" value="<?php echo $row['id_factura'] ?>">
    <?php if ($estado == 'abierto') {
        $textoDocumento = 'Borrador';
        $numeroFactura = $row['numero_borrador'];
        ?>
        <input type="hidden" id="numero_factura" name="numero_factura" value="<?php echo $row['numero_borrador'] ?>">
        <label for="numero_borrador" class="form-label">Nº Borrador:</label>
        <input type="text" id="numero_borrador" name="numero_borrador" value="<?php echo $row['numero_borrador'] ?>">
        <?php
    } else {
        $textoDocumento = 'Factura';
        $numeroFactura = $row['numero_factura'];
        ?>
        <label for="numero_factura" class="form-label">Nº Factura:</label>
        <input type="text" id="numero_factura" name="numero_factura" value="<?php echo $row['numero_factura'] ?>" readonly>
        <?php
    } ?>
    <input type="hidden" id="codigo_cliente" value="<?php echo $cliente ?>">
    <input type="hidden" id="id_almacen_e" value="<?php echo $row['id_almacen'] ?>">
    <input type="hidden" id="id_sub_almacen_e" name="sub_almacen_old" value="<?php echo $row['id_sub_almacen'] ?>">
    <input type="hidden" id="id_vendedor_e" value="<?php echo $row['id_vendedor'] ?>">
    <input type="hidden" id="iva_e" value="<?php echo $row['iva'] ?>">
    <input type="hidden" id="forma_pago" value="<?php echo $row['forma_pago'] ?>">
    <input type="hidden" id="tipo_documento" value="factura">
    <input type="hidden" id="id_documento" value="<?php echo $row['id_factura'] ?>">

    <ul class="nav nav-tabs" id="myTab" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link active" id="factura-tab" data-bs-toggle="tab" data-bs-target="#factura_body_e"
                    type="button" role="tab" aria-controls="factura"
                    aria-selected="true"><?php echo $textoDocumento ?></button>
        </li>
    </ul>

    <div class="tab-content" id="myTabContent">
        <div class="tab-pane fade active show" id="factura_body_e" role="tabpanel" aria-labelledby="factura-tab">
            <div class="card" id="factura_body_e">
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-4 mb-2">
                            <label for="select-cliente_e" class="form-label">Cliente <span
                                        class="required">* </span>:</label>
                            <select class="form-select form-select-sm" name="codigo_cliente" id="select-cliente_e"
                                    data-placeholder="Elija un cliente"
                                    onchange="autorellenarCamposCliente(this.value,false)">
                            </select>
                        </div>
                        <div class="col-md-2 mb-2">
                            <label for="fecha_e" class="form-label">Fecha <span class="required">* </span>:</label>
                            <input type="date" class="form-control form-control-sm" name="fecha" id="fecha_e"
                                   value="<?php echo $row['fecha'] ?>" readonly>
                        </div>
                        <div class="col-md-2 mb-2">
                            <label for="select-iva_e" class="form-label">IVA:</label>
                            <select class="form-select form-select-sm" id="select-iva_e" name="iva"
                                    data-placeholder="Elija IVA">
                            </select>
                        </div>
                        <div class="col-md-2 mb-2">
                            <label for="cif_e" class="form-label">CIF:</label>
                            <input type="text" class="form-control form-control-sm" name="cif" id="cif_e">
                        </div>
                        <div class="col-md-2 mb-2">
                            <label for="telefono_e" class="form-label">Telefono:</label>
                            <input type="text" class="form-control form-control-sm" name="telefono" id="telefono_e">
                        </div>
                        <div class="col-md-3 mb-2">
                            <label for="select-almacen_e" class="form-label">Almacen <span
                                        class="required">* </span>:</label>
                            <select class="form-select" id="select-almacen_e" name="id_almacen"
                                    data-placeholder="Elija un almacén">
                            </select>
                        </div>
                        <div class="col-md-3 mb-2">
                            <label for="select-sub_almacen_e" class="form-label">Sub Almacén <span
                                        class="required">* </span>:</label>
                            <select class="form-select" id="select-sub_almacen_e" name="id_sub_almacen"
                                    data-placeholder="Elija un sub almacén">
                            </select>
                        </div>
                        <div class="col-md-3 mb-2">
                            <label for="select-vendedor_e" class="form-label">Vendedor:</label>
                            <select name="id_vendedor" class="form-select form-select-sm" id="select-vendedor_e"
                                    data-placeholder="Elija un Vendedor">
                            </select>
                        </div>
                        <div class="col-md-3 mb-2">
                            <label for="select-forma-pago_e" class="form-label">Forma pago:</label>
                            <select name="forma_pago" id="select-forma-pago_e" class="form-select form-select-sm">
                            </select>
                        </div>
                        <div class="col-md-2 mb-2">
                            <label for="estado_e" class="form-label">Estado factura:</label>
                            <select name="estado" id="estado_e" class="form-select form-select-sm">
                                <option value="abierto" <?php echo $abierto ?>>Borrador</option>
                                <option value="cerrado" <?php echo $cerrado ?>>Factura</option>
                            </select>
                        </div>
                        <div class="col-md-2 mb-2">
                            <label for="tarifa_activa_e" class="form-label">Tarifa:</label>
                            <select name="tarifa_activa" class="form-select form-select-sm" id="tarifa_activa_e">
                                <option value="" <?php echo(empty($row['tarifa_activa']) ? 'selected' : '') ?>>No
                                    seleccionada
                                </option>
                                <option value="1" <?php echo($row['tarifa_activa'] == '1' ? 'selected' : '') ?>>1
                                </option>
                                <option value="2" <?php echo($row['tarifa_activa'] == '2' ? 'selected' : '') ?>>2
                                </option>
                                <option value="3" <?php echo($row['tarifa_activa'] == '3' ? 'selected' : '') ?>>3
                                </option>
                                <option value="4" <?php echo($row['tarifa_activa'] == '4' ? 'selected' : '') ?>>4
                                </option>
                                <option value="5" <?php echo($row['tarifa_activa'] == '5' ? 'selected' : '') ?>>5
                                </option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-2">
                            <label for="notas_e" class="form-label">Notas:</label>
                            <textarea class="form-control" id="notas_e" name="notas"
                                      rows="1"><?php echo $row["notas"] ?></textarea>
                        </div>
                        <?php if (!empty($albaranesVinculados)) { ?>
                            <div class="col-12 mb-2" id="albaranes-vinculados-factura">
                                <label class="form-label">Albaranes vinculados:</label>
                                <div class="d-flex flex-wrap gap-2">
                                    <?php foreach ($albaranesVinculados as $albaranVinculado) { ?>
                                        <?php
                                        $numeroAlbaranVinculado = ($albaranVinculado['serie_albaran'] !== ''
                                                ? $albaranVinculado['serie_albaran'] . '-'
                                                : '') . $albaranVinculado['numero_albaran'];
                                        ?>
                                        <div class="btn-group albaran-vinculado-factura" role="group"
                                             id="albaran-vinculado-<?php echo (int)$albaranVinculado['id_convertido']; ?>">
                                            <button class="btn btn-outline-primary" type="button"
                                               onclick="verAlbaran('<?php echo (int)$albaranVinculado['id_albaran']; ?>')">
                                                Albarán nº<?php echo htmlspecialchars($numeroAlbaranVinculado, ENT_QUOTES, 'UTF-8'); ?>
                                            </button>
                                            <button type="button" class="btn btn-outline-danger"
                                                    title="Desvincular albarán"
                                                    onclick="desvincularAlbaranFactura(
                                                            <?php echo (int)$albaranVinculado['id_convertido']; ?>,
                                                            <?php echo (int)$albaranVinculado['id_albaran']; ?>,
                                                            <?php echo $idFactura; ?>
                                                    )">
                                                <i class="fa-solid fa-link-slash"></i>
                                            </button>
                                        </div>
                                    <?php } ?>
                                </div>
                            </div>
                        <?php } ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <br>
    <!-- Tab panes -->
    <ul class="nav nav-tabs" id="myTab" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link active" id="detalles-tab" data-bs-toggle="tab" data-bs-target="#detalles_acordeon_e"
                    type="button" role="tab" aria-controls="detalles" aria-selected="true">Detalles
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="cobros-tab" data-bs-toggle="tab" data-bs-target="#cobros_e" type="button"
                    role="tab" aria-controls="cobros" aria-selected="false">Cobros
            </button>
        </li>
    </ul>
    <div class="tab-content" id="myTabContent">
        <div class="tab-pane fade active show" id="detalles_acordeon_e" role="tabpanel" aria-labelledby="detalles-tab">
            <div style="padding: 10px;">
                <?php include '../detalles/vista_detalles_editar.php' ?>
            </div>
        </div>
        <div class="tab-pane fade" id="cobros_e" role="tabpanel" aria-labelledby="cobros-tab">
            <!-- Aquí puedes agregar el contenido para la sección de Cobros -->
            <div style="padding: 10px;">
                <h3>Sección de Cobros</h3>
                <!-- Agrega aquí los campos y la lógica necesaria para la sección de Cobros -->
                <div class="table-responsive" style="border: 1px solid black; border-radius: 10px;">
                    <table class="table table-bordered">
                        <tbody>
                        <tr class="table-primary">
                            <td colspan="5">
                                <font size="3">Previsiones de cobro para la factura: <?php echo $numeroFactura; ?>
                                    &nbsp;&nbsp;&nbsp;TOTAL:<input
                                            type="text" name="total" id="total"
                                            value="<?php echo number_format($row['total'], 2) ?>€"
                                            class="form-control d-inline-block w-auto"></font>
                            </td>

                        </tr>
                        <tr id="cobro-row-1">
                            <td>Fecha:</td>
                            <td>
                                <div class="input-group">
                                    <input type="date" size="8" name="fecha_cobro_1"
                                           value="<?php echo $rowCobros['fecha_cobro_1'] ?>" class="form-control">
                                </div>
                            </td>
                            <td>Valor (€):</td>
                            <td><input type="text" size="8" name="valor_cobro_1"
                                       value="<?php echo $rowCobros['valor_cobro_1'] ?>" class="form-control">
                            </td>
                            <td>
                                <div class="input-group">
                                    Recibido (€): <input type="date" size="8" name="recibido1"
                                                         value="<?php echo $rowCobros['recibido1'] ?>"
                                                         class="form-control">
                                </div>
                            </td>
                        </tr>
                        <tr id="cobro-row-2">
                            <td>Fecha:</td>
                            <td>
                                <div class="input-group">
                                    <input type="date" size="8" name="fecha_cobro_2"
                                           value="<?php echo $rowCobros['fecha_cobro_2'] ?>" class="form-control">
                                </div>
                            </td>
                            <td>Valor (€):</td>
                            <td><input type="text" size="8" name="valor_cobro_2"
                                       value="<?php echo $rowCobros['valor_cobro_2'] ?>" class="form-control">
                            </td>
                            <td>
                                <div class="input-group">
                                    Recibido (€): <input type="date" size="8" name="recibido2"
                                                         value="<?php echo $rowCobros['recibido2'] ?>"
                                                         class="form-control">
                                </div>
                            </td>
                        </tr>
                        <tr id="cobro-row-3">
                            <td>Fecha:</td>
                            <td>
                                <div class="input-group">
                                    <input type="date" size="8" name="fecha_cobro_3"
                                           value="<?php echo $rowCobros['fecha_cobro_3'] ?>" class="form-control">
                                </div>
                            </td>
                            <td>Valor (€):</td>
                            <td><input type="text" size="8" name="valor_cobro_3"
                                       value="<?php echo $rowCobros['valor_cobro_3'] ?>" class="form-control">
                            </td>
                            <td>
                                <div class="input-group">
                                    Recibido (€): <input type="date" size="8" name="recibido3"
                                                         value="<?php echo $rowCobros['recibido3'] ?>"
                                                         class="form-control">
                                </div>
                            </td>
                        </tr>
                        <tr id="cobro-row-4">
                            <td>Fecha:</td>
                            <td>
                                <div class="input-group">
                                    <input type="date" size="8" name="fecha_cobro_4"
                                           value="<?php echo $rowCobros['fecha_cobro_4'] ?>" class="form-control">
                                </div>
                            </td>
                            <td>Valor (€):</td>
                            <td><input type="text" size="8" name="valor_cobro_4"
                                       value="<?php echo $rowCobros['valor_cobro_4'] ?>" class="form-control">
                            </td>
                            <td>
                                <div class="input-group">
                                    Recibido (€): <input type="date" size="8" name="recibido4"
                                                         value="<?php echo $rowCobros['recibido4'] ?>"
                                                         class="form-control">
                                </div>
                            </td>
                        </tr>
                        <tr id="cobro-row-5">
                            <td>Fecha:</td>
                            <td>
                                <div class="input-group">
                                    <input type="date" size="8" name="fecha_cobro_5"
                                           value="<?php echo $rowCobros['fecha_cobro_5'] ?>" class="form-control">
                                </div>
                            </td>
                            <td>Valor (€):</td>
                            <td><input type="text" size="8" name="valor_cobro_5"
                                       value="<?php echo $rowCobros['valor_cobro_5'] ?>" class="form-control">
                            </td>
                            <td>
                                <div class="input-group">
                                    Recibido (€): <input type="date" size="8" name="recibido5"
                                                         value="<?php echo $rowCobros['recibido5'] ?>"
                                                         class="form-control">
                                </div>
                            </td>
                        </tr>
                        <tr id="cobro-row-6">
                            <td>Fecha:</td>
                            <td>
                                <div class="input-group">
                                    <input type="date" size="8" name="fecha_cobro_6"
                                           value="<?php echo $rowCobros['fecha_cobro_6'] ?>" class="form-control">
                                </div>
                            </td>
                            <td>Valor (€):</td>
                            <td><input type="text" size="8" name="valor_cobro_6"
                                       value="<?php echo $rowCobros['valor_cobro_6'] ?>" class="form-control">
                            </td>
                            <td>
                                <div class="input-group">
                                    Recibido (€): <input type="date" size="8" name="recibido6"
                                                         value="<?php echo $rowCobros['recibido6'] ?>"
                                                         class="form-control">
                                </div>
                            </td>
                        </tr>

                        <tr>
                            <td colspan="5" align="center">
                                <input type="hidden" name="oper" value="guardar">
                                <br>
                                <input type="button" name="" value="Guardar datos de cobros" class="btn btn-primary"
                                       onclick="guardarCobro(<?php echo $row['id_factura'] ?>,'<?php echo $numeroFactura ?>',<?php echo $row['codigo_cliente'] ?>)">
                            </td>
                        </tr>
                        </tbody>
                    </table>
                </div>


            </div>
        </div>
        <div class="col-xl-4 col-lg-5 col-md-7 ms-auto">
            <div class="border rounded-2 bg-light p-3" style="margin-right: 10px">
                <div class="d-flex align-items-center justify-content-between border-bottom pb-2 mb-2">
                    <span class="fw-semibold text-uppercase small text-muted">Resumen del documento</span>
                    <i class="fa-solid fa-calculator text-secondary"></i>
                </div>
                <div class="d-flex align-items-center gap-3 py-1">
                    <label for="ma10_e" class="form-label mb-0 flex-grow-1">Subtotal</label>
                    <input type="number" class="form-control form-control-sm text-end bg-white" id="ma10_e"
                           name="vmat" value="<?php echo round((float)$row['vmat'], 2); ?>"
                           readonly>
                </div>
                <div class="d-flex align-items-center gap-3 py-1">
                    <label for="dto10_e" class="form-label mb-0 flex-grow-1" id="label_dto_e">Descuentos</label>
                    <input type="number" class="form-control form-control-sm text-end bg-white" id="dto10_e"
                           name="vdto" value="<?php echo round((float)$row['vdto'], 2); ?>"
                           readonly>
                    <input type="hidden" id="dto1_e">
                    <input type="hidden" id="dto2_e">
                    <input type="hidden" id="dto3_e">
                    <input type="hidden" id="dto4_e">
                </div>
                <div class="d-flex align-items-center gap-3 py-1">
                    <label for="base10_e" class="form-label mb-0 flex-grow-1">Base imponible</label>
                    <input type="number" class="form-control form-control-sm text-end bg-white" id="base10_e"
                           name="vbase" value="<?php echo round((float)$row['vbase'], 2); ?>"
                           readonly>
                </div>
                <div class="d-flex align-items-center gap-3 py-1">
                    <label for="tiva10_e" class="form-label mb-0 flex-grow-1">IVA</label>
                    <input type="number" class="form-control form-control-sm text-end bg-white" id="tiva10_e"
                           name="viva" value="<?php echo round((float)$row['viva'], 2); ?>"
                           readonly>
                </div>
                <div class="d-flex align-items-center gap-3 py-1">
                    <label for="recargos_e" class="form-label mb-0 flex-grow-1">Recargos</label>
                    <input type="number" class="form-control form-control-sm text-end bg-white" id="recargos_e"
                           name="recargos"
                           readonly value="<?php echo round((float)$row['vrecargos'], 2); ?>">
                    <input type="hidden" id="porcentaje_recargos_e">
                </div>
                <div class="d-flex align-items-center gap-3 border-top mt-2 pt-3">
                    <label for="tot10_e" class="form-label mb-0 flex-grow-1 fw-bold">TOTAL</label>
                    <input type="number" class="form-control text-end fw-bold bg-white" id="tot10_e" name="total"
                           value="<?php echo round((float)$row['total'], 2); ?>"
                           readonly>
                </div>
            </div>
        </div>
    </div>
</form>
