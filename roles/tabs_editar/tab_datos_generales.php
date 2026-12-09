<div class="row mb-3">
    <div class="col-md-12 mb-3">
        <label for="nombre" class="form-label">Nombre <span class="required">* </span>:</label>
        <input type="text" class="form-control" id="nombre" name="nombre" value="<?php echo htmlspecialchars($nombre); ?>" required>
    </div>
    <div class="col-md-12 mb-3">
        <label for="obs" class="form-label">Descripción:</label>
        <textarea class="form-control" id="descripcion" name="descripcion" rows="3" value="<?php echo htmlspecialchars($descripcion); ?>"><?php echo htmlspecialchars($descripcion); ?></textarea>
    </div>
</div>
