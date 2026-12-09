<?php
require_once "../includes/conex.php";

$conexion = new mysqli(BD_HOST, BD_USER, BD_PSW, BD_NAME);
if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}
mysqli_set_charset($conexion, "utf8");

$id = $_REQUEST["id"];
$sql = "SELECT * FROM pagos_facturas_proveedor WHERE id = '$id'";
$result = $conexion->query($sql);
$row = $result->fetch_array();
?>
<form enctype="multipart/form-data" id="form_editar_pagos">
    <input type="hidden" id="id" name="id" value="<?= $id; ?>">
    <input type="hidden" id="id_proveedor" value="<?= $row['codigo_proveedor']; ?>">
    <input type="hidden" id="id_banco" value="<?= $row['id_banco']; ?>">
    <input type="hidden" name="registros_albaranes" id="registros_albaranes_e">
    <div class="row">
        <div class="col-md-12">
            <div class="card p-3">
                <h5 class="card-title">Previsiones de pago para la factura de proveedor</h5>
                <div class="row">
                    <div class="col-md-2 mb-3">
                        <label class="form-label" for="num_factura_e">Nº Factura <span
                                    class="required">* </span>:</label>
                        <input type="text" class="form-control" name="num_factura" id="num_factura_e"
                               value="<?= $row['numero_factura']; ?>">
                    </div>
                    <div class="col-md-3 mb-2">
                        <label for="serie_e" class="form-label">Serie:</label>
                        <select class="form-select" id="serie_e" name="serie">
                            <option value="1" <?php echo $row["serie"] == 1 ? 'selected' : ''; ?>>General</option>
                            <option value="2" <?php echo $row["serie"] == 2 ? 'selected' : ''; ?>>Abono</option>
                            <option value="3" <?php echo $row["serie"] == 3 ? 'selected' : ''; ?>>Interno</option>
                            <option value="4" <?php echo $row["serie"] == 4 ? 'selected' : ''; ?>>Envío tiendas</option>
                        </select>
                    </div>
                    <div class="col-md-3 mb-3">
                        <label class="form-label" for="fecha_factura_e">Fecha Factura <span
                                    class="required">* </span>:</label>
                        <input type="date" class="form-control" name="fecha_factura" id="fecha_factura_e"
                               value="<?= $row['fecha_factura']; ?>">
                    </div>
                    <div class="col-md-4 mb-3">
                        <label for="select-proveedor_e" class="form-label">Proveedor <span
                                    class="required">* </span>:</label>
                        <select class="form-select" name="proveedor" id="select-proveedor_e"
                                data-placeholder="Elija un proveedor">
                        </select>
                    </div>
                    <div class="col-md-3 mb-3">
                        <label class="form-label" for="concepto_e">Concepto:</label>
                        <input type="text" class="form-control" name="concepto" id="concepto_e"
                               value="<?= $row['concepto']; ?>">
                    </div>
                    <div class="col-md-3 mb-3">
                        <label for="select-banco_e" class="form-label">Banco:</label>
                        <select class="form-select" name="banco" id="select-banco_e"
                                data-placeholder="Elija un banco">
                        </select>
                    </div>
                    <div class="col-md-3 mb-3">
                        <label class="form-label" for="num_vencimientos_e">Nº Vencimientos:</label>
                        <input type="number" class="form-control" id="num_vencimientos_e"
                               value="<?= $num_vencimientos; ?>" onchange="mostrarVencimientos(false)">
                    </div>
                    <div class="col-md-3 mb-3">
                        <label class="form-label" for="total_e">TOTAL:</label>
                        <input type="number" class="form-control" name="total" id="total_e" value="<?= $row['total']; ?>"
                               onchange="rellenarVencimientos(false)">
                    </div>
                    <div class="col-md-3 mb-3 d-flex align-items-end">
                        <button type="button" class="btn btn-primary" onclick="modalAlbaranesProveedor(false)">
                            <i class="fa-solid fa-file-invoice"></i>&nbsp;Añadir albaranes
                        </button>
                    </div>
                </div>
                <div class="row">
                    <?php
                    $num_vencimientos = 0;

                    for ($i = 1; $i <= 6; $i++) {
                        $fechaVencimiento = $row['fecha_pago_' . $i] != '0000-00-00' ? $row['fecha_pago_' . $i] : '';
                        $valorPago = $row['valor_pago_' . $i] > 0 ? $row['valor_pago_' . $i] : '';
                        $fechaPago = $row['pago' . $i] != '0000-00-00' ? $row['pago' . $i] : '';

                        if (!empty($fechaVencimiento) || !empty($valorPago) || !empty($fechaPago)) {
                            $num_vencimientos++;
                        }
                    }
                    ?>

                    <script>
                        document.getElementById('num_vencimientos_e').value = <?= $num_vencimientos; ?>;
                    </script>

                    <?php for ($i = 1; $i <= 6; $i++) {
                        $fechaVencimiento = $row['fecha_pago_' . $i] != '0000-00-00' ? $row['fecha_pago_' . $i] : '';
                        $valorPago = $row['valor_pago_' . $i] > 0 ? $row['valor_pago_' . $i] : '';
                        $fechaPago = $row['pago' . $i] != '0000-00-00' ? $row['pago' . $i] : '';

                        $mostrar = (!empty($fechaVencimiento) || !empty($valorPago) || !empty($fechaPago));
                        ?>
                        <div class="row vencimiento"
                             id="vencimiento_<?php echo $i; ?>_e"
                             style="display: <?php echo $mostrar ? 'flex' : 'none'; ?>;">

                            <div class="col-md-4 mb-3">
                                <label class="form-label" for="fecha_vencimiento_<?php echo $i; ?>_e">
                                    Fecha vencimiento <?php echo $i; ?>:
                                </label>
                                <input type="date"
                                       class="form-control"
                                       name="fecha_vencimiento_<?php echo $i; ?>"
                                       id="fecha_vencimiento_<?php echo $i; ?>_e"
                                       value="<?= $fechaVencimiento; ?>">
                            </div>

                            <div class="col-md-4 mb-3">
                                <label class="form-label" for="valor_<?php echo $i; ?>_e">Valor:</label>
                                <input type="number"
                                       class="form-control"
                                       name="valor_<?php echo $i; ?>"
                                       id="valor_<?php echo $i; ?>_e"
                                       value="<?= $valorPago; ?>">
                            </div>

                            <div class="col-md-4 mb-3">
                                <label class="form-label" for="fecha_pago_<?php echo $i; ?>_e">
                                    Pago efectuado en:
                                </label>
                                <input type="date"
                                       class="form-control"
                                       name="fecha_pago_<?php echo $i; ?>"
                                       id="fecha_pago_<?php echo $i; ?>_e"
                                       value="<?= $fechaPago; ?>">
                            </div>
                        </div>
                    <?php } ?>
                </div>
            </div>
        </div>
    </div>
</form>
