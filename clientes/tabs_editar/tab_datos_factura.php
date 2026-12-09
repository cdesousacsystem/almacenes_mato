<div class="row">
    <div class="col-md-12 mb-3">
        <button class="btn btn-primary"
                onclick="cargarDatosCliente(event, '<?php echo $row['nombre_fiscal']; ?>', '<?php echo $row['cif']; ?>', '<?php echo $row['telefono']; ?>', '<?php echo $row['cp']; ?>', '<?php echo $row['direccion']; ?>', '<?php echo $row['poblacion']; ?>', '<?php echo $row['provincia']; ?>')">
            Cargar datos del cliente
        </button>
    </div>
    <div class="col-md-6 mb-3">
        <label for="nom_factura" class="form-label">Nombre:</label>
        <input type="text" class="form-control" id="nom_factura" name="nom_factura" value="<?php echo $row['nom_factura']; ?>">
    </div>
    <div class="col-md-6 mb-3">
        <label for="cif_factura" class="form-label">CIF:</label>
        <input type="text" class="form-control" id="cif_factura" name="cif_factura" value="<?php echo $row['cif_factura']; ?>">
    </div>
    <div class="col-md-6 mb-3">
        <label for="tel_factura" class="form-label">Teléfono:</label>
        <input type="text" class="form-control" id="tel_factura" name="tel_factura" value="<?php echo $row['tel_factura']; ?>">
    </div>
    <div class="col-md-3 mb-3">
        <label for="cp_factura" class="form-label">CP:</label>
        <input type="text" class="form-control" id="cp_factura" name="cp_factura" value="<?php echo $row['cp_factura']; ?>">
    </div>
    <div class="col-md-4 mb-3">
        <label for="direccion_factura" class="form-label">Dirección:</label>
        <input type="text" class="form-control" id="direccion_factura" name="direccion_factura" value="<?php echo $row['dir_factura']; ?>">
    </div>
    <div class="col-md-4 mb-3">
        <label for="poblacion_factura" class="form-label">Población:</label>
        <input type="text" class="form-control" id="poblacion_factura" name="poblacion_factura" value="<?php echo $row['pob_factura']; ?>">
    </div>
    <div class="col-md-4 mb-3">
        <label for="provincia_factura" class="form-label">Provincia:</label>
        <input type="text" class="form-control" id="provincia_factura" name="provincia_factura" value="<?php echo $row['prov_factura']; ?>">
    </div>
</div>