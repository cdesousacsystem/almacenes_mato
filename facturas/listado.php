<div class="card">
    <div class="card-body">
        <div style="display: flex; justify-content: space-between">
            <h5 class="card-title">Listado de Borradores/Facturas</h5>
            <?php if (comprobarPermiso('crear_factura')): ?>
                <button class="btn btn-success"
                        onclick="sessionStorage.setItem('nueva_factura', true);modalNuevaFactura(false)"><i
                            class="fa-solid fa-plus"></i> Nuevo Borrador Factura
                </button>
            <?php endif; ?>
        </div>
        <h6 class="card-subtitle mb-2 text-body-secondary">Filtros</h6>
        <div class="row mb-3 col-md-6 offset-md-3">
            <div class="btn-group" role="group" aria-label="Filtro de facturas">
                <input type="radio" class="btn-check" name="filtroFacturas" id="borrador" autocomplete="off" checked
                       onchange="refrescarTabla()">
                <label class="btn btn-outline-primary" for="borrador">Borradores</label>
                <input type="radio" class="btn-check" name="filtroFacturas" id="factura" autocomplete="off"
                       onchange="refrescarTabla()">
                <label class="btn btn-outline-primary" for="factura">Facturas</label>
            </div>
        </div>

        <div style="overflow-x:auto;">
            <table id="tabla_facturas" class="table table-striped">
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
<!-- Modal Crear facturas-->
<div class="modal" id="modal_nueva_factura" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true"
     data-bs-backdrop="static">
    <div class="modal-dialog modal-fullscreen">
        <div class="modal-content">
            <div class="modal-header" style="padding: 0 10px">
                <h5 class="modal-title" id="exampleModalLabel">Gestión de Factura(borrador) Nueva</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"
                        onclick="window.close();"></button>
            </div>
            <div class="modal-body" id="body_modal_nueva_factura">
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
<?php include 'detalles/script_detalles.php' ?>
<!-- Modal Editar facturas-->
<div class="modal" id="modal_editar_factura" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true"
     data-bs-backdrop="static">
    <div class="modal-dialog modal-fullscreen">
        <div class="modal-content">
            <div class="modal-header" style="padding: 0 10px">
                <h5 class="modal-title" id="titulo_modal_editar_factura">Editar factura</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"
                        onclick="window.close();"></button>
            </div>
            <div class="modal-body" id="body_modal_editar_factura">
            </div>
            <div class="modal-footer" style="padding: 0 10px">
                <div class="w-100" style="display: flex; justify-content: space-between">
                    <button type="button" class="btn btn-danger" data-bs-dismiss="modal" onclick="window.close();"><i
                                class="fa-solid fa-xmark"></i>&nbsp;Cancelar
                    </button>
                    <button type="button" id="btn_imprimir_editar_factura" class="btn btn-primary"
                            onclick="imprimirFactura(null)"><i
                                class="fa-solid fa-print"></i>&nbsp;Imprimir
                    </button>
                    <?php if (comprobarPermiso('enviar_factura')): ?>
                    <button type="button" id="btn_envio_correo_editar_factura" class="btn btn-dark"
                            onclick="modalEnvioCorreo(null)"><i
                                class="fa-solid fa-envelope"></i> Email
                    </button>
                    <?php endif; ?>
                    <button type="button" id="btn_facturaE_editar_factura" class="btn btn-info"
                            onclick="facturaElectronica(null)"><i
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
<!-- Modal Crear Cliente-->
<div class="modal" id="modal_nuevo_cliente" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true"
     style="background-color: rgba(255,255,255,0.8)">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Crear cliente</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="body_modal_nuevo_cliente">
            </div>
            <div class="modal-footer">
                <div class="w-100" style="display: flex; justify-content: space-between">
                    <button type="button" class="btn btn-danger" data-bs-dismiss="modal"><i
                                class="fa-solid fa-xmark"></i>&nbsp;Cancelar
                    </button>
                    <button type="button" class="btn btn-success" onclick="comprobarDatosCliente(event)"><i
                                class="fa-solid fa-floppy-disk"></i>&nbsp;Guardar
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
<!----------------------------------------------------------------------------->
<script>
    //VARIABLES NECESARIAS
    var table = $('#tabla_facturas');
    // Permisos del usuario para los botones que se pintan desde JS
    const PUEDE_ENVIAR_FACTURA = <?php echo json_encode(comprobarPermiso('enviar_factura')); ?>;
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
            "ajax": {
                "url": "facturas/acciones/listar_facturas.php",
                "data": function (d) {
                    // Leer el filtro actual en cada petición
                    d.filtro = $('input[name="filtroFacturas"]:checked').attr('id');
                },
            },
            "columns": [
                {"data": "numero"},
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
                        let numeroFactura = row.numero;

                        return `<div style="display: flex; justify-content: center; gap: 5px;">
                                    <button class="btn btn-warning" onclick="modalEditarFactura('${data}',false)"><i class="fa-solid fa-pen-to-square"></i> Editar</button>
                                    <button class="btn btn-danger" onclick="cerrarFactura('${data}')" ${row.estado === 'cerrado' ? 'disabled' : ''}><i class="fa-solid fa-xmark"></i> Cerrar</button>
                                    <button class="btn btn-primary" onclick="imprimirFactura('${data}')"><i class="fa-solid fa-print"></i> Imprimir</button>
                                    ${PUEDE_ENVIAR_FACTURA ? `<button class="btn btn-dark" onclick="modalEnvioCorreo('${data}')"><i class="fa-solid fa-envelope"></i> Email</button>` : ''}
                                    <button class="btn btn-info" onclick="facturaElectronica('${data}')"${row.estado === 'abierto' ? 'disabled' : ''}><i class="fa-solid fa-file"></i> FacturaE</button>
                                </div>`;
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
                [4, 'desc'],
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

        $('#tabla_facturas tbody').on('click', 'tr', function () {
            $(this).addClass('table-primary').siblings().removeClass('table-primary');
        });

        $('#tabla_facturas tbody').on('click', '.abrir-ficha-cliente', function (event) {
            event.preventDefault();
            const row = table.DataTable().row($(this).closest('tr')).data();
            abrirFichaCliente(row.codigo_cliente);
        });

        //doble click para editar aviso
        $('#tabla_facturas tbody').on('dblclick', 'tr', function () {
            const data = table.DataTable().row(this).data(); // Obtener los datos de la fila seleccionada
            id_factura = data.id_factura;
            modalEditarFactura(id_factura, false);
        });
    }

    function refrescarTabla() {
        // Recarga la tabla; ajax.data ya lee el radio actual
        table.DataTable().ajax.reload(null, false); // false = mantener la paginación
    }

    /*--------------------------------------------------------------------------*/
    //METODOS PARA CREAR ALBARAN
    function modalNuevaFactura(ventana) {
        var modal = $('#modal_nueva_factura');

        $.ajax({
            url: 'facturas/body_crear_factura.php',
            method: 'POST',
            success: function (resp) {
                if (ventana) {
                    // Cargar la respuesta HTML en el cuerpo del modal
                    $('#body_modal_nueva_factura').html(resp);
                    // Mostrar el modal
                    modal.modal('show');
                } else {
                    //abrimos una ventana nueva
                    window.open('inicio.php?page=facturas/listado', '', 'toolbar=no,location=no,status=no,menubar=no,scrollbars=yes,resizable=yes,width=1200,height=800');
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
        var idIva = "";
        var idFormaPago = "";

        if (!nuevo) {
            editar = "_e";
            idCliente = $('#codigo_cliente').val();
            idFormaPago = $('#forma_pago').val();
        }

        idAlmacen = $('#id_almacen' + editar).val();
        idSubAlmacen = $('#id_sub_almacen' + editar).val();
        idVendedor = $('#id_vendedor' + editar).val();
        idIva = $('#iva' + editar).val();

        var selectCliente = $('#select-cliente' + editar);
        var selectAlmacen = $('#select-almacen' + editar);
        var selectSubAlmacen = $('#select-sub_almacen' + editar);
        var selectVendedor = $('#select-vendedor' + editar);
        var selectIva = $('#select-iva' + editar);
        var selectFormaPago = $('#select-forma-pago' + editar);
        var selectArticulo = $('#select-articulo' + editar);


        selectCliente.select2({
            theme: "bootstrap-5",
            width: $(this).data('width') ? $(this).data('width') : $(this).hasClass('w-100') ? '100%' : 'style',
            placeholder: $(this).data('placeholder'),
            allowClear: false,
            dropdownParent: modal,
            ajax: {
                url: 'clientes/acciones/select2_clientes.php',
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
        }).on('select2:select', function (e) {
            if (data.avisos) {
                Swal.fire({
                    title: "Aviso",
                    text: data.avisos,
                    icon: "info",
                    confirmButtonText: "Aceptar"
                })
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

        // En edición, recalcular únicamente cuando el usuario seleccione otro IVA.
        // La carga inicial usa trigger('change'), que no dispara select2:select.
        if (!nuevo) {
            selectIva
                .off('select2:select.recalcularIva')
                .on('select2:select.recalcularIva', function () {
                    calcularTotalDocumento();
                    calcularTotales(false);
                });
        }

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
                    var almacen = selectAlmacen.val() || 1;
                    var subAlmacen = selectSubAlmacen.val() || 1;
                    var conStock = $('#check_stock' + editar).is(':checked') ? 1 : 0;
                    return {
                        q: params.term,
                        almacen: almacen,// enviar el valor del sub-almacén
                        subalmacen: subAlmacen,// enviar el valor del sub-almacén
                        con_stock: conStock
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

        if (idVendedor) {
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
                $('#telefono' + nuevo).val(datos.telefono1);

                $('#select-forma-pago').val(datos.forma_pago);
                var newOption = new Option(datos.nombre_forma_pago, datos.forma_pago, true, true);
                $('#select-forma-pago').append(newOption).trigger('change');

                $('#tarifa_activa').val(datos.tarifa).trigger('change');

                if (datos.porcentaje_recargo !== 0) {
                    $('#porcentaje_recargos' + nuevo).val(datos.porcentaje_recargo);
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

        if ($('#select-iva' + editar).val() === null) {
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
        var form = document.getElementById('form_crear_factura');

        var formData = new FormData(form);

        $.ajax({

            url: 'facturas/acciones/crear_factura.php',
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
                        title: 'Factura borrador creada correctamente.',
                        icon: 'success',
                        confirmButtonText: 'Cerrar'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            $('#modal_nueva_factura').modal('hide');
                        }
                    });

                    setTimeout(function () {
                        if (typeof window.opener !== "undefined" && window.opener !== null) {
                            window.opener.refrescarTabla();
                        }
                    }, 1800);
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

    function guardarDatosOtros(e) {
        e.preventDefault();


        // Obtener el formulario
        var form = document.getElementById('form_editar_factura');
        // Crear un nuevo objeto FormData
        var formData = new FormData(form);
        $.ajax({
            url: 'facturas/acciones/guardar_datos_otros.php',
            method: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function (resp) {
                var response = JSON.parse(resp);
                if (response.success) {
                    Swal.fire({
                        title: 'Datos guardados correctamente.',
                        icon: 'success',
                        confirmButtonText: 'Cerrar'
                    });
                } else {
                    Swal.fire({
                        title: 'Error al guardar los datos.',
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
            url: 'facturas/body_editar_factura.php',
            method: 'POST',
            data: {idFactura: id},
            success: function (resp) {
                if (ventana) {
                    $('#body_modal_editar_factura').html(resp);
                    //si el estado es cerrado el boton de guardar está desactivado
                    if ($('#estado_para_detalles_e').val() === 'cerrado') {
                        $('#btn_guardar_editar_factura').prop('disabled', true);
                        $('#btn_importar_lineas_editar_factura').prop('disabled', true);
                        $('#btn_facturaE_editar_factura').prop('disabled', false);
                    } else {
                        $('#btn_guardar_editar_factura').prop('disabled', false);
                        $('#btn_importar_lineas_editar_factura').prop('disabled', false);
                        $('#btn_facturaE_editar_factura').prop('disabled', true);
                        $('#titulo_modal_editar_factura').text('Editar factura (borrador)');
                    }

                    modal.modal('show');
                } else {
                    sessionStorage.setItem('id_factura', id);
                    //abrimos una ventana nueva
                    window.open('inicio.php?page=facturas/listado', '', 'toolbar=no,location=no,status=no,menubar=no,scrollbars=yes,resizable=yes,width=1200,height=1200');
                    //borramos el session storage 
                    sessionStorage.removeItem('id_factura');
                }

                inicializarSelects(false, modal);
                renderDetalles2(false, 'facturas_det', 'id_factura', 'id_factura_det', id, false)
            }
        });
    }

    function editarFactura() {
        // Obtener el formulario
        var form = document.getElementById('form_editar_factura');
        //metemos el estado en formData
        var tipo = $('input[name="tipo"]:checked').val();


        // Crear un nuevo objeto FormData
        var formData = new FormData(form);
        formData.append('tipo', tipo);

        $.ajax({
            url: 'facturas/acciones/editar_factura.php',
            method: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function (resp) {
                var response = JSON.parse(resp);
                if (response.success) {
                    Swal.fire({
                        title: '¡Factura borrador editada correctamente!',
                        icon: 'success',
                        confirmButtonText: 'Ok!'
                    });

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
            url: 'facturas/acciones/cerrar_factura.php',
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
                        "tipo": 'factura',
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
                                renderDetalles2(false, 'facturas_det', 'id_factura', 'id_factura_det', id, true)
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

    function guardarCobro(id_factura, numero_factura, codigo_cliente) {
        var cobros = [];
        for (var i = 1; i <= 6; i++) {
            var fecha = document.querySelector(`input[name="fecha_cobro_${i}"]`).value;
            var valor = document.querySelector(`input[name="valor_cobro_${i}"]`).value;
            var recibido = document.querySelector(`input[name="recibido${i}"]`).value;

            if (fecha || valor || recibido) {
                cobros.push({
                    fecha: fecha,
                    valor: valor,
                    recibido: recibido
                });
            }
        }
        $.ajax({
            url: 'facturas/acciones/guardar_cobro.php',
            method: 'POST',
            data: {
                id_factura: id_factura,
                numero_factura: numero_factura,
                codigo_cliente: codigo_cliente,
                cobros: cobros
            },
            success: function (response) {
                var data = JSON.parse(response);
                if (data.success) {
                    Swal.fire({
                        title: 'Cobros guardados correctamente',
                        icon: 'success',
                        confirmButtonText: 'Cerrar'
                    });
                } else {
                    Swal.fire({
                        title: 'Error al guardar los cobros',
                        icon: 'error',
                        confirmButtonText: 'Cerrar'
                    });
                }
            },
            error: function (xhr, status, error) {
                Swal.fire({
                    title: 'Error al guardar los cobros',
                    icon: 'error',
                    confirmButtonText: 'Cerrar'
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
            url: 'facturas/body_envio_correo.php',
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
        var tipo = 'factura';
        window.open('facturas/acciones/imprimir_factura.php?id_factura=' + id + '&tipo=' + tipo, 'opopop', 'width=800,height=600,scrollbars=yes');
    }

    function modalNuevoCliente(e) {
        e.preventDefault();
        var modal = $('#modal_nuevo_cliente');

        $.ajax({
            url: 'clientes/body_crear_cliente_p.php',
            method: 'POST',
            success: function (resp) {
                // Cargar la respuesta HTML en el cuerpo del modal
                $('#body_modal_nuevo_cliente').html(resp);
                // Mostrar el modal
                modal.modal('show');
            }
        });
    }

    function comprobarDatosCliente(e) {
        e.preventDefault();

        var validado = true;

        if ($('#nombre_fiscal').val() === '') {
            validado = false;
        }

        if (validado) {
            guardarCliente();
        } else {
            Swal.fire({
                title: 'Rellene los campos obligatorios.',
                icon: 'error',
                confirmButtonText: 'Cerrar'
            });
        }
    }

    function guardarCliente() {
        // Obtener el formulario
        var form = document.getElementById('form_crear_cliente');

        // Crear un nuevo objeto FormData
        var formData = new FormData(form);
        //meter dentro de formadata contactos

        $.ajax({
            url: 'clientes/acciones/crear_cliente.php',
            method: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function (resp) {
                var response = JSON.parse(resp);

                if (response.success) {
                    Swal.fire({
                        title: '¡Cliente creado correctamente!',
                        icon: 'success',
                        confirmButtonText: 'Ok!'
                    });

                    setTimeout(function () {
                        Swal.close();
                        $('#modal_nuevo_cliente').modal('hide');
                    }, 1500);

                    let idCliente = response.ultimoId;
                    let selectCliente;

                    if ($('#select-cliente').length && $('#select-cliente').is(':visible')) {
                        selectCliente = $('#select-cliente');
                    } else if ($('#select-cliente_e').length && $('#select-cliente_e').is(':visible')) {
                        selectCliente = $('#select-cliente_e');
                    } else {
                        // Default si ambos están ocultos
                        selectCliente = $('#select-cliente');
                    }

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
                        }
                    });
                } else {
                    Swal.fire({
                        title: response.mensaje,
                        icon: 'error',
                        confirmButtonText: 'Ok!'
                    });
                }
            }
        });
    }

    function facturaElectronica(id) {
        if (id == null) {
            id = $('#id_documento').val();
        }
        var tipo = 'facturas';
        window.open('facturas/acciones/facturae.php?id_factura=' + id + '&tipo=' + tipo, '_blank');
    }

    function verAlbaran(id) {
        // Guardar el código cliente en sessionStorage
        sessionStorage.setItem('id_albaran', id);
        sessionStorage.setItem('estado_albaran', 'cerrado');
        // Redirigir a la página
        window.open('inicio.php?page=gestion_albaranes/listado', '', 'toolbar=no,location=no,status=no,menubar=no,scrollbars=yes,resizable=yes,width=1200,height=800');
        //borramos el item de sessionStorage
        sessionStorage.removeItem('id_albaran');
        sessionStorage.removeItem('estado_albaran');
    }

    function desvincularAlbaranFactura(idConvertido, idAlbaran, idFactura) {
        Swal.fire({
            title: '¿Desvincular este albarán?',
            text: 'También se quitarán de la factura todas las líneas procedentes del albarán.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Sí, desvincular',
            cancelButtonText: 'Cancelar'
        }).then(function (resultado) {
            if (!resultado.isConfirmed) {
                return;
            }

            $.ajax({
                url: 'facturas/acciones/desvincular_albaran.php',
                method: 'POST',
                dataType: 'json',
                data: {
                    id_convertido: idConvertido,
                    id_albaran: idAlbaran,
                    id_factura: idFactura
                },
                success: function (datos) {
                    if (!datos.success) {
                        Swal.fire({
                            title: 'No se ha podido desvincular',
                            text: datos.message,
                            icon: 'error',
                            confirmButtonText: 'Cerrar'
                        });
                        return;
                    }

                    $('#albaran-vinculado-' + idConvertido).remove();
                    if (!$('.albaran-vinculado-factura').length) {
                        $('#albaranes-vinculados-factura').remove();
                    }

                    $('#ma10_e').val(datos.total_materiales);
                    $('#dto10_e').val(datos.total_descuentos);
                    $('#base10_e').val(datos.base_imponible);
                    $('#tiva10_e').val(datos.iva);
                    $('#recargos_e').val(datos.recargo);
                    $('#tot10_e').val(datos.total);

                    renderDetalles2(false, 'facturas_det', 'id_factura', 'id_factura_det', idFactura, true);

                    Swal.fire({
                        title: 'Albarán desvinculado',
                        text: 'El albarán y sus líneas se han quitado de la factura.',
                        icon: 'success',
                        confirmButtonText: 'Cerrar'
                    });
                },
                error: function () {
                    Swal.fire({
                        title: 'Error',
                        text: 'No se ha podido desvincular el albarán.',
                        icon: 'error',
                        confirmButtonText: 'Cerrar'
                    });
                }
            });
        });
    }
</script>