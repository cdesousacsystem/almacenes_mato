<div class="row mb-3">
    <div class="col-md-5 mb-3">
        <label for="nombre_e" class="form-label">Nombre <span class="required">* </span>:</label>
        <input type="text" class="form-control" id="nombre_e" name="nombre" value="<?php echo $row['nombre']; ?>">
    </div>
    <div class="col-md-5 mb-3">
        <label for="user_e" class="form-label">Nombre de usuario <span class="required">* </span>:</label>
        <input type="text" class="form-control" id="user_e" name="user" value="<?php echo $row['user']; ?>">
    </div>
    <div class="col-md-2 mb-3" style="margin-top: 1.6rem">
        <div class="p-2" style="display: flex; align-items: center">
            <input class="form-check-input" type="checkbox" value="s" id="admin_e" name="admin" <?php if ($row['admin'] == "s") { echo "checked"; } ?>>
            <label class="form-check-label" for="admin_e">
                &nbsp;Admin
            </label>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <label for="nif_e" class="form-label">NIF:</label>
        <input type="text" class="form-control" id="nif_e" name="nif" value="<?php echo $row['nif']; ?>">
    </div>
    <div class="col-md-2 mb-3">
        <label for="clave_e" class="form-label">Clave:</label>
        <?php if($_SESSION['login_id'] == $idUsuario || $_SESSION['admin'] == 's') { ?>
            <div style="display: flex; justify-content: center">
                <button class="btn btn-primary" onclick="modalCambiarContrasena(event, '<?php echo $idUsuario; ?>', '<?php echo $row['clave']; ?>')">Cambiar</button>
            </div>
        <?php } ?>
        <input type="hidden" class="form-control" id="clave_e" name="clave" value="<?php echo $row['clave']; ?>">
    </div>
    <div class="col-md-3 mb-3">
        <label for="fecha_nac_e" class="form-label">Fecha de nacimiento:</label>
        <input type="date" class="form-control" id="fecha_nac_e" name="fecha_nac"
               value="<?php echo $row['fecha_nac']; ?>">
    </div>
    <div class="col-md-2 mb-3">
        <label for="select-sexo_e" class="form-label">Sexo:</label>
        <select class="form-select" id="select-sexo_e" name="sexo">
            <option></option>
            <option value="h" <?php if ($row['sexo'] == "h") { echo "selected"; } ?>>Hombre
            </option>
            <option value="m" <?php if ($row['sexo'] == "m") { echo "selected"; } ?>>Mujer</option>
        </select>
    </div>
    <div class="col-md-2 mb-3">
        <label for="select-rol_e" class="form-label">Rol:</label>
        <select class="form-select" id="select-rol_e" name="rol">
            <option></option>
            <?php
            while ($rol = mysqli_fetch_assoc($result)) {
                echo '<option value="' . $rol['id'] . '"';
                if ($rol['id'] == $row['id_rol']) {
                    echo ' selected';
                }
                echo '>' . $rol['nombre'] . '</option>';
            }
            ?>
        </select>
    </div>
    <div class="col-md-12 mb-3">
        <label for="direccion_e" class="form-label">Dirección:</label>
        <input type="text" class="form-control" id="direccion_e" name="direccion" value="<?php echo $row['direccion']; ?>">
    </div>
    <div class="col-md-4 mb-3">
        <label for="cp_e" class="form-label">Código postal:</label>
        <input type="text" class="form-control" id="cp_e" name="cp" value="<?php echo $row['cp']; ?>">
    </div>
    <div class="col-md-4 mb-3">
        <label for="poblacion_e" class="form-label">Población:</label>
        <input type="text" class="form-control" id="poblacion_e" name="poblacion" value="<?php echo $row['poblacion']; ?>">
    </div>
    <div class="col-md-4 mb-3">
        <label for="provincia_e" class="form-label">Provincia:</label>
        <input type="text" class="form-control" id="provincia_e" name="provincia" value="<?php echo $row['provincia']; ?>">
    </div>
    <div class="col-md-6 mb-3">
        <label for="tlfn_e" class="form-label">Teléfono:</label>
        <input type="text" class="form-control" id="tlfn_e" name="tlfn" value="<?php echo $row['telefonos']; ?>">
    </div>
    <div class="col-md-6 mb-3">
        <label for="movil_e" class="form-label">Móvil:</label>
        <input type="text" class="form-control" id="movil_e" name="movil" value="<?php echo $row['movil']; ?>">
    </div>
    <div class="col-md-4 mb-3">
        <label for="email_e" class="form-label">Email:</label>
        <input type="text" class="form-control" id="email_e" name="email" value="<?php echo $row['email']; ?>">
    </div>
    <div class="col-md-4 mb-3">
        <label for="sec_soc_e" class="form-label">Nº Seguridad Social:</label>
        <input type="text" class="form-control" id="sec_soc_e" name="sec_soc" value="<?php echo $row['sec_soc']; ?>">
    </div>
    <div class="col-md-4 mb-3">
        <label for="banco_e" class="form-label">Cuenta de banco:</label>
        <input type="text" class="form-control" id="banco_e" name="banco" value="<?php echo $row['banco']; ?>">
    </div>
    <div class="col-md-12 mb-3">
        <label for="obs_e" class="form-label">Observaciones:</label>
        <textarea class="form-control" id="obs_e" name="obs" rows="3"><?php echo $row['obs']; ?></textarea>
    </div>
    <div class="col-md-6 mb-3">
        <label for="img_usuario_e" class="form-label">Subir foto:</label>
        <input type="file" class="form-control" id="img_usuario_e" accept="image/*" name="img_usuario">
    </div>
    <div class="col-md-6 mb-3">
        <?php
        if ($imageExists) {
            echo '<img id="imagen_usuario" src="usuarios/' . $imagePath . '" style="max-width: 100%; max-height: 320px;">';
        }
        ?>
        <div id="div_imagen_e"></div>
    </div>
</div>