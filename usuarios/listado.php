<div class="card">
    <div class="card-body">
        <div style="display: flex; justify-content: space-between">
            <h5 class="card-title">Listado de usuarios</h5>
            <?php if (comprobarPermiso('crear_usuario')): ?>
                <button class="btn btn-success" onclick="modalNuevoUsuario()"><i class="fa-solid fa-plus"></i>&nbsp;Nuevo
                    usuario
                </button>
            <?php endif; ?>
        </div>
        <h6 class="card-subtitle mb-2 text-body-secondary">Filtros</h6>
        <table id="tabla_usuarios" class="table table-striped">
            <thead>
            <tr>
                <th>Nombre</th>
                <th>Nombre de usuario</th>
                <th>Nif</th>
                <th>Fecha de nacimiento</th>
                <th>Dirección</th>
                <th>Teléfonos</th>
                <th>Email</th>
                <th>Admin</th>
                <th>Acciones</th>
            </tr>
            </thead>
        </table>
    </div>
</div>
<!-- Modal Crear Usuario-->
<div class="modal fade" id="modal_nuevo_usuario" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Gestión de usuarios nuevos</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="body_modal_nuevo_usuario">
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
<!-- Modal Editar Usuario-->
<div class="modal fade" id="modal_editar_usuario" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Editar usuario</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="body_modal_editar_usuario">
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
<!-- Modal Cambiar Contraseña-->
<div class="modal fade custom-modal" id="modal_cambiar_contrasena" tabindex="-1" aria-labelledby="exampleModalLabel"
     aria-hidden="true" style="background-color: rgba(255,255,255,0.8)">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Cambiar contraseña</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="body_modal_cambiar_contrasena" style="background: white">
            </div>
            <div class="modal-footer">
                <div class="w-100" style="display: flex; justify-content: space-between">
                    <button type="button" class="btn btn-danger" data-bs-dismiss="modal"><i
                                class="fa-solid fa-xmark"></i>&nbsp;Cancelar
                    </button>
                    <button type="button" class="btn btn-success" onclick="cambiarContrasena(event)"><i
                                class="fa-solid fa-floppy-disk"></i>&nbsp;Guardar
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
    //VARIABLES NECESARIAS
    let table = $('#tabla_usuarios');

    //METODOS GENERALES
    $(document).ready(function () {
        iniciarTabla();
    });

    function iniciarTabla() {
        <?php if (comprobarPermiso('borrar_usuario')):?>
        display = "";
        <?php else:?>
        display = "style=display:none";
        <?php endif;?>
        table.DataTable({
            "ajax": "usuarios/acciones/listar_usuarios.php",
            "columns": [
                {"data": "nombre"},
                {"data": "user"},
                {"data": "nif"},
                {"data": "fecha_nac"},
                {"data": "direccion"},
                {"data": "n_telefonos"},
                {"data": "email"},
                {"data": "admin"},
                {
                    "data": "id_usuario",
                    "render": function (data, type, row, meta) {
                        return `<div style="display: flex; justify-content: left; gap: 5px;">
                                    <button class="btn btn-warning" onclick="modalEditarUsuario('${data}')"><i class="fa-solid fa-pen-to-square"></i> Editar</button>
                                    <button class="btn btn-danger" ${display} onclick="borrarUsuario('${data}')"><i class="fa-solid fa-trash-can"></i> Borrar</button>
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
        var tipoHorario = "_crear";

        if (!nuevo) {
            editar = "_e";
            tipoHorario = "_editar";
        }

        var validado = true;

        if ($('#nombre' + editar).val() === '') {
            validado = false;
        }

        if ($('#user' + editar).val() === '') {
            validado = false;
        }

        if (validado) {
            if (nuevo) {
                guardarUsuario();
            } else {
                editarUsuario();
            }
        } else {
            Swal.fire({
                title: 'Rellene los campos obligatorios.',
                icon: 'error',
                confirmButtonText: 'Cerrar'
            });
        }
    }

    //METODOS PARA CREAR USUARIOS
    function modalNuevoUsuario() {
        var modal = $('#modal_nuevo_usuario');

        $.ajax({
            url: 'usuarios/body_crear_usuario.php',
            method: 'POST',
            success: function (resp) {
                // Cargar la respuesta HTML en el cuerpo del modal
                $('#body_modal_nuevo_usuario').html(resp);
                // Mostrar el modal
                modal.modal('show');

                document.getElementById('img_usuario').addEventListener('change', function (event) {
                    var divImagen = document.getElementById('div_imagen');
                    divImagen.innerHTML = ''; // Limpiar el contenido anterior

                    var file = event.target.files[0];
                    if (file) {
                        var reader = new FileReader();
                        reader.onload = function (e) {
                            var img = document.createElement('img');
                            img.src = e.target.result;
                            img.alt = 'Imagen subida';
                            img.style.maxWidth = '100%';
                            img.style.maxHeight = '320px';
                            divImagen.appendChild(img);
                        };
                        reader.readAsDataURL(file);
                    }
                });
            }
        });
    }

    function guardarUsuario() {
        // Obtener el formulario
        var form = document.getElementById('form_crear_usuario');

        // Crear un nuevo objeto FormData
        var formData = new FormData(form);

        $.ajax({
            url: 'usuarios/acciones/crear_usuario.php',
            method: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function (resp) {
                var response = JSON.parse(resp);

                if (response.success) {
                    var ultimoId = response.ultimoId;
                }

                $('#modal_nuevo_usuario').modal('hide');

                Swal.fire({
                    title: '¡Usuario creado correctamente!',
                    icon: 'success',
                    confirmButtonText: 'Ok!'
                });

                modalEditarUsuario(ultimoId);

                setTimeout(function () {
                    Swal.close();
                    refrescarTabla();
                }, 1500);
            }
        });
    }

    //METODOS PARA EDITAR USUARIOS
    function modalEditarUsuario(id) {
        var modal = $('#modal_editar_usuario');

        $.ajax({
            url: 'usuarios/body_editar_usuario.php',
            method: 'POST',
            data: {
                "id_usuario": id,
            },
            success: function (response) {
                $('#body_modal_editar_usuario').html(response);
                // Mostrar el modal
                modal.modal('show');

                document.getElementById('img_usuario_e').addEventListener('change', function (event) {
                    var divImagen = document.getElementById('div_imagen_e');
                    divImagen.innerHTML = ''; // Limpiar el contenido anterior

                    var file = event.target.files[0];
                    if (file) {
                        $('#imagen_usuario').hide();
                        var reader = new FileReader();
                        reader.onload = function (e) {
                            var img = document.createElement('img');
                            img.src = e.target.result;
                            img.alt = 'Imagen subida';
                            img.style.maxWidth = '100%';
                            img.style.maxHeight = '320px';
                            divImagen.appendChild(img);
                        };
                        reader.readAsDataURL(file);
                    }
                });
            }
        });
    }

    function modalCambiarContrasena(e, id_usuario, clave) {
        e.preventDefault();

        var modal = $('#modal_cambiar_contrasena');

        $.ajax({
            url: 'usuarios/body_cambiar_contrasena.php',
            method: 'POST',
            data: {
                "id_usuario": id_usuario,
                "clave": clave,
            },
            success: function (response) {
                $('#body_modal_cambiar_contrasena').html(response);
                // Mostrar el modal
                modal.modal('show');
            }
        });
    }

    function cambiarContrasena(e) {
        e.preventDefault();

        var data = $('#form_cambiar_contrasena').serializeArray();

        $.ajax({
            url: 'usuarios/acciones/cambiar_contrasena.php',
            method: 'POST',
            data: data,
            success: function (response) {
                // Convertir la respuesta JSON en un objeto JavaScript
                var data = JSON.parse(response);

                // Verificar si la operación fue exitosa
                if (data.success) {
                    // Mostrar un mensaje de éxito
                    Swal.fire({
                        title: data.message,
                        icon: 'success',
                        confirmButtonText: 'Ok!'
                    });
                    setTimeout(function () {
                        Swal.close();
                        $('#modal_cambiar_contrasena').modal('hide');
                    }, 1500);
                } else {
                    // Mostrar un mensaje de error
                    Swal.fire({
                        title: data.message,
                        icon: 'error',
                        confirmButtonText: 'Ok!'
                    });
                    setTimeout(function () {
                        Swal.close();
                    }, 1500);
                }

            }
        });
    }

    function editarUsuario() {
        // Obtener el formulario
        var form = document.getElementById('form_editar_usuario');

        // Crear un nuevo objeto FormData
        var formData = new FormData(form);

        $.ajax({
            url: 'usuarios/acciones/editar_usuario.php',
            method: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function (resp) {
                Swal.fire({
                    title: '¡Datos del usuario actualizados correctamente!',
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

    //BORRAR USUARIO
    function borrarUsuario(id) {
        Swal.fire({
            title: "¿Está seguro de que desea borrar el usuario?",
            showCancelButton: true,
            cancelButtonText: "No",
            confirmButtonText: "Sí",
            icon: "warning"
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: 'usuarios/acciones/borrar_usuario.php',
                    method: 'POST',
                    data: {
                        "id_usuario": id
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