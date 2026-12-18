<div class="card">
    <div class="card-body">
        <div style="display: flex; justify-content: space-between">
            <h5 class="card-title">Listado de Albaranes</h5>
            <?php if (comprobarPermiso('crear_albaran')): ?>
                <button class="btn btn-success"
                        onclick="sessionStorage.setItem('nuevo_albaran', true); modalNuevoAlbaran(false)"><i
                            class="fa-solid fa-plus"></i> Nuevo
                </button>
            <?php endif; ?>
        </div>
        <h6 class="card-subtitle mb-2 text-body-secondary">Filtros</h6>
        <div style="overflow-x:auto;">
            <table id="tabla_albaran" class="table table-striped">
                <thead>
                <tr>
                    <th>Número</th>
                    <th>Código Cliente</th>
                    <th>Nombre Cliente</th>
                    <th>Valor</th>
                    <th>Fecha</th>
                    <th>Estado</th>
                    <th>Acciones</th>
                </tr>
                </thead>
            </table>
        </div>
    </div>
</div>
<!-- Modal Crear Albaran-->
<div class="modal" id="modal_nuevo_albaran" tabindex="-1" aria-labelledby="exampleModalLabel"
     aria-hidden="true" data-bs-backdrop="static">
    <div class="modal-dialog modal-fullscreen">
        <div class="modal-content">
            <div class="modal-header" style="padding: 0 10px">
                <h5 class="modal-title" id="exampleModalLabel">Gestión de albaran nuevo</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"
                        onclick="window.close();"></button>
            </div>
            <div class="modal-body" id="body_modal_nuevo_albaran">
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
<!-- Modal Editar Albaran-->
<div class="modal" id="modal_editar_albaran" tabindex="-1" aria-labelledby="exampleModalLabel"
     aria-hidden="true" data-bs-backdrop="static">
    <div class="modal-dialog modal-fullscreen">
        <div class="modal-content">
            <div class="modal-header" style="padding: 0 10px">
                <h5 class="modal-title" id="exampleModalLabel">Editar albaran</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"
                        onclick="window.close();"></button>
            </div>
            <div class="modal-body" id="body_modal_editar_albaran">
            </div>
            <div class="modal-footer" style="padding: 0 10px">
                <div class="w-100" style="display: flex; justify-content: space-between">
                    <button type="button" class="btn btn-danger" data-bs-dismiss="modal" onclick="window.close();"><i
                                class="fa-solid fa-xmark"></i>&nbsp;Cancelar
                    </button>
                    <button class="btn btn-primary" onclick="imprimirAlbaran(null)"><i
                                class="fa-solid fa-print"></i> Imprimir
                    </button>
                    <?php if (comprobarPermiso('enviar_albaran')): ?>
                    <button class="btn btn-dark" onclick="modalEnvioCorreo(null)"><i
                                class="fa-solid fa-envelope"></i> Email
                    </button>
                    <?php endif; ?>
                    <button type="button" class="btn btn-success" id="boton_guardar_albaran"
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
                <h5 class="modal-title" id="exampleModalLabel">Envío albaran</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="body_modal_envio_correo">
            </div>
            <div class="modal-footer">
                <div class="w-100" style="display: flex; justify-content: space-between">
                    <button type="button" class="btn btn-danger" data-bs-dismiss="modal"><i
                                class="fa-solid fa-xmark"></i>&nbsp;Cancelar
                    </button>
                    <button type="button" class="btn btn-success" id="btn-enviar" onclick="enviarCorreo(event)"><i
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
<script>
    //VARIABLES NECESARIAS
    var table = $('#tabla_albaran');
    // Permisos del usuario para los botones que se pintan desde JS
    const PUEDE_ENVIAR_ALBARAN = <?php echo json_encode(comprobarPermiso('enviar_albaran')); ?>;

    //METODOS GENERALES
    $(document).ready(function () {
        iniciarTabla();
        const ultimoIdAlbaran = sessionStorage.getItem('id_albaran');
        const ultimoIdAlbaranCartaPorte = sessionStorage.getItem('id_albaran_carta_porte');
        const nuevoAlbaran = sessionStorage.getItem('nuevo_albaran');
        if (ultimoIdAlbaran) {
            modalEditarAlbaran(ultimoIdAlbaran, true);
            sessionStorage.removeItem('id_albaran');
        }
        if (ultimoIdAlbaranCartaPorte) {
            modalCartaPorte(ultimoIdAlbaranCartaPorte, true);
            sessionStorage.removeItem('id_albaran_carta_porte');
        }
        if (nuevoAlbaran) {
            modalNuevoAlbaran(true);
            sessionStorage.removeItem('nuevo_albaran');
        }
        sessionStorage.removeItem('id_albaran');
        sessionStorage.removeItem('id_albaran_carta_porte');
        sessionStorage.removeItem('nuevo_albaran');
    });

    function iniciarTabla() {
        table.DataTable({
            "processing": true,
            "serverSide": true,
            "ajax": "gestion_albaranes/acciones/listar_albaranes.php",
            "columns": [
                {"data": "numero_albaran", "type": "string"},
                {"data": "codigo_cliente", "type": "string"},
                {
                    "data": "nombre_fiscal_cliente",
                    "render": function (data, type) {
                        if (type !== 'display') {
                            return data;
                        }

                        const nombre = $('<div>').text(data || '').html();
                        return `<a href="#" class="abrir-ficha-cliente">${nombre}</a>`;
                    }
                },
                {"data": "total", "className": "text-end"},
                {"data": "fecha"},
                {"data": "estado"},
                {
                    "data": "id_albaran",
                    "render": function (data, type, row, meta) {
                        return `<div style="display: flex; justify-content: center; gap: 5px;">
                                    <button class="btn btn-warning" onclick="modalEditarAlbaran('${data}',false)"><i class="fa-solid fa-pen-to-square"></i> Editar</button>
                                    <button class="btn btn-primary" onclick="imprimirAlbaran('${data}')"><i class="fa-solid fa-print"></i> Imprimir</button>
                                    ${PUEDE_ENVIAR_ALBARAN ? `<button class="btn btn-dark" onclick="modalEnvioCorreo('${data}', 'albaran')"><i class="fa-solid fa-envelope"></i> Email</button>` : ''}
                                </div>
                            `;
                    }
                }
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
        $('#tabla_albaran tbody').on('click', 'tr', function () {
            $(this).addClass('table-primary').siblings().removeClass('table-primary');
        });

        $('#tabla_albaran tbody').on('click', '.abrir-ficha-cliente', function (event) {
            event.preventDefault();
            const row = table.DataTable().row($(this).closest('tr')).data();
            abrirFichaCliente(row.codigo_cliente);
        });

        //doble click para editar
        $('#tabla_albaran tbody').on('dblclick', 'tr', function () {
            const data = table.DataTable().row(this).data(); // Obtener los datos de la fila seleccionada
            id_albaran = data.id_albaran;
            modalEditarAlbaran(id_albaran, false);
        });
    }

    function refrescarTabla() {
        table.DataTable().ajax.reload(null, false); // Recargar la tabla sin reiniciar la paginación
    }

    /*--------------------------------------------------------------------------*/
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

    //METODOS PARA CREAR ORDENES DE TRABAJO
    function modalNuevoAlbaran(ventana) {
        //capturamos modal
        var modal = $('#modal_nuevo_albaran');

        $.ajax({
            url: 'gestion_albaranes/body_crear_albaran.php',
            method: 'POST',
            success: function (resp) {

                if (ventana) {
                    // Cargar la respuesta HTML en el cuerpo del modal
                    $('#body_modal_nuevo_albaran').html(resp);
                    // Mostrar el modal
                    modal.modal('show');
                } else {
                    window.open('inicio.php?page=gestion_albaranes/listado', '', 'toolbar=no,location=no,status=no,menubar=no,scrollbars=yes,resizable=yes,width=1200,height=800');
                    sessionStorage.removeItem('nuevo_albaran');
                }

                inicializarSelects(true, modal);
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
                $('#telefono' + nuevo).val(datos.telefono1);

                $('#select-forma-pago').val(datos.forma_pago);
                var newOption = new Option(datos.nombre_forma_pago, datos.forma_pago, true, true);
                $('#select-forma-pago').append(newOption).trigger('change');

                var bodyModal = nuevo === "" ? '#body_modal_nuevo_albaran' : '#body_modal_editar_albaran';
                var valorContado = String(datos.credito) === '' ? '0' : '1';
                $(bodyModal + ' input[name="contado"][value="' + valorContado + '"]').prop('checked', true);

                $('#tarifa_activa').val(datos.tarifa).trigger('change');

                if (datos.porcentaje_recargo !== 0) {
                    $('#porcentaje_recargos' + nuevo).val(datos.porcentaje_recargo);
                }
            }
        });
    }

    //comprobar datos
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
        if ($('#select_iva' + editar).val() === null) {
            validado = false;
        }

        if (validado) {
            if (nuevo) {
                crearAlbaran();
            } else {
                editarAlbaran();
            }
        } else {
            Swal.fire({
                title: 'Rellene los campos obligatorios.',
                icon: 'error',
                confirmButtonText: 'Cerrar'
            });
        }
    }

    //crear albaran
    function crearAlbaran() {
        // Obtener el formulario
        var form = document.getElementById('form_crear_albaran');
        // Crear un nuevo objeto FormData
        var formData = new FormData(form);

        //enviamos por ajax
        $.ajax({
            url: 'gestion_albaranes/acciones/crear_albaran.php',
            method: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function (resp) {
                var response = JSON.parse(resp);
                if (response.success) {
                    var ultimoId = response.ultimoId;

                    $('#modal_nuevo_albaran').modal('hide');

                    modalEditarAlbaran(ultimoId, true);

                    Swal.fire({
                        title: 'Albaran creado correctamente.',
                        icon: 'success',
                        confirmButtonText: 'Cerrar'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            refrescarTabla();
                            // //editar albaran para que guarde datos calculados
                            // var noSwall = "noSwall";
                            // editarAlbaran(noSwall);
                            $('#modal_nuevo_albaran').modal('hide');
                        }
                    });
                } else {
                    Swal.fire({
                        title: response.mensaje || 'Error al crear el albaran.',
                        icon: 'error',
                        confirmButtonText: 'Cerrar'
                    });
                }
            }
        });
    }

    //borrar albaran
    function borrarAlbaran(idAlbaran) {
        Swal.fire({
            title: '¿Estás seguro de que deseas borrar el albaran?',
            text: "¡No podrás revertir esto!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Sí, borrarlo'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: 'gestion_albaranes/acciones/borrar_albaran.php',
                    method: 'POST',
                    data: {idAlbaran: idAlbaran},
                    success: function (resp) {
                        if (resp) {
                            Swal.fire({
                                title: 'Albaran borrado correctamente.',
                                icon: 'success',
                                confirmButtonText: 'Cerrar'
                            }).then((result) => {
                                if (result.isConfirmed) {
                                    refrescarTabla();
                                }
                            });
                        } else {
                            Swal.fire({
                                title: 'Error al borrar el albaran.',
                                icon: 'error',
                                confirmButtonText: 'Cerrar'
                            });
                        }
                    }
                });
            }
        });
    }

    //modal editar albaran
    function modalEditarAlbaran(id, ventana) {
        var modal = $('#modal_editar_albaran');
        $.ajax({
            url: 'gestion_albaranes/body_editar_albaran.php',
            method: 'POST',
            data: {"idAlbaran": id},
            success: function (response) {
                var resp = JSON.parse(response);
                if (ventana) {
                    $('#body_modal_editar_albaran').html(resp.htmlContent);
                    modal.modal('show');
                } else {
                    //guardamos en el session el id del aviso
                    sessionStorage.setItem('id_albaran', id);
                    //abrimos una ventana nueva
                    window.open('inicio.php?page=gestion_albaranes/listado', '', 'toolbar=no,location=no,status=no,menubar=no,scrollbars=yes,resizable=yes,width=1250,height=1100');
                    //borramos el session storage
                    sessionStorage.removeItem('id_albaran');
                }

                renderDetalles2(false, 'albaranes_det', 'id_albaran', 'id_albaran_det', id, false)

                inicializarSelects(false, modal);
                if (resp.estado === 'cerrado') {
                    $('#boton_guardar_albaran').prop('disabled', true);
                } else {
                    $('#boton_guardar_albaran').prop('disabled', false);
                }
            }
        });
    }

    function editarAlbaran() {
        // Obtener el formulario
        var form = document.getElementById('form_editar_albaran');

        // Crear un nuevo objeto FormData
        var formData = new FormData(form);

        $.ajax({
            url: 'gestion_albaranes/acciones/editar_albaran.php',
            method: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function (resp) {
                var data = JSON.parse(resp);

                if (data.success) {
                    Swal.fire({
                        title: '¡Albaran editado correctamente!',
                        icon: 'success',
                        confirmButtonText: 'Ok!'
                    });
                    setTimeout(function () {
                        // Swal.close();
                        if (typeof window.opener !== "undefined" && window.opener !== null) {
                            window.opener.refrescarTabla();
                        }
                    }, 1800);

                    //asi refrescamos la tabla
                    modalEditarAlbaran(formData.get('id_albaran'), true);
                } else {
                    Swal.fire({
                        title: data.mensaje,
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
                        "tipo": 'albaran',
                        "almacen": $('#select-almacen_e').val(),
                        "sub_almacen": $('#select-sub_almacen_e').val()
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
                                renderDetalles2(false, 'albaranes_det', 'id_albaran', 'id_albaran_det', id, true);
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

    function imprimirAlbaran(id) {
        if (id == null) {
            id = $('#id_albaran').val()
        }
        window.open('gestion_albaranes/acciones/imprimir_albaran.php?id_albaran=' + id, 'opopop', 'width=800,height=600,scrollbars=yes');
    }

    function modalEnvioCorreo(id) {
        if (id == null) {
            id = $('#id_albaran').val()
        }

        var modal = $('#modal_envio_correo');

        $.ajax({
            url: 'gestion_albaranes/body_envio_correo.php',
            method: 'POST',
            data: {
                "id_albaran": id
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

    function nuevaFactura(id_albaran) {
        Swal.fire({
            title: 'Estas a punto de crear una nueva factura(borrador)',
            icon: 'info',
            showCancelButton: true,
            confirmButtonText: 'Crear',
            cancelButtonText: 'Cancelar'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: 'facturas/acciones/crear_factura_desde_albaran.php',
                    method: 'POST',
                    data: {
                        "id_albaran": id_albaran
                    },
                    success: function (resp) {
                        var data = JSON.parse(resp);

                        if (data.success) {
                            Swal.fire({
                                title: '¡Factura borrador creada correctamente!',
                                icon: 'success',
                                confirmButtonText: 'Ok!'
                            });

                            setTimeout(function () {
                                // Guardar el código cliente en sessionStorage
                                sessionStorage.setItem('id_factura', data.id_factura);
                                // Redirigir a la página
                                // window.location.href = 'inicio.php?page=facturas/listado';
                                window.open('inicio.php?page=facturas/listado', '', 'toolbar=no,location=no,status=no,menubar=no,scrollbars=yes,resizable=yes,width=1200,height=800');
                                sessionStorage.removeItem('id_factura');
                                refrescarTabla();
                            }, 1500);
                        } else {
                            Swal.fire({
                                title: 'Error al crear la orden',
                                text: data.message,
                                icon: 'error',
                                confirmButtonText: 'Cerrar'
                            });
                        }
                    }
                });
            }
        });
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

    function modalCartaPorte(id, ventana) {
        if (id == null) {
            id = $('#id_albaran').val()
        }

        var modal = $('#modal_carta_porte');

        if (!ventana) {
            sessionStorage.setItem('id_albaran_carta_porte', id);
            window.open('inicio.php?page=gestion_albaranes/listado', '', 'toolbar=no,location=no,status=no,menubar=no,scrollbars=yes,resizable=yes,width=1250,height=620');
            sessionStorage.removeItem('id_albaran_carta_porte');
            return;
        }

        $.ajax({
            url: 'gestion_albaranes/body_carta_porte.php',
            method: 'POST',
            data: {
                "id_albaran": id
            },
            success: function (resp) {
                // Cargar la respuesta HTML en el cuerpo del modal
                $('#body_modal_carta_porte').html(resp);
                // Mostrar el modal
                modal.modal('show');
            }
        });
    }

    function generarCartaPorte(e) {
        e.preventDefault();

        var form = document.getElementById('form_carta_porte');
        if (!form) {
            return;
        }

        if ($('#form_carta_porte .incluir-carta-porte:checked').length === 0) {
            Swal.fire({
                title: 'Seleccione al menos un articulo para la carta de porte.',
                icon: 'error',
                confirmButtonText: 'Cerrar'
            });

            return;
        }

        var camposLineasNoIncluidas = $('#form_carta_porte .incluir-carta-porte:not(:checked)')
            .closest('tr')
            .find('input, select, textarea')
            .not('.incluir-carta-porte');

        camposLineasNoIncluidas.prop('disabled', true);
        var formData = new FormData(form);
        camposLineasNoIncluidas.prop('disabled', false);

        var ventana = window.open('', 'carta_porte', 'width=800,height=600,scrollbars=yes');

        if (!ventana) {
            Swal.fire({
                title: 'No se ha podido abrir la ventana de impresión.',
                text: 'Revise el bloqueador de ventanas emergentes del navegador.',
                icon: 'error',
                confirmButtonText: 'Cerrar'
            });

            return;
        }

        ventana.document.open();
        ventana.document.write('<!DOCTYPE html><html><head><title>Carta de porte</title></head><body>Cargando...</body></html>');
        ventana.document.close();

        $.ajax({
            url: 'gestion_albaranes/acciones/generar_carta_porte.php',
            method: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function (resp) {
                ventana.document.open();
                ventana.document.write(resp);
                ventana.document.close();
                ventana.focus();

                setTimeout(function () {
                    ventana.print();
                }, 500);
            },
            error: function () {
                ventana.close();

                Swal.fire({
                    title: 'Error al generar la carta de porte.',
                    icon: 'error',
                    confirmButtonText: 'Cerrar'
                });
            }
        });
    }
</script>
