<div class="card">
    <div class="card-body">
        <div style="display: flex; justify-content: space-between">
            <h5 class="card-title">Listado de sub familias</h5>
            <?php if (comprobarPermiso('crear_sub-familia')):?>
                <button class="btn btn-success" onclick="modalNuevaSubFamilia()"><i class="fa-solid fa-plus"></i>&nbsp;Nueva
                    sub familia
                </button>
            <?php endif; ?>
        </div>
        <h6 class="card-subtitle mb-2 text-body-secondary">Filtros</h6>
        <table id="tabla_sub_familias" class="table table-striped">
            <thead>
            <tr>
                <th>Nombre</th>
                <th>Familia</th>
                <th>Acciones</th>
            </tr>
            </thead>
        </table>
    </div>
</div>
<!-- Modal Crear Sub Familia-->
<div class="modal fade" id="modal_nueva_sub_familia" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Gestión de sub familias nuevas</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="body_modal_nueva_sub_familia">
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
<!-- Modal Editar Sub Familia-->
<div class="modal fade" id="modal_editar_sub_familia" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Editar sub familia</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="body_modal_editar_sub_familia">
            </div>
            <div class="modal-footer">
                <div class="w-100" style="display: flex; justify-content: space-between">
                    <button type="button" class="btn btn-danger" data-bs-dismiss="modal"><i
                                class="fa-solid fa-xmark"></i>&nbsp;Cancelar
                    </button>
                    <?php if (comprobarPermiso('editar_sub-familia')):?>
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
    let table = $('#tabla_sub_familias');

    //METODOS GENERALES
    $(document).ready(function () {
        iniciarTabla();
    });

    function iniciarTabla() {
        <?php if (comprobarPermiso('borrar_sub-familia')):?>
            display = "";
        <?php else:?>
            display = "style=display:none";
        <?php endif;?>
        table.DataTable({
            "ajax": "sub_familias/acciones/listar_sub_familias.php",
            "columns": [
                {"data": "nombre"},
                {"data": "familia"},
                {
                    "data": "id_sub_familia",
                    "render": function (data, type, row, meta) {
                        return `<div style="display: flex; justify-content: left; gap: 5px;">
                                    <button class="btn btn-warning" onclick="modalEditarSubFamilia('${data}')"><i class="fa-solid fa-pen-to-square"></i> Editar</button>
                                    <button class="btn btn-danger" ${display} onclick="borrarSubFamilia('${data}')"><i class="fa-solid fa-trash-can"></i> Borrar</button>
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

        if ($('#select-familia' + editar).val() == null) {
            validado = false;
        }

        if (validado) {
            if (nuevo) {
                guardarSubFamilia();
            } else {
                editarSubFamilia();
            }
        } else {
            Swal.fire({
                title: 'Rellene los campos obligatorios.',
                icon: 'error',
                confirmButtonText: 'Cerrar'
            });
        }
    }

    function initSelectFamilias(nuevo, modal) {
        var editar = "";
        var idFamilia = "";

        if (!nuevo) {
            editar = "_e";
            idFamilia = $('#familia').val();
        }

        var selectFamilia = $('#select-familia' + editar);

        selectFamilia.select2({
            theme: "bootstrap-5",
            width: $(this).data('width') ? $(this).data('width') : $(this).hasClass('w-100') ? '100%' : 'style',
            placeholder: $(this).data('placeholder'),
            dropdownParent: modal,
            ajax: {
                url: 'familias/acciones/select2_familias.php',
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
                url: 'familias/acciones/get_familia_by_id.php', // Ruta a un archivo PHP que obtiene la familia por ID
                data: {id: idFamilia},
                dataType: 'json',
                success: function (data) {
                    // Crear una nueva opción si no existe
                    if (selectFamilia.find("option[value='" + data.id + "']").length) {
                        selectFamilia.val(data.id).trigger('change');
                    } else {
                        var newOption = new Option(data.text, data.id, true, true);
                        selectFamilia.append(newOption).trigger('change');
                    }
                }
            });
        }
    }

    //CREAR SUB FAMILIAS
    function modalNuevaSubFamilia() {
        var modal = $('#modal_nueva_sub_familia');

        $.ajax({
            url: 'sub_familias/body_crear_sub_familia.php',
            method: 'POST',
            success: function (resp) {
                // Cargar la respuesta HTML en el cuerpo del modal
                $('#body_modal_nueva_sub_familia').html(resp);
                // Mostrar el modal
                modal.modal('show');
                initSelectFamilias(true, modal);

            }
        });
    }

    function guardarSubFamilia() {
        // Obtener el formulario
        var form = document.getElementById('form_crear_sub_familia');

        // Crear un nuevo objeto FormData
        var formData = new FormData(form);

        $.ajax({
            url: 'sub_familias/acciones/crear_sub_familia.php',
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
                    title: '¡Sub familia creada correctamente!',
                    icon: 'success',
                    confirmButtonText: 'Ok!'
                });

                $('#modal_nueva_sub_familia').modal('hide');

                modalEditarSubFamilia(ultimoId);

                setTimeout(function () {
                    Swal.close();
                    refrescarTabla();
                }, 1500);
            }
        });
    }

    //EDITAR SUB FAMILIAS
    function modalEditarSubFamilia(id) {
        var modal = $('#modal_editar_sub_familia');

        $.ajax({
            url: 'sub_familias/body_editar_sub_familia.php',
            method: 'POST',
            data: {
                "id_sub_familia": id,
            },
            success: function (response) {
                $('#body_modal_editar_sub_familia').html(response);
                // Mostrar el modal
                modal.modal('show');
                initSelectFamilias(false, modal);
            }
        });
    }

    function editarSubFamilia() {
        // Obtener el formulario
        var form = document.getElementById('form_editar_sub_familia');

        // Crear un nuevo objeto FormData
        var formData = new FormData(form);

        $.ajax({
            url: 'sub_familias/acciones/editar_sub_familia.php',
            method: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function (resp) {
                Swal.fire({
                    title: '¡Datos de la sub familia actualizados correctamente!',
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
    function borrarSubFamilia(id) {
        Swal.fire({
            title: "¿Está seguro de que desea borrar la sub familia?",
            showCancelButton: true,
            cancelButtonText: "No",
            confirmButtonText: "Sí",
            icon: "warning"
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: 'sub_familias/acciones/borrar_sub_familia.php',
                    method: 'POST',
                    data: {
                        "id_sub_familia": id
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