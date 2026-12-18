<?php
require_once "../includes/conex.php";

$conexion = new mysqli(BD_HOST, BD_USER, BD_PSW, BD_NAME);
if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}
mysqli_set_charset($conexion, "utf8");

$sqlFp = "SELECT * FROM formas_pago";
$resultadoFp = $conexion->query($sqlFp);

$sqlTc = "SELECT * FROM tipos_cliente";
$resultadoTc = $conexion->query($sqlTc);

$sqlIva = "SELECT * FROM tipos_iva";
$resultadoIva = $conexion->query($sqlIva);
?>
<form enctype="multipart/form-data" id="form_crear_cliente">
    <input type="hidden" name="contactos">
    <!-- Nav tabs -->
    <ul class="nav nav-tabs" id="myTab" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link active" id="datos-generales-tab" data-bs-toggle="tab"
                    data-bs-target="#datos-generales" type="button" role="tab" aria-controls="datos-generales"
                    aria-selected="true">GENERAL
            </button>
        </li>
        <li class="nav-item" role="presentation">
        <button class="nav-link" id="financieros-tab" data-bs-toggle="tab" data-bs-target="#financieros"
                    type="button" role="tab" aria-controls="financieros" aria-selected="false">FINANCIEROS
            </button>
        </li>
        <li class="nav-item" role="presentation">
        <button class="nav-link" id="otros-tab" data-bs-toggle="tab" data-bs-target="#otros"
                    type="button" role="tab" aria-controls="otros" aria-selected="false">OTROS DATOS
            </button>
        </li>
    </ul>
    <!-- Tab panes -->
    <div class="tab-content" id="myTabContent">
        <div class="tab-pane fade show active p-3" id="datos-generales" role="tabpanel"
             aria-labelledby="datos-generales-tab">
            <div class="row mb-3">
                <div class="col-md-12 mb-3">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" value="s" id="cliente_credito"
                               name="cliente_credito">
                        <label class="form-check-label" for="cliente_credito">
                            Cliente de crédito
                        </label>
                    </div>
                </div>
                <div class="col-md-6 mb-3">
                    <label for="nombre_fiscal" class="form-label">Nombre fiscal <span
                                class="required">* </span>:</label>
                    <input type="text" class="form-control" id="nombre_fiscal" name="nombre_fiscal">
                </div>
                <div class="col-md-6 mb-3">
                    <label for="nombre_comercial" class="form-label">Nombre comercial:</label>
                    <input type="text" class="form-control" id="nombre_comercial" name="nombre_comercial">
                </div>
                <div class="col-md-4 mb-3">
                    <label for="cif" class="form-label">CIF <span class="required">* </span>:</label>
                    <input type="text" class="form-control" id="cif" name="cif">
                </div>
                <div class="col-md-4 mb-3">
                    <label for="select-tipo" class="form-label">Tipo:</label>
                    <select class="form-select" id="select-tipo" name="tipo_cliente" data-placeholder="Elija un tipo">
                    </select>
                </div>
                <div class="col-md-4 mb-3">
                    <label for="select-subtipo" class="form-label">Sub tipo:</label>
                    <select class="form-select" id="select-subtipo" name="subtipo_cliente" data-placeholder="Elija un subtipo">
                    </select>
                </div>
                <div class="col-md-4 mb-3">
                    <label for="cp" class="form-label">CP:</label>
                    <input type="text" class="form-control" id="cp" name="cp">
                </div>
                <div class="col-md-8 mb-3">
                    <label for="direccion" class="form-label">Dirección:</label>
                    <input type="text" class="form-control" id="direccion" name="direccion">
                </div>
                <div class="col-md-6 mb-3">
                    <label for="poblacion" class="form-label">Población:</label>
                    <input type="text" class="form-control" id="poblacion" name="poblacion">
                </div>
                <div class="col-md-6 mb-3">
                    <label for="provincia" class="form-label">Provincia:</label>
                    <input type="text" class="form-control" id="provincia" name="provincia">
                </div>
                <div class="col-md-4 mb-4">
                    <label for="telefono" class="form-label">Teléfono:</label>
                    <input type="text" class="form-control" id="telefono" name="telefono">
                </div>
                <div class="col-md-4 mb-4">
                    <label for="movil" class="form-label">Móvil:</label>
                    <input type="text" class="form-control" id="movil" name="movil">
                </div>
                <div class="col-md-4 mb-4">
                    <label for="email" class="form-label">Email:</label>
                    <input type="text" class="form-control" id="email" name="email">
                </div>
                <div class="col-md-4 mb-4">
                    <label for="fecha_alta" class="form-label">Fecha alta:</label>
                    <input type="date" class="form-control" id="fecha_alta" name="fecha_alta" value="<?php echo date('Y-m-d'); ?>">
                </div>
                <div class="col-md-4 mb-4">
                    <label for="fax" class="form-label">FAX:</label>
                    <input type="text" class="form-control" id="fax" name="fax">
                </div>
                <div class="col-md-4 mb-4">
                    <label for="tarifa" class="form-label">Tarifa:</label>
                    <select class="form-select" id="tarifa" name="tarifa">
                        <option value="">SIN ASIGNAR</option>
                        <?php
                        for ($i = 1; $i <= 3; $i++) {
                            echo "<option value='" . $i . "'>" . $i . "</option>";
                        }
                        ?>
                    </select>
                </div>
            </div>
        </div>
        <div class="tab-pane fade p-3" id="financieros" role="tabpanel"
            aria-labelledby="financieros-tab">
            <div class="row mb-3">
                <div class="col-md-4 mb-3">
                    <label for="forma_pago" class="form-label">Forma de pago:</label>
                    <select class="form-select" id="forma_pago" name="forma_pago">
                        <option value="">SIN ASIGNAR</option>
                        <?php
                        while ($fila = $resultadoFp->fetch_assoc()) {
                            echo "<option value='" . $fila["forma_pago"] . "'>" . $fila["nombre"] . "</option>";
                        }
                        ?>
                    </select>
                </div>
                <div class="col-md-4 mb-3">
                    <label for="n_cuenta" class="form-label">Nº de cuenta:</label>
                    <div style="display: flex; gap: 5px">
                        <input type="text" class="form-control" name="banco1" size="4" maxlength="4"
                                style="width: 60px;" id="n_cuenta">
                        <input type="text" class="form-control" name="banco2" size="4" maxlength="4"
                                style="width: 60px;">
                        <input type="text" class="form-control" name="banco3" size="2" maxlength="2"
                                style="width: 45px;">
                        <input type="text" class="form-control" name="banco4" size="10" maxlength="10">
                    </div>
                </div>
                <div class="col-md-4 mb-3">
                    <label for="nom_banco" class="form-label">Banco:</label>
                    <input type="text" class="form-control" id="nom_banco" name="nom_banco">
                </div>
            </div>
        </div>
        <div class="tab-pane fade p-3" id="otros" role="tabpanel"
            aria-labelledby="otros-tab">
            <div class="row mb-3">
                <div class="col-md-12 mb-5">
                    <div class="container_contactos p-3">
                        <div class="row">
                            <div class="col-md-12 mb-3">
                                <h6>Contactos:</h6>
                            </div>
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
                            <div class="col-md-2 mb-3" style="margin-top: 2.0rem !important;">
                                <button class="btn btn-primary" onclick="addContacto(event, true)"><i
                                            class="fa fa-plus"></i>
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
                <div class="col-md-2 mb-5">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="exento_iva" name="exento_iva"
                               value="s">
                        <label class="form-check-label" for="exento_iva">
                            Exento IVA
                        </label>
                    </div>
                </div>
                <div class="col-md-2 mb-5">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="bloquear_ventas" name="bloquear_ventas"
                               value="s">
                        <label class="form-check-label" for="bloquear_ventas">
                            Bloq. ventas
                        </label>
                    </div>
                </div>
                <div class="col-md-2 mb-5">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="recargo" name="recargo"
                               value="si" onchange="excluirRecargoIvaIncluido(this, 'iva_inc_factura')">
                        <label class="form-check-label" for="recargo">
                            Recargo
                        </label>
                    </div>
                </div>
                <div class="col-md-2 mb-5">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="iva_inc_factura" name="iva_inc_factura"
                               value="s" onchange="excluirRecargoIvaIncluido(this, 'recargo')">
                        <label class="form-check-label" for="iva_inc_factura"
                               title="En los albaranes de este cliente se imprimen los precios con IVA incluido y solo el total">
                            Precios IVA incluido
                        </label>
                    </div>
                </div>
                <div class="col-md-2 mb-5">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="piso" name="piso"
                               value="si">
                        <label class="form-check-label" for="piso">
                            Facturar por obras
                        </label>
                    </div>
                </div>
                <div class="col-md-4 mb-5">
                    <div style="display: flex; align-items: center; gap: 10px;">
                        <b>Valorar ventas: </b>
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
                    <label for="iva" class="form-label">IVA:</label>
                    <div class="input-group mb-3">
                        <select class="form-select" id="iva" name="iva">
                            <?php
                            while ($row = $resultadoIva->fetch_array()) {
                                echo "<option value='" . $row['id_iva'] . "'>" . $row['valor'] . "</option>";
                            }
                            ?>
                        </select>
                        <label class="input-group-text" for="inputGroupSelect02"><i class="fa-solid fa-percent"></i></label>
                    </div>
                </div>
                <div class="col-md-3 mb-3">
                    <label for="dto_cli" class="form-label">Descuento:</label>
                    <div class="input-group mb-3">
                        <input type="text" class="form-control" id="dto_cli" name="dto_cli"
                               aria-describedby="basic-addon2" value="0">
                        <span class="input-group-text" id="basic-addon2"><i class="fa-solid fa-percent"></i></span>
                    </div>
                </div>
                <div class="col-md-3 mb-3">
                    <label for="tipo" class="form-label">Tipo fact.:</label>
                    <div class="input-group mb-3">
                        <input type="text" class="form-control" id="tipo" name="tipo"
                               aria-describedby="basic-addon2" value="0">
                        <span class="input-group-text" id="basic-addon2">Días</span>
                    </div>
                </div>
                <div class="col-md-3 mb-3">
                    <label for="credito" class="form-label">Crédito:</label>
                    <input type="text" class="form-control" id="credito" name="credito">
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
    </div>
</form>