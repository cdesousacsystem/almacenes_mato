<div class="card">
    <div class="card-body">
        <div style="display: flex; justify-content: space-between">
            <h5 class="card-title">Listado de Tareas</h5>
            <?php if (comprobarPermiso('crear_tarea')):?>
                <button class="btn btn-success" onclick="sessionStorage.setItem('nueva_tarea', true);modalNuevoTarea(false)"><i class="fa-solid fa-plus"></i>&nbsp;Nueva tarea
                </button>
            <?php endif;?>
        </div>
        <h6 class="card-subtitle mb-2 text-body-secondary">Filtros</h6>
         <div class="col-md-4">
                <label for="select-estado" class="form-label">Estado:</label>
                <select class="form-select" id="select-estado" data-placeholder="Busque un estado" onchange="refrescarTabla();">
                    <option value="abierto" selected>Abierto</option>
                    <option value="cerrado">Cerrado</option>
                </select>
            </div>
        <table id="tabla_tareas" class="table table-striped">
            <thead>
            <tr>
                <th>Nombre</th>
                <th>Fecha Hora Inicio</th>
                <th>Fecha Hora Fin</th>
                <th>Descripción</th>
                <th>Telefono</th>
                <th>Estado</th>
                <th>Acciones</th>
            </tr>
            </thead>
        </table>
    </div>
</div>
<!-- Modal Crear Tarea-->
<div class="modal fade" id="modal_nuevo_tareas" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-fullscreen">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Gestión de tareas nuevas</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close" onclick="window.close();"></button>
            </div>
            <div class="modal-body" id="body_modal_nuevo_tareas">
            </div>
            <div class="modal-footer">
                <div class="w-100" style="display: flex; justify-content: space-between">
                    <button type="button" class="btn btn-danger" data-bs-dismiss="modal" onclick="window.close();"><i
                                class="fa-solid fa-xmark"></i>&nbsp;Cancelar
                    </button>
                    <button type="button" class="btn btn-success" onclick="comprobarDatos(event, true)"><i
                                class="fa-solid fa-floppy-disk"></i>&nbsp;Guardar
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Modal Editar Tarea-->
<div class="modal fade" id="modal_editar_tareas" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-fullscreen">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Editar tareas</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close" onclick="window.close();"></button>
            </div>
            <div class="modal-body" id="body_modal_editar_tareas">
            </div>
            <div class="modal-footer">
                <div class="w-100" style="display: flex; justify-content: space-between">
                    <button type="button" class="btn btn-danger" data-bs-dismiss="modal" onclick="window.close();"><i
                                class="fa-solid fa-xmark"></i>&nbsp;Cancelar
                    </button>
                        <button type="button" class="btn btn-success" onclick="comprobarDatos(event, false)"><i
                                    class="fa-solid fa-floppy-disk"></i>&nbsp;Guardar
                        </button>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
    //VARIABLES NECESARIAS
    let table = $('#tabla_tareas');

    //METODOS GENERALES
    $(document).ready(function () {
        iniciarTabla();
        const ultimoIdTarea = sessionStorage.getItem('id_tarea');
        const nuevaTarea = sessionStorage.getItem('nueva_tarea');
        if(ultimoIdTarea) {
            modalEditarTarea(ultimoIdTarea,true);
            sessionStorage.removeItem('id_tarea');
        }
        if(nuevaTarea) {
            modalNuevoTarea(true);
            sessionStorage.removeItem('nueva_tarea');
        }
        sessionStorage.removeItem('id_tarea');
        sessionStorage.removeItem('nueva_tarea');
    });

    function iniciarTabla() {
        <?php if (comprobarPermiso('borrar_tarea')):?>
            display = "";
        <?php else:?>
            display = "style=display:none";
            <?php endif;?>
        table.DataTable({
            "ajax": {
                "url": "tareas/acciones/listar_tareas.php",
                "type": "POST",
                "data": function (d) {
                    d.estado = $('#select-estado').val(); // Enviamos el estado seleccionado al servidor
                }
            },
            "columns": [
                {"data": "tarea"},
                {"data": "fecha_hora_ini"},
                {"data": "fecha_hora_fin"},
                {"data": "obs"},
                {
                    "data": "telefono",
                    "render": function (data, type, row, meta) {
                        let telefono = data || '';
                        let whatsappIcon = '<img src="img/whatsapp.jpg" width="20px">';
                        if (telefono) {
                            // Enlace WhatsApp con el número de teléfono
                            let whatsappLink = '<a title="WhatsApp" href="https://web.whatsapp.com/send?phone=34' + telefono.replace(/\D/g, '') + '" target="_blank">' + whatsappIcon + '</a>';
                            return '<span style="white-space:nowrap;">' + telefono + ' ' + whatsappLink + '</span>';
                        } else {
                            return '';
                        }
                    }
                },
                {"data": "estado"},
                {
                    "data": "id_tarea",
                    "render": function (data, type, row, meta) {
                        return `<div style="display: flex; justify-content: left; gap: 5px;">
                                    <button class="btn btn-warning" onclick="modalEditarTarea('${data}',false)"><i class="fa-solid fa-pen-to-square"></i> Editar</button>
                                    <button class="btn btn-danger" ${display} onclick="borrarTarea('${data}')"><i class="fa-solid fa-trash-can"></i> Borrar</button>
                                </div>
                            `;
                    }
                }
            ],
            "order": [
                [1, 'desc']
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
        $('#tabla_tareas tbody').on('click', 'tr', function () {

            $(this).addClass('table-primary').siblings().removeClass('table-primary');

        });

        //doble click para editar aviso
        $('#tabla_tareas tbody').on('dblclick', 'tr', function () {
            const data = table.DataTable().row(this).data(); // Obtener los datos de la fila seleccionada
            id_tarea = data.id_tarea;
            modalEditarTarea(id_tarea,false);
        });
    }

    function refrescarTabla() {
        var currentPage = table.DataTable().page();
        table.DataTable().ajax.reload(null, false); // false = mantener la paginación
        table.DataTable().page(currentPage).draw('page');
    }

    function comprobarDatos(e, nuevo) {
        e.preventDefault();

        var editar = "";

        if (!nuevo) {
            editar = "_e";
        }

        var validado = true;

        if ($('#nombre' + editar).val() === '') {
            validado = false;
        }

        if (validado) {
            if (nuevo) {
                guardarTarea();
            } else {
                editarTarea();
            }
        } else {
            Swal.fire({
                title: 'Rellene los campos obligatorios.',
                icon: 'error',
                confirmButtonText: 'Cerrar'
            });
        }
    }

    //CREAR FAMILIAS
    function modalNuevoTarea(ventana) {
        var modal = $('#modal_nuevo_tareas');

        $.ajax({
            url: 'tareas/body_crear_tareas.php',
            method: 'POST',
            success: function (response) {
                var resp = JSON.parse(response);
                if (ventana) {
                    
                    $('#body_modal_nuevo_tareas').html(resp.htmlContent);
                    // Mostrar el modal
                    modal.modal('show');
                }else{
                    //abrimos una ventana nueva
                    window.open('inicio.php?page=tareas/listado', '', 'toolbar=no,location=no,status=no,menubar=no,scrollbars=yes,resizable=yes,width=1200,height=800');
                    //borramos el sessionStorage
                    sessionStorage.removeItem('nueva_tarea');
                }

            }
        });
    }

    function guardarTarea() {
        // Obtener el formulario
        var form = document.getElementById('form_crear_tareas');

        // Crear un nuevo objeto FormData
        var formData = new FormData(form);

        $.ajax({
            url: 'tareas/acciones/crear_tareas.php',
            method: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function (resp) {
                var response = JSON.parse(resp);

                if (response.success) {
                    var ultimoId = response.ultimoId; // Aquí tienes el $ultimoId desde PHP

                    Swal.fire({
                        title: '¡Tarea creada correctamente!',
                        icon: 'success',
                        confirmButtonText: 'Ok!'
                    });

                    $('#modal_nuevo_tareas').modal('hide');

                    modalEditarTarea(ultimoId,true);

                    setTimeout(function () {
                        Swal.close();
                        refrescarTabla();
                        if (typeof window.opener !== "undefined" && window.opener !== null) {
                        window.opener.refrescarTabla();
                    }
                    }, 1500);
                } else {
                    Swal.fire({
                        title: 'Error',
                        text: response.message,
                        icon: 'error',
                        confirmButtonText: 'Ok'
                    });
                }
            }
        });

    }

    //EDITAR FAMILIAS
    function modalEditarTarea(id,ventana) {
        var modal = $('#modal_editar_tareas');

        $.ajax({
            url: 'tareas/body_editar_tareas.php',
            method: 'POST',
            data: {
                "id_tarea": id,
            },
            success: function (response) {
                var resp = JSON.parse(response);
                if(ventana){
                    $('#body_modal_editar_tareas').html(resp.htmlContent);
                    // Mostrar el modal
                    modal.modal('show');
                }else{
                    sessionStorage.setItem('id_tarea', id);
                    //abrimos una ventana nueva
                    window.open('inicio.php?page=tareas/listado', '', 'toolbar=no,location=no,status=no,menubar=no,scrollbars=yes,resizable=yes,width=1200,height=800');
                    //borramos el sessionStorage
                    sessionStorage.removeItem('id_tarea');
                }
                // Función para calcular el próximo ID basado en las filas existentes
                function getNextId() {
                    const rows = document.querySelectorAll('#div_descripcion tr');
                    let maxId = 0;
                    
                    rows.forEach(row => {
                        const idMatch = row.id.match(/row(\d+)/);
                        if (idMatch) {
                            const currentId = parseInt(idMatch[1]);
                            if (currentId > maxId) {
                                maxId = currentId;
                            }
                        }
                    });

                    return maxId + 1;
                }

                // Función para añadir una nueva fila
                document.getElementById('addDescripcionButton').addEventListener('click', function() {
                    const descripcionTextarea = document.getElementById('descripcion');
                    const descripcionText = descripcionTextarea.value.trim();
                    
                    if (descripcionText) {
                        const tbody = document.getElementById('div_descripcion');
                        const nextId = getNextId(); // Obtener el próximo ID dinámicamente
                        
                        // Crear nueva fila
                        const row = document.createElement('tr');
                        row.id = 'row' + nextId;
                        
                        row.innerHTML = `<td>
                                            <textarea class="form-control me-2" rows="1" id="descripcion${nextId}" name="descripcion[new_${nextId}]">${descripcionText}</textarea>
                                        </td>
                                        <td>
                                            <button class="btn btn-danger" type="button" onclick="removeDescripcion('row${nextId}')"><i class="fa-solid fa-trash-can" aria-hidden="true"></i></button>
                                        </td>`;
                        
                        tbody.appendChild(row);
                        
                        // Limpiar textarea
                        descripcionTextarea.value = '';
                    }
                });

                // Función para eliminar una fila
                window.removeDescripcion = function(rowId, idDet) {
                     $.ajax({
                        url: 'tareas/acciones/borrar_det_tareas.php',
                        method: 'POST',
                        data: {
                            "idDet": idDet
                        },
                        success: function (resp) {
                            resp = JSON.parse(resp);
                            if (resp.success) {
                                Swal.fire({
                                    title: resp.message,
                                    icon: 'success',
                                    confirmButtonText: 'Ok!'
                                });
                                const row = document.getElementById(rowId);
                                if (row) {
                                    row.parentNode.removeChild(row);
                                }
                            } else {
                                Swal.fire({
                                    title: resp.message,
                                    icon: 'error',
                                    confirmButtonText: 'Ok!'
                                });
                            }
                        }
                    });
                   
                };
            }
        });
    }

    function editarTarea() {
        // Obtener el formulario
        var form = document.getElementById('form_editar_tareas');

        // Crear un nuevo objeto FormData
        var formData = new FormData(form);

        $.ajax({
            url: 'tareas/acciones/editar_tareas.php',
            method: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function (resp) {
                Swal.fire({
                    title: '¡Datos de la tarea actualizados correctamente!',
                    icon: 'success',
                    confirmButtonText: 'Ok!'
                });

                setTimeout(function () {
                    Swal.close();
                    refrescarTabla();
                }, 1500);
                //actualizamos cualquier ventana del navegador que tenga la pagina aviso listado abierta.
                    if (typeof window.opener !== "undefined" && window.opener !== null) {
                        window.opener.refrescarTabla();
                    }
            }
        });
    }

    //BORRAR FAMILIAS
    function borrarTarea(id) {
        Swal.fire({
            title: "¿Está seguro de que desea borrar la tarea?",
            showCancelButton: true,
            cancelButtonText: "No",
            confirmButtonText: "Sí",
            icon: "warning"
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: 'tareas/acciones/borrar_tareas.php',
                    method: 'POST',
                    data: {
                        "id_tarea": id
                    },
                    success: function (resp) {
                        var data = JSON.parse(resp);

                        if(data.success) {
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
</script>