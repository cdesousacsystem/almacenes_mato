<?php
$mcaja = $row['metros'] * $row['uni_caja'];
$mpalet = $mcaja * $row['caja_palet'];

$pcaja = $row['peso'] * $row['uni_caja'];
$ppalet = $pcaja * $row['caja_palet'];
?>
<div class="row">
    <div class="col-md-6 mb-3">
        <div style="display: flex; justify-content: space-between; align-items: center">
            <div>
                <label for="metros" class="form-label">Metros:</label>
                <input type="text" class="form-control" id="metros" name="metros" value="<?php echo $row['metros']; ?>">
            </div>
            <div class="form-check mt-4">
                <input class="form-check-input" type="radio" name="tipo_medida" id="tipo_medida"
                       value="l" <?php if ($row['tipo_medida'] == 'l') {
                    echo "checked";
                } ?>>
                <label class="form-check-label" for="tipo_medida_l">
                    Lineales
                </label>
            </div>
            <div class="form-check mt-4">
                <input class="form-check-input" type="radio" name="tipo_medida" id="tipo_medida"
                       value="c" <?php if ($row['tipo_medida'] == 'c') {
                    echo "checked";
                } ?>>
                <label class="form-check-label" for="tipo_medida">
                    Cuadrados
                </label>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <label for="peso" class="form-label">Peso:</label>
        <div class="input-group mb-3">
            <input type="text" class="form-control" id="peso" name="peso" aria-describedby="basic-addon2"
                   value="<?php echo number_format($row['peso'], 2); ?>">
            <span class="input-group-text" id="basic-addon2">Kg</span>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <label for="calibre" class="form-label">Calibre:</label>
        <input type="text" class="form-control" id="calibre" name="calibre" value="<?php echo $row['calibre']; ?>">
    </div>
    <div class="col-md-4 mb-3">
        <label for="uni_caja" class="form-label">Unidad caja:</label>
        <input type="text" class="form-control" id="uni_caja" name="uni_caja" value="<?php echo $row['uni_caja']; ?>">
    </div>
    <div class="col-md-4 mb-3">
        <label for="mcaja" class="form-label">Metros caja:</label>
        <input type="text" class="form-control" id="mcaja" name="mcaja" value="<?php echo $mcaja; ?>" readonly>
    </div>
    <div class="col-md-4 mb-3">
        <label for="pcaja" class="form-label">Peso caja:</label>
        <div class="input-group mb-3">
            <input type="text" class="form-control" id="pcaja" name="pcaja" aria-describedby="basic-addon3" value="<?php echo $pcaja; ?>"
                   readonly>
            <span class="input-group-text" id="basic-addon3">Kg</span>
        </div>
    </div>
    <div class="col-md-4 mb-3">
        <label for="caja_palet" class="form-label">Cajas palet:</label>
        <input type="text" class="form-control" id="caja_palet" name="caja_palet"
               value="<?php echo $row['caja_palet']; ?>">
    </div>
    <div class="col-md-4 mb-3">
        <label for="mpalet" class="form-label">Metros palet:</label>
        <input type="text" class="form-control" id="mpalet" name="mpalet" value="<?php echo $mpalet; ?>" readonly>
    </div>
    <div class="col-md-4 mb-3">
        <label for="ppalet" class="form-label">Peso palet:</label>
        <div class="input-group mb-3">
            <input type="text" class="form-control" id="ppalet" name="ppalet" aria-describedby="basic-addon3" value="<?php echo $ppalet; ?>"
                   readonly>
            <span class="input-group-text" id="basic-addon3">Kg</span>
        </div>
    </div>
    <div class="col-md-6 mt-4">
        <div class="p-2" style="display: flex; justify-content: space-between; align-items: center">
            <label class="form-label"><b>Unidad ventas:</b></label>
            <div class="form-check">
                <input class="form-check-input" type="checkbox" value="si" id="vunidad"
                       name="vunidad" <?php if ($row['vunidad'] == 'si') {
                    echo "checked";
                } ?>>
                <label class="form-check-label" for="vunidad">
                    Por unidades
                </label>
            </div>
            <div class="form-check">
                <input class="form-check-input" type="checkbox" value="si" id="vcaja"
                       name="vcaja" <?php if ($row['vcaja'] == 'si') {
                    echo "checked";
                } ?>>
                <label class="form-check-label" for="vcaja">
                    Por cajas
                </label>
            </div>
            <div class="form-check">
                <input class="form-check-input" type="checkbox" value="si" id="vpalet"
                       name="vpalet" <?php if ($row['vpalet'] == 'si') {
                    echo "checked";
                } ?>>
                <label class="form-check-label" for="vpalet">
                    Por palets
                </label>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <label for="color" class="form-label">Color:</label>
        <input type="text" class="form-control" id="color" name="color" value="<?php echo $row['color']; ?>">
    </div>
    <div class="col-md-3">
        <label for="tono" class="form-label">Tono:</label>
        <input type="text" class="form-control" id="tono" name="tono" value="<?php echo $row['tono']; ?>">
    </div>
</div>