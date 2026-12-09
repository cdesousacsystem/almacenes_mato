<?php
session_start();
?>
<div class="card">
    <div class="card-body">
        <div style="display: flex; justify-content: space-between">
            <h5 class="card-title">Listado de solicitudes</h5>
            <button class="btn btn-success" onclick="modalNuevaSolicitud()"><i class="fa-solid fa-plus"></i>&nbsp;Dar
                vacaciones
            </button>
        </div>
        <h6 class="card-subtitle mb-2 text-body-secondary">Filtros</h6>
        <div class="row mb-5">
            <input type="hidden" id="mi_id" value="<?php echo $_SESSION['login_id']; ?>">
            <div class="col-md-3">
                <label for="select-empleado" class="form-label">Empleado:</label>
                <select class="form-select" id="select-empleado" data-placeholder="Elija un empleado"
                        onchange="refrescarTabla();">
                </select>
            </div>
            <div class="col-md-3">
                <label for="fecha_inicio" class="form-label">Desde:</label>
                <input type="date" class="form-control" id="fecha_inicio"
                       value="<?php echo date('Y-m-01') ?>" onchange="refrescarTabla();">
            </div>
            <div class="col-md-3">
                <label for="fecha_fin" class="form-label">Hasta:</label>
                <input type="date" class="form-control" id="fecha_fin" value="<?php echo date('Y-12-31') ?>"
                       onchange="refrescarTabla();">
            </div>
            <div class="col-md-3">
                <label for="select-estado" class="form-label">Estado:</label>
                <select class="form-select" id="select-estado"
                        onchange="refrescarTabla();">
                    <option value="">Todas</option>
                    <option value="pendiente">Pendientes de aceptación</option>
                    <option value="confirmada">Confirmadas</option>
                    <option value="rechazada">Rechazadas</option>
                    <option value="pendiente_a">Pendientes de anulación</option>
                    <option value="anulada">Anuladas</option>
                </select>
            </div>
        </div>
        <table id="tabla_solicitudes_empleados" class="table table-striped">
            <thead>
            <tr>
                <th align="center">Empleado</th>
                <th align="center">Fecha inicio</th>
                <th align="center">Fecha fin</th>
                <th align="center">Estado</th>
                <th align="center">Acciones</th>
            </tr>
            </thead>
        </table>
    </div>
</div>
<!-- Modal Crear-->
<div class="modal fade" id="modal_nueva_solicitud" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Dar vacaciones</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="body_modal_nueva_solicitud">
            </div>
            <div class="modal-footer">
                <div class="w-100" style="display: flex; justify-content: space-between">
                    <button type="button" class="btn btn-danger" data-bs-dismiss="modal"><i
                                class="fa-solid fa-xmark"></i>&nbsp;Cancelar
                    </button>
                    <button type="button" id="btn-guardar" class="btn btn-success" onclick="guardarSolicitud()"><i
                                class="fa-solid fa-floppy-disk"></i>&nbsp;Guardar
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Modal Editar-->
<div class="modal fade" id="modal_editar_solicitud" tabindex="-1" aria-labelledby="exampleModalLabel"
     aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Editar solicitud</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="body_modal_editar_solicitud">
            </div>
            <div class="modal-footer">
                <div class="w-100" style="display: flex; justify-content: space-between">
                    <button type="button" class="btn btn-danger" data-bs-dismiss="modal"><i
                                class="fa-solid fa-xmark"></i>&nbsp;Cancelar
                    </button>
                    <button type="button" id="btn-editar" class="btn btn-success" onclick="editarSolicitud()"><i
                                class="fa-solid fa-floppy-disk"></i>&nbsp;Guardar
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Modal Ver-->
<div class="modal fade" id="modal_ver_solicitud" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Ver solicitud</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="body_modal_ver_solicitud">
            </div>
            <div class="modal-footer"></div>
        </div>
    </div>
</div>

<script>
    //VARIABLES NECESARIAS
    let table;

    //METODOS GENERALES
    $(document).ready(function () {
        initSelectUsuarios();
        iniciarTabla();
    });

    function initSelectUsuarios() {
        var selectUsuario = $('#select-empleado');

        selectUsuario.select2({
            theme: "bootstrap-5",
            width: $(this).data('width') ? $(this).data('width') : $(this).hasClass('w-100') ? '100%' : 'style',
            placeholder: $(this).data('placeholder'),
            allowClear: true,
            ajax: {
                url: 'usuarios/acciones/select2_usuarios.php',
                dataType: 'json',
                delay: 250,
                data: function (params) {
                    return {
                        q: params.term
                    };
                },
                processResults: function (data) {
                    return {
                        results: data
                    };
                },
                cache: true
            }
        });
    }

    function initSelectUsuarios2(nuevo, modal) {
        var editar = "";
        var idUsuario = "";

        if (!nuevo) {
            editar = "_e";
            idUsuario = $('#usuario').val();
        }

        var selectUsuario = $('#select-empleado2' + editar);

        selectUsuario.select2({
            theme: "bootstrap-5",
            width: $(this).data('width') ? $(this).data('width') : $(this).hasClass('w-100') ? '100%' : 'style',
            placeholder: $(this).data('placeholder'),
            dropdownParent: modal,
            allowClear: true,
            ajax: {
                url: 'usuarios/acciones/select2_usuarios.php',
                dataType: 'json',
                delay: 250,
                data: function (params) {
                    return {
                        q: params.term
                    };
                },
                processResults: function (data) {
                    return {
                        results: data
                    };
                },
                cache: true
            }
        });

        if (!nuevo) {
            $.ajax({
                url: 'usuarios/acciones/get_user_by_id.php',
                data: {id: idUsuario},
                dataType: 'json',
                success: function (data) {
                    // Crear una nueva opción si no existe
                    if (selectUsuario.find("option[value='" + data.id + "']").length) {
                        selectUsuario.val(data.id).trigger('change');
                    } else {
                        var newOption = new Option(data.text, data.id, true, true);
                        selectUsuario.append(newOption).trigger('change');
                    }
                }
            });
        }
    }

    function mostrarLoaderFecha(nuevo) {
        let editar = nuevo ? '' : '_e';
        let contenedor = $('#fechas' + editar).parent();

        contenedor.html(`
            <div class="d-flex justify-content-center align-items-center" style="height: 38px;">
                <div class="spinner-border text-primary spinner-border-sm" role="status">
                    <span class="visually-hidden">Cargando...</span>
                </div>
            </div>
        `);
    }

    function cargarDatePicker(nuevo, id_vacaciones) {
        var editar = "";

        if (!nuevo) {
            editar = "_e";
        }

        let idUsuario = $('#select-empleado2' + editar).val();
        if (idUsuario === null && !nuevo) {
            idUsuario = $('#usuario').val();
        }

        $.ajax({
            url: 'vacaciones/acciones/obtener_tipo_y_horario.php',
            method: 'POST',
            data: {"id_usuario": idUsuario},
            success: function (respUsuario) {
                var datosUsuario = JSON.parse(respUsuario);
                var tipoVacaciones = datosUsuario.tipo_vacaciones;
                var idHorario = datosUsuario.id_horario;

                $.ajax({
                    url: 'vacaciones/api/get_festivos.php',
                    method: 'POST',
                    success: function (resp) {
                        var respFestivos = JSON.parse(resp);

                        var festivos = tipoVacaciones === 'l' ? respFestivos : [];
                        var fechasEspeciales = [];
                        var coloresPorTipo = {
                            nacional: '#67c405',
                            autonomico: '#249dd7',
                            local: '#fe28fd'
                        };

                        $('.legend-container').remove();
                        var legendContainer = $('<div class="legend-container"></div>');
                        var tiposUnicos = new Set();

                        for (var i = 0; i < festivos.length; i++) {
                            var fecha = moment(festivos[i].fecha, 'YYYY-MM-DD');
                            var tipo = festivos[i].tipo;
                            var color = coloresPorTipo[tipo] || '#cccccc';

                            fechasEspeciales.push({
                                date: fecha,
                                color: color,
                                nombre: festivos[i].nombre
                            });

                            if (!tiposUnicos.has(tipo)) {
                                tiposUnicos.add(tipo);
                                var legendItem = $('<div class="legend-item"></div>');
                                var colorCircle = $('<span class="color-circle"></span>').css('background-color', color);
                                var label = $('<span class="legend-label"></span>').text(tipo.charAt(0).toUpperCase() + tipo.slice(1));
                                legendItem.append(colorCircle).append(label);
                                legendContainer.append(legendItem);
                            }
                        }

                        function continuarConVacaciones() {
                            $.ajax({
                                url: 'vacaciones/acciones/comprobar_dias_vacaciones.php',
                                method: 'POST',
                                data: {
                                    "id_usuario": idUsuario,
                                    "id_vacaciones": id_vacaciones
                                },
                                success: function (respuesta) {
                                    var data = JSON.parse(respuesta);
                                    var vacaciones = data.vacaciones;

                                    var colorVacaciones = '#ffd166';
                                    var diasBloqueados = [];

                                    for (var i = 0; i < vacaciones.length; i++) {
                                        var fechaMoment = moment(vacaciones[i], 'YYYY-MM-DD');
                                        fechasEspeciales.push({
                                            date: fechaMoment,
                                            color: colorVacaciones,
                                            nombre: 'Vacaciones'
                                        });
                                        diasBloqueados.push(fechaMoment.format('YYYY-MM-DD'));
                                    }

                                    if (!tiposUnicos.has('vacaciones')) {
                                        tiposUnicos.add('vacaciones');
                                        var legendItem = $('<div class="legend-item"></div>');
                                        var colorCircle = $('<span class="color-circle"></span>').css('background-color', colorVacaciones);
                                        var label = $('<span class="legend-label"></span>').text('Vacaciones');
                                        legendItem.append(colorCircle).append(label);
                                        legendContainer.append(legendItem);
                                    }

                                    let fecha_inicio = moment().format('DD/MM/YYYY'),
                                        fecha_fin = moment().format('DD/MM/YYYY');

                                    if (!nuevo) {
                                        fecha_inicio = $('#fecha_inicio_v').val();
                                        fecha_fin = $('#fecha_fin_v').val();
                                    }

                                    $('#contenedor-fechas' + editar).html(`
                                <input type="text" class="form-control" id="fechas${editar}" name="fechas" value="${fecha_inicio} - ${fecha_fin}" />
                            `);

                                    $('#fechas' + editar).before(legendContainer);

                                    $('#fechas' + editar).daterangepicker({
                                        opens: 'center',
                                        locale: {
                                            format: 'DD/MM/YYYY',
                                            applyLabel: "Aplicar",
                                            cancelLabel: "Cancelar",
                                            fromLabel: "Desde",
                                            toLabel: "Hasta",
                                            customRangeLabel: "Personalizado",
                                            daysOfWeek: ["Dom", "Lun", "Mar", "Mié", "Jue", "Vie", "Sáb"],
                                            monthNames: ["Enero", "Febrero", "Marzo", "Abril", "Mayo", "Junio", "Julio", "Agosto", "Septiembre", "Octubre", "Noviembre", "Diciembre"],
                                            firstDay: 1
                                        },
                                        isInvalidDate: function (date) {
                                            return date.diff(moment(), 'days') < 0 || diasBloqueados.includes(date.format('YYYY-MM-DD'));
                                        },
                                        isCustomDate: function (date) {
                                            for (var i = 0; i < fechasEspeciales.length; i++) {
                                                if (date.isSame(fechasEspeciales[i].date, 'day')) {
                                                    return 'custom-date-' + i;
                                                }
                                            }
                                            return false;
                                        }
                                    });

                                    for (var i = 0; i < fechasEspeciales.length; i++) {
                                        $('<style>')
                                            .prop('type', 'text/css')
                                            .html('.custom-date-' + i + ' { background-color: ' + fechasEspeciales[i].color + ' !important; color: black !important; border-radius: 50%; opacity: 0.7; }')
                                            .appendTo('head');
                                    }

                                    $('<style>')
                                        .prop('type', 'text/css')
                                        .html('.daterangepicker .in-range, .daterangepicker .start-date { background-color:rgb(0, 0, 0) !important; color: white !important; }')
                                        .appendTo('head');

                                    $('<style>')
                                        .prop('type', 'text/css')
                                        .html(`.legend-container {
                                    display: flex;
                                    gap: 10px;
                                    margin-bottom: 8px;
                                    font-size: 12px;
                                    align-items: center;
                                    flex-wrap: wrap;
                                }
                                .legend-item {
                                    display: flex;
                                    align-items: center;
                                    gap: 5px;
                                }
                                .color-circle {
                                    width: 12px;
                                    height: 12px;
                                    border-radius: 50%;
                                    display: inline-block;
                                }
                                .legend-label {
                                    color: #333;
                                }`)
                                        .appendTo('head');

                                    $('#fechas' + editar).on('apply.daterangepicker', function (ev, picker) {
                                        var startDate = picker.startDate.clone().startOf('day');
                                        var endDate = picker.endDate.clone().startOf('day');
                                        var diasSeleccionados = 0;

                                        var fechaIterada = startDate.clone();

                                        while (fechaIterada.isSameOrBefore(endDate)) {
                                            var incluirDia = true;

                                            if (tipoVacaciones === 'l') {
                                                var fechaStr = fechaIterada.format('YYYY-MM-DD');

                                                // Buscar si está en festivos o días no laborables
                                                for (var i = 0; i < fechasEspeciales.length; i++) {
                                                    if (fechasEspeciales[i].date.isSame(fechaIterada, 'day')) {
                                                        if (fechasEspeciales[i].nombre === 'No laborable' || coloresPorTipo[festivos[i]?.tipo]) {
                                                            incluirDia = false;
                                                            break;
                                                        }
                                                    }
                                                }
                                            }

                                            if (incluirDia) {
                                                diasSeleccionados++;
                                            }

                                            fechaIterada.add(1, 'day');
                                        }

                                        $('#dias_seleccionados' + editar).text(diasSeleccionados);
                                        $('#dias_seleccionados_input' + editar).val(diasSeleccionados);

                                        if (!nuevo) {
                                            let diasIniciales = parseInt($('#dias_inicial').val());
                                            let diasDisponibles = parseInt($('#dias_disponibles_e').text());

                                            if (diasIniciales > diasSeleccionados) {
                                                let diasDisponiblesNuevos = diasDisponibles + diasIniciales - diasSeleccionados;
                                                $('#dias_disponibles_e').text(diasDisponiblesNuevos);
                                            }
                                        }
                                    });
                                }
                            });
                        }

                        if (tipoVacaciones === 'l') {
                            $.ajax({
                                url: 'vacaciones/acciones/obtener_horario_usuario.php',
                                method: 'POST',
                                data: {"id_horario": idHorario},
                                success: function (respHorario) {
                                    var datosHorario = JSON.parse(respHorario);
                                    var diasSemana = ['lunes', 'martes', 'miercoles', 'jueves', 'viernes', 'sabado', 'domingo'];
                                    var diasNoLaborables = [];

                                    for (let i = 0; i < diasSemana.length; i++) {
                                        let dia = diasSemana[i];
                                        let campo = 'horas_' + dia;
                                        if (parseFloat(datosHorario[campo]) === 0) {
                                            diasNoLaborables.push((i + 1) % 7); // Moment.js: 0=domingo, 6=sábado
                                        }
                                    }

                                    var colorNoLaborable = '#ff9e9e';
                                    var hoy = moment().startOf('year');
                                    var finAnio = moment().endOf('year');

                                    while (hoy.isSameOrBefore(finAnio)) {
                                        if (diasNoLaborables.includes(hoy.day())) {
                                            fechasEspeciales.push({
                                                date: hoy.clone(),
                                                color: colorNoLaborable,
                                                nombre: 'No laborable'
                                            });
                                        }
                                        hoy.add(1, 'day');
                                    }

                                    var legendItem = $('<div class="legend-item"></div>');
                                    var colorCircle = $('<span class="color-circle"></span>').css('background-color', colorNoLaborable);
                                    var label = $('<span class="legend-label"></span>').text('No laborable');
                                    legendItem.append(colorCircle).append(label);
                                    legendContainer.append(legendItem);

                                    continuarConVacaciones();
                                }
                            });
                        } else {
                            continuarConVacaciones();
                        }
                    }
                });
            }
        });
    }

    function obtenerDiasVacaciones(nuevo) {
        var editar = "";

        if (!nuevo) {
            editar = "_e";
        }

        let idUsuario = $('#select-empleado2' + editar).val();

        $.ajax({
            url: 'vacaciones/acciones/obtener_dias_vacaciones.php',
            method: 'POST',
            data: {"id_usuario": idUsuario},
            success: function (resp) {
                $('#dias_disponibles' + editar).text(resp);
            }
        });
    }

    function iniciarTabla() {
        table = $('#tabla_solicitudes_empleados').DataTable({
            "ajax": {
                "url": "vacaciones/acciones/listar_vacaciones.php",
                "type": "POST", // Método POST para enviar los parámetros
                "data": function (d) {
                    d.id_usuario = $('#select-empleado').val();
                    d.fecha_inicio = $('#fecha_inicio').val();
                    d.fecha_fin = $('#fecha_fin').val();
                    d.estado = $('#select-estado').val();
                }
            },
            "columns": [
                {"data": "usuario"},
                {"data": "fecha_inicio_formateada"},
                {"data": "fecha_fin_formateada"},
                {"data": "row_estado"},
                {
                    "data": "id",
                    "render": function (data, type, row, meta) {
                        let botones = "";
                        const hoy = new Date().toISOString().split('T')[0]; // formato YYYY-MM-DD

                        if (row.estado === "pendiente") {
                            let idBtnA = "btn_aceptar_vacaciones_" + data;
                            let idBtnR = "btn_rechazar_vacaciones_" + data;
                            botones = `
                                <div class="btn-group" role="group">
                                    <button class="btn btn-primary" onclick="verSolicitud('${data}')">
                                        <i class="fa-solid fa-eye"></i> Ver solicitud
                                    </button>
                                    <button id="${idBtnA}" class="btn btn-success" onclick="accionAceptar('${data}', false)">
                                        <i class="fa-solid fa-check"></i> Aceptar
                                    </button>
                                    <button id="${idBtnR}" class="btn btn-danger" onclick="accionRechazar('${data}', false)">
                                        <i class="fa-solid fa-xmark"></i> Rechazar
                                    </button>
                                </div>
                            `;
                        } else if (row.estado === "confirmada" && row.fecha_inicio > hoy) {
                            botones = `
                                <div class="btn-group" role="group">
                                    <button class="btn btn-warning" onclick="modalEditarSolicitud('${data}')">
                                        <i class="fa-solid fa-pen-to-square"></i> Editar
                                    </button>
                                    <button class="btn btn-dark" onclick="anularSolicitud('${data}', true)">
                                        <i class="fa-solid fa-ban"></i> Anular
                                    </button>
                                </div>
                            `;
                        } else if (row.estado === "pendiente_a") {
                            let idBtnA = "btn_aceptar_anulacion_" + data;
                            let idBtnR = "btn_rechazar_anulacion_" + data;
                            botones = `
                                <div class="btn-group" role="group">
                                    <button class="btn btn-primary" onclick="verSolicitud('${data}')">
                                        <i class="fa-solid fa-eye"></i> Ver solicitud
                                    </button>
                                    <button id="${idBtnA}" class="btn btn-success" onclick="accionAceptar('${data}', true)">
                                        <i class="fa-solid fa-check"></i> Aceptar
                                    </button>
                                    <button id="${idBtnR}" class="btn btn-danger" onclick="accionRechazar('${data}', true)">
                                        <i class="fa-solid fa-xmark"></i> Rechazar
                                    </button>
                                </div>
                            `;
                        } else {
                            botones = `
                                <button class="btn btn-primary" onclick="verSolicitud('${data}')">
                                        <i class="fa-solid fa-eye"></i> Ver solicitud
                                </button>
                            `;
                        }

                        return botones;
                    }
                }
            ],
            language: {
                "sProcessing": "Procesando...",
                "sLengthMenu": "Mostrar _MENU_ registros",
                "sZeroRecords": "No se encontraron resultados",
                "sEmptyTable": "Ningún dato disponible en esta tabla",
                "sInfo": "Mostrando registros del _START_ al _END_ de un total de _TOTAL_ registros",
                "sInfoEmpty": "Mostrando registros del 0 al 0 de un total de 0 registros",
                "sInfoFiltered": "(filtrado de un total de _MAX_ registros)",
                "sSearch": "Buscar:",
                "sInfoThousands": ",",
                "sLoadingRecords": "Cargando...",
                "oPaginate": {
                    "sFirst": "Primero",
                    "sLast": "Último",
                    "sNext": "Siguiente",
                    "sPrevious": "Anterior"
                },
                "oAria": {
                    "sSortAscending": ": Activar para ordenar la columna de manera ascendente",
                    "sSortDescending": ": Activar para ordenar la columna de manera descendente"
                }
            }
        });
    }

    function refrescarTabla() {
        table.ajax.reload();
    }

    //METODOS PARA CREAR SOLICITUDES
    function modalNuevaSolicitud() {
        var modal = $('#modal_nueva_solicitud');

        $.ajax({
            url: 'vacaciones/body_crear_solicitud_admin.php',
            method: 'POST',
            success: function (resp) {
                $('#body_modal_nueva_solicitud').html(resp);
                modal.modal('show');
                initSelectUsuarios2(true, modal);
                cargarDatePicker(true, null);
                $(document).on('change', '#select-empleado2', function () {
                    mostrarLoaderFecha(true);
                    cargarDatePicker(true, null);
                    obtenerDiasVacaciones(true);
                });
            }
        });
    }

    function guardarSolicitud() {
        // Referencia al botón
        const btn = $('#btn-guardar');
        const originalHTML = btn.html();

        // Cambiar a estado "enviando"
        btn.prop('disabled', true);
        btn.html('<i class="fa fa-spinner fa-spin"></i>&nbsp;Cargando...');

        // Obtener el formulario
        var form = document.getElementById('form_crear_solicitud');

        // Crear un nuevo objeto FormData
        var formData = new FormData(form);

        $.ajax({
            url: 'vacaciones/acciones/dar_vacaciones_admin.php',
            method: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function (resp) {
                // Restaurar el botón
                btn.prop('disabled', false);
                btn.html(originalHTML);

                var data = JSON.parse(resp);

                if (data.success) {
                    Swal.fire({
                        title: data.message,
                        text: data.text,
                        icon: 'success',
                        confirmButtonText: 'Ok!'
                    });
                    setTimeout(function () {
                        $('#modal_nueva_solicitud').modal('hide');
                        refrescarTabla();
                        Swal.close();
                    }, 1500);
                } else {
                    Swal.fire({
                        title: data.message,
                        icon: 'error',
                        confirmButtonText: 'Ok!'
                    });
                    setTimeout(function () {
                        $('#modal_nueva_solicitud').modal('hide');
                        refrescarTabla();
                        Swal.close();
                    }, 1500);
                }
            }
        });
    }

    //METODOS PARA EDITAR SOLICITUDES
    function modalEditarSolicitud(id) {
        var modal = $('#modal_editar_solicitud');

        $.ajax({
            url: 'vacaciones/body_editar_solicitud_admin.php',
            method: 'POST',
            data: {
                "id": id,
            },
            success: function (resp) {
                $('#body_modal_editar_solicitud').html(resp);
                modal.modal('show');
                initSelectUsuarios2(false, modal);
                cargarDatePicker(false, id);
                $(document).on('change', '#select-empleado2_e', function () {
                    mostrarLoaderFecha(false);
                    cargarDatePicker(false, id);
                    obtenerDiasVacaciones(false);
                });
            }
        });
    }

    function editarSolicitud() {
        // Referencia al botón
        const btn = $('#btn-editar');
        const originalHTML = btn.html();

        // Cambiar a estado "enviando"
        btn.prop('disabled', true);
        btn.html('<i class="fa fa-spinner fa-spin"></i>&nbsp;Cargando...');

        // Obtener el formulario
        var form = document.getElementById('form_editar_solicitud');

        // Crear un nuevo objeto FormData
        var formData = new FormData(form);

        $.ajax({
            url: 'vacaciones/acciones/editar_vacaciones_admin.php',
            method: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function (resp) {
                // Restaurar el botón
                btn.prop('disabled', false);
                btn.html(originalHTML);

                var data = JSON.parse(resp);

                if (data.success) {
                    Swal.fire({
                        title: data.message,
                        text: data.text,
                        icon: 'success',
                        confirmButtonText: 'Ok!'
                    });
                    setTimeout(function () {
                        $('#modal_editar_solicitud').modal('hide');
                        refrescarTabla();
                        Swal.close();
                    }, 1500);
                } else {
                    Swal.fire({
                        title: data.message,
                        icon: 'error',
                        confirmButtonText: 'Ok!'
                    });
                    setTimeout(function () {
                        $('#modal_editar_solicitud').modal('hide');
                        refrescarTabla();
                        Swal.close();
                    }, 1500);
                }
            }
        });
    }

    function accionAceptar(id, anulacion) {
        if (anulacion) {
            anularSolicitud(id, false);
        } else {
            aceptarSolicitud(id);
        }
    }

    function accionRechazar(id, anulacion) {
        if (anulacion) {
            rechazarAnulacion(id);
        } else {
            rechazarSolicitud(id);
        }
    }

    function aceptarSolicitud(id) {
        Swal.fire({
            title: "¿Está seguro de que desea aceptar la solicitud?",
            showCancelButton: true,
            cancelButtonText: "No",
            confirmButtonText: "Sí",
            icon: "warning"
        }).then((result) => {
            if (result.isConfirmed) {
                // Referencia al botón
                const btn = $('#btn_aceptar_vacaciones_' + id);
                const originalHTML = btn.html();

                // Cambiar a estado "enviando"
                btn.prop('disabled', true);
                btn.html('<i class="fa fa-spinner fa-spin"></i>&nbsp;Cargando...');

                $.ajax({
                    url: 'vacaciones/acciones/aceptar_solicitud.php',
                    method: 'POST',
                    data: {
                        "id": id
                    },
                    success: function (resp) {
                        // Restaurar el botón
                        btn.prop('disabled', false);
                        btn.html(originalHTML);

                        var data = JSON.parse(resp);

                        if (data.success) {
                            Swal.fire({
                                title: data.message,
                                text: data.text,
                                icon: 'success',
                                confirmButtonText: 'Ok!'
                            });
                            setTimeout(function () {
                                refrescarTabla();
                                Swal.close();
                            }, 1500);
                        } else {
                            Swal.fire({
                                title: data.message,
                                icon: 'error',
                                confirmButtonText: 'Ok!'
                            });
                            setTimeout(function () {
                                refrescarTabla();
                                Swal.close();
                            }, 1500);
                        }
                    }
                });
            }
        });
    }

    function rechazarSolicitud(id) {
        Swal.fire({
            title: "¿Está seguro de que desea rechazar la solicitud?",
            showCancelButton: true,
            cancelButtonText: "No",
            confirmButtonText: "Sí",
            icon: "warning"
        }).then((result) => {
            if (result.isConfirmed) {
                // Referencia al botón
                const btn = $('#btn_rechazar_vacaciones_' + id);
                const originalHTML = btn.html();

                // Cambiar a estado "enviando"
                btn.prop('disabled', true);
                btn.html('<i class="fa fa-spinner fa-spin"></i>&nbsp;Cargando...');

                $.ajax({
                    url: 'vacaciones/acciones/rechazar_solicitud.php',
                    method: 'POST',
                    data: {
                        "id": id
                    },
                    success: function (resp) {
                        // Restaurar el botón
                        btn.prop('disabled', false);
                        btn.html(originalHTML);

                        var data = JSON.parse(resp);

                        if (data.success) {
                            Swal.fire({
                                title: data.message,
                                text: data.text,
                                icon: 'success',
                                confirmButtonText: 'Ok!'
                            });
                            setTimeout(function () {
                                refrescarTabla();
                                Swal.close();
                            }, 1500);
                        } else {
                            Swal.fire({
                                title: data.message,
                                icon: 'error',
                                confirmButtonText: 'Ok!'
                            });
                            setTimeout(function () {
                                refrescarTabla();
                                Swal.close();
                            }, 1500);
                        }
                    }
                });
            }
        });
    }

    //BORRAR
    function borrarSolicitud(id) {
        Swal.fire({
            title: "¿Está seguro de que desea borrar la solicitud?",
            showCancelButton: true,
            cancelButtonText: "No",
            confirmButtonText: "Sí",
            icon: "warning"
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: 'vacaciones/acciones/borrar_solicitud.php',
                    method: 'POST',
                    data: {
                        "id": id
                    },
                    success: function (resp) {
                        var data = JSON.parse(resp);

                        if (data.success) {
                            Swal.fire({
                                title: data.message,
                                icon: 'success',
                                confirmButtonText: 'Ok!'
                            });
                            setTimeout(function () {
                                refrescarTabla();
                                Swal.close();
                            }, 1500);
                        } else {
                            Swal.fire({
                                title: data.message,
                                icon: 'error',
                                confirmButtonText: 'Ok!'
                            });
                            setTimeout(function () {
                                refrescarTabla();
                                Swal.close();
                            }, 1500);
                        }
                    }
                });
            }
        });
    }

    //ANULAR
    function anularSolicitud(id, pedirMotivo) {
        if (pedirMotivo) {
            Swal.fire({
                title: "Motivo de la anulación",
                input: "text",
                inputPlaceholder: "Escriba el motivo...",
                inputValidator: (value) => {
                    if (!value) {
                        return "Debe escribir un motivo para anular la solicitud.";
                    }
                },
                showCancelButton: true,
                cancelButtonText: "Cancelar",
                confirmButtonText: "Anular",
                icon: "warning"
            }).then((result) => {
                if (result.isConfirmed) {
                    const motivo = result.value;

                    enviarAnulacion(id, motivo);
                }
            });
        } else {
            Swal.fire({
                title: "¿Está seguro de que desea anular la solicitud?",
                showCancelButton: true,
                cancelButtonText: "No",
                confirmButtonText: "Sí",
                icon: "warning"
            }).then((result) => {
                if (result.isConfirmed) {
                    enviarAnulacion(id, ""); // motivo vacío
                }
            });
        }
    }

    function enviarAnulacion(id, motivo) {
        // Referencia al botón
        const btn = $('#btn_aceptar_anulacion_' + id);
        const originalHTML = btn.html();

        // Cambiar a estado "enviando"
        btn.prop('disabled', true);
        btn.html('<i class="fa fa-spinner fa-spin"></i>&nbsp;Cargando...');

        $.ajax({
            url: 'vacaciones/acciones/anular_solicitud.php',
            method: 'POST',
            data: {
                id: id,
                motivo: motivo
            },
            success: function (resp) {
                // Restaurar el botón
                btn.prop('disabled', false);
                btn.html(originalHTML);

                var data = JSON.parse(resp);

                Swal.fire({
                    title: data.message,
                    text: data.text,
                    icon: data.success ? 'success' : 'error',
                    confirmButtonText: 'Ok!'
                });

                setTimeout(function () {
                    refrescarTabla();
                    Swal.close();
                }, 1500);
            }
        });
    }

    function rechazarAnulacion(id) {
        Swal.fire({
            title: "¿Está seguro de que desea rechazar la solicitud de anulación?",
            showCancelButton: true,
            cancelButtonText: "No",
            confirmButtonText: "Sí",
            icon: "warning"
        }).then((result) => {
            if (result.isConfirmed) {
                // Referencia al botón
                const btn = $('#btn_rechazar_anulacion_' + id);
                const originalHTML = btn.html();

                // Cambiar a estado "enviando"
                btn.prop('disabled', true);
                btn.html('<i class="fa fa-spinner fa-spin"></i>&nbsp;Cargando...');

                $.ajax({
                    url: 'vacaciones/acciones/rechazar_anulacion.php',
                    method: 'POST',
                    data: {
                        "id": id
                    },
                    success: function (resp) {
                        // Restaurar el botón
                        btn.prop('disabled', false);
                        btn.html(originalHTML);

                        var data = JSON.parse(resp);

                        if (data.success) {
                            Swal.fire({
                                title: data.message,
                                text: data.text,
                                icon: 'success',
                                confirmButtonText: 'Ok!'
                            });
                            setTimeout(function () {
                                refrescarTabla();
                                Swal.close();
                            }, 1500);
                        } else {
                            Swal.fire({
                                title: data.message,
                                icon: 'error',
                                confirmButtonText: 'Ok!'
                            });
                            setTimeout(function () {
                                refrescarTabla();
                                Swal.close();
                            }, 1500);
                        }
                    }
                });
            }
        });
    }

    //VER
    // DOM elements
    let firstMonthContainer = null;
    let secondMonthContainer = null;

    // Obtener fechas desde los inputs
    let startDate = null;
    let endDate = null;
    let firstMonthDate = null;
    let secondMonthDate = null;

    // Selection state
    let selectingStart = false;
    let tempStartDate = null;
    let hoveredDate = null;

    // Month names
    const monthNames = [
        "Enero", "Febrero", "Marzo", "Abril", "Mayo", "Junio",
        "Julio", "Agosto", "Septiembre", "Octubre", "Noviembre", "Diciembre"
    ];

    function parseFechaInput(valor) {
        const [anio, mes, dia] = valor.split('-').map(Number);
        return new Date(anio, mes - 1, dia);
    }

    function verSolicitud(id) {
        var modal = $('#modal_ver_solicitud');

        $.ajax({
            url: 'vacaciones/body_ver_solicitud.php',
            method: 'POST',
            data: {
                "id": id,
            },
            success: function (resp) {
                $('#body_modal_ver_solicitud').html(resp);
                modal.modal('show');

                // Actualiza variables después de cargar contenido si se han modificado
                firstMonthContainer = document.getElementById('firstMonth');
                secondMonthContainer = document.getElementById('secondMonth');

                startDate = parseFechaInput($('#fecha_inicio_s').val());
                endDate = parseFechaInput($('#fecha_fin_s').val());
                firstMonthDate = new Date(startDate.getFullYear(), startDate.getMonth(), 1);
                secondMonthDate = new Date(endDate.getFullYear(), endDate.getMonth(), 1);

                initCalendars();
            }
        });
    }

    // Initialize calendars
    function initCalendars() {
        // If start and end dates are in different months, show both months
        if (startDate.getMonth() !== endDate.getMonth() || startDate.getFullYear() !== endDate.getFullYear()) {
            firstMonthDate = new Date(startDate.getFullYear(), startDate.getMonth(), 1);
            secondMonthDate = new Date(endDate.getFullYear(), endDate.getMonth(), 1);
        } else {
            // If same month, show current month and next month
            firstMonthDate = new Date(startDate.getFullYear(), startDate.getMonth(), 1);
            secondMonthDate = new Date(startDate.getFullYear(), startDate.getMonth() + 1, 1);
        }
        renderCalendars();
    }

    // Render both calendars
    function renderCalendars() {
        renderMonth(firstMonthContainer, firstMonthDate);
        renderMonth(secondMonthContainer, secondMonthDate);
    }

    // Render a single month
    function renderMonth(container, monthDate) {
        const month = monthDate.getMonth();
        const year = monthDate.getFullYear();

        // Set month header
        container.querySelector('.month-header').textContent = `${monthNames[month]} ${year}`;

        // Clear previous days
        const daysContainer = container.querySelector('.days');
        daysContainer.innerHTML = '';

        // Get first day of month and days in month
        let firstDayOfMonth = new Date(year, month, 1).getDay();
        // Convert Sunday (0) to 6 for Spanish calendar (Monday is 0)
        firstDayOfMonth = firstDayOfMonth === 0 ? 6 : firstDayOfMonth - 1;

        const daysInMonth = new Date(year, month + 1, 0).getDate();

        // Add empty cells for days before the 1st of the month
        for (let i = 0; i < firstDayOfMonth; i++) {
            const emptyDay = document.createElement('div');
            emptyDay.className = 'day empty';
            daysContainer.appendChild(emptyDay);
        }

        // Add days of the month
        for (let i = 1; i <= daysInMonth; i++) {
            const dayElement = document.createElement('div');
            dayElement.className = 'day';
            dayElement.textContent = i;

            const currentDate = new Date(year, month, i);

            // Check if date is in range
            if (isDateInRange(currentDate)) {
                dayElement.classList.add('in-range');
            }

            // Check if date is start or end date
            if (isStartDate(currentDate)) {
                dayElement.classList.add('start-date');
            }

            if (isEndDate(currentDate)) {
                dayElement.classList.add('end-date');
            }

            // Add click event
            dayElement.addEventListener('click', function () {
                handleDateClick(currentDate);
            });

            // Add hover event for range preview
            dayElement.addEventListener('mouseenter', function () {
                if (tempStartDate) {
                    hoveredDate = currentDate;
                    renderCalendars();
                }
            });

            daysContainer.appendChild(dayElement);
        }
    }

    // Handle date click
    function handleDateClick(date) {
        if (selectingStart || date > endDate) {
            // Start new selection
            tempStartDate = date;
            startDate = date;
            endDate = date;
            selectingStart = false;
        } else if (tempStartDate) {
            // Complete selection
            if (date < tempStartDate) {
                // If clicked date is before temp start date, swap them
                endDate = tempStartDate;
                startDate = date;
            } else {
                startDate = tempStartDate;
                endDate = date;
            }
            tempStartDate = null;
        } else {
            // Start new selection
            tempStartDate = date;
            startDate = date;
            endDate = date;
            selectingStart = false;
        }

        renderCalendars();
    }

    // Check if date is in range
    function isDateInRange(date) {
        const currentStart = tempStartDate || startDate;
        const currentEnd = tempStartDate ? hoveredDate || tempStartDate : endDate;

        const normalizedDate = new Date(date.getFullYear(), date.getMonth(), date.getDate());
        const normalizedStart = new Date(currentStart.getFullYear(), currentStart.getMonth(), currentStart.getDate());
        const normalizedEnd = new Date(currentEnd.getFullYear(), currentEnd.getMonth(), currentEnd.getDate());

        return normalizedDate >= normalizedStart && normalizedDate <= normalizedEnd;
    }

    // Check if date is start date
    function isStartDate(date) {
        const currentStart = tempStartDate || startDate;
        return date.getDate() === currentStart.getDate() &&
            date.getMonth() === currentStart.getMonth() &&
            date.getFullYear() === currentStart.getFullYear();
    }

    // Check if date is end date
    function isEndDate(date) {
        const currentEnd = tempStartDate ? hoveredDate || tempStartDate : endDate;
        return date.getDate() === currentEnd.getDate() &&
            date.getMonth() === currentEnd.getMonth() &&
            date.getFullYear() === currentEnd.getFullYear();
    }
</script>