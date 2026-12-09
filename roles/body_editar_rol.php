<?php
// //alerta de errores
// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
// error_reporting(E_ALL);
include_once "../includes/conex.php";
//obtenemos el id
$id = $_POST['id'];
//realizamos la consulta
$sql = "SELECT * FROM roles WHERE id = $id";
$result = mysqli_query($conex, $sql);
//obtenemos los datos
$datos = mysqli_fetch_assoc($result);
$nombre = $datos['nombre'];
$descripcion = $datos['descripcion'];
?>
<form enctype="multipart/form-data" id="form_editar_rol">
    <input type="hidden" name="id" value="<?php echo $id; ?>">
    <ul class="nav nav-tabs" id="myTab" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link active" id="datos-generales-tab-e" data-bs-toggle="tab"
                    data-bs-target="#datos-generales-e" type="button" role="tab" aria-controls="datos-generales-e"
                    aria-selected="true">DATOS GENERALES
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="permisos-tab-e" data-bs-toggle="tab"
                    data-bs-target="#permisos-e" type="button" role="tab" aria-controls="permisos-e"
                    aria-selected="false">PERMISOS
            </button>
        </li>
    </ul>
    <div class="tab-content" id="myTabContent">
        <div class="tab-pane fade show active p-3" id="datos-generales-e" role="tabpanel"
             aria-labelledby="datos-generales-tab-e">
             <?php include 'tabs_editar/tab_datos_generales.php' ?>
             </div>
        <div class="tab-pane fade p-3" id="permisos-e" role="tabpanel"
             aria-labelledby="permisos-tab-e">
             <?php include 'tabs_editar/tab_permisos.php' ?>
             </div>
    </div>
</form>

