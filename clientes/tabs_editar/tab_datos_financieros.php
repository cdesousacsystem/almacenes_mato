<div class="row mb-3">
    <div class="col-md-4 mb-3">
        <label for="forma_pago_e" class="form-label">Forma de pago:</label>
        <select class="form-select" id="forma_pago_e" name="forma_pago">
            <option value="">SIN ASIGNAR</option>
            <?php
            while ($fila = $resultadoFp->fetch_assoc()) {
                $selected = "";
                if ($fila["forma_pago"] == $row['forma_pago']) {
                    $selected = "selected";
                }
                echo "<option value='" . $fila["forma_pago"] . "' $selected>" . $fila["nombre"] . "</option>";
            }
            ?>
        </select>
    </div>
    <div class="col-md-4 mb-3">
        <label for="n_cuenta_e" class="form-label">Nº de cuenta:</label>
        <div style="display: flex; gap: 5px">
            <input type="text" class="form-control" name="banco1" size="4" maxlength="4"
                    style="width: 60px;" id="n_cuenta_e" value="<?php echo $banco1; ?>">
            <input type="text" class="form-control" name="banco2" size="4" maxlength="4"
                    style="width: 60px;" value="<?php echo $banco2; ?>">
            <input type="text" class="form-control" name="banco3" size="2" maxlength="2"
                    style="width: 45px;" value="<?php echo $banco3; ?>">
            <input type="text" class="form-control" name="banco4" size="10" maxlength="10"
                    value="<?php echo $banco4; ?>">
        </div>
    </div>
    <div class="col-md-4 mb-3">
        <label for="nom_banco_e" class="form-label">Banco:</label>
        <input type="text" class="form-control" id="nom_banco_e" name="nom_banco" value="<?php echo $row['banco']; ?>">
    </div>
</div>