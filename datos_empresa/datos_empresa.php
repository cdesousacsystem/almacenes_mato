<?php
include('includes/conex.php');

$conexion = new mysqli(BD_HOST, BD_USER, BD_PSW, BD_NAME);
if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}
mysqli_set_charset($conexion, "utf8");

$sql = "SELECT * FROM generales";
$result = $conexion->query($sql);
$fila = $result->fetch_array();
?>

<div class="card" style="width: 70%; margin: 0 auto;">
    <div class="card-header">
        <h4><i class="fa-solid fa-clipboard"></i>&nbsp;Datos Empresa</h4>
    </div>
    <div class="card-body">
        <form enctype="multipart/form-data" id="form_datos_empresa">
            <div class="row mb-3">
                <div class="col-md-3">
                    <label for="ejercicio" class="form-label">Ejercicio:</label>
                    <input type="text" class="form-control" id="ejercicio" name="ejercicio"
                           value="<?php echo $fila['ejercicio']; ?>">
                </div>
            </div>
            <div class="row">
                <div class="col-6 mb-3">
                    <label for="nombre_comercial" class="form-label">Nombre comercial:</label>
                    <input type="text" class="form-control" id="nombre_comercial" name="nombre_comercial"
                           value="<?php echo $fila['nombre_comercial']; ?>">
                </div>
                <div class="col-6 mb-3">
                    <label for="nombre_fiscal" class="form-label">Nombre fiscal:</label>
                    <input type="text" class="form-control" id="nombre_fiscal" name="nombre_fiscal"
                           value="<?php echo $fila['nombre_fiscal']; ?>">
                </div>
                <div class="col-6 mb-3">
                    <label for="cif" class="form-label">CIF:</label>
                    <input type="text" class="form-control" id="cif" name="cif" value="<?php echo $fila['cif']; ?>">
                </div>
                <div class="col-6 mb-3">
                    <label for="iban" class="form-label">IBAN:</label>
                    <input type="text" class="form-control" id="iban" name="iban" value="<?php echo $fila['iban']; ?>">
                </div>
                <div class="col-6 mb-3">
                    <label for="direccion" class="form-label">Dirección:</label>
                    <input type="text" class="form-control" id="direccion" name="direccion"
                           value="<?php echo $fila['direccion']; ?>">
                </div>
                <div class="col-4 mb-3">
                    <label for="cp" class="form-label">CP:</label>
                    <input type="text" class="form-control" id="cp" name="cp" value="<?php echo $fila['cp']; ?>">
                </div>
                <div class="col-6 mb-3">
                    <label for="provincia" class="form-label">Provincia:</label>
                    <input type="text" class="form-control" id="provincia" name="provincia"
                           value="<?php echo $fila['provincia']; ?>">
                </div>
                <div class="col-6 mb-3">
                    <label for="poblacion" class="form-label">Población:</label>
                    <input type="text" class="form-control" id="poblacion" name="poblacion"
                           value="<?php echo $fila['poblacion']; ?>">
                </div>
                <div class="col-6 mb-3">
                    <label for="telefono" class="form-label">Teléfono:</label>
                    <input type="text" class="form-control" id="telefono" name="telefono"
                           value="<?php echo $fila['telefono']; ?>">
                </div>
                <div class="col-6 mb-3">
                    <label for="movil" class="form-label">Móvil:</label>
                    <input type="text" class="form-control" id="movil" name="movil"
                           value="<?php echo $fila['movil']; ?>">
                </div>
                <div class="col-6 mb-3">
                    <label for="fax" class="form-label">Fax:</label>
                    <input type="text" class="form-control" id="fax" name="fax" value="<?php echo $fila['fax']; ?>">
                </div>
                <div class="col-6 mb-3"></div>
                <div class="col-6 mb-3">
                    <label for="web" class="form-label">Web:</label>
                    <input type="text" class="form-control" id="web" name="web" value="<?php echo $fila['web']; ?>">
                </div>
                <div class="col-6 mb-3">
                    <label for="email" class="form-label">Email:</label>
                    <input type="text" class="form-control" id="email" name="email"
                           value="<?php echo $fila['email']; ?>">
                </div>
                <div class="col-3 mb-3">
                    <label for="iva" class="form-label">IVA actual:</label>
                    <div class="input-group mb-3">
                        <input type="text" class="form-control" id="iva" name="iva"
                               value="<?php echo $fila['session_iva']; ?>" aria-describedby="basic-addon2">
                        <span class="input-group-text" id="basic-addon2"><i class="fa-solid fa-percent"></i></span>
                    </div>
                </div>
            </div>
        </form>
    </div>
    <div class="card-footer text-center">
        <button class="btn btn-success btn-lg" onclick="guardarDatos(event)"><i class="fa-solid fa-floppy-disk"></i>&nbsp;Guardar</button>
    </div>
</div>

<script>
    function guardarDatos(e) {
        e.preventDefault();

        // Obtener el formulario
        var form = document.getElementById('form_datos_empresa');

        // Crear un nuevo objeto FormData
        var formData = new FormData(form);

        $.ajax({
            url: 'datos_empresa/acciones/guardar_datos.php',
            method: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function (resp) {
                Swal.fire({
                    title: '¡Datos guardados correctamente!',
                    icon: 'success',
                    confirmButtonText: 'Ok!'
                });
            }
        });
    }
</script>