<div class="row mb-3">
    <div class="col-md-6 mb-3">
        <label for="codigo_barra" class="form-label">Código de barras:</label>
        <div style="display: flex; gap: 5px">
            <input type="text" class="form-control" id="codigo_barra" name="codigo_barra">
            <button class="btn btn-primary" onclick="generarCodBarras(event, '<?php echo date("ymdHis");?>')">Generar</button>
        </div>
    </div>
    <div class="col-md-12 mb-3">
        <label for="descripcion" class="form-label">Descripción <span class="required">* </span>:</label>
        <input type="text" class="form-control" id="descripcion" name="descripcion">
    </div>
    <div class="col-md-6 mb-3">
        <label for="fabricante" class="form-label">Fabricante:</label>
        <!-- Se rellena con el proveedor del artículo (pestaña Proveedores); no se envía al guardar -->
        <input type="text" class="form-control" id="fabricante" readonly
               placeholder="Asigne un proveedor en la pestaña Proveedores">
    </div>
    <div class="col-md-6 mb-3">
        <label for="ref_fabricante" class="form-label">Referencia fabricante:</label>
        <input type="text" class="form-control" id="ref_fabricante" readonly>
    </div>
    <div class="col-md-3 mb-3">
        <label for="select-gama" class="form-label">Gama:</label>
        <select class="form-select" id="select-gama" name="gama" data-placeholder="Elija una gama">
        </select>
    </div>
    <div class="col-md-3 mb-3">
        <label for="select-familia" class="form-label">Familia:</label>
        <select class="form-select" id="select-familia" name="familia" data-placeholder="Elija una familia">
        </select>
    </div>
    <div class="col-md-3 mb-3">
        <label for="select-sub_familia" class="form-label">Sub familia:</label>
        <select class="form-select" id="select-sub_familia" name="sub_familia" data-placeholder="Elija una sub familia">
        </select>
    </div>
    <div class="col-md-3 mb-3">
        <label for="ubicacion" class="form-label">Ubicación:</label>
        <input type="text" class="form-control" id="ubicacion" name="ubicacion">
    </div>
</div>
<div class="row">
    <div class="col-md-6 mb-3">
        <div class="row">
            <label class="form-label"><b>Stock</b></label>
            <div class="col-md-4 mb-3">
                <label for="stock_maximo" class="form-label">Máximo:</label>
                <input type="text" class="form-control" id="stock_maximo" name="stock_maximo">
            </div>
            <div class="col-md-4 mb-3">
                <label for="stock_minimo" class="form-label">Mínimo:</label>
                <input type="text" class="form-control" id="stock_minimo" name="stock_minimo">
            </div>
            <div class="col-md-4 mb-3">
                <label for="stock_actual" class="form-label">Actual:</label>
                <input type="text" class="form-control" id="stock_actual" name="stock_actual" value="0" readonly>
            </div>
            <div class="col-md-12 mb-3">
                <label for="img_articulo" class="form-label">Subir imagen:</label>
                <input type="file" class="form-control" id="img_articulo" accept="image/*" name="img_articulo">
            </div>
            <div class="col-md-12 mb-3">
                <div id="div_imagen"></div>
            </div>
        </div>
    </div>
    <div class="col-md-6 mb-3">
        <div class="row">
            <div class="col-md-6 mb-3">
                <label for="coste" class="form-label">Coste<span class="required">* </span>:</label>
                <input type="number" class="form-control" id="coste" name="coste" onchange="calCoste(true)">
            </div>
            <div class="col-md-6 mb-3">
                <label for="coste2" class="form-label">Coste de transporte:</label>
                <input type="number" class="form-control" id="coste2" name="coste2">
            </div>
            <div class="col-md-12 mb-4">
                <label for="select-iva" class="form-label">IVA:</label>
                <div class="input-group mb-3">
                    <select class="form-select" id="select-iva" name="iva" onchange="actualizarPvp3PorIva(true)">
                        <?php
                        while ($row = $resultadoIva->fetch_array()) {
                            echo "<option value='" . $row['valor'] . "'>" . $row['valor'] . "</option>";
                        }
                        ?>
                    </select>
                    <label class="input-group-text" for="inputGroupSelect02"><i class="fa-solid fa-percent"></i></label>
                </div>
            </div>
            <?php for ($i = 1; $i <= 3; $i++){
                if ($i == 3) {
                    // El PVP 3 se muestra con IVA, pero en la base de datos se guarda sin IVA
                    // (campo oculto pvp3_sin_iva), igual que el resto de tarifas.
                    ?>
                    <div class="col-md-6 mb-3">
                        <label for="margen3" class="form-label">% Margen 3:</label>
                        <input type="number" class="form-control" id="margen3" name="margen3"
                               onchange="actualizarPvp3DesdeMargen(true)">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="pvp3" class="form-label">P.V.P. 3 (IVA incluido):</label>
                        <input type="number" class="form-control" id="pvp3"
                               onchange="actualizarPvp3DesdePvp(true)">
                        <input type="hidden" id="pvp3_sin_iva" name="pvp3">
                    </div>
                    <?php
                    continue;
                }
                ?>
                <div class="col-md-6 mb-3">
                    <label for="margen<?php echo $i; ?>" class="form-label">% Margen <?php echo $i; ?> <?php if ($i == 1) {?><span class="required">* </span><?php }?>:</label>
                    <input type="number" class="form-control" id="margen<?php echo $i; ?>" name="margen<?php echo $i; ?>"
                           onchange="document.getElementById('pvp<?= $i ?>').value = document.getElementById('coste').value * (1+this.value/100);">
                </div>
                <div class="col-md-6 mb-3">
                    <label for="pvp<?php echo $i; ?>" class="form-label">P.V.P. <?php echo $i; ?> <?php if ($i == 1) {?><span class="required">* </span><?php }?>:</label>
                    <input type="number" class="form-control" id="pvp<?php echo $i; ?>" name="pvp<?php echo $i; ?>"
                           onchange="document.getElementById('margen<?php echo $i; ?>').value = calcPorcent(document.getElementById('coste').value, this.value)">
                </div>
                <?php
            }?>
        </div>
    </div>
    <div class="col-md-12 mb-3">
        <label for="obs" class="form-label">Observaciones:</label>
        <textarea class="form-control" id="obs" name="obs" rows="3"></textarea>
    </div>
</div>