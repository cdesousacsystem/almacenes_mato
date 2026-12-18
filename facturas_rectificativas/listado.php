<div class="card">
    <div class="card-body">
        <div style="display: flex; justify-content: space-between">
            <h5 class="card-title">Listado de Facturas Rectificativas</h5>
            <button class="btn btn-success"
                    onclick="sessionStorage.setItem('nueva_factura', true);modalNuevaFactura(false)"><i
                        class="fa-solid fa-plus"></i> Nueva
                Factura
            </button>
        </div>
        <h6 class="card-subtitle mb-2 text-body-secondary">Filtros</h6>
        <div style="overflow-x:auto;">
            <table id="tabla_facturas_rectivicativas" class="table table-striped">
                <thead>
                <tr>
                    <th class="text-start">Número</th>
                    <th class="text-start">Código Cliente</th>
                    <th>Nombre Cliente</th>
                    <th class="text-start">Valor</th>
                    <th>Fecha</th>
                    <th>Estado</th>
                    <th>Acciones</th>
                </tr>
                </thead>
            </table>
        </div>
    </div>
</div>
<!-- Modal Crear albaran-->
<div class="modal fade" id="modal_nueva_factura" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-fullscreen">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Gestión de Factura Nueva</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"
                        onclick="window.close();"></button>
            </div>
            <div class="modal-body" id="body_modal_nueva_factura">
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
<?php include 'detalles/script_detalles.php' ?>
<!-- Modal Editar facturas-->
<div class="modal fade" id="modal_editar_factura" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-fullscreen">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Editar factura</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"
                        onclick="window.close();"></button>
            </div>
            <div class="modal-body" id="body_modal_editar_factura">
            </div>
            <div class="modal-footer">
                <div class="w-100" style="display: flex; justify-content: space-between">
                    <button type="button" class="btn btn-danger" data-bs-dismiss="modal" onclick="window.close();"><i
                                class="fa-solid fa-xmark"></i>&nbsp;Cancelar
                    </button>
                    <button type="button" class="btn btn-primary" onclick="imprimirFactura(null)"><i
                                class="fa-solid fa-print"></i>&nbsp;Imprimir
                    </button>
                    <?php if (comprobarPermiso('enviar_factura-rectificativa')): ?>
                    <button type="button" class="btn btn-dark" onclick="modalEnvioCorreo(null)"><i
                                class="fa-solid fa-envelope"></i> Email
                    </button>
                    <?php endif; ?>
                    <button type="button" class="btn btn-info" onclick="facturaElectronica(null)"><i
                                class="fa-solid fa-file"></i> FacturaE
                    </button>
                    <button type="button" class="btn btn-success" id="btn_guardar_editar_factura"
                            onclick="comprobarDatos(event, false)"><i
                                class="fa-solid fa-floppy-disk"></i>&nbsp;Guardar
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Modal Envio Correo-->
<div class="modal fade" id="modal_envio_correo" tabindex="-1" aria-labelledby="exampleModalLabel"
     aria-hidden="true" style="background-color: rgba(255,255,255,0.8)">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Envío factura</h5>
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
<!----------------------------------------------------------------------------->
<script>
    //VARIABLES NECESARIAS
    var table = $('#tabla_facturas_rectivicativas');
    // Permisos del usuario para los botones que se pintan desde JS
    const PUEDE_ENVIAR_FACTURA_RECTIFICATIVA = <?php echo json_encode(comprobarPermiso('enviar_factura-rectificativa')); ?>;
    //METODOS GENERALES
    $(document).ready(function () {
        iniciarTabla();
        const ultimoIdFactura = sessionStorage.getItem('id_factura');
        const nuevaFactura = sessionStorage.getItem('nueva_factura');
        if (ultimoIdFactura) {
            modalEditarFactura(ultimoIdFactura, true);
            sessionStorage.removeItem('id_factura');
        }
        if (nuevaFactura) {
            modalNuevaFactura(true);
            sessionStorage.removeItem('nueva_factura');
        }
        sessionStorage.removeItem('id_factura');
        sessionStorage.removeItem('nueva_factura');
    });

    function iniciarTabla() {
        table.DataTable({
            "processing": true,
            "serverSide": true,
            "ajax": "facturas_rectificativas/acciones/listar_facturas.php",
            "columns": [
                {"data": "numero_factura"},
                {"data": "codigo_cliente"},
                {
                    "data": "nombre_cliente",
                    "render": function (data, type) {
                        if (type !== 'display') {
                            return data;
                        }

                        const nombre = $('<div>').text(data || '').html();
                        return `<a href="#" class="abrir-ficha-cliente">${nombre}</a>`;
                    }
                },
                {"data": "total"},
                {"data": "fecha"},
                {"data": "estado"},
                {
                    "data": "id_factura",
                    "render": function (data, type, row, meta) {
                        return `<div style="display: flex; justify-content: center; gap: 5px;">
                                    <button class="btn btn-warning" onclick="modalEditarFactura('${data}',false)"><i class="fa-solid fa-pen-to-square"></i> Editar</button>
                                    <button class="btn btn-danger" onclick="cerrarFactura('${data}')" ${row.estado === 'cerrado' ? 'disabled' : ''}><i class="fa-solid fa-xmark"></i> Cerrar</button>
                                    <button class="btn btn-primary" onclick="imprimirFactura('${data}')"><i class="fa-solid fa-print"></i> Imprimir</button>
                                    ${PUEDE_ENVIAR_FACTURA_RECTIFICATIVA ? `<button class="btn btn-dark" onclick="modalEnvioCorreo('${data}')"><i class="fa-solid fa-envelope"></i> Email</button>` : ''}
                                    <button class="btn btn-info" onclick="facturaElectronica('${data}')"><i class="fa-solid fa-file"></i> FacturaE</button>

                                </div>
                            `;
                    }
                }
            ],
            // Forzar alineación de columnas específicas (índices: 0=número,1=código,3=valor)
            "columnDefs": [
                {"className": "text-start", "targets": [0, 1, 3]}
            ],
            "dom": '<"top d-flex justify-content-between mb-2"<"dataTables_length"l><"dataTables_filter"f>>' +
                '<"pagination-row d-flex justify-content-end"<"d-flex align-items-center"p>>' +
                'rt<"bottom d-flex justify-content-between mt-3 mb-2"<"dataTables_info"i><"d-flex align-items-center"p>><"clear">',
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
        $('#tabla_facturas_rectivicativas tbody').on('click', 'tr', function () {

            $(this).addClass('table-primary').siblings().removeClass('table-primary');

        });

        $('#tabla_facturas_rectivicativas tbody').on('click', '.abrir-ficha-cliente', function (event) {
            event.preventDefault();
            const row = table.DataTable().row($(this).closest('tr')).data();
            abrirFichaCliente(row.codigo_cliente);
        });

        //doble click para editar aviso
        $('#tabla_facturas_rectivicativas tbody').on('dblclick', 'tr', function () {
            const data = table.DataTable().row(this).data(); // Obtener los datos de la fila seleccionada
            id_factura = data.id_factura;
            modalEditarFactura(id_factura, false);
        });
    }

    function refrescarTabla() {
        table.DataTable().ajax.reload(null, false); // false = mantener la paginación
    }

    /*--------------------------------------------------------------------------*/
    //METODOS PARA CREAR ALBARAN
    function modalNuevaFactura(ventana) {
        //capturamos modal
        var modal = $('#modal_nueva_factura');
        $.ajax({
            url: 'facturas_rectificativas/body_crear_factura.php',
            method: 'POST',
            success: function (resp) {
                if (ventana) {
                    // Cargar la respuesta HTML en el cuerpo del modal
                    $('#body_modal_nueva_factura').html(resp);
                    // Mostrar el modal
                    modal.modal('show');
                } else {
                    //abrimos una ventana nueva
                    window.open('inicio.php?page=facturas_rectificativas/listado', '', 'toolbar=no,location=no,status=no,menubar=no,scrollbars=yes,resizable=yes,width=1200,height=800');
                    //borramos el session storage 
                    sessionStorage.removeItem('nueva_factura');
                }
                inicializarSelects(true, modal);

            }
        });
    }

    function inicializarSelects(nuevo, modal) {
        var editar = "";
        var idCliente = "";
        var idAlmacen = "";
        var idSubAlmacen = "";
        var idVendedor = "";
        var idFormaPago = "";
        var idIva = "";

        if (!nuevo) {
            editar = "_e";
            idCliente = $('#codigo_cliente').val();
            idVendedor = $('#vendedor').val();
            idFormaPago = $('#forma_pago').val();
        } else {
            idVendedor = $('#id_vendedor').val();
        }

        idIva = $('#iva' + editar).val();
        idAlmacen = $('#id_almacen' + editar).val();
        idSubAlmacen = $('#id_sub_almacen' + editar).val();

        var selectCliente = $('#select-cliente' + editar);
        var selectVendedor = $('#select-vendedor' + editar);
        var selectAlmacen = $('#select-almacen' + editar);
        var selectSubAlmacen = $('#select-sub_almacen' + editar);
        var selectIva = $('#select-iva' + editar);
        var selectFormaPago = $('#select-forma-pago' + editar);
        var selectArticulo = $('#select-articulo' + editar);

        selectCliente.select2({
            theme: "bootstrap-5",
            width: $(this).data('width') ? $(this).data('width') : $(this).hasClass('w-100') ? '100%' : 'style',
            placeholder: $(this).data('placeholder'),
            allowClear: true,
            dropdownParent: modal,
            ajax: {
                url: 'clientes/acciones/select2_clientes.php',
                dataType: 'json',
                delay: 250,
                data: function (params) {
                    return {
                        q: params.term,
                        solo_activos: 'si'
                    };
                },
                processResults: function (data) {
                    return {
                        results: data
                    };
                },
                cache: true
            }
        }).on('select2:select', function (e) {
            var data = e.params.data;
            if (data.bloquear_ventas === 's') {
                Swal.fire({
                    title: "Aviso",
                    text: 'Este cliente tiene bloqueada las ventas.',
                    icon: "info",
                    confirmButtonText: "Aceptar"
                })
            }
            if (data.avisos) {
                Swal.fire({
                    title: "Aviso",
                    text: data.avisos,
                    icon: "info",
                    confirmButtonText: "Aceptar"
                })
            }
        });

        selectVendedor.select2({
            theme: "bootstrap-5",
            width: $(this).data('width') ? $(this).data('width') : $(this).hasClass('w-100') ? '100%' : 'style',
            placeholder: $(this).data('placeholder'),
            allowClear: true,
            dropdownParent: modal,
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

        selectAlmacen.select2({
            theme: "bootstrap-5",
            width: $(this).data('width') ? $(this).data('width') : $(this).hasClass('w-100') ? '100%' : 'style',
            placeholder: $(this).data('placeholder'),
            allowClear: false,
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
            allowClear: false,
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

        selectFormaPago.select2({
            theme: "bootstrap-5",
            width: $(this).data('width') ? $(this).data('width') : $(this).hasClass('w-100') ? '100%' : 'style',
            placeholder: $(this).data('placeholder'),
            allowClear: true,
            dropdownParent: modal,
            ajax: {
                url: 'formas_pago/acciones/select2_formas_pago.php',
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
                url: 'detalles/acciones/select2_articulos.php',
                dataType: 'json',
                delay: 250,
                data: function (params) {
                    // Capturar el valor del select de sub-almacén
                    var conStock = $('#check_stock' + editar).is(':checked') ? 1 : 0; // Comprobar si el checkbox está marcado
                    return {
                        q: params.term,
                        con_stock: conStock // enviar el valor del checkbox
                    };
                },
                processResults: function (data) {
                    // Modificar el texto para incluir el stock
                    data.forEach(function (item) {
                        if (typeof item.stock !== "undefined") {
                            item.text = item.text + " [Stock: " + item.stock + "]";
                        }
                    });
                    return {
                        results: data
                    };
                },
                cache: true
            }
        });

        if (!nuevo) {
            $.ajax({
                url: 'clientes/acciones/get_cliente_by_id.php',
                data: {id: idCliente},
                dataType: 'json',
                success: function (data) {
                    // Crear una nueva opción si no existe
                    if (selectCliente.find("option[value='" + data.id + "']").length) {
                        selectCliente.val(data.id).trigger('change');
                    } else {
                        var newOption = new Option(data.text, data.id, true, true);
                        selectCliente.append(newOption).trigger('change');
                    }

                    if (idAgente) {
                        $.ajax({
                            url: 'clientes/acciones/get_agente_by_id.php',
                            data: {id: idAgente},
                            dataType: 'json',
                            success: function (data) {
                                if (selectAgente.find("option[value='" + data.id + "']").length) {
                                    selectAgente.val(data.id).trigger('change');
                                } else {
                                    var newOption = new Option(data.text, data.id, true, true);
                                    selectAgente.append(newOption).trigger('change');
                                }
                            }
                        });
                    }
                }
            });
            $.ajax({
                url: 'usuarios/acciones/get_user_by_id.php',
                data: {id: idVendedor},
                dataType: 'json',
                success: function (data) {
                    // Crear una nueva opción si no existe
                    if (selectVendedor.find("option[value='" + data.id + "']").length) {
                        selectVendedor.val(data.id).trigger('change');
                    } else {
                        var newOption = new Option(data.text, data.id, true, true);
                        selectVendedor.append(newOption).trigger('change');
                    }
                }
            });

            $.ajax({
                url: 'formas_pago/acciones/get_formas_pago_by_id.php',
                data: {id: idFormaPago},
                dataType: 'json',
                success: function (data) {
                    // Crear una nueva opción si no existe
                    if (selectFormaPago.find("option[value='" + data.id + "']").length) {
                        selectFormaPago.val(data.id).trigger('change');
                    } else {
                        var newOption = new Option(data.text, data.id, true, true);
                        selectFormaPago.append(newOption).trigger('change');
                    }
                }
            });
        } else {
            $.ajax({
                url: 'usuarios/acciones/get_user_by_id.php',
                data: {id: idVendedor},
                dataType: 'json',
                success: function (data) {
                    // Crear una nueva opción si no existe
                    if (selectVendedor.find("option[value='" + data.id + "']").length) {
                        selectVendedor.val(data.id).trigger('change');
                    } else {
                        var newOption = new Option(data.text, data.id, true, true);
                        selectVendedor.append(newOption).trigger('change');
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

    //autorrellenar campos al seleccionar cliente
    function autorellenarCamposCliente(idCliente, nuevo) {
        if (!nuevo) {
            nuevo = "_e";
        } else {
            nuevo = "";
        }
        $.ajax({
            url: 'clientes/acciones/obtener_datos_cliente.php',
            method: 'POST',
            data: {idCliente: idCliente},
            success: function (resp) {
                var datos = JSON.parse(resp);
                //autorrellenar campos
                $('#cif' + nuevo).val(datos.cif);
                $('#telefono' + nuevo).val(datos.telefono);
                $('#nombre_cliente').val(datos.nombre_fiscal);
                $('#codigo_cliente').val(datos.codigo_cliente);

                $('#select-forma-pago').val(datos.forma_pago);
                var newOption = new Option(datos.nombre_forma_pago, datos.forma_pago, true, true);
                $('#select-forma-pago').append(newOption).trigger('change');
                $('#tarifa_activa').val(datos.tarifa).trigger('change');

                // Comprobar el valor de 'activo' y marcar la casilla correspondiente
                if (datos.activo === 'si') {
                    $('input[name="valorar"][value="si"]').prop('checked', true);
                } else if (datos.activo === 'no') {
                    $('input[name="valorar"][value="no"]').prop('checked', true);
                }

                // Comprobar el valor de 'piso' y llevar al select de obras si es 'si'
                if (datos.piso === 'si') {
                    $('#obra' + nuevo).focus().click();
                }
            }
        });
    }

    function comprobarDatos(e, nuevo) {
        e.preventDefault();

        var editar = "";

        if (!nuevo) {
            editar = "_e";
        }

        var validado = true;

        if ($('#select-cliente' + editar).val() === null) {
            validado = false;
        }
        if ($('#fecha' + editar).val() === null) {
            validado = false;
        }
        if ($('#select-almacen' + editar).val() === null) {
            validado = false;
        }
        if ($('#select-sub_almacen' + editar).val() === null) {
            validado = false;
        }

        if (validado) {
            if (nuevo) {
                crearFactura();
            } else {
                editarFactura();
            }
        } else {
            Swal.fire({
                title: 'Rellene los campos obligatorios.',
                icon: 'error',
                confirmButtonText: 'Cerrar'
            });
        }
    }

    //crear ALBARAN
    function crearFactura() {
        // Obtener el formulario
        var form = document.getElementById('form_crear_factura');

        // Crear un nuevo objeto FormData
        var formData = new FormData(form);

        //enviamos por ajax
        $.ajax({
            url: 'facturas_rectificativas/acciones/crear_factura.php',
            method: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function (resp) {
                var response = JSON.parse(resp);

                if (response.success) {
                    var ultimoId = response.ultimoId;
                    $('#modal_nueva_factura').modal('hide');
                    modalEditarFactura(ultimoId, true);
                    Swal.fire({
                        title: 'Factura creada correctamente.',
                        icon: 'success',
                        confirmButtonText: 'Cerrar'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            refrescarTabla();
                            //editar presupuesto para que guarde datos calculados
                            // setTimeout(function () {
                            //     editarFactura(true);
                            // }, 2000);
                            $('#modal_nueva_factura').modal('hide');
                        }
                    });
                } else {
                    Swal.fire({
                        title: 'Error al crear la factura.',
                        icon: 'error',
                        confirmButtonText: 'Cerrar'
                    });
                }
            }
        });
    }

    //modal editar Editar albaran
    function modalEditarFactura(id, ventana) {
        var modal = $('#modal_editar_factura');
        $.ajax({
            url: 'facturas_rectificativas/body_editar_factura.php',
            method: 'POST',
            data: {idFactura: id},
            success: function (resp) {

                if (ventana) {
                    $('#body_modal_editar_factura').html(resp);
                    //si el estado es cerrado el boton de guardar está desactivado
                    if (resp.estado === 'cerrado') {
                        $('#btn_guardar_editar_factura').prop('disabled', true);
                    } else {
                        $('#btn_guardar_editar_factura').prop('disabled', false);
                    }
                    modal.modal('show');
                } else {
                    sessionStorage.setItem('id_factura', id);
                    //abrimos una ventana nueva
                    window.open('inicio.php?page=facturas_rectificativas/listado', '', 'toolbar=no,location=no,status=no,menubar=no,scrollbars=yes,resizable=yes,width=1200,height=800');
                    //borramos el session storage 
                    sessionStorage.removeItem('id_factura');
                }

                renderDetalles2(false, 'facturas_rect_det', 'id_factura', 'id_factura_det', id, true)

                inicializarSelects(false, modal);
            }
        });
    }

    function editarFactura() {
        // Obtener el formulario
        var form = document.getElementById('form_editar_factura');

        // Crear un nuevo objeto FormData
        var formData = new FormData(form);

        $.ajax({
            url: 'facturas_rectificativas/acciones/editar_factura.php',
            method: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function (resp) {
                var response = JSON.parse(resp);
                if (response.success) {
                    Swal.fire({
                        title: '¡Factura editada correctamente!',
                        icon: 'success',
                        confirmButtonText: 'Ok!'
                    });
                    // setTimeout(function () {
                    //     editarFactura(true);
                    // }, 2000);

                    setTimeout(function () {
                        if (typeof window.opener !== "undefined" && window.opener !== null) {
                            window.opener.refrescarTabla();
                        }
                    }, 1800);
                    //asi refrescamos la tabla
                    modalEditarFactura(formData.get('id_factura'), true);
                } else {
                    Swal.fire({
                        title: 'Error al editar la factura.',
                        icon: 'error',
                        confirmButtonText: 'Cerrar'
                    });
                }
            }
        });
    }

    function cerrarFactura(id) {
        $.ajax({
            url: 'facturas_rectificativas/acciones/cerrar_factura.php',
            method: 'POST',
            data: {
                id_factura: id
            },
            success: function (resp) {
                respuesta = JSON.parse(resp);
                if (respuesta.success) {
                    Swal.fire({
                        title: 'Factura cerrada',
                        icon: 'success',
                        confirmButtonText: 'Cerrar'
                    });

                    setTimeout(function () {
                        refrescarTabla();
                    }, 1500);
                } else {
                    Swal.fire({
                        title: 'Error al cerrar la factura',
                        text: respuesta.error,
                        icon: 'error',
                        confirmButtonText: 'Cerrar'
                    });
                }
            }
        });
    }

    function deleteDetalle(e, id_detalle, index, id) {
        e.preventDefault();

        Swal.fire({
            title: "¿Está seguro de que desea borrar el registro?",
            showCancelButton: true,
            cancelButtonText: "No",
            confirmButtonText: "Sí",
            icon: "warning"
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: 'detalles/borrar_det.php',
                    method: 'POST',
                    data: {
                        "id_detalle": id_detalle,
                        "tipo": 'factura_rect',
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
                                renderDetalles2(false, 'facturas_rect_det', 'id_factura', 'id_factura_det', id, true);
                                Swal.close();
                            }, 1500);
                        } else {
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
        });
    }

    function modalEnvioCorreo(id) {
        if (id == null) {
            id = $('#id_documento').val();
        }
        var modal = $('#modal_envio_correo');

        $.ajax({
            url: 'facturas_rectificativas/body_envio_correo.php',
            method: 'POST',
            data: {
                "id_factura": id,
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

    function imprimirFactura(id) {
        if (id == null) {
            id = $('#id_documento').val();
        }
        var tipo = 'frar';
        window.open('facturas_rectificativas/acciones/imprimir_factura.php?id_factura=' + id + '&tipoi=facturac&tipo=' + tipo, 'opopop', 'width=800,height=600,scrollbars=yes');
    }

    function facturaElectronica(id) {
        if (id == null) {
            id = $('#id_documento').val();
        }
        var tipo = 'facturas_rect';
        window.open('facturas/acciones/facturae.php?id_factura=' + id + '&tipo=' + tipo, '_blank');
    }
</script>