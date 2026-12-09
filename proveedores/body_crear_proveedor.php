<?php
require_once "../includes/conex.php";

$conexion = new mysqli(BD_HOST, BD_USER, BD_PSW, BD_NAME);
if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}
mysqli_set_charset($conexion, "utf8");

$sql = "SELECT * FROM formas_pago ORDER BY nombre";
$resultado = $conexion->query($sql);
?>
<form enctype="multipart/form-data" id="form_crear_proveedor">
    <input type="hidden" name="contactos">
    <ul class="nav nav-tabs" id="myTab" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link active" id="datos-generales-tab" data-bs-toggle="tab"
                    data-bs-target="#datos-generales" type="button" role="tab" aria-controls="datos-generales"
                    aria-selected="true">OFICINA
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="datos-almacen-tab" data-bs-toggle="tab"
                    data-bs-target="#datos-almacen" type="button" role="tab" aria-controls="datos-almacen"
                    aria-selected="true">ALMACEN
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="contactos-tab" data-bs-toggle="tab" data-bs-target="#contactos"
                    type="button" role="tab" aria-controls="contactos" aria-selected="false">CONTACTOS
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="comercial-tab" data-bs-toggle="tab" data-bs-target="#comercial"
                    type="button" role="tab" aria-controls="contactos" aria-selected="false">COMERCIAL
            </button>
        </li>
    </ul>
    <div class="tab-content" id="myTabContent">
        <div class="tab-pane fade show active p-3" id="datos-generales" role="tabpanel"
             aria-labelledby="datos-generales-tab">
            <div class="row">
                <div class="col-md-2 mb-3">
                    <label for="numero_proveedor" class="form-label">Número proveedor:</label>
                    <input type="number" class="form-control" id="numero_proveedor" name="numero_proveedor">
                </div>
                <div class="col-md-3 mb-3">
                    <label for="nombre_fiscal" class="form-label">Nombre fiscal <span
                                class="required">* </span>:</label>
                    <input type="text" class="form-control" id="nombre_fiscal" name="nombre_fiscal">
                </div>
                <div class="col-md-3 mb-3">
                    <label for="subtitular" class="form-label">Subtitular:</label>
                    <input type="text" class="form-control" id="subtitular" name="subtitular">
                </div>
                <div class="col-md-2 mb-3">
                    <label for="cif" class="form-label">CIF <span class="required">* </span>:</label>
                    <input type="text" class="form-control" id="cif" name="cif">
                </div>
                <div class="col-md-2 mb-3" style="margin-top: 1.6rem !important;">
                    <div style="display: flex; align-items: center; gap: 10px;">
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
                <div class="col-md-2 mb-3">
                    <label for="cp" class="form-label">CP:</label>
                    <input type="text" class="form-control" id="cp" name="cp">
                </div>
                <div class="col-md-3 mb-3">
                    <label for="poblacion" class="form-label">Población:</label>
                    <input type="text" class="form-control" id="poblacion" name="poblacion">
                </div>
                <div class="col-md-3 mb-3">
                    <label for="provincia" class="form-label">Provincia:</label>
                    <input type="text" class="form-control" id="provincia" name="provincia">
                </div>
                <div class="col-md-4 mb-3">
                    <label for="direccion" class="form-label">Dirección:</label>
                    <input type="text" class="form-control" id="direccion" name="direccion">
                </div>
                <div class="col-md-2 mb-3">
                    <label for="telefono1" class="form-label">Teléfono 1:</label>
                    <input type="text" class="form-control" id="telefono1" name="telefono1">
                </div>
                <div class="col-md-2 mb-3">
                    <label for="telefono2" class="form-label">Teléfono 2:</label>
                    <input type="text" class="form-control" id="telefono2" name="telefono2">
                </div>
                <div class="col-md-3 mb-3">
                    <label for="email" class="form-label">Correo electrónico:</label>
                    <input type="text" class="form-control" id="email" name="email">
                </div>
                <div class="col-md-3 mb-3">
                    <label for="fax" class="form-label">FAX:</label>
                    <input type="text" class="form-control" id="fax" name="fax">
                </div>
                <div class="col-md-2 mb-3">
                    <label for="web" class="form-label">WEB:</label>
                    <input type="text" class="form-control" id="web" name="web">
                </div>
                <div class="col-md-12">
                    <label for="obs" class="form-label">Observaciones:</label>
                    <textarea class="form-control" id="obs" name="obs" rows="3"></textarea>
                </div>
            </div>
        </div>
        <div class="tab-pane fade p-3" id="datos-almacen" role="tabpanel" aria-labelledby="datos-almacen-tab">
            <div class="row">
                <div class="col-md-2 mb-3">
                    <label for="cp_almacen" class="form-label">CP:</label>
                    <input type="text" class="form-control" id="cp_almacen" name="cp_almacen">
                </div>
                <div class="col-md-3 mb-3">
                    <label for="poblacion_almacen" class="form-label">Población:</label>
                    <input type="text" class="form-control" id="poblacion_almacen" name="poblacion_almacen">
                </div>
                <div class="col-md-3 mb-3">
                    <label for="provincia_almacen" class="form-label">Provincia:</label>
                    <input type="text" class="form-control" id="provincia_almacen" name="provincia_almacen">
                </div>
                <div class="col-md-4 mb-3">
                    <label for="direccion_almacen" class="form-label">Dirección:</label>
                    <input type="text" class="form-control" id="direccion_almacen" name="direccion_almacen">
                </div>
                <div class="col-md-2 mb-3">
                    <label for="telefono1_almacen" class="form-label">Teléfono 1:</label>
                    <input type="text" class="form-control" id="telefono1_almacen" name="telefono1_almacen">
                </div>
                <div class="col-md-2 mb-3">
                    <label for="telefono2_almacen" class="form-label">Teléfono 2:</label>
                    <input type="text" class="form-control" id="telefono2_almacen" name="telefono2_almacen">
                </div>
                <div class="col-md-3 mb-3">
                    <label for="email_almacen" class="form-label">Correo electrónico:</label>
                    <input type="text" class="form-control" id="email_almacen" name="email_almacen">
                </div>
                <div class="col-md-3 mb-3">
                    <label for="fax_almacen" class="form-label">FAX:</label>
                    <input type="text" class="form-control" id="fax_almacen" name="fax_almacen">
                </div>
                <div class="col-md-2 mb-3">
                    <label for="web_almacen" class="form-label">WEB:</label>
                    <input type="text" class="form-control" id="web_almacen" name="web_almacen">
                </div>
            </div>
        </div>
        <div class="tab-pane fade p-3" id="contactos" role="tabpanel" aria-labelledby="contactos-tab">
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
        <div class="tab-pane fade p-3" id="comercial" role="tabpanel" aria-labelledby="comercial-tab">
            <div class="row">
                <div class="col-md-3 mb-3">
                    <label for="forma_pago" class="form-label">Forma de pago:</label>
                    <select class="form-select" id="forma_pago" name="forma_pago">
                        <option value="">SIN ASIGNAR</option>
                        <?php
                        while ($fila = $resultado->fetch_assoc()) {
                            echo "<option value='" . $fila["forma_pago"] . "'>" . $fila["nombre"] . "</option>";
                        }
                        ?>
                    </select>
                </div>
                <div class="col-md-3 mb-3">
                    <label for="cc" class="form-label">Cuenta contable Acreedor:</label>
                    <input type="text" class="form-control" id="cc" name="cc">
                </div>
                <div class="col-md-3 mb-3">
                    <label for="cc_gasto" class="form-label">Cuenta contable Gasto:</label>
                    <input type="text" class="form-control" id="cc_gasto" name="cc_gasto">
                </div>
                <div class="col-md-3 mb-3" style="margin-top: 1.6rem !important;">
                    <div style="display: flex; align-items: center; gap: 10px;">
                        <b>Retención IRPF: </b>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="ret_irpf" id="ret_irpf" value="1">
                            <label class="form-check-label" for="ret_irpf">
                                Si
                            </label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="ret_irpf" id="ret_irpf" value="0"
                                   checked>
                            <label class="form-check-label" for="ret_irpf">
                                No
                            </label>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-3">
                    <label for="banco" class="form-label">Banco:</label>
                    <input type="text" class="form-control" id="banco" name="banco">
                </div>
                <div class="col-md-4 mb-3">
                    <label for="bic" class="form-label">BIC:</label>
                    <input type="text" class="form-control" id="bic" name="bic">
                </div>
                <div class="col-md-4 mb-3">
                    <label for="cuenta_pago" class="form-label">Cuenta pago:</label>
                    <div style="display: flex; gap: 5px">
                        <input type="text" class="form-control" name="cuenta_pago1" size="4" maxlength="4"
                               style="width: 60px;" id="cuenta_pago">
                        <input type="text" class="form-control" name="cuenta_pago2" size="4" maxlength="4"
                               style="width: 60px;">
                        <input type="text" class="form-control" name="cuenta_pago3" size="4" maxlength="4"
                               style="width: 60px;">
                        <input type="text" class="form-control" name="cuenta_pago4" size="2" maxlength="2"
                               style="width: 45px;">
                        <input type="text" class="form-control" name="cuenta_pago5" size="10" maxlength="10">
                    </div>
                </div>
            </div>
        </div>
    </div>
</form>