<?php
require_once "../includes/conex.php";

$conexion = new mysqli(BD_HOST, BD_USER, BD_PSW, BD_NAME);
if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}
mysqli_set_charset($conexion, "utf8");

$id = $_REQUEST["id_factura"];
$sql = "SELECT * FROM pagos_facturas_proveedor WHERE id = '$id'";
$result = $conexion->query($sql);
$row = $result->fetch_array();

$pagosPendientes = [];
$totalPendiente = 0;

for ($i = 1; $i <= 6; $i++) {
    $campoContabilizado = 'contabilizado_' . $i;
    $campoFecha = 'fecha_pago_' . $i;
    $campoValor = 'valor_pago_' . $i;

    $valorPago = (float)$row[$campoValor];

    if ($row[$campoContabilizado] == 0 && $valorPago > 0) {
        $pagosPendientes[] = [
            'numero' => $i,
            'fecha' => $row[$campoFecha],
            'valor' => $valorPago
        ];
        $totalPendiente += $valorPago;
    }
}

$totalEfecto = (float)$row['total'];
$diferencia = $totalEfecto - $totalPendiente;
?>
<form enctype="multipart/form-data" id="form_generar_efectos">
    <input type="hidden" name="id" value="<?= $id; ?>">
    <input type="hidden" name="numero_factura" value="<?= $row['numero_factura']; ?>">
    <input type="hidden" id="id_proveedor_efecto" value="<?= $row['codigo_proveedor']; ?>">
    <div class="card p-3">
        <div class="row">
            <div class="col-md-4 mb-2">
                <label class="form-label" for="num_factura_e">Nº Factura:</label>
                <input type="text" class="form-control" id="num_factura_e"
                       value="<?= $row['numero_factura']; ?>" disabled>
            </div>
            <div class="col-md-8 mb-2">
                <label for="select-proveedor_efecto" class="form-label">Proveedor:</label>
                <select class="form-select" id="select-proveedor_efecto"
                        data-placeholder="Elija un proveedor" disabled>
                </select>
            </div>
            <div class="col-md-12 mb-2">
                <label class="form-label">Pagos pendientes:</label>
                <div style="overflow-x:auto;">
                    <table class="table table-striped table-sm mb-0">
                        <thead>
                        <tr>
                            <th style="width: 70px;">Marcar</th>
                            <th>Fecha pago</th>
                            <th class="text-end">Valor pago</th>
                        </tr>
                        </thead>
                        <tbody>
                        <?php if (count($pagosPendientes) > 0): ?>
                            <?php foreach ($pagosPendientes as $pago): ?>
                                <tr>
                                    <td>
                                        <input class="form-check-input pago-pendiente-check" type="checkbox"
                                               name="pagos_pendientes[]"
                                               value="<?= $pago['numero']; ?>"
                                               data-valor="<?= number_format($pago['valor'], 2, '.', ''); ?>"
                                               checked
                                               onchange="recalcularTotalesEfecto()">
                                    </td>
                                    <td>
                                        <input type="hidden" name="fecha_pago_<?= $pago['numero']; ?>"
                                               value="<?= $pago['fecha']; ?>">
                                        <?= $pago['fecha'] !== '0000-00-00' ? date('d/m/Y', strtotime($pago['fecha'])) : ''; ?>
                                    </td>
                                    <td class="text-end">
                                        <input type="hidden" name="valor_pago_<?= $pago['numero']; ?>"
                                               value="<?= number_format($pago['valor'], 2, '.', ''); ?>">
                                        <?= number_format($pago['valor'], 2, ',', '.'); ?> €
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="3" class="text-center text-muted">No hay pagos pendientes.</td>
                            </tr>
                        <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="col-md-4 mb-2">
                <label for="total_pendiente_pago" class="form-label">Total pendiente de pago:</label>
                <input type="number" class="form-control text-end" id="total_pendiente_pago"
                       name="total_pendiente_pago" value="<?= number_format($totalPendiente, 2, '.', ''); ?>"
                       readonly>
            </div>
            <div class="col-md-4 mb-2">
                <label for="total_efecto" class="form-label">Total del efecto:</label>
                <input type="number" class="form-control text-end" id="total_efecto"
                       name="total_efecto" value="<?= number_format($totalEfecto, 2, '.', ''); ?>"
                       readonly>
            </div>
            <div class="col-md-4 mb-2">
                <label for="diferencia_efecto" class="form-label">Diferencia:</label>
                <input type="number" class="form-control text-end" id="diferencia_efecto"
                       value="<?= number_format($diferencia, 2, '.', ''); ?>"
                       readonly>
            </div>
        </div>
    </div>
</form>
<script>
    function recalcularTotalesEfecto() {
        var totalPendiente = 0;
        var totalEfecto = parseFloat($('#total_efecto').val()) || 0;

        $('.pago-pendiente-check:checked').each(function () {
            totalPendiente += parseFloat($(this).data('valor')) || 0;
        });

        $('#total_pendiente_pago').val(totalPendiente.toFixed(2));
        $('#diferencia_efecto').val((totalEfecto - totalPendiente).toFixed(2));
    }
</script>
