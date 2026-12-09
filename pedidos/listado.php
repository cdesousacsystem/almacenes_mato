<div class="card">
    <div class="card-body">
        <div style="display: flex; justify-content: space-between">
            <h5 class="card-title">Listado de pedidos</h5>
            <?php if (comprobarPermiso('crear_pedido')): ?>
                <button class="btn btn-success"
                        onclick="sessionStorage.setItem('nuevo_pedido', true);modalNuevoPedido(false)"><i
                            class="fa-solid fa-plus"></i>&nbsp;Nuevo
                    pedido
                </button>
            <?php endif; ?>
        </div>
        <h6 class="card-subtitle mb-2 text-body-secondary">Filtros</h6>
        <div class="row mb-5">
            <div class="col-md-4">
                <label for="fecha_inicio" class="form-label">Inicio:</label>
                <input type="date" class="form-control" id="fecha_inicio"
                       value="<?php echo date('Y-01-01') ?>" onchange="refrescarTabla();">
            </div>
            <div class="col-md-4">
                <label for="fecha_fin" class="form-label">Fin:</label>
                <input type="date" class="form-control" id="fecha_fin" value="<?php echo date('Y-12-31') ?>"
                       onchange="refrescarTabla();">
            </div>
            <div class="col-md-4">
                <label for="select-proveedor" class="form-label">Proveedor:</label>
                <select class="form-select" id="select-proveedor" data-placeholder="Busque un proveedor"
                        onchange="refrescarTabla();"></select>
            </div>
        </div>
        <table id="tabla_pedidos" class="table table-striped">
            <thead>
            <tr>
                <th>Nº</th>
                <th>Proveedor</th>
                <th>Fecha pedido</th>
                <th>Estado</th>
                <th>Fecha recepción</th>
                <th>Acciones</th>
            </tr>
            </thead>
        </table>
    </div>
</div>
<!-- Modal Crear Pedido-->
<div class="modal" id="modal_nuevo_pedido" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-fullscreen">
        <div class="modal-content">
            <div class="modal-header" style="padding: 0 10px">
                <h5 class="modal-title" id="exampleModalLabel">Gestión de pedidos nuevos</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"
                        onclick="window.close();"></button>
            </div>
            <div class="modal-body" id="body_modal_nuevo_pedido">
            </div>
            <div class="modal-footer" style="padding: 0 10px">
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
<!-- Modal Editar Pedido-->
<div class="modal" id="modal_editar_pedido" tabindex="-1" aria-labelledby="exampleModalLabel"
     aria-hidden="true">
    <div class="modal-dialog modal-fullscreen">
        <div class="modal-content">
            <div class="modal-header" style="padding: 0 10px">
                <h5 class="modal-title" id="exampleModalLabel">Editar pedido</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"
                        onclick="window.close();"></button>
            </div>
            <div class="modal-body" id="body_modal_editar_pedido">
            </div>
            <div class="modal-footer" style="padding: 0 10px">
                <div class="w-100" style="display: flex; justify-content: space-between">
                    <button type="button" class="btn btn-danger" data-bs-dismiss="modal" onclick="window.close();"><i
                                class="fa-solid fa-xmark"></i>&nbsp;Cancelar
                    </button>
                    <button class="btn btn-primary" onclick="imprimirPedido(null)"><i
                                class="fa-solid fa-print"></i> Imprimir
                    </button>
                    <button class="btn btn-dark" onclick="modalEnvioCorreo(null)"><i
                                class="fa-solid fa-envelope"></i> Email
                    </button>
                    <?php if (comprobarPermiso('editar_pedido')): ?>
                        <button type="button" class="btn btn-success" onclick="comprobarDatos(event, false)"><i
                                    class="fa-solid fa-floppy-disk"></i>&nbsp;Guardar
                        </button>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Recibir Pedido-->
<div class="modal fade custom-modal" id="modal_recibir_pedido" tabindex="-1" aria-labelledby="exampleModalLabel"
     aria-hidden="true" style="background-color: rgba(255,255,255,0.8)">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Recibir pedidos</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="body_modal_recibir_pedido">
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-danger" data-bs-dismiss="modal"><i
                            class="fa-solid fa-xmark"></i>&nbsp;Cancelar
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Modal Ver Pedido Parcial-->
<div class="modal fade custom-modal" id="modal_pedido_parcial" tabindex="-1" aria-labelledby="exampleModalLabel"
     aria-hidden="true" style="background-color: rgba(255,255,255,0.8)">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Ver recepción pedido</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="body_modal_pedido_parcial">
            </div>
        </div>
    </div>
</div>
<!-- modal crear proveedor -->
<div class="modal fade" id="modal_nuevo_proveedor" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true"
     style="background-color: rgba(255,255,255,0.8)">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Crear proveedor</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="body_modal_nuevo_proveedor">
            </div>
            <div class="modal-footer">
                <div class="w-100" style="display: flex; justify-content: space-between">
                    <button type="button" class="btn btn-danger" data-bs-dismiss="modal"><i
                                class="fa-solid fa-xmark"></i>&nbsp;Cancelar
                    </button>
                    <button type="button" class="btn btn-success" onclick="comprobarDatosProveedor(event)"><i
                                class="fa-solid fa-floppy-disk"></i>&nbsp;Guardar
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Modal Envio Correo-->
<div class="modal fade" id="modal_envio_correo" tabindex="-1" aria-labelledby="exampleModalLabel"
     aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Envío pedido</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="body_modal_envio_correo">
            </div>
            <div class="modal-footer">
                <div class="w-100" style="display: flex; justify-content: space-between">
                    <button type="button" class="btn btn-danger" data-bs-dismiss="modal"><i
                                class="fa-solid fa-xmark"></i>&nbsp;Cancelar
                    </button>
                    <button type="button" id="btn-enviar" class="btn btn-success" onclick="enviarCorreo(event)"><i
                                class="fa-solid fa-paper-plane"></i>&nbsp;Enviar
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
<?php include 'detalles/script_detalles_pedidos.php' ?>
<script>
    //VARIABLES NECESARIAS
    let table = $('#tabla_pedidos');

    //METODOS GENERALES
    $(document).ready(function () {
        iniciarTabla();
        initSelectProveedor();
        const ultimoIdPedido = sessionStorage.getItem('id_pedido');
        const nuevoPedido = sessionStorage.getItem('nuevo_pedido');
        if (ultimoIdPedido) {
            modalEditarPedido(ultimoIdPedido, true);
            sessionStorage.removeItem('id_pedido');
        }
        if (nuevoPedido) {
            modalNuevoPedido(true);
            sessionStorage.removeItem('nuevo_pedido');
        }
        sessionStorage.removeItem('id_pedido');
        sessionStorage.removeItem('nuevo_pedido');
    });

    function iniciarTabla() {
        table.DataTable({
            "ajax": {
                "url": "pedidos/acciones/listar_pedidos.php",
                "type": "POST",  // Método POST para enviar los parámetros
                "data": function (d) {
                    // Agregar los valores de los campos como parámetros adicionales
                    d.fecha_inicio = $('#fecha_inicio').val();    // Obtener valor del input con id 'fecha_inicio'
                    d.fecha_fin = $('#fecha_fin').val();          // Obtener valor del input con id 'fecha_fin'
                    d.proveedor = $('#select-proveedor').val();   // Obtener valor del select con id 'select-proveedor'
                }
            },
            "columns": [
                {"data": "numero_pedido"},
                {"data": "proveedor"},
                {"data": "fecha"},
                {"data": "estado", type: "string" },
                {"data": "fecha_recepcion"},
                {
                    "data": "id_pedido",
                    "render": function (data, type, row, meta) {
                        return `<div style="display: flex; justify-content: left; gap: 5px;">
                                    <button class="btn btn-warning" onclick="modalEditarPedido('${data}',false)"><i class="fa-solid fa-pen-to-square"></i> Editar</button>
                                    <button class="btn btn-primary" onclick="imprimirPedido('${data}')"><i class="fa-solid fa-print"></i> Imprimir</button>
                                </div>
                            `;
                    }
                }
            ],
            "order": [
                [0, 'desc']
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
        $('#tabla_pedidos tbody').on('click', 'tr', function () {

            $(this).addClass('table-primary').siblings().removeClass('table-primary');

        });

        //doble click para editar aviso
        $('#tabla_pedidos tbody').on('dblclick', 'tr', function () {
            const data = table.DataTable().row(this).data(); // Obtener los datos de la fila seleccionada
            id_pedido = data.id_pedido;
            modalEditarPedido(id_pedido, false);
        });
    }

    function refrescarTabla() {
        table.DataTable().ajax.reload(null, false); // false = mantener la paginación
    }

    function comprobarDatos(e, nuevo) {
        e.preventDefault();

        var editar = "";

        var validado = true;

        if (!nuevo) {
            editar = "_e";
        }

        if ($('#select-proveedor-2' + editar).val() == null || $('#select-iva' + editar).val() == null
            || $('#select-almacen' + editar).val() == null || $('#select-sub_almacen' + editar).val() == null) {
            validado = false;
        }

        if (validado) {
            if (nuevo) {
                guardarPedido();
            } else {
                editarPedido();
            }
        } else {
            Swal.fire({
                title: 'Rellene los campos obligatorios',
                icon: 'error',
                confirmButtonText: 'Ok!'
            });
        }
    }

    function initSelectProveedor() {
        var selectProveedor = $('#select-proveedor');

        selectProveedor.select2({
            theme: "bootstrap-5",
            width: $(this).data('width') ? $(this).data('width') : $(this).hasClass('w-100') ? '100%' : 'style',
            placeholder: $(this).data('placeholder'),
            allowClear: true,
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
    }

    function inicializarSelects(nuevo, modal) {
        var editar = "";
        var idProveedor = "";
        var idAlmacen = "";
        var idSubAlmacen = "";
        var idIva = "";

        if (!nuevo) {
            editar = "_e";
            idProveedor = $('#codigo_proveedor').val();
        }
        idIva = $('#iva' + editar).val();
        idAlmacen = $('#almacen' + editar).val();
        idSubAlmacen = $('#id_sub_almacen' + editar).val();

        var selectProveedor = $('#select-proveedor-2' + editar);
        var selectAlmacen = $('#select-almacen' + editar);
        var selectSubAlmacen = $('#select-sub_almacen' + editar);
        var selectIva = $('#select-iva' + editar);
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

        selectAlmacen.select2({
            theme: "bootstrap-5",
            width: $(this).data('width') ? $(this).data('width') : $(this).hasClass('w-100') ? '100%' : 'style',
            placeholder: $(this).data('placeholder'),
            allowClear: true,
            dropdownParent: modal,
            ajax: {
                url: 'almacenes/acciones/select2_almacenes.php',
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

        selectSubAlmacen.select2({
            theme: "bootstrap-5",
            width: $(this).data('width') ? $(this).data('width') : $(this).hasClass('w-100') ? '100%' : 'style',
            placeholder: $(this).data('placeholder'),
            allowClear: true,
            dropdownParent: modal,
            ajax: {
                url: 'sub_almacenes/acciones/select2_almacenes.php',
                dataType: 'json',
                delay: 250,
                data: function (params) {
                    let almacen = selectAlmacen.val();

                    return {
                        q: params.term,
                        id_almacen: almacen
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

        selectAlmacen.on('change', function () {
            selectSubAlmacen.val(null).trigger('change');
        });

        selectIva.select2({
            theme: "bootstrap-5",
            width: $(this).data('width') ? $(this).data('width') : $(this).hasClass('w-100') ? '100%' : 'style',
            placeholder: $(this).data('placeholder'),
            allowClear: false,
            dropdownParent: modal,
            ajax: {
                url: 'tipos_iva/acciones/select2_tipos_iva.php',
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

        $.ajax({
            url: 'tipos_iva/acciones/get_tipo_iva_by_id.php',
            data: {id: idIva},
            dataType: 'json',
            success: function (data) {
                // Crear una nueva opción si no existe
                if (selectIva.find("option[value='" + data.valor + "']").length) {
                    selectIva.val(data.valor).trigger('change');
                } else {
                    var newOption = new Option(data.valor + '%', data.valor, true, true);
                    selectIva.append(newOption).trigger('change');
                }
            }
        });

        // Cargar el valor inicial seleccionado
        $.ajax({
            url: 'almacenes/acciones/get_almacen_by_id.php',
            data: {id: idAlmacen},
            dataType: 'json',
            success: function (dataAlmacen) {

                if (selectAlmacen.find("option[value='" + dataAlmacen.id + "']").length) {
                    selectAlmacen.val(dataAlmacen.id).trigger('change');
                } else {
                    var newOption = new Option(dataAlmacen.text, dataAlmacen.id, true, true);
                    selectAlmacen.append(newOption).trigger('change');
                }

                // SUBFAMILIA
                $.ajax({
                    url: 'sub_almacenes/acciones/get_almacen_by_id.php',
                    data: {id: idSubAlmacen},
                    dataType: 'json',
                    success: function (dataSubAlmacen) {

                        if (selectSubAlmacen.find("option[value='" + dataSubAlmacen.id + "']").length) {
                            selectSubAlmacen.val(dataSubAlmacen.id).trigger('change');
                        } else {
                            var newOption = new Option(dataSubAlmacen.text, dataSubAlmacen.id, true, true);
                            selectSubAlmacen.append(newOption).trigger('change');
                        }
                    }
                });
            }
        });
    }

    function modalNuevoPedido(ventana) {
        var modal = $('#modal_nuevo_pedido');

        $.ajax({
            url: 'pedidos/body_crear_pedido.php',
            method: 'POST',
            success: function (resp) {
                if (ventana) {
                    // Cargar la respuesta HTML en el cuerpo del modal
                    $('#body_modal_nuevo_pedido').html(resp);
                    // Mostrar el modal
                    modal.modal('show');
                } else {
                    window.open('inicio.php?page=pedidos/listado', '', 'toolbar=no,location=no,status=no,menubar=no,scrollbars=yes,resizable=yes,width=1050,height=950');
                    sessionStorage.removeItem('nuevo_pedido');
                }


                inicializarSelects(true, modal);
            }
        });
    }

    function guardarPedido() {
        // Obtener el formulario
        var form = document.getElementById('form_crear_pedido');

        // Crear un nuevo objeto FormData
        var formData = new FormData(form);

        $.ajax({
            url: 'pedidos/acciones/crear_pedido.php',
            method: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function (resp) {
                var response = JSON.parse(resp);

                if (response.success) {
                    var ultimoId = response.ultimoId;
                }

                $('#modal_nuevo_pedido').modal('hide');

                modalEditarPedido(ultimoId, true);

                Swal.fire({
                    title: '¡Pedido a proveedor creado correctamente!',
                    icon: 'success',
                    confirmButtonText: 'Ok!'
                });

                setTimeout(function () {
                    Swal.close();
                    if (typeof window.opener !== "undefined" && window.opener !== null) {
                        window.opener.refrescarTabla();
                    }
                }, 1500);
            }
        });
    }

    function modalEditarPedido(id, ventana) {
        var modal = $('#modal_editar_pedido');

        $.ajax({
            url: 'pedidos/body_editar_pedido.php',
            method: 'POST',
            data: {
                "id_pedido": id
            },
            success: function (response) {
                if (ventana) {
                    $('#body_modal_editar_pedido').html(response);

                    modal.modal('show');
                } else {
                    sessionStorage.setItem('id_pedido', id)
                    window.open('inicio.php?page=pedidos/listado', '', 'toolbar=no,location=no,status=no,menubar=no,scrollbars=yes,resizable=yes,width=1200,height=950');
                    sessionStorage.removeItem('id_pedido');
                }

                inicializarSelects(false, modal);

                renderDetalles2(id);
            }
        });
    }

    function editarPedido() {
        // Obtener el formulario
        var form = document.getElementById('form_editar_pedido');

        // Obtener todos los campos del formulario, incluidos los deshabilitados
        $('#form_editar_pedido').find('input, select').prop('disabled', false);

        // Crear un nuevo objeto FormData
        var formData = new FormData(form);

        $.ajax({
            url: 'pedidos/acciones/editar_pedido.php',
            method: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function (resp) {
                var data = JSON.parse(resp);

                Swal.fire({
                    title: '¡Pedido editado correctamente!',
                    icon: 'success',
                    confirmButtonText: 'Ok!'
                });

                let idPedido = data.id_pedido;

                modalEditarPedido(idPedido, true);

                setTimeout(function () {
                    Swal.close();
                    if (typeof window.opener !== "undefined" && window.opener !== null) {
                        window.opener.refrescarTabla();
                    }
                }, 1500);
            }
        });
    }

    function imprimirPedido(id) {
        if (id == null) {
            id = $('#id_pedido').val()
        }
        window.open('pedidos/acciones/imprimir_pedido.php?id_pedido=' + id, 'width=800,height=600,scrollbars=yes');
    }

    function modalRecibirPedido(e, idPedido, idProveedor) {
        e.preventDefault();

        var modal = $('#modal_recibir_pedido');

        $.ajax({
            url: 'pedidos/body_recibir_pedido.php',
            method: 'POST',
            data: {
                "id_pedido": idPedido,
                "id_proveedor": idProveedor
            },
            success: function (response) {
                $('#body_modal_recibir_pedido').html(response);
                // Mostrar el modal
                modal.modal('show');
            }
        });
    }

    function recibirPedido(e) {
        e.preventDefault();
        // Obtener el formulario
        var form = document.getElementById('form_recibir_pedido');

        // Crear un nuevo objeto FormData
        var formData = new FormData(form);

        $.ajax({
            url: 'pedidos/acciones/recibir_pedido.php',
            method: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function (resp) {
                var data = JSON.parse(resp);

                Swal.fire({
                    title: '¡Pedido recibido correctamente!',
                    icon: 'success',
                    confirmButtonText: 'Ok!'
                });

                let idPedido = data.id_pedido;

                // Cerrar el modal actual
                $('#modal_recibir_pedido').modal('hide');
                modalEditarPedido(idPedido, true);

                setTimeout(function () {
                    Swal.close();
                    if (typeof window.opener !== "undefined" && window.opener !== null) {
                        window.opener.refrescarTabla();
                    }
                }, 1500);
            }
        });
    }

    function modalPedidoParcial(e, idPedido) {
        e.preventDefault();

        var modal = $('#modal_pedido_parcial');

        $.ajax({
            url: 'pedidos/body_ver_pedido.php',
            method: 'POST',
            data: {
                "id_pedido": idPedido
            },
            success: function (response) {
                $('#body_modal_pedido_parcial').html(response);
                // Mostrar el modal
                modal.modal('show');
            }
        });
    }

    function generarNuevoPedido(e, idPedido) {
        e.preventDefault();

        Swal.fire({
            title: "¿Está seguro de que desea crear un nuevo pedido?",
            showCancelButton: true,
            cancelButtonText: "No",
            confirmButtonText: "Sí",
            icon: "question"
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: 'pedidos/acciones/crear_desde_pedido.php',
                    method: 'POST',
                    data: {
                        "id_pedido": idPedido
                    },
                    success: function (resp) {
                        var data = JSON.parse(resp);

                        if (data.success) {
                            Swal.fire({
                                title: data.message,
                                icon: 'success',
                                confirmButtonText: 'Ok!'
                            });

                            let id = data.id_pedido;

                            modalEditarPedido(id, true);

                            setTimeout(function () {
                                if (typeof window.opener !== "undefined" && window.opener !== null) {
                                    window.opener.refrescarTabla();
                                }
                                Swal.close();
                            }, 1500);
                        } else {
                            Swal.fire({
                                title: data.message,
                                icon: 'error',
                                confirmButtonText: 'Ok!'
                            });
                            setTimeout(function () {
                                if (typeof window.opener !== "undefined" && window.opener !== null) {
                                    window.opener.refrescarTabla();
                                }
                                Swal.close();
                            }, 1500);
                        }
                    }
                });
            }
        });
    }

    function modalNuevoProveedor(e) {
        e.preventDefault();
        var modal = $('#modal_nuevo_proveedor');

        $.ajax({
            url: 'proveedores/body_crear_proveedor_desde_pedidos.php',
            method: 'POST',
            success: function (resp) {
                // Cargar la respuesta HTML en el cuerpo del modal
                $('#body_modal_nuevo_proveedor').html(resp);
                // Mostrar el modal
                modal.modal('show');
            }
        });
    }

    function comprobarDatosProveedor(e) {
        e.preventDefault();

        var validado = true;

        if ($('#nombre_comercial').val() === '') {
            console.log('entra1')
            validado = false;
        }

        if ($('#nombre_fiscal').val() === '') {
            console.log('entra2')
            validado = false;
        }
        if ($('#cif_cliente').val() === '') {
            console.log('entra3')
            validado = false;
        }

        if (validado) {
            guardarProveedor();
        } else {
            Swal.fire({
                title: 'Rellene los campos obligatorios.',
                icon: 'error',
                confirmButtonText: 'Cerrar'
            });
        }
    }

    function guardarProveedor() {
        // Obtener el formulario
        var form = document.getElementById('form_crear_proveedor');

        // Crear un nuevo objeto FormData
        var formData = new FormData(form);
        //meter dentro de formadata contactos

        $.ajax({
            url: 'proveedores/acciones/crear_proveedor.php',
            method: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function (resp) {
                Swal.fire({
                    title: '¡Proveedor creado correctamente!',
                    icon: 'success',
                    confirmButtonText: 'Ok!'
                });

                setTimeout(function () {
                    Swal.close();
                    $('#modal_nuevo_proveedor').modal('hide');
                }, 1500);
            }
        });
    }

    function modalEnvioCorreo(id) {
        if (id == null) {
            id = $('#id_pedido').val()
        }
        var modal = $('#modal_envio_correo');

        $.ajax({
            url: 'pedidos/body_envio_correo.php',
            method: 'POST',
            data: {
                "id_pedido": id,
            },
            success: function (response) {
                $('#body_modal_envio_correo').html(response);
                // Mostrar el modal
                modal.modal('show');
            }
        });
    }

    function enviarCorreo(e) {
        e.preventDefault();

        if ($('#email').val() === "") {
            Swal.fire({
                title: 'Debe especificar una direccion de correo',
                icon: 'error',
                confirmButtonText: 'Ok!'
            });
        } else {
            // Referencia al botón
            const btn = $('#btn-enviar');
            const originalHTML = btn.html();

            // Cambiar a estado "enviando"
            btn.prop('disabled', true);
            btn.html('<i class="fa fa-spinner fa-spin"></i>&nbsp;Enviando...');

            var form = document.getElementById('form_envio_correo');
            var formData = new FormData(form);

            $.ajax({
                url: 'PHPMailer/enviar_doc.php',
                method: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                success: function (response) {
                    var data = JSON.parse(response);

                    // Restaurar el botón
                    btn.prop('disabled', false);
                    btn.html(originalHTML);

                    if (data.success) {
                        Swal.fire({
                            title: data.message,
                            icon: 'success',
                            confirmButtonText: 'Ok!'
                        });

                        setTimeout(function () {
                            Swal.close();
                            $('#modal_envio_correo').modal('hide');
                        }, 2000);
                    } else {
                        Swal.fire({
                            title: data.message,
                            text: data.text,
                            icon: 'error',
                            confirmButtonText: 'Ok!'
                        });
                        setTimeout(function () {
                            Swal.close();
                            $('#modal_envio_correo').modal('hide');
                        }, 2000);
                    }
                },
                error: function () {
                    btn.prop('disabled', false);
                    btn.html(originalHTML);

                    Swal.fire({
                        title: 'Error',
                        text: 'Ha ocurrido un error en el servidor',
                        icon: 'error',
                        confirmButtonText: 'Ok!'
                    });
                }
            });
        }
    }
</script>
