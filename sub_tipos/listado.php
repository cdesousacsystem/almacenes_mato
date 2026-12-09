<div class="card">
    <div class="card-body">
        <div style="display: flex; justify-content: space-between">
            <h5 class="card-title">Listado de sub tipos</h5>
            <?php if (comprobarPermiso('crear_sub-tipo-cliente')):?>
                <button class="btn btn-success" onclick="modalNuevoSubTipo()"><i class="fa-solid fa-plus"></i>&nbsp;Nuevo
                    sub tipo
                </button>
            <?php endif;?>
        </div>
        <h6 class="card-subtitle mb-2 text-body-secondary">Filtros</h6>
        <table id="tabla_sub_tipos" class="table table-striped">
            <thead>
            <tr>
                <th>Nombre</th>
                <th>Tipo</th>
                <th>Acciones</th>
            </tr>
            </thead>
        </table>
    </div>
</div>
<!-- Modal Crear Sub Tipo-->
<div class="modal fade" id="modal_nueva_sub_tipo" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Gestión de sub tipos nuevos</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="body_modal_nueva_sub_tipo">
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
<!-- Modal Editar Sub Tipo-->
<div class="modal fade" id="modal_editar_sub_tipo" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Editar sub tipo</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="body_modal_editar_sub_tipo">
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
    let table = $('#tabla_sub_tipos');

    //METODOS GENERALES
    $(document).ready(function () {
        iniciarTabla();
    });

    function iniciarTabla() {
        <?php if (comprobarPermiso('borrar_sub-tipo-cliente')):?>
            display = "";
        <?php else:?>
            display = "style=display:none";
        <?php endif;?>
        table.DataTable({
            "ajax": "sub_tipos/acciones/listar_sub_tipos.php",
            "columns": [
                {"data": "nombre"},
                {"data": "tipo"},
                {
                    "data": "id_sub_tipo",
                    "render": function (data, type, row, meta) {
                        return `<div style="display: flex; justify-content: left; gap: 5px;">
                                    <button class="btn btn-warning" onclick="modalEditarSubTipo('${data}')"><i class="fa-solid fa-pen-to-square"></i> Editar</button>
                                    <button class="btn btn-danger" ${display} onclick="borrarSubTipo('${data}')"><i class="fa-solid fa-trash-can"></i> Borrar</button>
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

        if ($('#select-tipo' + editar).val() == null) {
            validado = false;
        }

        if (validado) {
            if (nuevo) {
                guardarSubTipo();
            } else {
                editarSubTipo();
            }
        } else {
            Swal.fire({
                title: 'Rellene los campos obligatorios.',
                icon: 'error',
                confirmButtonText: 'Cerrar'
            });
        }
    }

    function initSelectTipoCliente(nuevo, modal) {
        var editar = "";
        var idTipo = "";

        if (!nuevo) {
            editar = "_e";
            idTipo = $('#tipo').val();
        }

        var selectTipo = $('#select-tipo' + editar);

        selectTipo.select2({
            theme: "bootstrap-5",
            width: $(this).data('width') ? $(this).data('width') : $(this).hasClass('w-100') ? '100%' : 'style',
            placeholder: $(this).data('placeholder'),
            dropdownParent: modal,
            ajax: {
                url: 'tipo_cliente/acciones/select2_tipo_cliente.php',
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
            // Cargar el valor inicial seleccionado
            $.ajax({
                url: 'tipo_cliente/acciones/get_tipo_cliente_by_id.php',
                data: {id: idTipo},
                dataType: 'json',
                success: function (data) {
                    // Crear una nueva opción si no existe
                    if (selectTipo.find("option[value='" + data.id + "']").length) {
                        selectTipo.val(data.id).trigger('change');
                    } else {
                        var newOption = new Option(data.text, data.id, true, true);
                        selectTipo.append(newOption).trigger('change');
                    }
                }
            });
        }
    }

    //CREAR SUB FAMILIAS
    function modalNuevoSubTipo() {
        var modal = $('#modal_nueva_sub_tipo');

        $.ajax({
            url: 'sub_tipos/body_crear_sub_tipo.php',
            method: 'POST',
            success: function (resp) {
                // Cargar la respuesta HTML en el cuerpo del modal
                $('#body_modal_nueva_sub_tipo').html(resp);
                // Mostrar el modal
                modal.modal('show');
                initSelectTipoCliente(true, modal);

            }
        });
    }

    function guardarSubTipo() {
        // Obtener el formulario
        var form = document.getElementById('form_crear_sub_tipo');

        // Crear un nuevo objeto FormData
        var formData = new FormData(form);

        $.ajax({
            url: 'sub_tipos/acciones/crear_sub_tipo.php',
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
                    title: '¡Sub tipo creado correctamente!',
                    icon: 'success',
                    confirmButtonText: 'Ok!'
                });

                $('#modal_nueva_sub_tipo').modal('hide');

                modalEditarSubTipo(ultimoId);

                setTimeout(function () {
                    Swal.close();
                    refrescarTabla();
                }, 1500);
            }
        });
    }

    //EDITAR SUB FAMILIAS
    function modalEditarSubTipo(id) {
        var modal = $('#modal_editar_sub_tipo');

        $.ajax({
            url: 'sub_tipos/body_editar_sub_tipo.php',
            method: 'POST',
            data: {
                "id_sub_tipo": id,
            },
            success: function (response) {
                $('#body_modal_editar_sub_tipo').html(response);
                // Mostrar el modal
                modal.modal('show');
                initSelectTipoCliente(false, modal);
            }
        });
    }

    function editarSubTipo() {
        // Obtener el formulario
        var form = document.getElementById('form_editar_sub_tipo');

        // Crear un nuevo objeto FormData
        var formData = new FormData(form);

        $.ajax({
            url: 'sub_tipos/acciones/editar_sub_tipo.php',
            method: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function (resp) {
                Swal.fire({
                    title: '¡Datos del sub tipo actualizados correctamente!',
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

    //BORRAR SUB FAMILIAS
    function borrarSubTipo(id) {
        Swal.fire({
            title: "¿Está seguro de que desea borrar el sub tipo?",
            showCancelButton: true,
            cancelButtonText: "No",
            confirmButtonText: "Sí",
            icon: "warning"
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: 'sub_tipos/acciones/borrar_sub_tipo.php',
                    method: 'POST',
                    data: {
                        "id_sub_tipo": id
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