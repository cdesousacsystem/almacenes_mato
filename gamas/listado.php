<div class="card">
    <div class="card-body">
        <div style="display: flex; justify-content: space-between">
            <h5 class="card-title">Listado de gamas</h5>
            <?php if (comprobarPermiso('crear_gama')):?>
                <button class="btn btn-success" onclick="modalNuevaGama()"><i class="fa-solid fa-plus"></i>&nbsp;Nueva
                    gama
                </button>
            <?php endif; ?>
        </div>
        <h6 class="card-subtitle mb-2 text-body-secondary">Filtros</h6>
        <table id="tabla_gamas" class="table table-striped">
            <thead>
            <tr>
                <th>Nombre</th>
                <th>Descripción</th>
                <th>Acciones</th>
            </tr>
            </thead>
        </table>
    </div>
</div>
<!-- Modal Crear Gama-->
<div class="modal fade" id="modal_nueva_gama" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Gestión de gamas nuevas</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="body_modal_nueva_gama">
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
<!-- Modal Editar Gama-->
<div class="modal fade" id="modal_editar_gama" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Editar gama</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="body_modal_editar_gama">
            </div>
            <div class="modal-footer">
                <div class="w-100" style="display: flex; justify-content: space-between">
                    <button type="button" class="btn btn-danger" data-bs-dismiss="modal"><i
                                class="fa-solid fa-xmark"></i>&nbsp;Cancelar
                    </button>
                    <?php if (comprobarPermiso('editar_gama')):?>
                        <button type="button" class="btn btn-success" onclick="comprobarDatos(event, false)"><i
                                    class="fa-solid fa-floppy-disk"></i>&nbsp;Guardar
                        </button>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
    //VARIABLES NECESARIAS
    let table = $('#tabla_gamas');

    //METODOS GENERALES
    $(document).ready(function () {
        iniciarTabla();
    });

    function iniciarTabla() {
        <?php if (comprobarPermiso('borrar_gama')):?>
            display = "";
        <?php else:?>
            display = "style=display:none";
        <?php endif;?>
        table.DataTable({
            "ajax": "gamas/acciones/listar_gamas.php",
            "columns": [
                {"data": "nombre"},
                {"data": "descripcion"},
                {
                    "data": "id_gama",
                    "render": function (data, type, row, meta) {
                        return `<div style="display: flex; justify-content: left; gap: 5px;">
                                    <button class="btn btn-warning" onclick="modalEditarGama('${data}')"><i class="fa-solid fa-pen-to-square"></i> Editar</button>
                                    <button class="btn btn-danger" ${display} onclick="borrarGama('${data}')"><i class="fa-solid fa-trash-can"></i> Borrar</button>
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
                guardarGama();
            } else {
                editarGama();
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
    function modalNuevaGama() {
        var modal = $('#modal_nueva_gama');

        $.ajax({
            url: 'gamas/body_crear_gama.php',
            method: 'POST',
            success: function (resp) {
                // Cargar la respuesta HTML en el cuerpo del modal
                $('#body_modal_nueva_gama').html(resp);
                // Mostrar el modal
                modal.modal('show');

            }
        });
    }

    function guardarGama() {
        // Obtener el formulario
        var form = document.getElementById('form_crear_gama');

        // Crear un nuevo objeto FormData
        var formData = new FormData(form);

        $.ajax({
            url: 'gamas/acciones/crear_gama.php',
            method: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function (resp) {
                var response = JSON.parse(resp);

                if (response.success) {
                    var ultimoId = response.ultimoId;
                }

                Swal.fire({
                    title: '¡Gama creada correctamente!',
                    icon: 'success',
                    confirmButtonText: 'Ok!'
                });

                $('#modal_nueva_gama').modal('hide');

                modalEditarGama(ultimoId);

                setTimeout(function () {
                    Swal.close();
                    refrescarTabla();
                }, 1500);
            }
        });
    }

    //EDITAR FAMILIAS
    function modalEditarGama(id) {
        var modal = $('#modal_editar_gama');

        $.ajax({
            url: 'gamas/body_editar_gama.php',
            method: 'POST',
            data: {
                "id_gama": id,
            },
            success: function (response) {
                $('#body_modal_editar_gama').html(response);
                // Mostrar el modal
                modal.modal('show');
            }
        });
    }

    function editarGama() {
        // Obtener el formulario
        var form = document.getElementById('form_editar_gama');

        // Crear un nuevo objeto FormData
        var formData = new FormData(form);

        $.ajax({
            url: 'gamas/acciones/editar_gama.php',
            method: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function (resp) {
                Swal.fire({
                    title: '¡Datos de la gama actualizados correctamente!',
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

    //BORRAR FAMILIAS
    function borrarGama(id) {
        Swal.fire({
            title: "¿Está seguro de que desea borrar la gama?",
            showCancelButton: true,
            cancelButtonText: "No",
            confirmButtonText: "Sí",
            icon: "warning"
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: 'gamas/acciones/borrar_gama.php',
                    method: 'POST',
                    data: {
                        "id_gama": id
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