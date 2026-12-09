<?php
require_once "../includes/conex.php";

$conexion = new mysqli(BD_HOST, BD_USER, BD_PSW, BD_NAME);
if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}
mysqli_set_charset($conexion, "utf8");

$sql = "SELECT * FROM formas_pago";
$resultado = $conexion->query($sql);
?>
<form enctype="multipart/form-data" id="form_crear_proveedor">
    <input type="hidden" name="contactos">
    <ul class="nav nav-tabs" id="myTab" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link active" id="datos-generales-tab" data-bs-toggle="tab"
                data-bs-target="#datos-generales" type="button" role="tab" aria-controls="datos-generales"
                aria-selected="true">GENERAL
            </button>
        </li>
        <!-- <li class="nav-item" role="presentation">
            <button class="nav-link" id="contactos-tab" data-bs-toggle="tab" data-bs-target="#contactos"
                type="button" role="tab" aria-controls="contactos" aria-selected="false">CONTACTOS
            </button>
        </li> -->
    </ul>
    <div class="tab-content" id="myTabContent">
        <div class="tab-pane fade show active p-3" id="datos-generales" role="tabpanel" aria-labelledby="datos-generales-tab">
            <div class="row mb-3">
                <div class="col-md-4 mb-3">
                    <label for="nombre_fiscal" class="form-label">Nombre fiscal <span class="required">* </span>:</label>
                    <input type="text" class="form-control" id="nombre_fiscal" name="nombre_fiscal">
                </div>
                <div class="col-md-4 mb-3">
                    <label for="nombre_comercial" class="form-label">Nombre comercial:</label>
                    <input type="text" class="form-control" id="nombre_comercial" name="nombre_comercial">
                </div>
                <div class="col-md-2 mb-3">
                    <label for="cif" class="form-label">CIF <span class="required">* </span>:</label>
                    <input type="text" class="form-control" id="cif" name="cif">
                </div>
                <div class="col-md-2 mb-3">
                    <label for="forma_pago" class="form-label">Forma de pago:</label>
                    <select class="form-select" id="forma_pago" name="forma_pago">
                        <?php
                        while ($fila = $resultado->fetch_assoc()) {
                            echo "<option value='" . $fila["forma_pago"] . "'>" . $fila["nombre"] . "</option>";
                        }
                        ?>
                    </select>
                </div>
                <div class="col-md-2 mb-3" style="display:none">
                    <label for="cc" class="form-label">CC:</label>
                    <input type="text" class="form-control" id="cc" name="cc">
                </div>
                <div class="col-md-2 mb-3" style="display:none">
                    <label for="fecha" class="form-label">Fecha:</label>
                    <input type="date" class="form-control" id="fecha" name="fecha" value="<?php echo date('Y-m-d'); ?>" placeholder="dd/mm/YYYY">
                </div>
                <div class="col-md-2 mb-3">
                    <label for="cp" class="form-label">CP:</label>
                    <input type="text" class="form-control" id="cp" name="cp">
                </div>
                <div class="col-md-6 mb-3">
                    <label for="direccion" class="form-label">Dirección:</label>
                    <input type="text" class="form-control" id="direccion" name="direccion">
                </div>
                <div class="col-md-3 mb-3">
                    <label for="poblacion" class="form-label">Población:</label>
                    <input type="text" class="form-control" id="poblacion" name="poblacion">
                </div>
                <div class="col-md-3 mb-3">
                    <label for="provincia" class="form-label">Provincia:</label>
                    <input type="text" class="form-control" id="provincia" name="provincia">
                </div>
                <div class="col-md-3 mb-4">
                    <label for="telefono" class="form-label">Teléfono:</label>
                    <input type="text" class="form-control" id="telefono" name="telefono">
                </div>
                <div class="col-md-3 mb-4">
                    <label for="fax" class="form-label">FAX:</label>
                    <input type="text" class="form-control" id="fax" name="fax">
                </div>
            </div>
            <div class="row mt-3 mb-3">
                <div class="col-md-3 mb-3">
                    <div class="form-check" style="display:none">
                        <input class="form-check-input" type="checkbox" id="bloquear_compras" name="bloquear_compras"
                            value="s">
                        <label class="form-check-label" for="bloquear_compras">
                            Bloq. compra
                        </label>
                    </div>
                </div>
                <div class="col-md-3 mb-3">
                    <div style="display: none; align-items: center; gap: 10px;">
                        <b>ACTIVO: </b>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="activo" id="activo" value="s" checked>
                            <label class="form-check-label" for="activo">
                                Si
                            </label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="activo" id="activo" value="n">
                            <label class="form-check-label" for="activo">
                                No
                            </label>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 mb-3">
                    <label for="banco" class="form-label">Cuenta banco:</label>
                    <input type="text" class="form-control" id="banco" name="banco">
                </div>
                <div class="col-md-3 mb-3" style="display:none">
                    <label for="dto_articulo" class="form-label">Descuentos en artículos:</label>
                    <div class="input-group mb-3">
                        <input type="text" class="form-control" id="dto_articulo" name="dto_articulo"
                            aria-describedby="basic-addon2" value="0">
                        <span class="input-group-text" id="basic-addon2"><i class="fa-solid fa-percent"></i></span>
                    </div>
                </div>
                <div class="col-md-6 mb-3">
                    <label for="avisos" class="form-label">Aviso:</label>
                    <textarea class="form-control" id="avisos" name="avisos" rows="3"></textarea>
                </div>
                <div class="col-md-6">
                    <label for="obs" class="form-label">Observaciones:</label>
                    <textarea class="form-control" id="obs" name="obs" rows="3"></textarea>
                </div>
            </div>
        </div>
        <div class="tab-content" id="myTabContent">
            <div class="tab-pane fade p-3" id="contactos" role="tabpanel" aria-labelledby="contactos-tab">
                <div class="p-3">
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label for="nombre_contacto" class="form-label">Nombre:</label>
                            <input type="text" class="form-control" id="nombre_contacto">
                        </div>
                        <div class="col-md-3 mb-3">
                            <label for="telefono_contacto" class="form-label">Teléfono:</label>
                            <input type="text" class="form-control" id="telefono_contacto">
                        </div>
                        <div class="col-md-3 mb-3">
                            <label for="email_contacto" class="form-label">Email:</label>
                            <input type="text" class="form-control" id="email_contacto">
                        </div>
                        <div class="col-md-2 mb-3" style="margin-top: 1.6rem !important;">
                            <button class="btn btn-primary" onclick="addContacto(event, true)"><i class="fa fa-plus"></i>
                            </button>
                        </div>
                        <div class="col-md-12 mb-5">
                            <div>
                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th scope="col">Nombre</th>
                                            <th scope="col">Teléfono</th>
                                            <th scope="col">Email</th>
                                            <th scope="col">Acciones</th>
                                        </tr>
                                    </thead>
                                    <tbody id="div_contactos"></tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</form>