<div class="row mb-3">
    <div class="col-md-5 mb-3">
        <label for="nombre" class="form-label">Nombre <span class="required">* </span>:</label>
        <input type="text" class="form-control" id="nombre" name="nombre">
    </div>
    <div class="col-md-5 mb-3">
        <label for="user" class="form-label">Nombre de usuario <span class="required">* </span>:</label>
        <input type="text" class="form-control" id="user" name="user">
    </div>
    <div class="col-md-2 mb-3" style="margin-top: 1.6rem">
        <div class="p-2" style="display: flex; align-items: center">
            <input class="form-check-input" type="checkbox" value="s" id="admin" name="admin">
            <label class="form-check-label" for="admin">
                &nbsp;Admin
            </label>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <label for="nif" class="form-label">NIF:</label>
        <input type="text" class="form-control" id="nif" name="nif">
    </div>
    <div class="col-md-2 mb-3">
        <label for="clave" class="form-label">Clave <span class="required">* </span>:</label>
        <input type="text" class="form-control" id="clave" name="clave">
    </div>
    <div class="col-md-3 mb-3">
        <label for="fecha_nac" class="form-label">Fecha de nacimiento:</label>
        <input type="date" class="form-control" id="fecha_nac" name="fecha_nac">
    </div>
    <div class="col-md-2 mb-3">
        <label for="select-sexo" class="form-label">Sexo:</label>
        <select class="form-select" id="select-sexo" name="sexo">
            <option></option>
            <option value="h">Hombre</option>
            <option value="m">Mujer</option>
        </select>
    </div>
    <div class="col-md-2 mb-3">
        <label for="select-rol" class="form-label">Rol:</label>
        <select class="form-select" id="select-rol" name="rol">
            <option></option>
            <?php while ($row = mysqli_fetch_assoc($result)) { ?>
                <option value="<?php echo $row['id']; ?>"><?php echo $row['nombre']; ?></option>
            <?php } ?>
        </select>
    </div>
    <div class="col-md-12 mb-3">
        <label for="direccion" class="form-label">Dirección:</label>
        <input type="text" class="form-control" id="direccion" name="direccion">
    </div>
    <div class="col-md-4 mb-3">
        <label for="cp" class="form-label">Código postal:</label>
        <input type="text" class="form-control" id="cp" name="cp">
    </div>
    <div class="col-md-4 mb-3">
        <label for="poblacion" class="form-label">Población:</label>
        <input type="text" class="form-control" id="poblacion" name="poblacion">
    </div>
    <div class="col-md-4 mb-3">
        <label for="provincia" class="form-label">Provincia:</label>
        <input type="text" class="form-control" id="provincia" name="provincia">
    </div>
    <div class="col-md-6 mb-3">
        <label for="tlfn" class="form-label">Teléfono:</label>
        <input type="text" class="form-control" id="tlfn" name="tlfn">
    </div>
    <div class="col-md-6 mb-3">
        <label for="movil" class="form-label">Móvil:</label>
        <input type="text" class="form-control" id="movil" name="movil">
    </div>
    <div class="col-md-4 mb-3">
        <label for="email" class="form-label">Email:</label>
        <input type="text" class="form-control" id="email" name="email">
    </div>
    <div class="col-md-4 mb-3">
        <label for="sec_soc" class="form-label">Nº Seguridad Social:</label>
        <input type="text" class="form-control" id="sec_soc" name="sec_soc">
    </div>
    <div class="col-md-4 mb-3">
        <label for="banco" class="form-label">Cuenta de banco:</label>
        <input type="text" class="form-control" id="banco" name="banco">
    </div>
    <div class="col-md-12 mb-3">
        <label for="obs" class="form-label">Observaciones:</label>
        <textarea class="form-control" id="obs" name="obs" rows="3"></textarea>
    </div>
    <div class="col-md-6 mb-3">
        <label for="img_usuario" class="form-label">Subir foto:</label>
        <input type="file" class="form-control" id="img_usuario" accept="image/*" name="img_usuario">
    </div>
    <div class="col-md-6 mb-3">
        <div id="div_imagen"></div>
    </div>
</div>