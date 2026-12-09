<?php
require_once "includes/conex.php";

$conexion = new mysqli(BD_HOST, BD_USER, BD_PSW, BD_NAME);
if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}
mysqli_set_charset($conexion, "utf8");

$sqlFp = "SELECT * FROM formas_pago ORDER BY nombre";
$resultadoFp = $conexion->query($sqlFp);
?>
<form enctype="multipart/form-data" id="form_informe_facturasp2" action='informes/informe_facturasp2.php'
      target="_blank" method="post" style="overflow-x: hidden;">
    <div class="row">
        <div class="col-md-6 offset-3">
            <div class="card p-3">
                <h5 class="card-title">Informe de facturas recibidas</h5>
                <div class="row">
                    <div class="col-md-12" style="display: flex; gap: 20px">
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="tipoi" id="radioDefault1" value=""
                                   checked>
                            <label class="form-check-label" for="radioDefault1">
                                Fecha FRA
                            </label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="tipoi" id="radioDefault2" value="venc">
                            <label class="form-check-label" for="radioDefault2">
                                Fecha vcto.
                            </label>
                        </div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="fecha1" class="form-label">Desde<span class="required"> * </span>:</label>
                        <input type="date" class="form-control" id="fecha1" name="fecha1">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="fecha2" class="form-label">Hasta<span class="required"> * </span>:</label>
                        <input type="date" class="form-control" id="fecha2" name="fecha2">
                    </div>
                    <div class="col-md-8 mb-3">
                        <label for="select-proveedor" class="form-label">Proveedor:</label>
                        <select class="form-select" name="codigo" id="select-proveedor"
                                data-placeholder="Elija un proveedor">
                        </select>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label for="tipof" class="form-label">Forma de pago:</label>
                        <select id="tipof" name="fp" class="form-select">
                            <option value=''>Todas</option>
                            <?php
                            while ($fila = $resultadoFp->fetch_assoc()) {
                                echo "<option value='" . $fila["forma_pago"] . "'>" . $fila["nombre"] . "</option>";
                            }
                            ?>
                        </select>
                    </div>
                    <div class="col-md-12 text-center">
                        <button class="btn btn-primary" onclick="listar(event)">Listar</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</form>
<script>
    $(document).ready(function () {
        inicializarSelects();
    });

    function inicializarSelects() {
        var selectProveedor = $('#select-proveedor');

        selectProveedor.select2({
            theme: "bootstrap-5",
            width: $(this).data('width') ? $(this).data('width') : $(this).hasClass('w-100') ? '100%' : 'style',
            placeholder: $(this).data('placeholder'),
            allowClear: true,
            ajax: {
                url: 'proveedores/acciones/select2_proveedores.php',
                dataType: 'json',
                delay: 250,
                data: function (params) {
                    return {
                        q: params.term
                    };
                },
                processResults: function (data) {
                    return {
                        results: data
                    };
                },
                cache: true
            }
        });
    }

    function listar(e) {
        e.preventDefault();

        if ($('#fecha1').val() !== '' && $('#fecha2').val() !== '') {
            $('#form_informe_facturasp2').submit();
        } else {
            Swal.fire({
                title: 'Rellene los campos obligatorios.',
                icon: 'error',
                confirmButtonText: 'Cerrar'
            });
        }
    }
</script>