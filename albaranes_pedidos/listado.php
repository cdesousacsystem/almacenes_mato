<div class="card">
    <div class="card-body">
        <div style="display: flex; justify-content: space-between">
            <h5 class="card-title">Listado de albaranes de pedidos</h5>
            <button class="btn btn-success" onclick="sessionStorage.setItem('nuevo_albaranp', true);modalNuevoAlbaranPedido(false)"><i class="fa-solid fa-plus"></i>&nbsp;Nuevo
                albaran
            </button>
        </div>
        <h6 class="card-subtitle mb-2 text-body-secondary">Filtros</h6>
        <table id="tabla_albaranes_pedidos" class="table table-striped">
            <thead>
            <tr>
                <th>Proveedor</th>
                <th>Numero</th>
                <th>Fecha</th>
                <th>Valor</th>
                <th>Pedido asociado</th>
                <th>Acciones</th>
            </tr>
            </thead>
        </table>
    </div>
</div>

<!-- Modal Crear Albaran Pedido-->
<div class="modal fade" id="modal_nuevo_albaran_pedido" tabindex="-1" aria-labelledby="modalNuevoAlbaranPedidoLabel"
     aria-hidden="true">
    <div class="modal-dialog modal-fullscreen">
        <div class="modal-content">
            <div class="modal-header" style="padding: 0 10px">
                <h5 class="modal-title" id="modalNuevoAlbaranPedidoLabel">Gestion de albaranes nuevos</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close" onclick="window.close();"></button>
            </div>
            <div class="modal-body" id="body_modal_nuevo_albaran_pedido">
            </div>
            <div class="modal-footer" style="padding: 0 10px">
                <div class="w-100" style="display: flex; justify-content: space-between">
                    <button type="button" class="btn btn-danger" data-bs-dismiss="modal" onclick="window.close();"><i
                                class="fa-solid fa-xmark"></i>&nbsp;Cancelar
                    </button>
                    <button type="button" class="btn btn-success" onclick="comprobarDatosAlbaranPedido(event, true)"><i
                                class="fa-solid fa-floppy-disk"></i>&nbsp;Guardar
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Editar Albaran Pedido-->
<div class="modal fade" id="modal_editar_albaran_pedido" tabindex="-1" aria-labelledby="modalEditarAlbaranPedidoLabel"
     aria-hidden="true">
    <div class="modal-dialog modal-fullscreen">
        <div class="modal-content">
            <div class="modal-header" style="padding: 0 10px">
                <h5 class="modal-title" id="modalEditarAlbaranPedidoLabel">Editar albaran</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close" onclick="window.close();"></button>
            </div>
            <div class="modal-body" id="body_modal_editar_albaran_pedido">
            </div>
            <div class="modal-footer" style="padding: 0 10px">
                <div class="w-100" style="display: flex; justify-content: space-between">
                    <button type="button" class="btn btn-danger" data-bs-dismiss="modal" onclick="window.close();"><i
                                class="fa-solid fa-xmark"></i>&nbsp;Cancelar
                    </button>
                    <button type="button" class="btn btn-success" onclick="comprobarDatosAlbaranPedido(event, false)"><i
                                class="fa-solid fa-floppy-disk"></i>&nbsp;Guardar
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
<?php include 'detalles/script_detalles_pedidos.php' ?>
<script>
    let tableAlbaranesPedidos = $('#tabla_albaranes_pedidos');

    //METODOS GENERALES
    $(document).ready(function () {
        iniciarTablaAlbaranesPedidos();
        const ultimoIdAlbaran = sessionStorage.getItem('id_albaranp');
        const nuevoAlbaran = sessionStorage.getItem('nuevo_albaranp');
        if (ultimoIdAlbaran) {
            modalEditarAlbaranPedido(ultimoIdAlbaran, true);
            sessionStorage.removeItem('id_albaranp');
        }
        if (nuevoAlbaran) {
            modalNuevoAlbaranPedido(true);
            sessionStorage.removeItem('nuevo_albaranp');
        }
        sessionStorage.removeItem('id_albaranp');
        sessionStorage.removeItem('nuevo_albaranp');
    });

    function iniciarTablaAlbaranesPedidos() {
        tableAlbaranesPedidos.DataTable({
            "ajax": "albaranes_pedidos/acciones/listar_albaranes.php",
            "columns": [
                {"data": "proveedor"},
                {"data": "numero_albaran"},
                {"data": "fecha"},
                {
                    "data": "total_albaran",
                    "className": "text-end"
                },
                {"data": "numero_pedido"},
                {
                    "data": "id",
                    "render": function (data) {
                        return `<div style="display: flex; justify-content: left; gap: 5px;">
                                    <button class="btn btn-warning" onclick="modalEditarAlbaranPedido('${data}', false)"><i class="fa-solid fa-pen-to-square"></i> Editar</button>
                                    <button class="btn btn-danger" onclick="borrarAlbaranPedido('${data}')"><i class="fa-solid fa-trash-can"></i> Borrar</button>
                                </div>`;
                    }
                }
            ],
            "order": [
                [2, 'desc']
            ],
            language: {
                "sProcessing": "Procesando...",
                "sLengthMenu": "Mostrar _MENU_ registros",
                "sZeroRecords": "No se encontraron resultados",
                "sEmptyTable": "Ningun dato disponible en esta tabla",
                "sInfo": "Mostrando registros del _START_ al _END_ de un total de _TOTAL_ registros",
                "sInfoEmpty": "Mostrando registros del 0 al 0 de un total de 0 registros",
                "sInfoFiltered": "(filtrado de un total de _MAX_ registros)",
                "sSearch": "Buscar:",
                "sInfoThousands": ",",
                "sLoadingRecords": "Cargando...",
                "oPaginate": {
                    "sFirst": "Primero",
                    "sLast": "Ultimo",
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
        tableAlbaranesPedidos.DataTable().ajax.reload();
    }

    function comprobarDatosAlbaranPedido(e, nuevo) {
        e.preventDefault();

        var editar = nuevo ? "" : "_e";
        var validado = true;

        if ($('#numero_albaran' + editar).val() === '' ||
            $('#total_albaran' + editar).val() === '' ||
            $('#fecha' + editar).val() === '') {
            validado = false;
        }

        if (validado) {
            if (nuevo) {
                guardarAlbaranPedido();
            } else {
                editarAlbaranPedido();
            }
        } else {
            Swal.fire({
                title: 'Rellene los campos obligatorios.',
                icon: 'error',
                confirmButtonText: 'Cerrar'
            });
        }
    }

    function inicializarSelects(nuevo, modal) {
        var editar = "";
        var idProveedor = "";

        if (!nuevo) {
            editar = "_e";
            idProveedor = $('#codigo_proveedor').val();
        }

        var selectProveedor = $('#select-proveedor-2' + editar);
        var selectArticulo = $('#select-articulo' + editar);

        selectProveedor.select2({
            theme: "bootstrap-5",
            width: $(this).data('width') ? $(this).data('width') : $(this).hasClass('w-100') ? '100%' : 'style',
            placeholder: $(this).data('placeholder'),
            allowClear: false,
            dropdownParent: modal,
            ajax: {
                url: 'proveedores/acciones/select2_proveedores.php',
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

        selectArticulo.select2({
            theme: "bootstrap-5",
            width: $(this).data('width') ? $(this).data('width') : $(this).hasClass('w-100') ? '100%' : 'style',
            placeholder: $(this).data('placeholder'),
            allowClear: true,
            dropdownParent: modal,
            ajax: {
                url: 'articulos/acciones/select2_articulos.php',
                dataType: 'json',
                delay: 250,
                data: function (params) {
                    let soloProveedor = $('#check_proveedor').is(':checked') ? 1 : 0;
                    let codigoProveedor = $('#select-proveedor-2_e').val();
                    return {
                        q: params.term,
                        solo_proveedor: soloProveedor,
                        codigo_proveedor: codigoProveedor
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
                url: 'proveedores/acciones/get_proveedor_by_id.php',
                data: {id: idProveedor},
                dataType: 'json',
                success: function (data) {
                    // Crear una nueva opción si no existe
                    if (selectProveedor.find("option[value='" + data.id + "']").length) {
                        selectProveedor.val(data.id).trigger('change');
                    } else {
                        var newOption = new Option(data.text, data.id, true, true);
                        selectProveedor.append(newOption).trigger('change');
                    }
                }
            });
        }
    }

    function modalNuevoAlbaranPedido(ventana) {
        var modal = $('#modal_nuevo_albaran_pedido');

        $.ajax({
            url: 'albaranes_pedidos/body_crear_albaran.php',
            method: 'POST',
            success: function (resp) {
                if (ventana) {
                    $('#body_modal_nuevo_albaran_pedido').html(resp);
                    modal.modal('show');

                    inicializarSelects(true, modal);
                } else {
                    window.open('inicio.php?page=albaranes_pedidos/listado', '', 'toolbar=no,location=no,status=no,menubar=no,scrollbars=yes,resizable=yes,width=900,height=360');
                    sessionStorage.removeItem('nuevo_albaranp');
                }
            }
        });
    }

    function guardarAlbaranPedido() {
        var form = document.getElementById('form_crear_albaran_pedido');
        var formData = new FormData(form);

        $.ajax({
            url: 'albaranes_pedidos/acciones/crear_albaran.php',
            method: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function (resp) {
                var response = JSON.parse(resp);

                if (response.success) {
                    Swal.fire({
                        title: 'Albaran creado correctamente.',
                        icon: 'success',
                        confirmButtonText: 'Ok!'
                    });

                    $('#modal_nuevo_albaran_pedido').modal('hide');

                    modalEditarAlbaranPedido(response.ultimoId, true);

                    setTimeout(function () {
                        Swal.close();
                        if (typeof window.opener !== "undefined" && window.opener !== null) {
                            window.opener.refrescarTabla();
                        }
                    }, 1500);
                } else {
                    Swal.fire({
                        title: 'Error al crear albaran.',
                        text: response.message,
                        icon: 'error',
                        confirmButtonText: 'Cerrar'
                    });
                }
            }
        });
    }

    function modalEditarAlbaranPedido(id, ventana) {
        var modal = $('#modal_editar_albaran_pedido');

        $.ajax({
            url: 'albaranes_pedidos/body_editar_albaran.php',
            method: 'POST',
            data: {
                "id_albaran": id,
            },
            success: function (response) {
                if (ventana) {
                    $('#body_modal_editar_albaran_pedido').html(response);
                    modal.modal('show');

                    inicializarSelects(false, modal);
                    renderDetalles2(id);
                } else {
                    sessionStorage.setItem('id_albaranp', id)
                    window.open('inicio.php?page=albaranes_pedidos/listado', '', 'toolbar=no,location=no,status=no,menubar=no,scrollbars=yes,resizable=yes,width=1200,height=950');
                    sessionStorage.removeItem('id_albaranp');
                }
            }
        });
    }

    function editarAlbaranPedido() {
        var form = document.getElementById('form_editar_albaran_pedido');
        var formData = new FormData(form);

        $.ajax({
            url: 'albaranes_pedidos/acciones/editar_albaran.php',
            method: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function (resp) {
                var response = JSON.parse(resp);

                if (response.success) {
                    Swal.fire({
                        title: 'Albaran actualizado correctamente.',
                        icon: 'success',
                        confirmButtonText: 'Ok!'
                    });

                    setTimeout(function () {
                        Swal.close();
                        if (typeof window.opener !== "undefined" && window.opener !== null) {
                            window.opener.refrescarTabla();
                        }
                    }, 1500);
                } else {
                    Swal.fire({
                        title: 'Error al editar albaran.',
                        text: response.message,
                        icon: 'error',
                        confirmButtonText: 'Cerrar'
                    });
                }
            }
        });
    }

    function borrarAlbaranPedido(id) {
        Swal.fire({
            title: "Esta seguro de que desea borrar el albaran?",
            showCancelButton: true,
            cancelButtonText: "No",
            confirmButtonText: "Si",
            icon: "warning"
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: 'albaranes_pedidos/acciones/borrar_albaran.php',
                    method: 'POST',
                    data: {
                        "id_albaran": id
                    },
                    success: function (resp) {
                        var data = JSON.parse(resp);

                        if (data.success) {
                            Swal.fire({
                                title: data.message,
                                icon: 'success',
                                confirmButtonText: 'Ok!'
                            });
                        } else {
                            Swal.fire({
                                title: data.message,
                                icon: 'error',
                                confirmButtonText: 'Ok!'
                            });
                        }

                        setTimeout(function () {
                            if (typeof window.opener !== "undefined" && window.opener !== null) {
                                window.opener.refrescarTabla();
                            }
                            Swal.close();
                        }, 1500);
                    }
                });
            }
        });
    }

    function imprimirAlbaranPedido(id) {
        if (id == null) {
            id = $('#id_albaran').val()
        }
        window.open('albaranes_pedidos/acciones/imprimir_albaran.php?id_albaran=' + id, 'opopop', 'width=800,height=600,scrollbars=yes');
    }
</script>
