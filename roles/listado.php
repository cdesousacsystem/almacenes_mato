<div class="card">
    <div class="card-body">
        <div style="display: flex; justify-content: space-between">
            <h5 class="card-title">Listado de Roles</h5>
            <?php if (comprobarPermiso('crear_rol')):?>
                <button class="btn btn-success" onclick="modalNuevoRol()"><i class="fa-solid fa-plus"></i>&nbsp;Nuevo
                    Rol
                </button>
            <?php endif; ?>
        </div>
        <h6 class="card-subtitle mb-2 text-body-secondary">Filtros</h6>
        <table id="tabla_roles" class="table table-striped">
            <thead>
            <tr>
                <th>Id</th>
                <th>Nombre</th>
                <th>Descripción</th>
                <th>Acciones</th>
            </tr>
            </thead>
        </table>
    </div>
</div>
<!-- Modal Crear rol-->
<div class="modal fade" id="modal_nuevo_rol" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Gestión de roles nuevos</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="body_modal_nuevo_rol">
            </div>
            <div class="modal-footer">
                <div class="w-100" style="display: flex; justify-content: space-between">
                    <button type="button" class="btn btn-danger" data-bs-dismiss="modal"><i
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
<!-- Modal Editar rol-->
<div class="modal fade" id="modal_editar_rol" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Editar rol</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="body_modal_editar_rol">
            </div>
            <div class="modal-footer">
                <div class="w-100" style="display: flex; justify-content: space-between">
                    <button type="button" class="btn btn-danger" data-bs-dismiss="modal"><i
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
    var table = $('#tabla_roles');

    //METODOS GENERALES
    $(document).ready(function () {
        iniciarTabla();
    });

    function iniciarTabla() {
        <?php if (comprobarPermiso('borrar_rol')):?>
            display = "";
        <?php else:?>
            display = "style=display:none";
        <?php endif;?>
        table.DataTable({
            "ajax": "roles/acciones/listar_roles.php",
            "columns": [
                {"data": "id"},
                {"data": "nombre"},
                {"data": "descripcion"},
                {
                    "data": "id",
                    "render": function (data, type, row, meta) {
                        return `<div style="display: flex; justify-content: center; gap: 5px;">
                                    <button class="btn btn-warning" onclick="modalEditarRol('${data}')"><i class="fa-solid fa-pen-to-square"></i> Editar</button>
                                    ${data == 1 ? '' : `<button class="btn btn-danger" ${display} onclick="borrarRol('${data}')"><i class="fa-solid fa-trash-can"></i> Borrar</button>`}
                                </div>
                            `;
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
        table.DataTable().ajax.reload();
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
                guardarRol();
            } else {
                editarRol();
            }
        } else {
            Swal.fire({
                title: 'Rellene los campos obligatorios.',
                icon: 'error',
                confirmButtonText: 'Cerrar'
            });
        }
    }

    //METODOS PARA CREAR ROL
    function modalNuevoRol() {

        var modal = $('#modal_nuevo_rol');

        $.ajax({
            url: 'roles/body_crear_rol.php',
            method: 'POST',
            success: function (resp) {
                // Cargar la respuesta HTML en el cuerpo del modal
                $('#body_modal_nuevo_rol').html(resp);
                // Mostrar el modal
                modal.modal('show');

            }
        });
    }

    function guardarRol() {
        // Obtener el formulario
        var form = document.getElementById('form_crear_rol');

        // Crear un nuevo objeto FormData
        var formData = new FormData(form);

        $.ajax({
            url: 'roles/acciones/crear_rol.php',
            method: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function (resp) {
                var response = JSON.parse(resp);

                if (response.success) {
                    var ultimoId = response.ultimoId;
                }

                $('#modal_nuevo_rol').modal('hide');

                modalEditarRol(ultimoId);

                Swal.fire({
                    title: '¡Rol creado correctamente!',
                    icon: 'success',
                    confirmButtonText: 'Ok!'
                });

                setTimeout(function () {
                    Swal.close();
                    refrescarTabla();
                }, 1500);
            }
        });
    }

    //METODOS PARA EDITAR ROL
    function modalEditarRol(id) {

        var modal = $('#modal_editar_rol');

        $.ajax({
            url: 'roles/body_editar_rol.php',
            method: 'POST',
            data: {
                "id": id,
            },
            success: function (response) {
                // Parsear la respuesta JSON

                // Cargar la respuesta HTML en el cuerpo del modal
                $('#body_modal_editar_rol').html(response);

                // Mostrar el modal
                modal.modal('show');

            }
        });
    }

   

    function editarRol() {
        // Obtener el formulario
        var form = document.getElementById('form_editar_rol');

        // Crear un nuevo objeto FormData
        var formData = new FormData(form);

        $.ajax({
            url: 'roles/acciones/editar_rol.php',
            method: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function (resp) {
                var data = JSON.parse(resp);
                if (data.success) {
                        Swal.fire({
                        title: data.mensaje,
                        icon: 'success',
                        confirmButtonText: 'Ok!'
                    });
                    setTimeout(function () {
                        $('#modal_editar_rol').modal('hide');

                        // Esperar a que el modal termine de cerrarse y luego abrirlo de nuevo con el nuevo contenido
                        $('#modal_editar_rol').on('hidden.bs.modal', function () {
                            modalEditarRol(data.id); // Abre el modal con el contenido cambiado
                            $(this).off('hidden.bs.modal'); // Desactiva el evento para que no se dispare cada vez que cierres el modal
                        });
                        refrescarTabla();
                        Swal.close();
                    }, 1500);
                } else {
                    Swal.fire({
                        title: data.mensaje,
                        icon: 'error',
                        confirmButtonText: 'Ok!'
                    });
                }
            }
        });
    }

    function borrarRol(id) {
        Swal.fire({
            title: "¿Está seguro de que desea borrar el Rol?",
            showCancelButton: true,
            cancelButtonText: "No",
            confirmButtonText: "Sí",
            icon: "warning"
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: 'roles/acciones/borrar_rol.php',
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
</script>