<div class="row mb-3">
    <div class="col-md-12 mb-5">
        <div class="container_contactos p-3">
            <div class="row">
                <div class="col-md-12 mb-3">
                    <h6>Contactos:</h6>
                </div>
                <div class="col-md-4 mb-3">
                    <label for="nombre_contacto_e" class="form-label">Nombre:</label>
                    <input type="text" class="form-control" id="nombre_contacto_e">
                </div>
                <div class="col-md-3 mb-3">
                    <label for="telefono_contacto_e" class="form-label">Teléfono:</label>
                    <input type="text" class="form-control" id="telefono_contacto_e">
                </div>
                <div class="col-md-3 mb-3">
                    <label for="email_contacto_e" class="form-label">Email:</label>
                    <input type="text" class="form-control" id="email_contacto_e">
                </div>
                <div class="col-md-2 mb-3" style="margin-top: 2.0rem !important;">
                    <button class="btn btn-primary" onclick="addContacto(event, false)"><i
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
                            <tbody id="div_contactos_e"></tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-2 mb-5">
        <div class="form-check">
            <input class="form-check-input" type="checkbox" id="exento_iva_e" name="exento_iva"
                   value="s" <?php if ($row['exento_iva'] == 's') { echo "checked"; }?>>
            <label class="form-check-label" for="exento_iva_e">
                Exento IVA
            </label>
        </div>
    </div>
    <div class="col-md-2 mb-5">
        <div class="form-check">
            <input class="form-check-input" type="checkbox" id="bloquear_ventas_e" name="bloquear_ventas"
                   value="s" <?php if ($row['bloquear_ventas'] == 's') { echo "checked"; }?>>
            <label class="form-check-label" for="bloquear_ventas_e">
                Bloq. ventas
            </label>
        </div>
    </div>
    <div class="col-md-2 mb-5">
        <div class="form-check">
            <input class="form-check-input" type="checkbox" id="recargo_e" name="recargo"
                   value="si" <?php if ($row['recargo'] == 'si') { echo "checked"; }?>
                   onchange="excluirRecargoIvaIncluido(this, 'iva_inc_factura_e')">
            <label class="form-check-label" for="recargo_e">
                Recargo
            </label>
        </div>
    </div>
    <div class="col-md-2 mb-5">
        <div class="form-check">
            <input class="form-check-input" type="checkbox" id="iva_inc_factura_e" name="iva_inc_factura"
                   value="s" <?php if ($row['iva_inc_factura'] == 's') { echo "checked"; }?>
                   onchange="excluirRecargoIvaIncluido(this, 'recargo_e')">
            <label class="form-check-label" for="iva_inc_factura_e"
                   title="En los albaranes de este cliente se imprimen los precios con IVA incluido y solo el total">
                Precios IVA incluido
            </label>
        </div>
    </div>
    <div class="col-md-2 mb-5">
        <div class="form-check">
            <input class="form-check-input" type="checkbox" id="piso_e" name="piso"
                   value="si" <?php if ($row['piso'] == 'si') { echo "checked"; }?>>
            <label class="form-check-label" for="piso_e">
                Facturar por obras
            </label>
        </div>
    </div>
    <div class="col-md-4 mb-5">
        <div style="display: flex; align-items: center; gap: 10px;">
            <b>Valorar ventas: </b>
            <div class="form-check">
                <input class="form-check-input" type="radio" name="activo" id="activo_e" value="si" <?php if ($row['activo'] == 'si') { echo "checked"; }?>>
                <label class="form-check-label" for="activo_e">
                    Si
                </label>
            </div>
            <div class="form-check">
                <input class="form-check-input" type="radio" name="activo" id="activo_e" value="no" <?php if ($row['activo'] == 'no') { echo "checked"; }?>>
                <label class="form-check-label" for="activo_e">
                    No
                </label>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <label for="iva_e" class="form-label">IVA:</label>
        <div class="input-group mb-3">
            <select class="form-select" id="iva_e" name="iva">
                <?php
                $selected = "";
                while ($rowIva = $resultadoIva->fetch_array()) {
                    if ($rowIva['id_iva'] == $row['iva']) {
                        $selected = "selected";
                    }else{
                        $selected = "";
                    }
                    echo "<option value='" . $rowIva['id_iva'] . "' $selected>" . $rowIva['valor'] . "</option>";
                }
                ?>
            </select>
            <label class="input-group-text" for="inputGroupSelect02"><i
                    class="fa-solid fa-percent"></i></label>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <label for="dto_cli_e" class="form-label">Descuento:</label>
        <div class="input-group mb-3">
            <input type="text" class="form-control" id="dto_cli_e" name="dto_cli"
                   aria-describedby="basic-addon2" value="<?php echo $row['dto_cli']; ?>">
            <span class="input-group-text" id="basic-addon2"><i class="fa-solid fa-percent"></i></span>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <label for="tipo_e" class="form-label">Tipo fact.:</label>
        <div class="input-group mb-3">
            <input type="text" class="form-control" id="tipo_e" name="tipo"
                   aria-describedby="basic-addon2" value="<?php echo $row['tipo']; ?>">
            <span class="input-group-text" id="basic-addon2">Días</span>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <label for="credito_e" class="form-label">Crédito:</label>
        <input type="text" class="form-control" id="credito_e" name="credito" value="<?php echo $row['credito']; ?>">
    </div>
    <div class="col-md-6 mb-3">
        <label for="avisos_e" class="form-label">Aviso:</label>
        <textarea class="form-control" id="avisos_e" name="avisos" rows="3"><?php echo $row['avisos']; ?></textarea>
    </div>
    <div class="col-md-6">
        <label for="obs_e" class="form-label">Observaciones:</label>
        <textarea class="form-control" id="obs_e" name="obs" rows="3"><?php echo $row['obs']; ?></textarea>
    </div>
</div>