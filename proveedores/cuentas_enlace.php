<?php
require_once "includes/conex.php";
$conexion = new mysqli(BD_HOST, BD_USER, BD_PSW, BD_NAME);
if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}
mysqli_set_charset($conexion, "utf8");

$sql = "SELECT * FROM cuentas_enlace_proveedor ORDER BY id LIMIT 1";
$resultado = $conexion->query($sql);
$cuenta = $resultado->fetch_array();
?>
<div class="card">
    <form enctype="multipart/form-data" id="form_enlaces_contabilidad_proveedor">
        <div class="card-body">
            <div style="display: flex; justify-content: space-between">
                <h5 class="card-title">Cuentas de enlace a contabilidad</h5>
                <button class="btn btn-success" onclick="guardarDatos(event)"><i class="fa-solid fa-floppy-disk"></i>&nbsp;Guardar datos
                </button>
            </div>
            <div class="row">
                <div class="col-4">
                    <div class="row">
                        <div class="col-12 mt-2 mb-2">
                            <label for="compras" class="form-label">Compras:</label>
                            <input type="text" class="form-control" id="compras" name="compras" maxlength="10"
                                   placeholder="000.0.0000"
                                   value="<?php echo $cuenta['compras'] ?>">
                        </div>
                        <div class="col-12">
                            <hr>
                        </div>
                        <div class="col-12 mb-2">
                            <label for="descuentos" class="form-label">Descuentos:</label>
                            <input type="text" class="form-control" id="descuentos" name="descuentos" maxlength="10"
                                   placeholder="000.0.0000"
                                   value="<?php echo $cuenta['descuentos'] ?>">
                        </div>
                        <div class="col-12">
                            <hr>
                        </div>
                        <div class="col-12 mb-2">
                            <label for="portes" class="form-label">Portes:</label>
                            <input type="text" class="form-control" id="portes" name="portes" maxlength="10"
                                   placeholder="000.0.0000"
                                   value="<?php echo $cuenta['portes'] ?>">
                        </div>
                        <div class="col-12 mb-2">
                            <label for="cargos" class="form-label">Cargos:</label>
                            <input type="text" class="form-control" id="cargos" name="cargos" maxlength="10"
                                   placeholder="000.0.0000"
                                   value="<?php echo $cuenta['cargos'] ?>">
                        </div>
                        <div class="col-12 mb-2">
                            <label for="punto_verde" class="form-label">Punto Verde:</label>
                            <input type="text" class="form-control" id="punto_verde" name="punto_verde" maxlength="10"
                                   placeholder="000.0.0000"
                                   value="<?php echo $cuenta['punto_verde'] ?>">
                        </div>
                        <div class="col-12">
                            <hr>
                        </div>
                        <div class="col-12 mb-2">
                            <label for="caja" class="form-label">Caja:</label>
                            <input type="text" class="form-control" id="caja" name="caja" maxlength="10"
                                   placeholder="000.0.0000"
                                   value="<?php echo $cuenta['caja'] ?>">
                        </div>
                        <div class="col-12">
                            <hr>
                        </div>
                        <div class="col-12">
                            <label for="ret_irpf" class="form-label">Retención IRPF:</label>
                            <input type="text" class="form-control" id="ret_irpf" name="ret_irpf" maxlength="10"
                                   placeholder="000.0.0000"
                                   value="<?php echo $cuenta['ret_irpf'] ?>">
                        </div>
                    </div>
                </div>
                <div class="col-4">
                    <div class="row">
                        <div class="col-12 mb-2">
                            <h6>Cuentas IVA Soportado:</h6>
                        </div>
                        <div class="col-12 mb-2">
                            <label for="reducido" class="form-label">Reducido:</label>
                            <input type="text" class="form-control" id="reducido" name="reducido" maxlength="10"
                                   placeholder="000.0.0000"
                                   value="<?php echo $cuenta['reducido'] ?>">
                        </div>
                        <div class="col-12 mb-2">
                            <label for="normal" class="form-label">Normal:</label>
                            <input type="text" class="form-control" id="normal" name="normal" maxlength="10"
                                   placeholder="000.0.0000"
                                   value="<?php echo $cuenta['normal'] ?>">
                        </div>
                        <div class="col-12 mb-2">
                            <label for="super_reducido" class="form-label">Superreducido:</label>
                            <input type="text" class="form-control" id="super_reducido" name="super_reducido"
                                   maxlength="10"
                                   placeholder="000.0.0000"
                                   value="<?php echo $cuenta['super_reducido'] ?>">
                        </div>
                        <div class="col-12 mb-2">
                            <label for="agricola" class="form-label">Agrícola:</label>
                            <input type="text" class="form-control" id="agricola" name="agricola" maxlength="10"
                                   placeholder="000.0.0000"
                                   value="<?php echo $cuenta['agricola'] ?>">
                        </div>
                        <div class="col-12">
                            <label for="iva_5" class="form-label">IVA 5:</label>
                            <input type="text" class="form-control" id="iva_5" name="iva_5" maxlength="10"
                                   placeholder="000.0.0000"
                                   value="<?php echo $cuenta['iva_5'] ?>">
                        </div>
                    </div>
                </div>
                <div class="col-4">
                    <div class="row">
                        <div class="col-12 mb-2">
                            <h6>Cuentas Recargo Equivalencia Soportado:</h6>
                        </div>
                        <div class="col-12 mb-2">
                            <label for="reducido_2" class="form-label">Reducido:</label>
                            <input type="text" class="form-control" id="reducido_2" name="reducido_2" maxlength="10"
                                   placeholder="000.0.0000"
                                   value="<?php echo $cuenta['reducido_2'] ?>">
                        </div>
                        <div class="col-12 mb-2">
                            <label for="normal_2" class="form-label">Normal:</label>
                            <input type="text" class="form-control" id="normal_2" name="normal_2" maxlength="10"
                                   placeholder="000.0.0000"
                                   value="<?php echo $cuenta['normal_2'] ?>">
                        </div>
                        <div class="col-12 mb-2">
                            <label for="super_reducido_2" class="form-label">Superreducido:</label>
                            <input type="text" class="form-control" id="super_reducido_2" name="super_reducido_2"
                                   maxlength="10"
                                   placeholder="000.0.0000"
                                   value="<?php echo $cuenta['super_reducido_2'] ?>">
                        </div>
                        <div class="col-12 mb-2">
                            <label for="agricola_2" class="form-label">Agrícola:</label>
                            <input type="text" class="form-control" id="agricola_2" name="agricola_2" maxlength="10"
                                   placeholder="000.0.0000"
                                   value="<?php echo $cuenta['agricola_2'] ?>">
                        </div>
                        <div class="col-12">
                            <label for="rec_eq_5" class="form-label">Recargo Equivalencia 5:</label>
                            <input type="text" class="form-control" id="rec_eq_5" name="rec_eq_5" maxlength="10"
                                   placeholder="000.0.0000"
                                   value="<?php echo $cuenta['rec_eq_5'] ?>">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>
<script>
    function guardarDatos(e) {
        e.preventDefault();

        // Obtener el formulario
        var form = document.getElementById('form_enlaces_contabilidad_proveedor');

        // Crear un nuevo objeto FormData
        var formData = new FormData(form);

        $.ajax({
            url: 'proveedores/acciones/guardar_cuentas_contables.php',
            method: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function (resp) {
                let data = JSON.parse(resp);

                if (data.success) {
                    Swal.fire({
                        title: '¡Datos guardados correctamente!',
                        icon: 'success',
                        confirmButtonText: 'Ok!'
                    });
                    setTimeout(function () {
                        window.location.reload();
                    }, 1000)
                } else {
                    Swal.fire({
                        title: 'Ocurrio un error',
                        text: data.message,
                        icon: 'error',
                        confirmButtonText: 'Cerrar'
                    })
                }
            }
        });
    }
</script>