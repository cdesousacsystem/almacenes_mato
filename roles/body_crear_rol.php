<form enctype="multipart/form-data" id="form_crear_rol">
    <!-- Nav tabs -->
    <ul class="nav nav-tabs" id="myTab" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link active" id="datos-generales-tab" data-bs-toggle="tab"
                    data-bs-target="#datos-generales" type="button" role="tab" aria-controls="datos-generales"
                    aria-selected="true">DATOS GENERALES
            </button>
        </li>
        <!-- <li class="nav-item" role="presentation">
            <button class="nav-link" id="permisos-tab" data-bs-toggle="tab"
                    data-bs-target="#permisos" type="button" role="tab" aria-controls="permisos"
                    aria-selected="false">PERMISOS
            </button>
        </li> -->
    </ul>
    <!-- Tab panes -->
    <div class="tab-content" id="myTabContent">
        <div class="tab-pane fade show active p-3" id="datos-generales" role="tabpanel"
             aria-labelledby="datos-generales-tab">
            <!-- Contenido de DATOS GENERALES -->
            <?php include 'tabs_crear/tab_datos_generales.php' ?>
        </div>
        
    </div>
</form>
