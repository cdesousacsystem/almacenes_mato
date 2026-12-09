<?php
session_start();
require_once "../includes/conex.php";
if ($conex->connect_error) {
    die("Error de conexión: " . $conex->connect_error);
}
mysqli_set_charset($conex, "utf8");

$id_almacen = 1;

$sql_sub_almacen = "SELECT id_sub_almacen FROM sub_almacenes WHERE id_almacen = '$id_almacen' ORDER BY id_almacen LIMIT 1";
$resultado_sub_almacen = $conex->query($sql_sub_almacen);
$row_sub_almacen = $resultado_sub_almacen->fetch_assoc();
$id_sub_almacen = $row_sub_almacen['id_sub_almacen'];
?>
<form enctype="multipart/form-data" id="form_crear_pedido">
    <input type="hidden" id="almacen" value="<?php echo $id_almacen; ?>">
    <input type="hidden" id="id_sub_almacen" value="<?php echo $id_sub_almacen; ?>">
    <input type="hidden" id="iva" value="21">
    <ul class="nav nav-tabs" id="myTab" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link active" id="datos-generales-tab" data-bs-toggle="tab"
                    data-bs-target="#datos-generales" type="button" role="tab" aria-controls="datos-generales"
                    aria-selected="true">GENERAL
            </button>
        </li>
    </ul>
    <div class="tab-content" id="myTabContent">
        <div class="tab-pane fade show active p-3" id="datos-generales" role="tabpanel" aria-labelledby="datos-generales-tab">
            <?php include 'tabs_crear/tab_general.php'?>
        </div>
    </div>
</form>