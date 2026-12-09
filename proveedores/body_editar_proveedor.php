<?php
require_once "../includes/conex.php";
require_once "../includes/funciones.php";

$conexion = new mysqli(BD_HOST, BD_USER, BD_PSW, BD_NAME);
if ($conexion->connect_error) {
    die("Error de conexion: " . $conexion->connect_error);
}
mysqli_set_charset($conexion, "utf8");

$sql = "SELECT * FROM formas_pago ORDER BY nombre";
$resultado = $conexion->query($sql);

$idProveedor = $_REQUEST['id_proveedor'];
$sqlProv = "SELECT * FROM proveedores WHERE id = '$idProveedor'";
$reslutProv = $conexion->query($sqlProv);
$row = $reslutProv->fetch_array();

$checkActivoS = "";
$checkActivoN = "";
$checkRetIrpfS = "";
$checkRetIrpfN = "";

if ($row['activo'] == 's') {
    $checkActivoS = "checked";
} else {
    $checkActivoN = "checked";
}

if ($row['ret_irpf'] == '1') {
    $checkRetIrpfS = "checked";
} else {
    $checkRetIrpfN = "checked";
}

$cuentaPago = isset($row['cuenta_pago']) ? $row['cuenta_pago'] : '';
$cuentaPago1 = substr($cuentaPago, 0, 4);
$cuentaPago2 = substr($cuentaPago, 4, 4);
$cuentaPago3 = substr($cuentaPago, 8, 4);
$cuentaPago4 = substr($cuentaPago, 12, 2);
$cuentaPago5 = substr($cuentaPago, 14);

$sqlContactos = "SELECT * FROM contactos_prov WHERE codigo_proveedor = '$idProveedor'";
$resultContactos = mysqli_query($conexion, $sqlContactos);

$arrayContactos = array();

while ($contacto = mysqli_fetch_array($resultContactos)) {
    $itemContacto = [
        "id"       => $contacto['id_contacto'],
        "nombre"   => $contacto['nombre_contacto'],
        "telefono" => $contacto['telefono_contacto'],
        "email"    => $contacto['correo_contacto'],
    ];

    $arrayContactos[] = $itemContacto;
}

//ANADIMOS CONSULTA PARA OBTENER LOS ARTICULOS DEL PROVEEDOR
$sqlArticulos = "SELECT DISTINCT a.* 
                 FROM articulos a
                 INNER JOIN pedidos_det pd ON a.id_articulo = pd.id_articulo
                 INNER JOIN pedidos p ON pd.id_pedido = p.id_pedido
                 WHERE p.codigo_proveedor = '$idProveedor' AND p.estado = 'r'";
$resultArticulos = $conexion->query($sqlArticulos);

$htmlContent = '<form enctype="multipart/form-data" id="form_editar_proveedor">
    <input type="hidden" name="id_proveedor" value="' . $idProveedor . '">
    <input type="hidden" name="contactos">
    <ul class="nav nav-tabs" id="myTab" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link active" id="datos-generales-tab" data-bs-toggle="tab"
                    data-bs-target="#datos-generales_e" type="button" role="tab" aria-controls="datos-generales_e"
                    aria-selected="true">OFICINA
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="datos-almacen-tab" data-bs-toggle="tab"
                    data-bs-target="#datos-almacen_e" type="button" role="tab" aria-controls="datos-almacen_e"
                    aria-selected="false">ALMACEN
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="contactos-tab" data-bs-toggle="tab" data-bs-target="#contactos_e"
                    type="button" role="tab" aria-controls="contactos_e" aria-selected="false">CONTACTOS
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="comercial-tab" data-bs-toggle="tab" data-bs-target="#comercial_e"
                    type="button" role="tab" aria-controls="comercial_e" aria-selected="false">COMERCIAL
            </button>
        </li>
    </ul>
    <div class="tab-content" id="myTabContent">
        <div class="tab-pane fade show active p-3" id="datos-generales_e" role="tabpanel"
             aria-labelledby="datos-generales-tab">
            <div class="row">
                <div class="col-md-2 mb-3">
                    <label for="numero_proveedor_e" class="form-label">Número proveedor:</label>
                    <input type="number" class="form-control" id="numero_proveedor_e" name="numero_proveedor" value="' . $row['numero_proveedor'] . '">
                </div>
                <div class="col-md-3 mb-3">
                    <label for="nombre_fiscal_e" class="form-label">Nombre fiscal <span
                                class="required">* </span>:</label>
                    <input type="text" class="form-control" id="nombre_fiscal_e" name="nombre_fiscal" value="' . $row['nombre_fiscal'] . '">
                </div>
                <div class="col-md-3 mb-3">
                    <label for="subtitular_e" class="form-label">Subtitular:</label>
                    <input type="text" class="form-control" id="subtitular_e" name="subtitular" value="' . $row['subtitular'] . '">
                </div>
                <div class="col-md-2 mb-3">
                    <label for="cif_e" class="form-label">CIF <span class="required">* </span>:</label>
                    <input type="text" class="form-control" id="cif_e" name="cif" value="' . $row['cif'] . '">
                </div>
                <div class="col-md-2 mb-3" style="margin-top: 1.6rem !important;">
                    <div style="display: flex; align-items: center; gap: 10px;">
                        <b>ACTIVO: </b>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="activo" id="activo_s_e" value="s" ' . $checkActivoS . '>
                            <label class="form-check-label" for="activo_s_e">
                                Si
                            </label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="activo" id="activo_n_e" value="n" ' . $checkActivoN . '>
                            <label class="form-check-label" for="activo_n_e">
                                No
                            </label>
                        </div>
                    </div>
                </div>
                <div class="col-md-2 mb-3">
                    <label for="cp_e" class="form-label">CP:</label>
                    <input type="text" class="form-control" id="cp_e" name="cp" value="' . $row['cp'] . '">
                </div>
                <div class="col-md-3 mb-3">
                    <label for="poblacion_e" class="form-label">Poblacion:</label>
                    <input type="text" class="form-control" id="poblacion_e" name="poblacion" value="' . $row['poblacion'] . '">
                </div>
                <div class="col-md-3 mb-3">
                    <label for="provincia_e" class="form-label">Provincia:</label>
                    <input type="text" class="form-control" id="provincia_e" name="provincia" value="' . $row['provincia'] . '">
                </div>
                <div class="col-md-4 mb-3">
                    <label for="direccion_e" class="form-label">Direccion:</label>
                    <input type="text" class="form-control" id="direccion_e" name="direccion" value="' . $row['direccion'] . '">
                </div>
                <div class="col-md-2 mb-3">
                    <label for="telefono1_e" class="form-label">Telefono 1:</label>
                    <input type="text" class="form-control" id="telefono1_e" name="telefono1" value="' . $row['telefono1'] . '">
                </div>
                <div class="col-md-2 mb-3">
                    <label for="telefono2_e" class="form-label">Telefono 2:</label>
                    <input type="text" class="form-control" id="telefono2_e" name="telefono2" value="' . $row['telefono2'] . '">
                </div>
                <div class="col-md-3 mb-3">
                    <label for="email_e" class="form-label">Correo electronico:</label>
                    <input type="text" class="form-control" id="email_e" name="email" value="' . $row['email'] . '">
                </div>
                <div class="col-md-3 mb-3">
                    <label for="fax_e" class="form-label">FAX:</label>
                    <input type="text" class="form-control" id="fax_e" name="fax" value="' . $row['fax'] . '">
                </div>
                <div class="col-md-2 mb-3">
                    <label for="web_e" class="form-label">WEB:</label>
                    <input type="text" class="form-control" id="web_e" name="web" value="' . $row['web'] . '">
                </div>
                <div class="col-md-12">
                    <label for="obs_e" class="form-label">Observaciones:</label>
                    <textarea class="form-control" id="obs_e" name="obs" rows="3">' . $row['obs'] . '</textarea>
                </div>
            </div>
        </div>
        <div class="tab-pane fade p-3" id="datos-almacen_e" role="tabpanel" aria-labelledby="datos-almacen-tab">
            <div class="row">
                <div class="col-md-2 mb-3">
                    <label for="cp_almacen_e" class="form-label">CP:</label>
                    <input type="text" class="form-control" id="cp_almacen_e" name="cp_almacen" value="' . $row['cp_almacen'] . '">
                </div>
                <div class="col-md-3 mb-3">
                    <label for="poblacion_almacen_e" class="form-label">Poblacion:</label>
                    <input type="text" class="form-control" id="poblacion_almacen_e" name="poblacion_almacen" value="' . $row['poblacion_almacen'] . '">
                </div>
                <div class="col-md-3 mb-3">
                    <label for="provincia_almacen_e" class="form-label">Provincia:</label>
                    <input type="text" class="form-control" id="provincia_almacen_e" name="provincia_almacen" value="' . $row['provincia_almacen'] . '">
                </div>
                <div class="col-md-4 mb-3">
                    <label for="direccion_almacen_e" class="form-label">Direccion:</label>
                    <input type="text" class="form-control" id="direccion_almacen_e" name="direccion_almacen" value="' . $row['direccion_almacen'] . '">
                </div>
                <div class="col-md-2 mb-3">
                    <label for="telefono1_almacen_e" class="form-label">Telefono 1:</label>
                    <input type="text" class="form-control" id="telefono1_almacen_e" name="telefono1_almacen" value="' . $row['telefono1_almacen'] . '">
                </div>
                <div class="col-md-2 mb-3">
                    <label for="telefono2_almacen_e" class="form-label">Telefono 2:</label>
                    <input type="text" class="form-control" id="telefono2_almacen_e" name="telefono2_almacen" value="' . $row['telefono2_almacen'] . '">
                </div>
                <div class="col-md-3 mb-3">
                    <label for="email_almacen_e" class="form-label">Correo electronico:</label>
                    <input type="text" class="form-control" id="email_almacen_e" name="email_almacen" value="' . $row['email_almacen'] . '">
                </div>
                <div class="col-md-3 mb-3">
                    <label for="fax_almacen_e" class="form-label">FAX:</label>
                    <input type="text" class="form-control" id="fax_almacen_e" name="fax_almacen" value="' . $row['fax_almacen'] . '">
                </div>
                <div class="col-md-2 mb-3">
                    <label for="web_almacen_e" class="form-label">WEB:</label>
                    <input type="text" class="form-control" id="web_almacen_e" name="web_almacen" value="' . $row['web_almacen'] . '">
                </div>
            </div>
        </div>
        <div class="tab-pane fade p-3" id="contactos_e" role="tabpanel" aria-labelledby="contactos-tab">
            <div class="row">
                <div class="col-md-4 mb-3">
                    <label for="nombre_contacto_e" class="form-label">Nombre:</label>
                    <input type="text" class="form-control" id="nombre_contacto_e">
                </div>
                <div class="col-md-3 mb-3">
                    <label for="telefono_contacto_e" class="form-label">Telefono:</label>
                    <input type="text" class="form-control" id="telefono_contacto_e">
                </div>
                <div class="col-md-3 mb-3">
                    <label for="email_contacto_e" class="form-label">Email:</label>
                    <input type="text" class="form-control" id="email_contacto_e">
                </div>
                <div class="col-md-2 mb-3" style="margin-top: 1.6rem !important;">
                    <button class="btn btn-primary" onclick="addContacto(event, false)"><i class="fa fa-plus"></i>
                    </button>
                </div>
                <div class="col-md-12 mb-5">
                    <div>
                        <table class="table">
                            <thead>
                            <tr>
                                <th scope="col">Nombre</th>
                                <th scope="col">Telefono</th>
                                <th scope="col">Email</th>
                                <th scope="col">Acciones</th>
                            </tr>
                            </thead>
                            <tbody id="div_contactos_e"></tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        <div class="tab-pane fade p-3" id="comercial_e" role="tabpanel" aria-labelledby="comercial-tab">
            <div class="row">
                <div class="col-md-3 mb-3">
                    <label for="forma_pago_e" class="form-label">Forma de pago:</label>
                    <select class="form-select" id="forma_pago_e" name="forma_pago">
                        <option value="">SIN ASIGNAR</option>';

while ($fila = $resultado->fetch_assoc()) {
    $selected = "";
    if ($row["forma_pago"] == $fila["forma_pago"]) {
        $selected = "selected";
    }
    $htmlContent .= "<option value='" . $fila["forma_pago"] . "' $selected>" . $fila["nombre"] . "</option>";
}

$htmlContent .= '</select>
                </div>
                <div class="col-md-3 mb-3">
                    <label for="cc_e" class="form-label">Cuenta contable Acreedor:</label>
                    <input type="text" class="form-control" id="cc_e" name="cc" value="' . $row['cc'] . '">
                </div>
                <div class="col-md-3 mb-3">
                    <label for="cc_gasto_e" class="form-label">Cuenta contable Gasto:</label>
                    <input type="text" class="form-control" id="cc_gasto_e" name="cc_gasto" value="' . $row['cc_gasto'] . '">
                </div>
                <div class="col-md-3 mb-3" style="margin-top: 1.6rem !important;">
                    <div style="display: flex; align-items: center; gap: 10px;">
                        <b>Retencion IRPF: </b>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="ret_irpf" id="ret_irpf_s_e" value="1" ' . $checkRetIrpfS . '>
                            <label class="form-check-label" for="ret_irpf_s_e">
                                Si
                            </label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="ret_irpf" id="ret_irpf_n_e" value="0" ' . $checkRetIrpfN . '>
                            <label class="form-check-label" for="ret_irpf_n_e">
                                No
                            </label>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-3">
                    <label for="banco_e" class="form-label">Banco:</label>
                    <input type="text" class="form-control" id="banco_e" name="banco" value="' . $row['banco'] . '">
                </div>
                <div class="col-md-4 mb-3">
                    <label for="bic_e" class="form-label">BIC:</label>
                    <input type="text" class="form-control" id="bic_e" name="bic" value="' . $row['bic'] . '">
                </div>
                <div class="col-md-4 mb-3">
                    <label for="cuenta_pago_e" class="form-label">Cuenta pago:</label>
                    <div style="display: flex; gap: 5px">
                        <input type="text" class="form-control" name="cuenta_pago1" size="4" maxlength="4"
                               style="width: 60px;" id="cuenta_pago_e" value="' . $cuentaPago1 . '">
                        <input type="text" class="form-control" name="cuenta_pago2" size="4" maxlength="4"
                               style="width: 60px;" value="' . $cuentaPago2 . '">
                        <input type="text" class="form-control" name="cuenta_pago3" size="4" maxlength="4"
                               style="width: 60px;" value="' . $cuentaPago3 . '">
                        <input type="text" class="form-control" name="cuenta_pago4" size="2" maxlength="2"
                               style="width: 45px;" value="' . $cuentaPago4 . '">
                        <input type="text" class="form-control" name="cuenta_pago5" size="10" maxlength="10" value="' . $cuentaPago5 . '">
                    </div>
                </div>
            </div>
        </div>
    </div>
</form>';

echo json_encode(['htmlContent' => $htmlContent, 'contactos' => $arrayContactos]);
?>