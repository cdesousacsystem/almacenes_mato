<div class="card">
    <div class="card-body">
        <div style="display: flex; justify-content: space-between">
            <h5 class="card-title">Listado de clientes</h5>
            <?php if (comprobarPermiso('crear_cliente')): ?>
                <button class="btn btn-success"
                        onclick="sessionStorage.setItem('nuevo_cliente', true);modalNuevoCliente(false)"><i
                            class="fa-solid fa-plus"></i>&nbsp;Nuevo
                    cliente
                </button>
            <?php endif; ?>
        </div>
        <h6 class="card-subtitle mb-2 text-body-secondary">Filtros</h6>
        <div id="botones_superiores" style="display: none; justify-content: center;">
            <button class="btn btn-info" id="ver_ventas_boton_superior" style="margin-right: 10px;"><i
                        class="fa-solid fa-eye"></i>&nbsp;Ver Ventas
            </button>
            <button class="btn btn-primary" id="nuevo_presupuesto_boton_superior" style="margin-right: 10px;"><i
                        class="fa-solid fa-file"></i>&nbsp;Nuevo Presupuesto
            </button>
            <button class="btn btn-primary" id="nuevo_albaran_boton_superior" style="margin-right: 10px;"><i
                        class="fa-solid fa-file"></i>&nbsp;Nuevo Albarán
            </button>
            <button class="btn btn-primary" id="nueva_factura_boton_superior" style="margin-right: 10px;"><i
                        class="fa-solid fa-file"></i>&nbsp;Nueva Factura
            </button>
        </div>
        <table id="tabla_clientes" class="table table-striped">
            <thead>
            <tr>
                <th>Nombre</th>
                <th>CIF/NIF</th>
                <th>Dirección</th>
                <th>Población</th>
                <th>Teléfono</th>
                <th>Móvil</th>
                <th>Email</th>
                <th>Acciones</th>
            </tr>
            </thead>
        </table>
    </div>
</div>
<!-- Modal Crear Cliente-->
<div class="modal fade" id="modal_nuevo_cliente" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-fullscreen">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Gestión de clientes nuevos</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"
                        onclick="window.close();"></button>
            </div>
            <div class="modal-body" id="body_modal_nuevo_cliente">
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
<!-- Modal Editar Cliente-->
<div class="modal fade" id="modal_editar_cliente" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-fullscreen">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Editar cliente</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"
                        onclick="window.close();"></button>
            </div>
            <div class="modal-body" id="body_modal_editar_cliente">
            </div>
            <div class="modal-footer">
                <div class="w-100" style="display: flex; justify-content: space-between">
                    <button type="button" class="btn btn-danger" data-bs-dismiss="modal" onclick="window.close();"><i
                                class="fa-solid fa-xmark"></i>&nbsp;Cancelar
                    </button>
                    <button class="btn btn-info" style="margin-right: 10px;"
                            onclick="verVentas(document.getElementById('id_cliente').value,false)"><i
                                class="fa-solid fa-eye"></i>&nbsp;Ver Ventas
                    </button>
                    <button class="btn btn-primary" style="margin-right: 10px;"
                            onclick="nuevoPresupuesto(document.getElementById('id_cliente').value)"><i
                                class="fa-solid fa-file"></i>&nbsp;Nuevo Presupuesto
                    </button>
                    <button class="btn btn-primary" style="margin-right: 10px;"
                            onclick="nuevoAlbaran(document.getElementById('id_cliente').value)"><i
                                class="fa-solid fa-file"></i>&nbsp;Nuevo Albarán
                    </button>
                    <button class="btn btn-primary" style="margin-right: 10px;"
                            onclick="nuevaFactura(document.getElementById('id_cliente').value)"><i
                                class="fa-solid fa-file"></i>&nbsp;Nueva Factura
                    </button>
                    <button type="button" class="btn btn-success" onclick="comprobarDatos(event, false)"><i
                                class="fa-solid fa-floppy-disk"></i>&nbsp;Guardar
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Modal for Article Details -->
<div class="modal fade" id="articuloModal" tabindex="-1" aria-labelledby="articuloModalLabel" aria-hidden="true"
     style="background-color: rgba(255,255,255,0.8)">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="articuloModalLabel">Detalles del Artículo</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="articuloModalBody" style="max-height: 70vh; overflow-y: auto;">
                <!-- Article details will be loaded here -->
            </div>
            <div class="modal-footer">
                <div class="w-100" style="display: flex; justify-content: space-between">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal"><i
                                class="fa-solid fa-times"></i>&nbsp;Cancelar
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Modal Ver ventas-->
<div class="modal fade" id="modal_ver_ventas" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-fullscreen">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Ventas cliente</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"
                        onclick="window.close();"></button>
            </div>
            <div class="modal-body" id="body_modal_ver_ventas">
            </div>
            <div class="modal-footer">
                <div class="w-100" style="display: flex; justify-content: space-between">
                    <button type="button" class="btn btn-danger" data-bs-dismiss="modal" onclick="window.close();"><i
                                class="fa-solid fa-xmark"></i>&nbsp;Volver
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
    //VARIABLES NECESARIAS
    var table = $('#tabla_clientes');

    // "Recargo" y "Precios IVA incluido" no pueden estar marcados a la vez en el mismo cliente:
    // el recargo de equivalencia es para comercios y los precios IVA incluido para particulares.
    function excluirRecargoIvaIncluido(casilla, idOtraCasilla) {
        var otraCasilla = document.getElementById(idOtraCasilla);
        if (casilla.checked && otraCasilla && otraCasilla.checked) {
            otraCasilla.checked = false;
            Swal.fire({
                title: 'Recargo y Precios IVA incluido no pueden ir juntos',
                text: 'Se ha desmarcado la otra opción.',
                icon: 'info',
                confirmButtonText: 'Ok!'
            });
        }
    }
    let contactosList = [];
    let contactosListEditar = [];
    let dtoFamiliasList = [];
    let dtoArticulosList = [];

    //METODOS GENERALES
    $(document).ready(function () {
        iniciarTabla();
        const ultimoIdCliente = sessionStorage.getItem('id_cliente');
        const nuevoCliente = sessionStorage.getItem('nuevo_cliente');
        const verVentasCliente = sessionStorage.getItem('codigo_clientes_ventas');
        if (ultimoIdCliente) {
            modalEditarCliente(ultimoIdCliente, true);
            sessionStorage.removeItem('id_cliente');
        }
        if (nuevoCliente) {
            modalNuevoCliente(true);
            sessionStorage.removeItem('nuevo_cliente');
        }
        if (verVentasCliente) {
            verVentas(verVentasCliente, true);
            sessionStorage.removeItem('codigo_clientes_ventas');
        }
        sessionStorage.removeItem('id_cliente');
        sessionStorage.removeItem('nuevo_cliente');
        sessionStorage.removeItem('codigo_clientes_ventas');
    });

    function iniciarTabla() {
        <?php if (comprobarPermiso('borrar_cliente')):?>
        display = "";
        <?php else:?>
        display = "style=display:none";
        <?php endif;?>
        table.DataTable({
            "processing": true,
            "serverSide": true,
            "ajax": "clientes/acciones/listar_clientes.php",
            "columns": [
                {"data": "nombre_fiscal"},
                {"data": "cif"},
                {"data": "direccion"},
                {"data": "poblacion"},
                {"data": "telefono"},
                {
                    "data": null,
                    "render": function (data, type, row, meta) {
                        let movil = row.movil || '';
                        // Si hay teléfono y/o móvil, mostrar ambos con enlace WhatsApp
                        let whatsappIcon = '<img src="img/whatsapp.jpg" width="20px">';
                        let movilHtml = '';

                        if (movil) {
                            movilHtml = '<span style="white-space:nowrap;">' + movil
                                + ' <a title="Mensaje" href="https://web.whatsapp.com/send?phone=34' + movil.replace(/\D/g, '') + '&amp;" target="_NEW">' + whatsappIcon + '</a></span>';
                        }

                        if (movilHtml) {
                            return movilHtml;
                        } else {
                            return '';
                        }
                    }
                },
                {"data": "email"},
                {
                    "data": "codigo_cliente",
                    "render": function (data, type, row, meta) {
                        return `<div style="display: flex; justify-content: left; gap: 5px;">
                                    <button class="btn btn-warning" onclick="modalEditarCliente('${data}',false)"><i class="fa-solid fa-pen-to-square"></i> Editar</button>
                                    <button class="btn btn-danger" ${display} onclick="borrarCliente('${data}')"><i class="fa-solid fa-trash-can"></i> Borrar</button>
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

        $('#tabla_clientes tbody').on('click', 'tr', function () {
            const data = table.DataTable().row(this).data(); // Obtener los datos de la fila seleccionada
            ultimoCodigoCliente = data.codigo_cliente; // Almacenar el último código del cliente
            $(this).addClass('table-primary').siblings().removeClass('table-primary');
            $('#botones_superiores').css('display', 'flex');
        });

        $('#tabla_clientes tbody').on('dblclick', 'tr', function () {
            const data = table.DataTable().row(this).data(); // Obtener los datos de la fila seleccionada
            ultimoCodigoCliente = data.codigo_cliente; // Almacenar el último código del cliente
            modalEditarCliente(ultimoCodigoCliente, false); // Abrir el modal de edición con el código del cliente
        });

        // Al hacer clic en los botones superiores
        $('#nueva_nota_boton_superior').on('click', function () {
            if (ultimoCodigoCliente) {
                nuevaNota(ultimoCodigoCliente); // Llamar a la función nuevaOrden con el último código del cliente
            }
        });
        $('#ver_ventas_boton_superior').on('click', function () {
            if (ultimoCodigoCliente) {
                verVentas(ultimoCodigoCliente, false); // Llamar a la función nuevaOrden con el último código del cliente
            }
        });
        $('#nuevo_presupuesto_boton_superior').on('click', function () {
            if (ultimoCodigoCliente) {
                nuevoPresupuesto(ultimoCodigoCliente); // Llamar a la función nuevaOrden con el último código del cliente
            }
        });
        $('#nuevo_albaran_boton_superior').on('click', function () {
            if (ultimoCodigoCliente) {
                nuevoAlbaran(ultimoCodigoCliente); // Llamar a la función nuevaOrden con el último código del cliente
            }
        });
        $('#nueva_factura_boton_superior').on('click', function () {
            if (ultimoCodigoCliente) {
                nuevaFactura(ultimoCodigoCliente); // Llamar a la función nuevaOrden con el último código del cliente
            }
        });
        $('#venta_mostrador_boton_superior').on('click', function () {
            if (ultimoCodigoCliente) {
                nuevaFacturaSimplificada(ultimoCodigoCliente); // Llamar a la función nuevaOrden con el último código del cliente
            }
        });
        $('#nueva_etiqueta_boton_superior').on('click', function () {
            if (ultimoCodigoCliente) {
                generarEtiqueta(ultimoCodigoCliente); // Llamar a la función nuevaOrden con el último código del cliente
            }
        });
    }

    function refrescarTabla() {
        table.DataTable().ajax.reload(null, false);
    }

    function comprobarDatos(e, nuevo) {
        e.preventDefault();

        var editar = "";

        if (!nuevo) {
            editar = "_e";
        }

        var validado = true;

        if ($('#nombre_fiscal' + editar).val() === '') {
            validado = false;
        }
        if ($('#cif' + editar).val() === '') {
            validado = false;
        }

        if (validado) {
            if (nuevo) {
                guardarCliente();
            } else {
                editarCliente();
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
        var idTipo = "";
        var idSubTipo = "";

        if (!nuevo) {
            editar = "_e";
            idTipo = $('#tipo').val();
            idSubTipo = $('#sub_tipo').val();
        }

        var selectCliente = $('#cliente_copiar1');
        var selectCliente2 = $('#cliente_copiar2');
        var selectFamilia = $('#select-familia');
        var selectArticulo = $('#select-articulo');
        var selectTipo = $('#select-tipo' + editar);
        var selectSubTipo = $('#select-subtipo' + editar);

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

        selectCliente2.select2({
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

        selectFamilia.select2({
            theme: "bootstrap-5",
            width: $(this).data('width') ? $(this).data('width') : $(this).hasClass('w-100') ? '100%' : 'style',
            placeholder: $(this).data('placeholder'),
            allowClear: true,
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

        selectTipo.select2({
            theme: "bootstrap-5",
            width: $(this).data('width') ? $(this).data('width') : $(this).hasClass('w-100') ? '100%' : 'style',
            placeholder: $(this).data('placeholder'),
            allowClear: true,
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

        selectSubTipo.select2({
            theme: "bootstrap-5",
            width: $(this).data('width') ? $(this).data('width') : $(this).hasClass('w-100') ? '100%' : 'style',
            placeholder: $(this).data('placeholder'),
            allowClear: true,
            dropdownParent: modal,
            ajax: {
                url: 'sub_tipos/acciones/select2_subtipos.php',
                dataType: 'json',
                delay: 250,
                data: function (params) {
                    let idTipo = selectTipo.val();
                    return {
                        q: params.term,
                        id_tipo: idTipo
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

        selectTipo.on('change', function () {
            selectSubTipo.val(null).trigger('change');
        });

        if (!nuevo) {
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
                    // Ejecutar la siguiente llamada AJAX después de completar la anterior para que los selects no se vacien unos a otros
                    $.ajax({
                        url: 'sub_tipos/acciones/get_subtipo_by_id.php',
                        data: {id: idSubTipo},
                        dataType: 'json',
                        success: function (data) {
                            // Crear una nueva opción si no existe
                            if (selectSubTipo.find("option[value='" + data.id + "']").length) {
                                selectSubTipo.val(data.id).trigger('change');
                            } else {
                                var newOption = new Option(data.text, data.id, true, true);
                                selectSubTipo.append(newOption).trigger('change');
                            }
                        }
                    });
                }
            });
        }
    }

    /*---CONTACTOS DEL CLIENTE---*/

    function addContacto(e, nuevo) {
        e.preventDefault();

        var editar = "";

        if (!nuevo) {
            editar = "_e";
        }

        var contactoNombre = $('#nombre_contacto' + editar).val();
        var contactoTelefono = $('#telefono_contacto' + editar).val();
        var contactoEmail = $('#email_contacto' + editar).val();

        if (!contactoNombre && !contactoTelefono && !contactoEmail) {
            Swal.fire({
                title: 'Rellene al menos un campo del contacto.',
                icon: 'error',
                confirmButtonText: 'Cerrar'
            });
            return;
        }

        var contacto = {
            nombre: contactoNombre,
            telefono: contactoTelefono,
            email: contactoEmail
        };

        if (nuevo) {
            contactosList.push(contacto);
        } else {
            contactosListEditar.push(contacto);
        }
        renderContactos(nuevo);

        $('#nombre_contacto' + editar).val('');
        $('#telefono_contacto' + editar).val('');
        $('#email_contacto' + editar).val('');
    }

    function renderContactos(nuevo) {
        var editar = "";

        if (!nuevo) {
            editar = "_e";
        }

        $('#div_contactos' + editar).empty();
        const contactosData = [];

        if (nuevo) {
            contactosList.forEach(function (contacto, index) {
                $('#div_contactos' + editar).append(`
                    <tr id="contacto-${index}">
                        <td>${contacto.nombre}</td>
                        <td>${contacto.telefono}</td>
                        <td>${contacto.email}</td>
                        <td>
                            <button class="btn btn-danger" onclick="removeContacto(event, ${index}, true)"><i class="fa fa-trash"></i></button>
                        </div>
                    </tr>
                `);
                contactosData.push(contacto);
            });
        } else {
            contactosListEditar.forEach(function (contacto, index) {
                if (contacto.id != null) {
                    $('#div_contactos' + editar).append(`
                    <tr id="contacto-${index}">
                        <td>${contacto.nombre}</td>
                        <td>${contacto.telefono}</td>
                        <td>${contacto.email}</td>
                        <td>
                            <button class="btn btn-danger" onclick="deleteContacto(event, ${contacto.id}, ${index})"><i class="fa fa-trash"></i></button>
                        </div>
                    </tr>
                `);
                } else {
                    $('#div_contactos' + editar).append(`
                    <tr id="contacto-${index}">
                        <td>${contacto.nombre}</td>
                        <td>${contacto.telefono}</td>
                        <td>${contacto.email}</td>
                        <td>
                            <button class="btn btn-danger" onclick="removeContacto(event, ${index}, false)"><i class="fa fa-trash"></i></button>
                        </div>
                    </tr>
                `);
                }
                contactosData.push(contacto);
            });
        }

        $('input[name="contactos"]').val(JSON.stringify(contactosData));
    }

    window.removeContacto = function (e, index, nuevo) {
        e.preventDefault();
        if (nuevo) {
            contactosList.splice(index, 1);
        } else {
            contactosListEditar.splice(index, 1);
        }
        renderContactos(nuevo);
    }

    function deleteContacto(e, id_contacto, index) {
        e.preventDefault();

        Swal.fire({
            title: "¿Está seguro de que desea borrar el contacto?",
            showCancelButton: true,
            cancelButtonText: "No",
            confirmButtonText: "Sí",
            icon: "warning"
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: 'clientes/acciones/borrar_contacto.php',
                    method: 'POST',
                    data: {
                        "id_contacto": id_contacto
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
                                removeContacto(e, index, false);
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

    /*-------------------------------------------------------*/

    /*---DESCUENTOS EN FAMILIAS---*/

    function addDtoFam(e) {
        e.preventDefault();

        var familiaId = $('#select-familia').val();
        var familiaNombre = $('#select-familia option:selected').text();
        var dto = $('#dto_familia').val();

        if (!familiaId || !dto) {
            Swal.fire({
                title: 'Debe seleccionar una familia y especificar un porcentaje.',
                icon: 'error',
                confirmButtonText: 'Cerrar'
            });
            return;
        }

        var dtoFamilia = {
            idFamilia: familiaId,
            nombre: familiaNombre,
            dto: dto
        };

        dtoFamiliasList.push(dtoFamilia);

        renderDtoFamilias();

        $('#select-familia').val(null).trigger('change');
        $('#dto_familia').val('');
    }

    function renderDtoFamilias() {
        $('#div_dto_familias').empty();
        const dtoFamiliasData = [];

        dtoFamiliasList.forEach(function (dtoFamilia, index) {
            if (dtoFamilia.id != null) {
                $('#div_dto_familias').append(`
                    <tr id="dtoFamilia-${index}">
                        <td>${dtoFamilia.nombre}</td>
                        <td>${dtoFamilia.dto}</td>
                        <td>
                            <button class="btn btn-danger" onclick="deleteDtoFamilia(event, ${dtoFamilia.id}, ${index})"><i class="fa fa-trash"></i></button>
                        </div>
                    </tr>
                `);
            } else {
                $('#div_dto_familias').append(`
                    <tr id="dtoFamilia-${index}">
                        <td>${dtoFamilia.nombre}</td>
                        <td>${dtoFamilia.dto}</td>
                        <td>
                            <button class="btn btn-danger" onclick="removeDtoFamilia(event, ${index})"><i class="fa fa-trash"></i></button>
                        </div>
                    </tr>
                `);
            }
            dtoFamiliasData.push(dtoFamilia);
        });

        $('input[name="dto_familias"]').val(JSON.stringify(dtoFamiliasData));
    }

    window.removeDtoFamilia = function (e, index) {
        e.preventDefault();

        dtoFamiliasList.splice(index, 1);

        renderDtoFamilias();
    }

    function deleteDtoFamilia(e, id_descuento, index) {
        e.preventDefault();

        Swal.fire({
            title: "¿Está seguro de que desea borrar el descuento?",
            showCancelButton: true,
            cancelButtonText: "No",
            confirmButtonText: "Sí",
            icon: "warning"
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: 'clientes/acciones/borrar_dto_familia.php',
                    method: 'POST',
                    data: {
                        "id_descuento": id_descuento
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
                                removeDtoFamilia(e, index);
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

    function copiarDtoFamilias(e) {
        e.preventDefault();

        var idCliente = $('#cliente_copiar1').val();
        var idClienteActual = $('#id_cliente').val();

        if (!idCliente) {
            Swal.fire({
                title: 'Debe seleccionar un cliente primero.',
                icon: 'error',
                confirmButtonText: 'Cerrar'
            });
        } else {
            $.ajax({
                url: 'clientes/acciones/copiar_dto_familia.php',
                method: 'POST',
                data: {
                    "id_cliente": idCliente,
                    "id_cliente_actual": idClienteActual
                },
                success: function (resp) {
                    var data = JSON.parse(resp);

                    if (data.success) {
                        Swal.fire({
                            title: data.message,
                            icon: 'success',
                            confirmButtonText: 'Ok!'
                        });

                        var dtoFamilias = data.data;

                        dtoFamilias.forEach(function (dtoFam) {
                            var itemFam = {
                                id: dtoFam.id,
                                idFamilia: dtoFam.id_familia,
                                nombre: dtoFam.nombre,
                                dto: dtoFam.dto
                            };

                            dtoFamiliasList.push(dtoFam)
                        });

                        setTimeout(function () {
                            renderDtoFamilias();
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
    }

    /*-------------------------------------------------------*/

    /*---DESCUENTOS EN ARTICULOS---*/

    function addDtoArt(e) {
        e.preventDefault();

        var articuloId = $('#select-articulo').val();
        var articuloNombre = $('#select-articulo option:selected').text();
        var dto = $('#dto_articulo').val();
        var valor = $('#dto_articulo_valor').val();

        if (!articuloId || (!dto && !valor) || (dto && valor)) {
            Swal.fire({
                title: 'Debe seleccionar un artículo y especificar solo un porcentaje o un valor, no ambos.',
                icon: 'error',
                confirmButtonText: 'Cerrar'
            });
            return;
        }

        var dtoArticulo = {
            idArticulo: articuloId,
            nombre: articuloNombre,
            dto: dto,
            valor: valor,
        };

        dtoArticulosList.push(dtoArticulo);

        renderDtoArticulos();

        $('#select-articulo').val(null).trigger('change');
        $('#dto_articulo').val('');
        $('#dto_articulo_valor').val('');
    }

    function renderDtoArticulos() {
        $('#div_dto_articulos').empty();
        const dtoArticulosData = [];

        dtoArticulosList.forEach(function (dtoArticulo, index) {
            if (dtoArticulo.id != null) {
                $('#div_dto_articulos').append(`
                    <tr id="dtoArticulo-${index}">
                        <td>${dtoArticulo.nombre}</td>
                        <td>${dtoArticulo.dto}</td>
                        <td>${dtoArticulo.valor}</td>
                        <td>
                            <button class="btn btn-danger" onclick="deleteDtoArticulo(event, ${dtoArticulo.id}, ${index})"><i class="fa fa-trash"></i></button>
                        </div>
                    </tr>
                `);
            } else {
                $('#div_dto_articulos').append(`
                    <tr id="dtoArticulo-${index}">
                        <td>${dtoArticulo.nombre}</td>
                        <td>${dtoArticulo.dto}</td>
                        <td>${dtoArticulo.valor}</td>
                        <td>
                            <button class="btn btn-danger" onclick="removeDtoArticulo(event, ${index})"><i class="fa fa-trash"></i></button>
                        </div>
                    </tr>
                `);
            }
            dtoArticulosData.push(dtoArticulo);
        });

        $('input[name="dto_articulos"]').val(JSON.stringify(dtoArticulosData));
    }

    window.removeDtoArticulo = function (e, index) {
        e.preventDefault();

        dtoArticulosList.splice(index, 1);

        renderDtoArticulos();
    }

    function deleteDtoArticulo(e, id_descuento, index) {
        e.preventDefault();

        Swal.fire({
            title: "¿Está seguro de que desea borrar el descuento?",
            showCancelButton: true,
            cancelButtonText: "No",
            confirmButtonText: "Sí",
            icon: "warning"
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: 'clientes/acciones/borrar_dto_articulo.php',
                    method: 'POST',
                    data: {
                        "id_descuento": id_descuento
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
                                removeDtoArticulo(e, index);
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

    function copiarDtoArticulos(e) {
        e.preventDefault();

        var idCliente = $('#cliente_copiar2').val();
        var idClienteActual = $('#id_cliente').val();

        if (!idCliente) {
            Swal.fire({
                title: 'Debe seleccionar un cliente primero.',
                icon: 'error',
                confirmButtonText: 'Cerrar'
            });
        } else {
            $.ajax({
                url: 'clientes/acciones/copiar_dto_articulo.php',
                method: 'POST',
                data: {
                    "id_cliente": idCliente,
                    "id_cliente_actual": idClienteActual
                },
                success: function (resp) {
                    var data = JSON.parse(resp);

                    if (data.success) {
                        Swal.fire({
                            title: data.message,
                            icon: 'success',
                            confirmButtonText: 'Ok!'
                        });

                        var dtoArticulos = data.data;

                        dtoArticulos.forEach(function (dtoArt) {
                            var itemArt = {
                                id: dtoArt.id,
                                idArticulo: dtoArt.id_articulo,
                                nombre: dtoArt.nombre,
                                dto: dtoArt.dto,
                                valor: dtoArt.valor
                            };

                            dtoArticulosList.push(dtoArt)
                        });

                        setTimeout(function () {
                            renderDtoArticulos();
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
    }

    function excelDtoArticulos(e, id) {
        e.preventDefault();

        window.open('clientes/acciones/lista_dtoart_cli.php?cliente=' + id, 'pag1', 'width=800,height=600,scrollbars=yes');
    }

    /*-------------------------------------------------------*/

    function cargarDatosCliente(e, nombre, cif, tel, cp, direccion, poblacion, provincia) {
        e.preventDefault();

        $('#nom_factura').val(nombre);
        $('#cif_factura').val(cif);
        $('#tel_factura').val(tel);
        $('#cp_factura').val(cp);
        $('#direccion_factura').val(direccion);
        $('#poblacion_factura').val(poblacion);
        $('#provincia_factura').val(provincia);
    }

    function imprimirFacturasSimplificadas(e, id) {
        e.preventDefault();

        window.open('gestion_albaranes/acciones/imprimir_albaran.php?id_albaran=' + id + '&tipo=ticket', 'opopop', 'width=800,height=600,scrollbars=yes');
    }

    function verFacturaSimplificada(e, id) {
        e.preventDefault();
        // Guardar el código cliente en sessionStorage
        sessionStorage.setItem('id_albaran', id);
        // Redirigir a la página
        window.open('inicio.php?page=gestion_albaranes/listado', '', 'toolbar=no,location=no,status=no,menubar=no,scrollbars=yes,resizable=yes,width=1200,height=800');
        //borramos el item de sessionStorage
        sessionStorage.removeItem('id_albaran');
    }

    function imprimirFacturas(e, id) {
        e.preventDefault();

        window.open('facturas/acciones/imprimir_factura.php?id_factura=' + id + '&tipo=factura', 'opopop', 'width=800,height=600,scrollbars=yes');
    }

    function verFactura(e, id) {
        e.preventDefault();
        // Guardar el código cliente en sessionStorage
        sessionStorage.setItem('id_factura', id);
        // Redirigir a la página
        window.open('inicio.php?page=facturas/listado', '', 'toolbar=no,location=no,status=no,menubar=no,scrollbars=yes,resizable=yes,width=1200,height=800');
        //borramos el item de sessionStorage
        sessionStorage.removeItem('id_factura');

    }

    function imprimirPptos(e, id) {
        e.preventDefault();

        window.open('presupuesto/acciones/imprimir_presupuesto.php?id_presupuesto=' + id + '&tipo=presupuesto', 'opopop', 'width=800,height=600,scrollbars=yes');
    }

    function verPpto(e, id) {
        e.preventDefault();
        // Guardar el código cliente en sessionStorage
        sessionStorage.setItem('id_presupuesto', id);
        // Redirigir a la página
        window.open('inicio.php?page=presupuesto/listado', '', 'toolbar=no,location=no,status=no,menubar=no,scrollbars=yes,resizable=yes,width=1200,height=800');
        //borramos el item de sessionStorage
        sessionStorage.removeItem('id_presupuesto');

    }

    //METODOS PARA CREAR CLIENTES
    function modalNuevoCliente(ventana) {
        var modal = $('#modal_nuevo_cliente');

        $.ajax({
            url: 'clientes/body_crear_cliente.php',
            method: 'POST',
            success: function (resp) {
                //script para autocompletar el codigo postal
                $(document).ready(function () {
                    $('#cp').simpleAutoComplete('clientes/acciones/insertar_cep_ajax.php', {
                        autoCompleteClassName: 'autocomplete',
                        selectedClassName: 'sel',
                        attrCallBack: 'rel',
                        identifier: 't_municipios.CodPostal'
                    }, codigoCallback);
                });

                function codigoCallback(par) {
                    $("#cp").val(par[0]);
                    $("#provincia").val(par[1]);
                    $("#poblacion").val(par[2]);
                    document.getElementById('direccion').focus();
                }

                if (ventana) {
                    // Cargar la respuesta HTML en el cuerpo del modal
                    $('#body_modal_nuevo_cliente').html(resp);
                    // Mostrar el modal
                    modal.modal('show');
                } else {
                    //abrimos una ventana nueva
                    window.open('inicio.php?page=clientes/listado', '', 'toolbar=no,location=no,status=no,menubar=no,scrollbars=yes,resizable=yes,width=1200,height=800');
                    //borramos el sessionStorage
                    sessionStorage.removeItem('nuevo_cliente');
                }

                inicializarSelects(true, modal);
            }
        });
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
                    var ultimoId = response.ultimoId;


                    $('#modal_nuevo_cliente').modal('hide');

                    modalEditarCliente(ultimoId, true);

                    Swal.fire({
                        title: '¡Cliente creado correctamente!',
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
                        title: response.mensaje,
                        icon: 'error',
                        confirmButtonText: 'Ok!'
                    });
                }
            }
        });
    }

    //METODOS PARA EDITAR CLIENTES
    function modalEditarCliente(id, ventana) {
        contactosListEditar = [];
        dtoFamiliasList = [];
        dtoArticulosList = [];

        var modal = $('#modal_editar_cliente');

        $.ajax({
            url: 'clientes/body_editar_cliente.php',
            method: 'POST',
            data: {
                "id_cliente": id,
            },
            success: function (response) {
                //script para autocompletar el codigo postal
                $(document).ready(function () {
                    $('#cp_e').simpleAutoComplete('clientes/acciones/insertar_cep_ajax.php', {
                        autoCompleteClassName: 'autocomplete',
                        selectedClassName: 'sel',
                        attrCallBack: 'rel',
                        identifier: 't_municipios.CodPostal'
                    }, codigoCallback);
                });

                function codigoCallback(par) {
                    $("#cp_e").val(par[0]);
                    $("#provincia_e").val(par[1]);
                    $("#poblacion_e").val(par[2]);
                    document.getElementById('direccion_e').focus();
                }

                // Parsear la respuesta JSON
                var resp = JSON.parse(response);

                if (ventana) {
                    // Cargar la respuesta HTML en el cuerpo del modal
                    $('#body_modal_editar_cliente').html(resp.htmlContent);

                    // Mostrar el modal
                    modal.modal('show');
                } else {
                    sessionStorage.setItem('id_cliente', id);
                    //abrimos una ventana nueva
                    window.open('inicio.php?page=clientes/listado', '', 'toolbar=no,location=no,status=no,menubar=no,scrollbars=yes,resizable=yes,width=1500,height=800');
                    //borramos el sessionStorage
                    sessionStorage.removeItem('id_cliente');
                }

                inicializarSelects(false, modal);

                // Ahora puedes usar la variable 'resp.proveedores' en tu código JavaScript
                var contactos = resp.contactos;

                // Procesar los contactos (aquí puedes agregar tu lógica)
                contactos.forEach(function (contacto) {
                    var itemContacto = {
                        id: contacto.id,
                        nombre: contacto.nombre,
                        telefono: contacto.telefono,
                        email: contacto.email
                    };

                    contactosListEditar.push(contacto);
                });

                renderContactos(false);

                var dtoFamilias = resp.dtoFamilias;

                dtoFamilias.forEach(function (dtoFam) {
                    var itemFam = {
                        id: dtoFam.id,
                        idFamilia: dtoFam.id_familia,
                        nombre: dtoFam.nombre,
                        dto: dtoFam.dto
                    };

                    dtoFamiliasList.push(dtoFam)
                });

                renderDtoFamilias();

                var dtoArticulos = resp.dtoArticulos;

                dtoArticulos.forEach(function (dtoArt) {
                    var itemArt = {
                        id: dtoArt.id,
                        idArticulo: dtoArt.id_articulo,
                        nombre: dtoArt.nombre,
                        dto: dtoArt.dto,
                        valor: dtoArt.valor
                    };

                    dtoArticulosList.push(dtoArt)
                });

                renderDtoArticulos();
            }
        });
    }

    function editarCliente() {
        // Obtener el formulario
        var form = document.getElementById('form_editar_cliente');

        // Crear un nuevo objeto FormData
        var formData = new FormData(form);

        $.ajax({
            url: 'clientes/acciones/editar_cliente.php',
            method: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function (resp) {
                var response = JSON.parse(resp);

                if (response.success) {
                    Swal.fire({
                        title: '¡Cliente actualizado correctamente!',
                        icon: 'success',
                        confirmButtonText: 'Ok!'
                    });

                    setTimeout(function () {
                        if (typeof window.opener !== "undefined" && window.opener !== null) {
                            window.opener.refrescarTabla();
                        }
                        Swal.close();
                    }, 1500);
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

    //BORRAR CLIENTE
    function borrarCliente(id) {
        Swal.fire({
            title: "¿Está seguro de que desea borrar el cliente?",
            showCancelButton: true,
            cancelButtonText: "No",
            confirmButtonText: "Sí",
            icon: "warning"
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: 'clientes/acciones/borrar_cliente.php',
                    method: 'POST',
                    data: {
                        "id_cliente": id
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

    function nuevaNota(codigoCliente) {
        Swal.fire({
            title: 'Estas a punto de crear una nueva nota para el cliente seleccionado',
            icon: 'info',
            showCancelButton: true,
            confirmButtonText: 'Crear',
            cancelButtonText: 'Cancelar'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: 'notas/acciones/crear_nota_desde_clientes.php',
                    method: 'POST',
                    data: {
                        "codigo_cliente": codigoCliente
                    },
                    success: function (resp) {
                        var data = JSON.parse(resp);

                        if (data.success) {
                            Swal.fire({
                                title: '¡Nota creada correctamente!',
                                icon: 'success',
                                confirmButtonText: 'Ok!'
                            });

                            setTimeout(function () {
                                // Guardar el código cliente en sessionStorage
                                sessionStorage.setItem('id_nota', data.id_nota);
                                // Redirigir a la página
                                // window.location.href = 'inicio.php?page=presupuesto/listado';
                                window.open('inicio.php?page=notas/listado', '', 'toolbar=no,location=no,status=no,menubar=no,scrollbars=yes,resizable=yes,width=1200,height=800');
                                sessionStorage.removeItem('id_nota');
                                Swal.close();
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

    function verVentas(codigoCliente, ventana) {
        $.ajax({
            url: 'clientes/acciones/ver_ventas_cliente.php',
            method: 'POST',
            data: {
                "codigo_cliente": codigoCliente
            },
            success: function (resp) {

                // var data = JSON.parse(resp);
                // console.log(data);
                //muetra el modal con los datos
                if (ventana) {
                    $('#modal_ver_ventas').modal('show');
                    $('#body_modal_ver_ventas').html(resp);
                } else {
                    sessionStorage.setItem('codigo_clientes_ventas', codigoCliente);
                    window.open('inicio.php?page=clientes/listado', '', 'toolbar=no,location=no,status=no,menubar=no,scrollbars=yes,resizable=yes,width=1200,height=800');
                    sessionStorage.removeItem('codigo_clientes_ventas');
                }


            }
        });
    }

    function nuevoPresupuesto(codigoCliente) {
        Swal.fire({
            title: 'Estas a punto de crear un nuevo presupuesto',
            icon: 'info',
            showCancelButton: true,
            confirmButtonText: 'Crear',
            cancelButtonText: 'Cancelar'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: 'presupuesto/acciones/crear_presupuestos_desde_clientes.php',
                    method: 'POST',
                    data: {
                        "codigo_cliente": codigoCliente
                    },
                    success: function (resp) {
                        var data = JSON.parse(resp);

                        if (data.success) {
                            Swal.fire({
                                title: '¡Presupuesto creado correctamente!',
                                icon: 'success',
                                confirmButtonText: 'Ok!'
                            });

                            setTimeout(function () {
                                // Guardar el código cliente en sessionStorage
                                sessionStorage.setItem('id_presupuesto', data.id_presupuesto);
                                // Redirigir a la página
                                // window.location.href = 'inicio.php?page=presupuesto/listado';
                                window.open('inicio.php?page=presupuesto/listado', '', 'toolbar=no,location=no,status=no,menubar=no,scrollbars=yes,resizable=yes,width=1200,height=800');
                                sessionStorage.removeItem('id_presupuesto');
                                Swal.close();
                            }, 1500);
                        } else {
                            Swal.fire({
                                title: 'Error al crear el presupuesto',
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

    //nuevo albaran
    function nuevoAlbaran(codigoCliente) {
        let texto = "";

        texto = "Estas a punto de crear un nuevo albaran";


        Swal.fire({
            title: texto,
            icon: 'info',
            showCancelButton: true,
            confirmButtonText: 'Crear',
            cancelButtonText: 'Cancelar'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: 'gestion_albaranes/acciones/crear_albaran_desde_clientes.php',
                    method: 'POST',
                    data: {
                        "codigo_cliente": codigoCliente
                    },
                    success: function (resp) {
                        var data = JSON.parse(resp);

                        if (data.success) {
                            Swal.fire({
                                title: '¡Documento creado correctamente!',
                                icon: 'success',
                                confirmButtonText: 'Ok!'
                            });

                            setTimeout(function () {
                                // Guardar el código cliente en sessionStorage
                                sessionStorage.setItem('id_albaran', data.id_albaran);
                                // Redirigir a la página
                                window.open('inicio.php?page=gestion_albaranes/listado', '', 'toolbar=no,location=no,status=no,menubar=no,scrollbars=yes,resizable=yes,width=1200,height=800');
                                sessionStorage.removeItem('id_albaran');
                                Swal.close();
                            }, 1500);
                        } else {
                            Swal.fire({
                                title: 'Error al crear',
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

    //nueva factura
    function nuevaFactura(codigoCliente) {
        Swal.fire({
            title: 'Estas a punto de crear una nueva factura',
            html: `
            <label for="tipoFactura" style="display:block; margin-bottom:8px;">Selecciona el tipo de factura:</label>
            <select id="tipoFactura" class="swal2-select">
                <option value="factura">Factura A</option>
                <option value="factura_b">Factura B</option>
                <option value="factura_c">Factura C</option>
                <option value="factura_s">Factura S</option>
                <option value="factura_proforma">Factura Proforma</option>
            </select>
        `,
            icon: 'info',
            showCancelButton: true,
            confirmButtonText: 'Crear',
            cancelButtonText: 'Cancelar',
            preConfirm: () => {
                const tipoFactura = document.getElementById('tipoFactura').value;
                if (!tipoFactura) {
                    Swal.showValidationMessage('Debes seleccionar un tipo de factura');
                    return false;
                }
                return tipoFactura; // esto se devuelve al then
            }
        }).then((result) => {
            if (result.isConfirmed) {
                const tipoFactura = result.value;

                $.ajax({
                    url: 'facturas/acciones/crear_factura_desde_clientes.php',
                    method: 'POST',
                    data: {
                        "codigo_cliente": codigoCliente,
                        "tipo_factura": tipoFactura
                    },
                    success: function (resp) {
                        var data = JSON.parse(resp);

                        if (data.success) {
                            Swal.fire({
                                title: '¡Factura creada correctamente!',
                                icon: 'success',
                                confirmButtonText: 'Ok!'
                            });

                            setTimeout(function () {
                                // Guardar el id_factura en sessionStorage
                                sessionStorage.setItem('id_factura', data.id_factura);
                                // Redirigir a la página
                                window.open('inicio.php?page=' + data.tipo + '/listado', '', 'toolbar=no,location=no,status=no,menubar=no,scrollbars=yes,resizable=yes,width=1200,height=800');
                                sessionStorage.removeItem('id_factura');
                                Swal.close();
                            }, 1500);
                        } else {
                            Swal.fire({
                                title: 'Error al crear la factura',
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

    //nueva factura simplificada
    function nuevaFacturaSimplificada(codigoCliente) {
        Swal.fire({
            title: 'Estas a punto de crear una nueva factura simplificada',
            icon: 'info',
            showCancelButton: true,
            confirmButtonText: 'Crear',
            cancelButtonText: 'Cancelar'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: 'facturas_simplificadas/acciones/crear_factura_desde_clientes.php',
                    method: 'POST',
                    data: {
                        "codigo_cliente": codigoCliente
                    },
                    success: function (resp) {
                        var data = JSON.parse(resp);

                        if (data.success) {
                            Swal.fire({
                                title: '¡Factura simplificada creada correctamente!',
                                icon: 'success',
                                confirmButtonText: 'Ok!'
                            });

                            setTimeout(function () {
                                // Guardar el código cliente en sessionStorage
                                sessionStorage.setItem('id_factura', data.id_factura);
                                // Redirigir a la página
                                window.open('inicio.php?page=facturas_simplificadas/listado', '', 'toolbar=no,location=no,status=no,menubar=no,scrollbars=yes,resizable=yes,width=1200,height=800');
                                sessionStorage.removeItem('id_factura');
                                Swal.close();
                            }, 1500);
                        } else {
                            Swal.fire({
                                title: 'Error al crear la factura',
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

    //generar etiqueta
    function generarEtiqueta(codigoCliente) {
        Swal.fire({
            title: 'Seleccione una fecha',
            input: 'date',
            inputAttributes: {
                required: true
            },
            showCancelButton: true,
            confirmButtonText: 'Generar etiqueta',
            cancelButtonText: 'Cancelar',
            preConfirm: (fecha) => {
                if (!fecha) {
                    Swal.showValidationMessage('Debe elegir una fecha');
                }
                return fecha;
            }
        }).then((result) => {
            if (result.isConfirmed) {
                let fecha = result.value;
                // Abrimos ventana nueva con los parámetros
                window.open('clientes/etiqueta.php?cliente=' + encodeURIComponent(codigoCliente) + '&fecha=' + encodeURIComponent(fecha), 'opopop', 'width=800,height=600,scrollbars=yes');
            }
        });
    }

    let tableArticulos;

    function iniciarTablaArticulos(e, idCliente) {
        e.preventDefault();

        let tipoDocumento = $('#tipoDocumento').val();

        if (tipoDocumento === '') {
            alert('Selecciona un tipo de documento');
            return;
        }

        // Destruir si ya existe
        if ($.fn.DataTable.isDataTable('#tablaDocumentos')) {
            $('#tablaDocumentos').DataTable().destroy();
        }

        tableArticulos = $('#tablaDocumentos').DataTable({
            "ajax": {
                "url": "clientes/acciones/listar_articulos.php",
                "type": "POST",
                "data": {
                    "tipoDocumento": tipoDocumento,
                    "id_cliente": idCliente
                }
            },
            "columns": [
                {"data": "descripcion"},
                {"data": "numero_venta"},
                {"data": "fecha"},
                {"data": "cantidad"},
                {"data": "precio"}
            ],
            "order": [
                [2, 'desc']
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
                "sLoadingRecords": "Cargando...",
                "oPaginate": {
                    "sFirst": "Primero",
                    "sLast": "Último",
                    "sNext": "Siguiente",
                    "sPrevious": "Anterior"
                }
            }
        });
    }

    function verDocumento(tipo, id, estado) {
        switch (tipo) {
            case 'albaran':
                sessionStorage.setItem('id_albaran', id);
                sessionStorage.setItem('estado_albaran', estado);
                window.open('inicio.php?page=gestion_albaranes/listado', '', 'toolbar=no,location=no,status=no,menubar=no,scrollbars=yes,resizable=yes,width=1200,height=800');
                sessionStorage.removeItem('id_albaran');
                sessionStorage.removeItem('estado_albaran');

                break;
            case 'nota':
                sessionStorage.setItem('id_nota', id);
                sessionStorage.setItem('estado_nota', estado);
                window.open('inicio.php?page=notas/listado', '', 'toolbar=no,location=no,status=no,menubar=no,scrollbars=yes,resizable=yes,width=1200,height=800');
                sessionStorage.removeItem('id_nota');
                sessionStorage.removeItem('estado_nota');

                break;
            case 'presupuesto':
                sessionStorage.setItem('id_presupuesto', id);
                window.open('inicio.php?page=presupuesto/listado', '', 'toolbar=no,location=no,status=no,menubar=no,scrollbars=yes,resizable=yes,width=1200,height=800');
                sessionStorage.removeItem('id_presupuesto');

                break;
            case 'factura_simplificada':
                sessionStorage.setItem('id_factura', id);
                sessionStorage.setItem('estado_factura_simplificada', estado);
                window.open('inicio.php?page=facturas_simplificadas/listado', '', 'toolbar=no,location=no,status=no,menubar=no,scrollbars=yes,resizable=yes,width=1200,height=800');
                sessionStorage.removeItem('id_factura');
                sessionStorage.removeItem('estado_factura_simplificada');

                break;
            case 'factura_a':
                sessionStorage.setItem('id_factura', id);
                window.open('inicio.php?page=facturas/listado', '', 'toolbar=no,location=no,status=no,menubar=no,scrollbars=yes,resizable=yes,width=1200,height=800');
                sessionStorage.removeItem('id_factura');

                break;
            case 'factura_b':
                sessionStorage.setItem('id_factura', id);
                window.open('inicio.php?page=facturas_b/listado', '', 'toolbar=no,location=no,status=no,menubar=no,scrollbars=yes,resizable=yes,width=1200,height=800');
                sessionStorage.removeItem('id_factura');

                break;
            case 'factura_c':
                sessionStorage.setItem('id_factura', id);
                window.open('inicio.php?page=facturas_c/listado', '', 'toolbar=no,location=no,status=no,menubar=no,scrollbars=yes,resizable=yes,width=1200,height=800');
                sessionStorage.removeItem('id_factura');

                break;
            case 'factura_s':
                sessionStorage.setItem('id_factura', id);
                window.open('inicio.php?page=facturas_s/listado', '', 'toolbar=no,location=no,status=no,menubar=no,scrollbars=yes,resizable=yes,width=1200,height=800');
                sessionStorage.removeItem('id_factura');

                break;
            case 'factura_r':
                sessionStorage.setItem('id_factura', id);
                window.open('inicio.php?page=facturas_rectificativas/listado', '', 'toolbar=no,location=no,status=no,menubar=no,scrollbars=yes,resizable=yes,width=1200,height=800');
                sessionStorage.removeItem('id_factura');

                break;
            case 'pedido_cliente':
                sessionStorage.setItem('id_pedido_cliente', id);
                window.open('inicio.php?page=pedidos_clientes/listado', '', 'toolbar=no,location=no,status=no,menubar=no,scrollbars=yes,resizable=yes,width=1200,height=800');
                sessionStorage.removeItem('id_pedido_cliente');

                break;
            case 'factura_proforma':
                sessionStorage.setItem('id_factura', id);
                sessionStorage.setItem('estado_factura', estado);
                window.open('inicio.php?page=facturas_proforma/listado', '', 'toolbar=no,location=no,status=no,menubar=no,scrollbars=yes,resizable=yes,width=1200,height=800');
                sessionStorage.removeItem('id_factura');
                sessionStorage.removeItem('estado_factura');

                break;
        }
    }
</script>