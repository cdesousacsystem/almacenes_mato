<div class="card">
    <div class="card-body">
        <div style="display: flex; justify-content: space-between">
            <h5 class="card-title">Listado de Facturas de compra</h5>
            <?php if (comprobarPermiso('crear_factura-compra')): ?>
                <button class="btn btn-success"
                        onclick="sessionStorage.setItem('nueva_factura_compra', true);modalNuevaFacturaCompra(false)"><i
                            class="fa-solid fa-plus"></i> Nueva
                    Factura de Compra
                </button>
            <?php endif; ?>
        </div>
        <h6 class="card-subtitle mb-2 text-body-secondary">Filtros</h6>
        <div style="overflow-x:auto;">
            <table id="tabla_facturas_compra" class="table table-striped">
                <thead>
                <tr>
                    <th>Fecha factura</th>
                    <th>Número</th>
                    <th>Proveedor</th>
                    <th>Concepto</th>
                    <th>Total</th>
                    <th>Acciones</th>
                </tr>
                </thead>
            </table>
        </div>
    </div>
</div>
<!-- Modal Crear facturas de compra-->
<div class="modal" id="modal_nueva_factura_compra" tabindex="-1" aria-labelledby="exampleModalLabel"
     aria-hidden="true">
    <div class="modal-dialog modal-fullscreen">
        <div class="modal-content">
            <div class="modal-header" style="padding: 0 10px">
                <h5 class="modal-title" id="exampleModalLabel">Gestión de factura de compra nueva</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"
                        onclick="window.close();"></button>
            </div>
            <div class="modal-body" id="body_modal_nueva_factura_compra">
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
<!-- Modal Editar facturas de compra-->
<div class="modal" id="modal_editar_factura_compra" tabindex="-1" aria-labelledby="exampleModalLabel"
     aria-hidden="true">
    <div class="modal-dialog modal-fullscreen">
        <div class="modal-content">
            <div class="modal-header" style="padding: 0 10px">
                <h5 class="modal-title" id="exampleModalLabel">Editar factura de compra</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"
                        onclick="window.close();"></button>
            </div>
            <div class="modal-body" id="body_modal_editar_factura_compra">
            </div>
            <div class="modal-footer" style="padding: 0 10px">
                <div class="w-100" style="display: flex; justify-content: space-between">
                    <button type="button" class="btn btn-danger" data-bs-dismiss="modal" onclick="window.close();"><i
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
<!-- Modal Albaranes proveedor-->
<div class="modal custom-modal" id="modal_albaranes_proveedor" tabindex="-1" aria-labelledby="exampleModalLabel"
     aria-hidden="true" style="background-color: rgba(255,255,255,0.8)">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Añadir albaranes</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div style="overflow-x:auto;">
                    <table class="table table-striped">
                        <thead>
                        <tr>
                            <th></th>
                            <th>Nº albarán</th>
                            <th>Total</th>
                            <th>Fecha</th>
                        </tr>
                        </thead>
                        <tbody id="body_albaranes_proveedor"></tbody>
                    </table>
                </div>
                <div class="text-end">
                    <strong>Total seleccionado: </strong><span id="total_albaranes_seleccionados">0.00</span>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-danger" data-bs-dismiss="modal"><i
                            class="fa-solid fa-xmark"></i>&nbsp;Cancelar
                </button>
                <button type="button" class="btn btn-success" onclick="aplicarAlbaranesSeleccionados()"><i
                            class="fa-solid fa-check"></i>&nbsp;Aceptar
                </button>
            </div>
        </div>
    </div>
</div>
<script>
    //VARIABLES NECESARIAS
    var table = $('#tabla_facturas_compra');
    var albaranesNuevo = [];
    var albaranesEditar = [];
    var totalAlbaranesActivo = 0;
    var modalAlbaranesNuevo = true;

    //METODOS GENERALES
    $(document).ready(function () {
        iniciarTabla();
        const ultimoIdFacturaCompra = sessionStorage.getItem('id_factura_compra');
        const nuevaFacturaComapra = sessionStorage.getItem('nueva_factura_compra');
        if (ultimoIdFacturaCompra) {
            modalEditarFacturaCompra(ultimoIdFacturaCompra, true);
            sessionStorage.removeItem('id_factura_compra');
        }
        if (nuevaFacturaComapra) {
            modalNuevaFacturaCompra(true);
            sessionStorage.removeItem('nueva_factura_compra');
        }
        sessionStorage.removeItem('id_factura_compra');
        sessionStorage.removeItem('nueva_factura_compra');

    });

    function iniciarTabla() {
        table.DataTable({
            "ajax": "facturas_compra_proveedor/acciones/listar_facturas.php",
            "columns": [
                {"data": "fecha_factura_formateada"},
                {"data": "numero_factura"},
                {"data": "proveedor"},
                {"data": "concepto"},
                {"data": "total"},
                {
                    "data": "id",
                    "render": function (data, type, row, meta) {
                        return `<div style="display: flex; justify-content: center; gap: 5px;">
                                    <button class="btn btn-warning" onclick="modalEditarFacturaCompra('${data}',false, ${row.tiene_efecto ? 'true' : 'false'})"><i class="fa-solid fa-pen-to-square"></i> Editar</button>
                                </div>
                            `;
                    }
                }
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
        $('#tabla_facturas_compra tbody').on('click', 'tr', function () {

            $(this).addClass('table-primary').siblings().removeClass('table-primary');

        });

        //doble click para editar aviso
        $('#tabla_facturas_compra tbody').on('dblclick', 'tr', function () {
            const data = table.DataTable().row(this).data(); // Obtener los datos de la fila seleccionada
            id_factura_compra = data.id;
            modalEditarFacturaCompra(id_factura_compra, false);
        });
    }

    function refrescarTabla() {
        table.DataTable().ajax.reload(null, false);
    }

    function inicializarSelects(nuevo, modal) {
        var editar = "";
        var idProveedor = "";
        var idBanco = "";

        if (!nuevo) {
            editar = "_e";
            idProveedor = $('#id_proveedor').val();
            idBanco = $('#id_banco').val();
        }

        var selectProveedores = $('#select-proveedor' + editar);
        var selectBanco = $('#select-banco' + editar);

        selectProveedores.select2({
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

        selectBanco.select2({
            theme: "bootstrap-5",
            width: $(this).data('width') ? $(this).data('width') : $(this).hasClass('w-100') ? '100%' : 'style',
            placeholder: $(this).data('placeholder'),
            allowClear: false,
            dropdownParent: modal,
            ajax: {
                url: 'bancos/acciones/select2_bancos.php',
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
            $.ajax({
                url: 'proveedores/acciones/get_proveedor_by_id.php',
                data: {id: idProveedor},
                dataType: 'json',
                success: function (data) {
                    // Crear una nueva opción si no existe
                    if (selectProveedores.find("option[value='" + data.id + "']").length) {
                        selectProveedores.val(data.id).trigger('change');
                    } else {
                        var newOption = new Option(data.text, data.id, true, true);
                        selectProveedores.append(newOption).trigger('change');
                    }
                }
            });

            $.ajax({
                url: 'bancos/acciones/get_banco_by_id.php',
                data: {id: idBanco},
                dataType: 'json',
                success: function (data) {
                    // Crear una nueva opción si no existe
                    if (selectBanco.find("option[value='" + data.id + "']").length) {
                        selectBanco.val(data.id).trigger('change');
                    } else {
                        var newOption = new Option(data.text, data.id, true, true);
                        selectBanco.append(newOption).trigger('change');
                    }
                }
            });
        }
    }

    function comprobarDatos(e, nuevo) {
        e.preventDefault();

        var editar = "";

        if (!nuevo) {
            editar = "_e";
        }

        var validado = true;

        let proveedor = $('#select-proveedor' + editar).val();
        let fecha = $('#fecha_factura' + editar).val();
        let numFactura = $('#num_factura' + editar).val();

        if (proveedor == null || fecha === '' || numFactura === '') {
            validado = false;
        }

        if (validado) {
            if (nuevo) {
                crearFacturaCompra();
            } else {
                editarFacturaCompra();
            }
        } else {
            Swal.fire({
                title: 'Rellene los campos obligatorios.',
                icon: 'error',
                confirmButtonText: 'Cerrar'
            });
        }
    }

    /*--------------------------------------------------------------------------*/

    function modalNuevaFacturaCompra(ventana) {
        var modal = $('#modal_nueva_factura_compra');
        $.ajax({
            url: 'facturas_compra_proveedor/body_crear_factura_compra.php',
            method: 'POST',
            success: function (resp) {
                if (ventana) {
                    // Cargar la respuesta HTML en el cuerpo del modal
                    $('#body_modal_nueva_factura_compra').html(resp);
                    // Mostrar el modal
                    modal.modal('show');
                } else {
                    window.open('inicio.php?page=facturas_compra_proveedor/listado', '', 'toolbar=no,location=no,status=no,menubar=no,scrollbars=yes,resizable=yes,width=900,height=500');
                    sessionStorage.removeItem('nueva_factura_compra');
                }

                inicializarSelects(true, modal);
                albaranesNuevo = [];
                $('#registros_albaranes').val('[]');

            }
        });
    }

    function crearFacturaCompra() {
        // Obtener el formulario
        var form = document.getElementById('form_insertar_pagos');

        // Crear un nuevo objeto FormData
        $('#registros_albaranes').val(JSON.stringify(albaranesNuevo));
        var formData = new FormData(form);

        $.ajax({
            url: 'facturas_compra_proveedor/acciones/guardar_datos_pago.php',
            method: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function (resp) {
                var response = JSON.parse(resp);

                if (response.success) {
                    var ultimoId = response.ultimoId;

                    Swal.fire({
                        title: '¡Datos guardados correctamente!',
                        icon: 'success',
                        confirmButtonText: 'Ok!'
                    });

                    $('#modal_nueva_factura_compra').modal('hide');

                    modalEditarFacturaCompra(ultimoId, true);

                    setTimeout(function () {
                        Swal.close();
                        if (typeof window.opener !== "undefined" && window.opener !== null) {
                            window.opener.refrescarTabla();
                        }
                    }, 1500);
                } else {
                    Swal.fire({
                        title: '¡Ocurrió un error!',
                        text: response.error,
                        icon: 'error',
                        confirmButtonText: 'Ok!'
                    });
                }
            }
        });
    }

    function modalEditarFacturaCompra(id, ventana) {
        var modal = $('#modal_editar_factura_compra');
        $.ajax({
            url: 'facturas_compra_proveedor/body_editar_factura_compra.php',
            method: 'POST',
            data: {
                "id": id
            },
            success: function (resp) {
                if (ventana) {
                    // Cargar la respuesta HTML en el cuerpo del modal
                    $('#body_modal_editar_factura_compra').html(resp);
                    // Mostrar el modal
                    modal.modal('show');
                } else {
                    sessionStorage.setItem('id_factura_compra', id);
                    window.open('inicio.php?page=facturas_compra_proveedor/listado', '', 'toolbar=no,location=no,status=no,menubar=no,scrollbars=yes,resizable=yes,width=1060,height=710');
                    sessionStorage.removeItem('id_factura_compra');
                }

                inicializarSelects(false, modal);
                albaranesEditar = [];
                $('#registros_albaranes_e').val('[]');
            }
        });
    }

    function editarFacturaCompra() {
        // Obtener el formulario
        var form = document.getElementById('form_editar_pagos');

        // Crear un nuevo objeto FormData
        $('#registros_albaranes_e').val(JSON.stringify(albaranesEditar));
        var formData = new FormData(form);

        $.ajax({
            url: 'facturas_compra_proveedor/acciones/editar_datos_pago.php',
            method: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function (resp) {
                var response = JSON.parse(resp);

                if (response.success) {
                    Swal.fire({
                        title: '¡Datos guardados correctamente!',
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
                        title: '¡Ocurrió un error!',
                        text: response.error,
                        icon: 'error',
                        confirmButtonText: 'Ok!'
                    });
                }
            }
        });
    }

    function modalAlbaranesProveedor(nuevo) {
        modalAlbaranesNuevo = nuevo;

        var editar = nuevo ? "" : "_e";
        var proveedor = $('#select-proveedor' + editar).val();
        var idPago = nuevo ? "" : $('#form_editar_pagos input[name="id"]').val();

        if (proveedor == null || proveedor === '') {
            Swal.fire({
                title: 'Debe seleccionar un proveedor primero.',
                icon: 'error',
                confirmButtonText: 'Cerrar'
            });
            return;
        }

        $.ajax({
            url: 'facturas_compra_proveedor/acciones/listar_albaranes_proveedor.php',
            method: 'POST',
            data: {
                "id_proveedor": proveedor,
                "id_pago": idPago
            },
            success: function (resp) {
                var response = JSON.parse(resp);

                if (response.success) {
                    $('#body_albaranes_proveedor').empty();
                    $('#body_albaranes_proveedor').append(response.html);

                    var seleccionados = nuevo ? albaranesNuevo : albaranesEditar;
                    $('.check-albaran-proveedor').each(function () {
                        if (seleccionados.includes($(this).val())) {
                            $(this).prop('checked', true);
                        }
                    });

                    actualizarTotalAlbaranes();
                    $('#modal_albaranes_proveedor').modal('show');
                } else {
                    Swal.fire({
                        title: 'Error al obtener albaranes.',
                        text: response.message,
                        icon: 'error',
                        confirmButtonText: 'Cerrar'
                    });
                }
            }
        });
    }

    function actualizarTotalAlbaranes() {
        var total = 0;

        $('.check-albaran-proveedor:checked').each(function () {
            total += parseFloat($(this).data('total')) || 0;
        });

        totalAlbaranesActivo = total;
        $('#total_albaranes_seleccionados').text(total.toFixed(2));
    }

    function aplicarAlbaranesSeleccionados() {
        var ids = [];

        $('.check-albaran-proveedor:checked').each(function () {
            ids.push($(this).val());
        });

        if (modalAlbaranesNuevo) {
            albaranesNuevo = ids;
            $('#registros_albaranes').val(JSON.stringify(ids));
            $('#total').val(totalAlbaranesActivo.toFixed(2));
            rellenarVencimientos(true);
        } else {
            albaranesEditar = ids;
            $('#registros_albaranes_e').val(JSON.stringify(ids));
            $('#total_e').val(totalAlbaranesActivo.toFixed(2));
            rellenarVencimientos(false);
        }

        $('#modal_albaranes_proveedor').modal('hide');
    }

    function mostrarVencimientos(nuevo) {
        var editar = nuevo ? "" : "_e";

        var inputVencimientos = document.getElementById('num_vencimientos' + editar);
        var cantidad = parseInt(inputVencimientos.value, 10) || 0;

        cantidad = Math.max(0, Math.min(cantidad, 6));

        for (var i = 1; i <= 6; i++) {
            var bloque = document.getElementById('vencimiento_' + i + editar);

            if (bloque) {
                bloque.style.display = i <= cantidad ? 'flex' : 'none';
            }
        }

        rellenarVencimientos(nuevo);
    }

    function rellenarVencimientos(nuevo) {
        var editar = nuevo ? "" : "_e";

        var totalInput = document.getElementById('total' + editar);
        var inputVencimientos = document.getElementById('num_vencimientos' + editar);

        if (!totalInput || !inputVencimientos) return;

        var total = parseFloat(totalInput.value) || 0;
        var cantidad = parseInt(inputVencimientos.value, 10) || 0;

        cantidad = Math.max(1, Math.min(cantidad, 6));

        var importeBase = Math.floor((total / cantidad) * 100) / 100;
        var acumulado = 0;

        for (var i = 1; i <= 6; i++) {
            var valorInput = document.getElementById('valor_' + i + editar);

            if (!valorInput) continue;

            if (i <= cantidad) {
                if (i === cantidad) {
                    valorInput.value = (total - acumulado).toFixed(2);
                } else {
                    valorInput.value = importeBase.toFixed(2);
                    acumulado += importeBase;
                }
            } else {
                valorInput.value = '';
            }
        }
    }

    function modalGenerarEfecto(id) {
        if (id === null) {
            id = $('#id').val();
        }

        var modal = $('#modal_generar_efectos');

        $.ajax({
            url: 'facturas_compra_proveedor/body_generar_efectos.php',
            method: 'POST',
            data: {
                "id_factura": id,
            },
            success: function (response) {
                $('#body_modal_generar_efectos').html(response);
                // Mostrar el modal
                modal.modal('show');

                let idProveedor = $('#id_proveedor_efecto').val();
                var selectProveedores = $('#select-proveedor_efecto');

                selectProveedores.select2({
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

                $.ajax({
                    url: 'proveedores/acciones/get_proveedor_by_id.php',
                    data: {id: idProveedor},
                    dataType: 'json',
                    success: function (data) {
                        // Crear una nueva opción si no existe
                        if (selectProveedores.find("option[value='" + data.id + "']").length) {
                            selectProveedores.val(data.id).trigger('change');
                        } else {
                            var newOption = new Option(data.text, data.id, true, true);
                            selectProveedores.append(newOption).trigger('change');
                        }
                    }
                });
            }
        });
    }

    function generarEfectos(e) {
        e.preventDefault();

        var form = document.getElementById('form_generar_efectos');

        var formData = new FormData(form);

        $.ajax({
            url: 'facturas_compra_proveedor/acciones/generar_efecto.php',
            method: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function (response) {
                if (response.success) {
                    Swal.fire({
                        title: 'Efecto generado correctamente.',
                        icon: 'success',
                        confirmButtonText: 'Cerrar'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            $('#modal_generar_efectos').modal('hide');
                        }
                    });
                    setTimeout(function () {
                        if (typeof window.opener !== "undefined" && window.opener !== null) {
                            window.opener.refrescarTabla();
                        } else {
                            refrescarTabla();
                        }
                    }, 1800);
                } else {
                    Swal.fire({
                        title: 'Error al generar el efecto.',
                        text: response.message ?? '',
                        icon: 'error',
                        confirmButtonText: 'Cerrar'
                    });
                }
            }
        });
    }

</script>
