<form enctype="multipart/form-data" id="form_crear_solicitud">
    <input type="hidden" id="dias_seleccionados_input" name="dias_seleccionados">
    <div class="card p-3">
        <div class="row">
            <div class="col-md-6 mb-3">
                <label for="select-empleado2" class="form-label">Empleado:</label>
                <select class="form-select" id="select-empleado2" name="empleado" data-placeholder="Elija un empleado"
                        onchange="mostrarLoaderFecha(true), cargarDatePicker()">
                </select>
            </div>
            <div class="col-md-6 mb-3" style="margin-top: 2rem !important;">
                <p style="font-size: 1.1rem">Se seleccionarán <span id="dias_seleccionados"
                                                                    style="font-weight: bold">0</span> días de
                    vacaciones de <span id="dias_disponibles" style="font-weight: bold">0</span> días disponibles.</p>
            </div>
            <div class="col-md-12 mb-3">
                <label for="fechas" class="form-label">Fechas:</label>
                <div id="contenedor-fechas">
                    <input type="text" class="form-control" id="fechas" name="fechas"/>
                </div>
            </div>
        </div>
    </div>
</form>