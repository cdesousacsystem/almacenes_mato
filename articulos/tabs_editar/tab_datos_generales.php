<div class="row mb-3">
    <div class="col-md-6 mb-3">
        <label for="codigo_barra_e" class="form-label">Código de barras:</label>
        <div style="display: flex; gap: 5px">
            <input type="text" class="form-control" id="codigo_barra_e" name="codigo_barra"
                   value="<?php echo $row['cod_barra']; ?>">
        </div>
    </div>
    <div class="col-md-12 mb-3">
        <label for="descripcion_e" class="form-label">Descripción <span class="required">* </span>:</label>
        <input type="text" class="form-control" id="descripcion_e" name="descripcion"
               value="<?php echo $row['descripcion1']; ?>">
    </div>
    <div class="col-md-6 mb-3">
        <label for="fabricante_e" class="form-label">Fabricante:</label>
        <!-- Se rellena con el proveedor del artículo (pestaña Proveedores); no se envía al guardar -->
        <input type="text" class="form-control" id="fabricante_e" readonly
               placeholder="Asigne un proveedor en la pestaña Proveedores">
    </div>
    <div class="col-md-6 mb-3">
        <label for="ref_fabricante_e" class="form-label">Referencia fabricante:</label>
        <input type="text" class="form-control" id="ref_fabricante_e" readonly>
    </div>
    <div class="col-md-3 mb-3">
        <label for="select-gama_e" class="form-label">Gama:</label>
        <select class="form-select" id="select-gama_e" name="gama" data-placeholder="Elija una gama">
        </select>
    </div> 
    <div class="col-md-3 mb-3">
        <label for="select-familia_e" class="form-label">Familia:</label>
        <select class="form-select" id="select-familia_e" name="familia"
                data-placeholder="Elija una familia">
        </select>
    </div>
    <div class="col-md-3 mb-3">
        <label for="select-sub_familia_e" class="form-label">Sub familia:</label>
        <select class="form-select" id="select-sub_familia_e" name="sub_familia" data-placeholder="Elija una sub familia">
        </select>
    </div>
    <div class="col-md-3 mb-3">
        <label for="ubicacion_e" class="form-label">Ubicación:</label>
        <input type="text" class="form-control" id="ubicacion_e" name="ubicacion" value="<?php echo $row['ubicacion']; ?>">
    </div>
</div>
<div class="row">
    <div class="col-md-6 mb-3">
        <div class="row">
            <label class="form-label"><b>Stock</b></label>
            <div class="col-md-4 mb-3">
                <label for="stock_maximo_e" class="form-label">Máximo:</label>
                <input type="text" class="form-control" id="stock_maximo_e" name="stock_maximo"
                       value="<?php echo $row['maximo']; ?>">
            </div>
            <div class="col-md-4 mb-3">
                <label for="stock_minimo_e" class="form-label">Mínimo:</label>
                <input type="text" class="form-control" id="stock_minimo_e" name="stock_minimo"
                       value="<?php echo $row['minimo']; ?>">
            </div>
            <div class="col-md-4 mb-3">
                <label for="stock_actual_e" class="form-label">Actual:</label>
                <input type="text" class="form-control" id="stock_actual_e" name="stock_actual" value="<?php echo $total?>" readonly>
            </div>
            <div class="col-md mb-3">
                <label for="img_articulo_e" class="form-label">Subir imagen:</label>
                <input type="file" class="form-control" id="img_articulo_e" accept="image/*" name="img_articulo">
            </div>
            <?php
            if ($imageExists) {
                ?>
                <div class="col-md-2 mb-3" style="align-content: end;">
                    <button class="btn btn-danger" onclick="deleteFile(event, '<?php echo $imagePath; ?>', '<?php echo $idArticulo; ?>')"><i class="fa fa-trash"></i></button>
                </div>
                <?php
            }
            ?>
            <div class="col-md-12 mb-3">
                <?php
                if ($imageExists) {
                    echo '<img id="imagen_articulo" src="articulos/' . $imagePath . '" style="max-width: 100%; max-height: 320px;">';
                }
                ?>
                <div id="div_imagen_e"></div>
            </div>
        </div>
    </div>
    <div class="col-md-6 mb-3">
        <div class="row">
            <div class="col-md-6 mb-3">
                <label for="coste_e" class="form-label">Coste<span class="required">* </span>:</label>
                <input type="number" class="form-control" id="coste_e" name="coste"
                       value="<?php echo number_format($row['precio_compra'], 2); ?>" onchange="calCoste(false)">
            </div>
            <div class="col-md-6 mb-3">
                <label for="coste2_e" class="form-label">Coste de transporte:</label>
                <input type="number" class="form-control" id="coste2_e" name="coste2"
                       value="<?php echo number_format($row['precio_compra2'], 2); ?>">
            </div>
            <div class="col-md-12 mb-4">
                <label for="iva_e" class="form-label">IVA:</label>
                <div class="input-group mb-3">
                    <select class="form-select" id="iva_e" name="iva" onchange="actualizarPvp3PorIva(false)">
                        <?php
                        // IVA que se ve en el desplegable: el del artículo si coincide con alguna opción;
                        // si no (por ejemplo, tipo_iva vacío), el navegador muestra la primera opción.
                        $ivaMostrado = null;
                        $ivaPrimeraOpcion = null;
                        while ($rowIva = $resultadoIva->fetch_array()) {
                            if ($ivaPrimeraOpcion === null) {
                                $ivaPrimeraOpcion = (float)$rowIva['valor'];
                            }
                            $selected = "";
                            if ($rowIva['valor'] == $row['tipo_iva']) {
                                $selected = "selected";
                                $ivaMostrado = (float)$rowIva['valor'];
                            }
                            echo "<option value='" . $rowIva['valor'] . "' $selected>" . $rowIva['valor'] . "</option>";
                        }
                        if ($ivaMostrado === null) {
                            $ivaMostrado = $ivaPrimeraOpcion ?? 0;
                        }
                        ?>
                    </select>
                    <label class="input-group-text" for="inputGroupSelect02">%</label>
                </div>
            </div>
            <?php for ($i = 1; $i <= 3; $i++) {
                if ($i == 3) {
                    // El PVP 3 se muestra con IVA, pero en la base de datos se guarda sin IVA
                    // (campo oculto pvp3_sin_iva_e), igual que el resto de tarifas.
                    $pvp3SinIva = round((float)$row['pvp3'], 4);
                    $pvp3ConIva = round($pvp3SinIva * (1 + $ivaMostrado / 100), 2);
                    ?>
                    <div class="col-md-6 mb-3">
                        <label for="margen3_e" class="form-label">% Margen 3:</label>
                        <input type="number" class="form-control" id="margen3_e" name="margen3"
                               value="<?php echo $row['porcent3']; ?>"
                               onchange="actualizarPvp3DesdeMargen(false)">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="pvp3_e" class="form-label">P.V.P. 3 (IVA incluido):</label>
                        <input type="number" class="form-control" id="pvp3_e"
                               value="<?php echo $pvp3ConIva; ?>"
                               onchange="actualizarPvp3DesdePvp(false)">
                        <input type="hidden" id="pvp3_sin_iva_e" name="pvp3" value="<?php echo $pvp3SinIva; ?>">
                    </div>
                    <?php
                    continue;
                }
                ?>
                <div class="col-md-6 mb-3">
                    <label for="margen<?php echo $i; ?>_e" class="form-label">%
                        Margen <?php echo $i; ?> <?php if ($i == 1) { ?><span class="required">* </span><?php } ?>
                        :</label>
                    <input type="number" class="form-control" id="margen<?php echo $i; ?>_e"
                           name="margen<?php echo $i; ?>"
                           value="<?php echo $row['porcent' . $i]; ?>"
                           onchange="document.getElementById('pvp<?= $i . '_e'?>').value = document.getElementById('coste_e').value * (1+this.value/100);">
                </div>
                <div class="col-md-6 mb-3">
                    <label for="pvp<?php echo $i; ?>_e"
                           class="form-label">P.V.P. <?php echo $i; ?> <?php if ($i == 1) { ?><span
                                class="required">* </span><?php } ?>:</label>
                    <input type="number" class="form-control" id="pvp<?php echo $i; ?>_e" name="pvp<?php echo $i; ?>"
                           value="<?php echo number_format($row['pvp' . $i], 2); ?>"
                           onchange="document.getElementById('margen<?= $i . '_e'?>').value = calcPorcent(document.getElementById('coste_e').value, this.value)">
                </div>
                <?php
            } ?>
        </div>
    </div>
    <div class="col-md-12 mb-3">
        <label for="obs" class="form-label">Observaciones:</label>
        <textarea class="form-control" id="obs" name="obs" rows="3"><?php echo $row['obs']; ?></textarea>
    </div>
</div>