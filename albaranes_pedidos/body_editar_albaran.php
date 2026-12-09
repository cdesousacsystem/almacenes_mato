<?php
require_once "../includes/conex.php";

$conexion = new mysqli(BD_HOST, BD_USER, BD_PSW, BD_NAME);
if ($conexion->connect_error) {
    die("Error de conexion: " . $conexion->connect_error);
}
mysqli_set_charset($conexion, "utf8");

$idAlbaran = $_REQUEST["id_albaran"] ?? 0;
$sql = "SELECT * FROM albaranes_pedidos WHERE id = ?";
$stmt = $conexion->prepare($sql);
$stmt->bind_param("i", $idAlbaran);
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_array();

$stmt->close();
$conexion->close();
$estado = "abierto";
?>
<form enctype="multipart/form-data" id="form_editar_albaran_pedido">
    <input type="hidden" id="id_albaran" name="id_albaran"
           value="<?php echo htmlspecialchars($idAlbaran, ENT_QUOTES, 'UTF-8'); ?>">
    <input type="hidden" id="codigo_proveedor" value="<?= $row['codigo_proveedor'] ?>">
    <input type="hidden" id="tipo_documento" value="albaran_pedido">
    <input type="hidden" id="id_documento" value="<?= $idAlbaran ?>">
    <div class="card p-3">
        <div class="row">
            <div class="col-md-4">
                <label for="select-proveedor-2_e" class="form-label">Proveedor <span class="required">*</span>:</label>
                <select class="form-select" id="select-proveedor-2_e" name="proveedor"
                        data-placeholder="Busque un proveedor"></select>
            </div>
            <div class="col-md-4">
                <label for="numero_albaran_e" class="form-label">Numero <span class="required">* </span>:</label>
                <input type="text" class="form-control" id="numero_albaran_e" name="numero_albaran"
                       value="<?php echo htmlspecialchars($row['numero_albaran'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">
            </div>
            <div class="col-md-4">
                <label for="fecha_e" class="form-label">Fecha <span class="required">* </span>:</label>
                <input type="date" class="form-control" id="fecha_e" name="fecha"
                       value="<?php echo htmlspecialchars($row['fecha'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">
            </div>
        </div>
        <!-- Tab panes -->
        <div class="tab-content" id="myTabContent">
            <input type="hidden" name="detalles" id="detalles">
            <div class="accordion-body">
                <?php include "../detalles/vista_detalles_pedidos_editar.php"; ?>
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
                    <div class="d-flex align-items-center gap-3 border-top mt-2 pt-3">
                        <label for="tot10_e" class="form-label mb-0 flex-grow-1 fw-bold">TOTAL</label>
                        <input type="number" class="form-control text-end fw-bold bg-white" id="tot10_e" name="total"
                               readonly>
                    </div>
                </div>
            </div>
        </div>
    </div>
</form>
