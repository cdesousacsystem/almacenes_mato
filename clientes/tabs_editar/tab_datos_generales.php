<div class="row mb-3">
    <div class="col-md-12 mb-3">
        <div class="form-check">
            <input class="form-check-input" type="checkbox" value="s" id="cliente_credito_e"
                   name="cliente_credito" <?php if ($row['cliente_credito'] == 's') {echo "checked";} ?>>
            <label class="form-check-label" for="cliente_credito_e">
                Cliente de crédito
            </label>
        </div>
    </div>
    <div class="col-md-6 mb-3">
        <label for="nombre_fiscal_e" class="form-label">Nombre fiscal <span
                class="required">* </span>:</label>
        <input type="text" class="form-control" id="nombre_fiscal_e" name="nombre_fiscal"
               value="<?php echo $row['nombre_fiscal']; ?>">
    </div>
    <div class="col-md-6 mb-3">
        <label for="nombre_comercial_e" class="form-label">Nombre comercial:</label>
        <input type="text" class="form-control" id="nombre_comercial_e" name="nombre_comercial"
               value="<?php echo $row['nombre_comercial']; ?>">
    </div>
    <div class="col-md-4 mb-3">
        <label for="cif_e" class="form-label">CIF <span class="required">* </span>:</label>
        <input type="text" class="form-control" id="cif_e" name="cif" value="<?php echo $row['cif']; ?>">
    </div>
    <div class="col-md-4 mb-3">
        <label for="select-tipo_e" class="form-label">Tipo:</label>
        <select class="form-select" id="select-tipo_e" name="tipo_cliente" data-placeholder="Elija un tipo">
        </select>
    </div>
    <div class="col-md-4 mb-3">
        <label for="select-subtipo_e" class="form-label">Sub tipo:</label>
        <select class="form-select" id="select-subtipo_e" name="subtipo_cliente" data-placeholder="Elija un subtipo">
        </select>
    </div>
    <div class="col-md-4 mb-3">
        <label for="cp_e" class="form-label">CP:</label>
        <input type="text" class="form-control" id="cp_e" name="cp" value="<?php echo $row['cp']; ?>">
    </div>
    <div class="col-md-8 mb-3">
        <label for="direccion_e" class="form-label">Dirección:</label>
        <input type="text" class="form-control" id="direccion_e" name="direccion"
               value="<?php echo $row['direccion']; ?>">
    </div>
    <div class="col-md-6 mb-3">
        <label for="poblacion_e" class="form-label">Población:</label>
        <input type="text" class="form-control" id="poblacion_e" name="poblacion"
               value="<?php echo $row['poblacion']; ?>">
    </div>
    <div class="col-md-6 mb-3">
        <label for="provincia_e" class="form-label">Provincia:</label>
        <input type="text" class="form-control" id="provincia_e" name="provincia"
               value="<?php echo $row['provincia']; ?>">
    </div>
    <div class="col-md-4 mb-4">
        <label for="telefono_e" class="form-label">Teléfono:</label>
        <input type="text" class="form-control" id="telefono_e" name="telefono"
               value="<?php echo $row['telefono']; ?>">
    </div>
    <div class="col-md-4 mb-4">
        <label for="movil_e" class="form-label">Móvil:</label>
        <input type="text" class="form-control" id="movil_e" name="movil"
               value="<?php echo $row['movil']; ?>">
    </div>
    <div class="col-md-4 mb-4">
        <label for="email_e" class="form-label">Email:</label>
        <input type="text" class="form-control" id="email_e" name="email" value="<?php echo $row['email']; ?>">
    </div>
    <div class="col-md-4 mb-4">
        <label for="fecha_alta" class="form-label">Fecha alta:</label>
        <input type="date" class="form-control" id="fecha_alta" name="fecha_alta"
               value="<?php echo $row['fecha']; ?>">
    </div>
    <div class="col-md-4 mb-4">
        <label for="fax_e" class="form-label">FAX:</label>
        <input type="text" class="form-control" id="fax_e" name="fax" value="<?php echo $row['fax']; ?>">
    </div>
    <div class="col-md-4 mb-4">
        <label for="tarifa_e" class="form-label">Tarifa:</label>
        <select class="form-select" id="tarifa_e" name="tarifa">
            <option value="">SIN ASIGNAR</option>
            <?php
            $selected = "";
            for ($i = 1; $i <= 3; $i++) {
                if ($row['tarifa'] == $i) {
                    $selected = "selected";
                } else {
                    $selected = "";
                }
                echo "<option value='" . $i . "' $selected>" . $i . "</option>";
            }
            ?>
        </select>
    </div>
</div>