<?php
require_once "../includes/conex.php";

$conexion = new mysqli(BD_HOST, BD_USER, BD_PSW, BD_NAME);
if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}
mysqli_set_charset($conexion, "utf8");

$sqlIva = "SELECT * FROM tipos_iva";
$resultadoIva = $conexion->query($sqlIva);
?>

<form enctype="multipart/form-data" id="form_crear_articulo">
    <!-- Nav tabs -->
    <ul class="nav nav-tabs" id="myTab" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link active" id="datos-generales-tab" data-bs-toggle="tab"
                    data-bs-target="#datos-generales" type="button" role="tab" aria-controls="datos-generales"
                    aria-selected="true">DATOS GENERALES
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="caracteristicas-tab" data-bs-toggle="tab" data-bs-target="#caracteristicas"
                    type="button" role="tab" aria-controls="caracteristicas" aria-selected="false">CARACTERISTICAS
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="proveedores-tab" data-bs-toggle="tab" data-bs-target="#proveedores"
                    type="button" role="tab" aria-controls="proveedores" aria-selected="false">PROVEEDORES
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="documentos-tab" data-bs-toggle="tab" data-bs-target="#documentos" type="button"
                    role="tab" aria-controls="documentos" aria-selected="false">DOCUMENTOS
            </button>
        </li>
    </ul>
    <!-- Tab panes -->
    <div class="tab-content" id="myTabContent">
        <div class="tab-pane fade show active p-3" id="datos-generales" role="tabpanel"
             aria-labelledby="datos-generales-tab">
            <!-- Contenido de DATOS GENERALES -->
            <?php include 'tabs_crear/tab_datos_generales.php' ?>
        </div>
        <div class="tab-pane fade p-3" id="caracteristicas" role="tabpanel" aria-labelledby="caracteristicas-tab">
            <!-- Contenido de CARACTERISTICAS -->
            <?php include 'tabs_crear/tab_caracteristicas.php' ?>
        </div>
        <div class="tab-pane fade p-3" id="proveedores" role="tabpanel" aria-labelledby="proveedores-tab">
            <!-- Contenido de PROVEEDORES -->
            <?php include 'tabs_crear/tab_proveedores.php' ?>
        </div>
        <div class="tab-pane fade p-3" id="documentos" role="tabpanel" aria-labelledby="documentos-tab">
            <!-- Contenido de DOCUMENTOS -->
            <div class="row">
                <div class="col-md-12">
                    <label for="doc_articulo" class="form-label">Subir documento:</label>
                    <input type="file" class="form-control" id="doc_articulo" name="doc_articulo">
                </div>
            </div>
        </div>
    </div>
</form>