<?php 
$htmlDescripcion = '';
if ($resultadoDET->num_rows > 0) {
    $i = 1;
    while ($rowDET = $resultadoDET->fetch_assoc()) {
        $ItemDescripcion[] = $rowDET;
        $htmlDescripcion .= '<tr id="row' . $i . '">
                                <td>
                                    <textarea class="form-control me-2" rows="1" id="descripcion' . $i . '" name="descripcion[' . $rowDET['id_det'] . ']" style="height: 60px;">' . $rowDET['descripcion'] . '</textarea>
                                </td>
                                <td>';
        if (comprobarPermiso('editar_tarea')){
            $htmlDescripcion .=  ' <button class="btn btn-danger" type="button" onclick="removeDescripcion(\'row' . $i. '\', ' . $rowDET['id_det'] . ')"><i class="fa-solid fa-trash-can" aria-hidden="true"></i></button>';
        }
            $htmlDescripcion .= '</td>
                             </tr>';
        $i++;
    }
}
?>
<div class="divDescripcion p-3">
    <div class="col-md-12">
        <label for="descripcion" class="form-label">Descripción :</label>
        <div class="d-flex">
            <textarea class="form-control me-2" id="descripcion" name="descripcion" rows="1" style="height: 60px;"></textarea>
            <button class="btn btn-primary" id="addDescripcionButton" type="button">
                <i class="fa fa-plus"></i>
            </button>
        </div>
    </div>
    <table class="table">
        <thead>
            <tr>
                <th>Descripción</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody id="div_descripcion">
            <?= $htmlDescripcion ?>
        </tbody>
    </table>
</div>