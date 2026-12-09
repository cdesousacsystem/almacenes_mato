<div class="card">
    <div class="card-body">
        <div style="display: flex; justify-content: space-between">
            <h5 class="card-title">Listado de Movimientos</h5>
            <?php if (comprobarPermiso('crear_movimiento-manuales')): ?>
                <button class="btn btn-success"
                        onclick="sessionStorage.setItem('nuevo_movimiento', true);modalNuevoMovimiento(false)"><i
                            class="fa-solid fa-plus"></i>&nbsp;Nuevo movimiento
                </button>
            <?php endif; ?>
        </div>
        <h6 class="card-subtitle mb-2 text-body-secondary">Filtros</h6>
        <table id="tabla_movimientos" class="table table-striped">
            <thead>
            <tr>
                <th>Codigo</th>
                <th>Almacen Origen</th>
                <th>Nota</th>
                <th>Fecha</th>
                <th>Estado</th>
                <th>Acciones</th>
            </tr>
            </thead>
        </table>
    </div>
</div>
<!-- Modal Crear Movimiento-->
<div class="modal fade" id="modal_nuevo_movimientos" tabindex="-1" aria-labelledby="exampleModalLabel"
     aria-hidden="true">
    <div class="modal-dialog modal-fullscreen">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Gestión de movimientos nuevos</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"
                        onclick="window.close();"></button>
            </div>
            <div class="modal-body" id="body_modal_nuevo_movimientos">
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
<!-- Modal Editar Movimiento-->
<div class="modal fade" id="modal_editar_movimientos" tabindex="-1" aria-labelledby="exampleModalLabel"
     aria-hidden="true">
    <div class="modal-dialog modal-fullscreen">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Editar movimientos</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"
                        onclick="window.close();"></button>
            </div>
            <div class="modal-body" id="body_modal_editar_movimientos">
            </div>
            <div class="modal-footer">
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
<!-- Modal Ver Movimiento-->
<div class="modal fade" id="modal_ver_movimientos" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-fullscreen">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Ver movimientos</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"
                        onclick="window.close();"></button>
            </div>
            <div class="modal-body" id="body_modal_ver_movimientos">
            </div>
        </div>
    </div>
</div>
<script>
    //VARIABLES NECESARIAS
    let table = $('#tabla_movimientos');
    let articulosList = [];
    let articulosListEditar = [];

    //METODOS GENERALES
    $(document).ready(function () {
        iniciarTabla();
        const ultimoIdMovimiento = sessionStorage.getItem('id_movimiento');
        const tipoModal = sessionStorage.getItem('tipo_modal');
        const nuevoMovimiento = sessionStorage.getItem('nuevo_movimiento');
        if (ultimoIdMovimiento && tipoModal === 'editar') {
            modalEditarMovimiento(ultimoIdMovimiento, true);
            sessionStorage.removeItem('id_movimiento');
        }
        if (ultimoIdMovimiento && tipoModal === 'ver') {
            modalVerMovimiento(ultimoIdMovimiento, true);
        }
        if (nuevoMovimiento) {
            modalNuevoMovimiento(true);
            sessionStorage.removeItem('nuevo_movimiento');
        }
        sessionStorage.removeItem('id_movimiento');
        sessionStorage.removeItem('nuevo_movimiento');
    });

    function iniciarTabla() {
        <?php if (comprobarPermiso('borrar_movimiento-almacen')):?>
        display = "";
        <?php else:?>
        display = "style=display:none";
        <?php endif;?>
        table.DataTable({
            "ajax": "movimientos_almacen/acciones/listar_movimientos.php",
            "columns": [
                {"data": "id_movimiento"},
                {"data": "almacen_origen"},
                {"data": "nota"},
                {"data": "fecha"},
                {"data": "estado"},
                {
                    "data": "id_movimiento",
                    "render": function (data, type, row, meta) {
                        let borrarButton = `<button class="btn btn-danger" ${display} onclick="borrarMovimiento('${data}')"><i class="fa-solid fa-trash-can"></i> Borrar</button>`;

                        // Si el estado es 'cerrado', no mostrar el botón de borrar
                        if (row.estado.toLowerCase() === 'cerrado') {
                            let editarButton = `<button class="btn btn-primary" onclick="modalVerMovimiento('${data}',false)"><i class="fa-solid fa-magnifying-glass"></i> Ver</button>`;
                            return `<div style="display: flex; justify-content: left; gap: 5px;">${editarButton}</div>`;
                        } else {
                            let editarButton = `<button class="btn btn-warning" onclick="modalEditarMovimiento('${data}',false)"><i class="fa-solid fa-pen-to-square"></i> Editar</button>`;
                            return `<div style="display: flex; justify-content: left; gap: 5px;">${editarButton} ${borrarButton}</div>`;
                        }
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
        $('#tabla_movimientos tbody').on('click', 'tr', function () {

            $(this).addClass('table-primary').siblings().removeClass('table-primary');

        });

        // doble click para editar o ver aviso
        $('#tabla_movimientos tbody').on('dblclick', 'tr', function () {
            const data = table.DataTable().row(this).data(); // Datos de la fila
            id_movimiento = data.id_movimiento;

            if (data.estado === 'cerrado') {
                // Si está cerrado → abrir en modo ver
                modalVerMovimiento(id_movimiento, false);
            } else {
                // Si no está cerrado → abrir en modo editar
                modalEditarMovimiento(id_movimiento, false);
            }
        });
    }

    function refrescarTabla() {
        var currentPage = table.DataTable().page();
        table.DataTable().ajax.reload(null, false); // false = mantener la paginación
        table.DataTable().page(currentPage).draw('page');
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
                guardarMovimiento();
            } else {
                editarMovimiento();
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
    function modalNuevoMovimiento(ventana) {
        var modal = $('#modal_nuevo_movimientos');

        $.ajax({
            url: 'movimientos_almacen/body_crear_movimientos.php',
            method: 'POST',
            success: function (response) {
                var resp = JSON.parse(response);
                if (ventana) {
                    $('#body_modal_nuevo_movimientos').html(resp.htmlContent);
                    // Mostrar el modal
                    modal.modal('show');
                } else {
                    window.open('inicio.php?page=movimientos_almacen/listado', '', 'toolbar=no,location=no,status=no,menubar=no,scrollbars=yes,resizable=yes,width=1200,height=800');
                    sessionStorage.removeItem('nuevo_movimiento');
                }
                inicializarSelects(true, modal);
                articulosList = [];
            }
        });
    }

    function guardarMovimiento() {
        // Obtener el formulario
        var form = document.getElementById('form_crear_movimientos');

        // Crear un nuevo objeto FormData
        var formData = new FormData(form);

        $.ajax({
            url: 'movimientos_almacen/acciones/crear_movimientos.php',
            method: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function (resp) {
                var response = JSON.parse(resp);

                if (response.success == true) {
                    var ultimoId = response.ultimoId;

                    $('#modal_nuevo_movimientos').modal('hide');

                    modalEditarMovimiento(ultimoId, true);

                    Swal.fire({
                        title: '¡Movimiento creado correctamente!',
                        icon: 'success',
                        confirmButtonText: 'Ok!'
                    });

                    setTimeout(function () {
                        Swal.close();
                        refrescarTabla();
                        if (typeof window.opener !== "undefined" && window.opener !== null) {
                            window.opener.refrescarTabla();
                        }
                    }, 1500);
                } else {
                    Swal.fire({
                        title: response.msg,
                        icon: 'error',
                        confirmButtonText: 'Cerrar'
                    });

                }

            }
        });
    }

    //EDITAR FAMILIAS
    function modalEditarMovimiento(id, ventana) {
        var modal = $('#modal_editar_movimientos');

        $.ajax({
            url: 'movimientos_almacen/body_editar_movimientos.php',
            method: 'POST',
            data: {
                "id_movimiento": id,
            },
            success: function (response) {
                var resp = JSON.parse(response);

                if (ventana) {
                    $('#body_modal_editar_movimientos').html(resp.htmlContent);
                    // Mostrar el modal
                    modal.modal('show');
                } else {
                    sessionStorage.setItem('id_movimiento', id);
                    sessionStorage.setItem('tipo_modal', 'editar');
                    window.open('inicio.php?page=movimientos_almacen/listado', '', 'toolbar=no,location=no,status=no,menubar=no,scrollbars=yes,resizable=yes,width=1200,height=800');
                    sessionStorage.removeItem('id_movimiento');
                }

                inicializarSelects(false, modal);
                var articulos = resp.articulos;

                // Procesar los articulos (aquí puedes agregar tu lógica)
                articulosListEditar = [];
                articulos.forEach(function (articulo) {
                    var itemArticulo = {
                        id: articulo.id_movimiento_det,
                        cod_barra: articulo.cod_barra,
                        descripcion1: articulo.descripcion1,
                        stock: articulo.stock,
                        coste: articulo.coste,
                        pvp: articulo.pvp,
                        cantidad: articulo.cantidad
                    };

                    articulosListEditar.push(itemArticulo);
                });

                renderArticulos(false);
            }
        });
    }

    function editarMovimiento() {
        // Obtener el formulario
        var form = document.getElementById('form_editar_movimientos');

        // Crear un nuevo objeto FormData
        var formData = new FormData(form);

        $.ajax({
            url: 'movimientos_almacen/acciones/editar_movimientos.php',
            method: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function (resp) {
                var data = JSON.parse(resp);

                Swal.fire({
                    title: '¡Datos del movimiento actualizados correctamente!',
                    icon: 'success',
                    confirmButtonText: 'Ok!'
                });

                if (data.cerrado === 'si') {
                    let idMovimiento = data.id_movimiento;

                    // Cerrar el modal actual
                    $('#modal_editar_movimientos').modal('hide');

                    // Esperar a que el modal termine de cerrarse y luego abrirlo de nuevo con el nuevo contenido
                    $('#modal_editar_movimientos').on('hidden.bs.modal', function () {
                        modalEditarMovimiento(idMovimiento); // Abre el modal con el contenido cambiado
                        $(this).off('hidden.bs.modal'); // Desactiva el evento para que no se dispare cada vez que cierres el modal
                    });
                }

                setTimeout(function () {
                    Swal.close();
                    refrescarTabla();
                    if (typeof window.opener !== "undefined" && window.opener !== null) {
                        window.opener.refrescarTabla();
                    }
                }, 1500);

            }
        });
    }

    function modalVerMovimiento(id, ventana) {
        var modal = $('#modal_ver_movimientos');

        $.ajax({
            url: 'movimientos_almacen/body_editar_movimientos.php',
            method: 'POST',
            data: {
                "id_movimiento": id,
            },
            success: function (response) {
                var resp = JSON.parse(response);

                if (ventana) {
                    $('#body_modal_ver_movimientos').html(resp.htmlContent);
                    // Mostrar el modal
                    modal.modal('show');
                } else {
                    sessionStorage.setItem('id_movimiento', id);
                    sessionStorage.setItem('tipo_modal', 'ver');
                    window.open('inicio.php?page=movimientos_almacen/listado', '', 'toolbar=no,location=no,status=no,menubar=no,scrollbars=yes,resizable=yes,width=1200,height=800');
                    sessionStorage.removeItem('id_movimiento');
                }

                inicializarSelects(false, modal);
                var articulos = resp.articulos;

                // Procesar los articulos (aquí puedes agregar tu lógica)
                articulosListEditar = [];
                articulos.forEach(function (articulo) {
                    var itemArticulo = {
                        id: articulo.id_movimiento_det,
                        cod_barra: articulo.cod_barra,
                        descripcion1: articulo.descripcion1,
                        stock: articulo.stock,
                        coste: articulo.coste,
                        pvp: articulo.pvp,
                        cantidad: articulo.cantidad
                    };

                    articulosListEditar.push(itemArticulo);
                });

                renderArticulos(false);
            }
        });
    }

    //BORRAR MOVIMIENTOS
    function borrarMovimiento(id) {
        Swal.fire({
            title: "¿Está seguro de que desea borrar la movimiento?",
            showCancelButton: true,
            cancelButtonText: "No",
            confirmButtonText: "Sí",
            icon: "warning"
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: 'movimientos_almacen/acciones/borrar_movimientos.php',
                    method: 'POST',
                    data: {
                        "id_movimiento": id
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

    //Articulos
    function completarDatosArticulo(nuevo, id_articulo) {
        var editar = "";

        if (!nuevo) {
            editar = "_e";
        }

        if (id_articulo) {
            // Realizar una petición AJAX para obtener los datos del articulo seleccionado
            $.ajax({
                url: 'movimientos_almacen/acciones/obtener_datos_articulo.php', // Cambia esta URL al endpoint que devuelve los datos del articulo
                type: 'GET',
                data: {
                    id: id_articulo
                },
                dataType: 'json',
                success: function (articulo) {
                    if (articulo) {
                        document.getElementById('cod_barra' + editar).value = articulo.cod_barra || '';
                        document.getElementById('descripcion1' + editar).value = articulo.descripcion1 || '';
                        document.getElementById('stock' + editar).value = articulo.stock || '';
                        document.getElementById('coste' + editar).value = articulo.precio_compra || '';
                        document.getElementById('pvp' + editar).value = articulo.pvp1 || '';
                    } else {
                        limpiarCamposCliente(nuevo);
                    }
                },
                error: function () {
                    limpiarCamposCliente(nuevo);
                }
            });
        } else {
            limpiarCamposCliente(nuevo);
        }
    }

    // Función para limpiar los campos del articulo
    function limpiarCamposCliente(nuevo) {
        var editar = "";

        if (!nuevo) {
            editar = "_e";
        }

        document.getElementById('cod_barra' + editar).value = '';
        document.getElementById('descripcion1' + editar).value = '';
        document.getElementById('stock' + editar).value = '';
        document.getElementById('coste' + editar).value = '';
        document.getElementById('pvp' + editar).value = '';
        document.getElementById('cantidad' + editar).value = '';
    }

    function addArticulo(e, nuevo) {
        e.preventDefault();

        var editar = "";

        if (!nuevo) {
            editar = "_e";
        }

        var articuloCodBarra = $('#cod_barra' + editar).val();
        var articuloDescripcion1 = $('#descripcion1' + editar).val();
        var articuloStock = $('#stock' + editar).val();
        var articuloCoste = $('#coste' + editar).val();
        var articuloPvp = $('#pvp' + editar).val();
        var articuloCantidad = $('#cantidad' + editar).val();

        if (!articuloDescripcion1 || !articuloStock) {
            Swal.fire({
                title: 'Rellene todos los campos del articulo.',
                icon: 'error',
                confirmButtonText: 'Cerrar'
            });
            return;
        }

        var articulo = {
            cod_barra: articuloCodBarra,
            descripcion1: articuloDescripcion1,
            stock: articuloStock,
            coste: articuloCoste,
            pvp: articuloPvp,
            cantidad: articuloCantidad
        };

        if (nuevo) {
            articulosList.push(articulo);
        } else {
            articulosListEditar.push(articulo);
        }
        renderArticulos(nuevo);

        $('#cod_barra' + editar).val('');
        $('#descripcion1' + editar).val('');
        $('#stock' + editar).val('');
        $('#coste' + editar).val('');
        $('#pvp' + editar).val('');
        $('#cantidad' + editar).val('');
    }

    function renderArticulos(nuevo) {
        var editar = "";

        if (!nuevo) {
            editar = "_e";
        }

        $('#div_articulos' + editar).empty();
        const articulosData = [];

        if (nuevo) {
            articulosList.forEach(function (articulo, index) {
                $('#div_articulos' + editar).append(`
                    <tr id="articulo-${index}">
                        <td>${articulo.cod_barra}</td>
                        <td>${articulo.descripcion1}</td>
                        <td>${articulo.stock}</td>
                        <td>${articulo.coste}</td>
                        <td>${articulo.pvp}</td>
                        <td>${articulo.cantidad}</td>
                        <td>
                            <button class="btn btn-danger" onclick="removeArticulo(event, ${index}, true)"><i class="fa fa-trash"></i></button>
                        </div>
                    </tr>
                `);
                articulosData.push(articulo);
            });
        } else {
            articulosListEditar.forEach(function (articulo, index) {
                if (articulo.id != null) {
                    $('#div_articulos' + editar).append(`
                    <tr id="articulo-${index}">
                        <td>${articulo.cod_barra}</td>
                        <td>${articulo.descripcion1}</td>
                        <td>${articulo.stock}</td>
                        <td>${articulo.coste}</td>
                        <td>${articulo.pvp}</td>
                        <td>${articulo.cantidad}</td>
                        <td>
                            <button class="btn btn-danger" onclick="deleteArticulo(event, ${articulo.id}, ${index})"><i class="fa fa-trash"></i></button>
                        </div>
                    </tr>
                `);
                } else {
                    $('#div_articulos' + editar).append(`
                    <tr id="articulo-${index}">
                        <td>${articulo.cod_barra}</td>
                        <td>${articulo.descripcion1}</td>
                        <td>${articulo.stock}</td>
                        <td>${articulo.coste}</td>
                        <td>${articulo.pvp}</td>
                        <td>${articulo.cantidad}</td>
                        <td>
                            <button class="btn btn-danger" onclick="removeArticulo(event, ${index}, false)"><i class="fa fa-trash"></i></button>
                        </div>
                    </tr>
                `);
                }
                articulosData.push(articulo);
            });
        }

        $('input[name="articulos"]').val(JSON.stringify(articulosData));
    }

    window.removeArticulo = function (e, index, nuevo) {
        e.preventDefault();
        if (nuevo) {
            articulosList.splice(index, 1);
        } else {
            articulosListEditar.splice(index, 1);
        }
        renderArticulos(nuevo);
    }

    function deleteArticulo(e, id_detalle, index) {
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
                    url: 'movimientos_almacen/acciones/borrar_det.php',
                    method: 'POST',
                    data: {
                        "id_detalle": id_detalle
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
                                removeArticulo(e, index, false);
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

    function inicializarSelects(nuevo, modal) {
        var editar = "";
        var idAlmacen = "";

        if (!nuevo) {
            editar = "_e";
            idAlmacen = $('#id_sub_almacen').val();
        }

        var selectAlmacen = $('#select-almacen' + editar);
        var selectArticulo = $('#id_articulo' + editar);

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

        selectArticulo.select2({
            theme: "bootstrap-5",
            width: $(this).data('width') ? $(this).data('width') : $(this).hasClass('w-100') ? '100%' : 'style',
            placeholder: $(this).data('placeholder'),
            allowClear: true,
            dropdownParent: modal,
            ajax: {
                url: 'movimientos_almacen/acciones/select2_articulos.php',
                dataType: 'json',
                delay: 250,
                data: function (params) {
                    // Capturar el valor del select de sub-almacén
                    var subAlmacen = selectAlmacen.val();
                    var conStock = $('#check_stock' + editar).is(':checked') ? 1 : 0; // Comprobar si el checkbox está marcado

                    return {
                        q: params.term,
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
            // Cargar el valor inicial seleccionado
            $.ajax({
                url: 'almacenes/acciones/get_almacen_by_id.php',
                data: {id: idAlmacen},
                dataType: 'json',
                success: function (data) {
                    // Crear una nueva opción si no existe
                    if (selectAlmacen.find("option[value='" + data.id + "']").length) {
                        selectAlmacen.val(data.id).trigger('change');
                    } else {
                        var newOption = new Option(data.text, data.id, true, true);
                        selectAlmacen.append(newOption).trigger('change');
                    }
                }
            });
        }
    }

    function sugerirArticuloPorCodigoB(nuevo) {
        let editar;
        if (nuevo) {
            editar = "";
        } else {
            editar = "_e";
        }
        var codigo = $('#cod_barra' + editar).val();
        var conStock = $('#check_stock' + editar).is(':checked') ? 'si' : 'no';
        var subAlmacen = $('#select-almacen' + editar).val();
        if (codigo) {
            $.ajax({
                url: 'articulos/acciones/buscar_articulos_por_codigo_barras.php',
                type: 'POST',
                data: {
                    codigo: codigo,
                    conStock: conStock,
                    subalmacen: subAlmacen
                },
                dataType: 'json',
                success: function (articulos) {
                    //vaciamos primero el div de sugerencias
                    $('#suggestions-list' + editar).empty();
                    if (articulos.data.length > 0) {
                        $('#suggestions' + editar).show();
                        $('#suggestions-list' + editar).empty();
                        articulos.data.forEach(function (articulo) {
                            $('#suggestions-list' + editar).append(`
                                    <li class="suggestion-item" data-id="${articulo.id_articulo}" onclick="completarDatosArticulo('${nuevo}', ${articulo.id_articulo})">
                                        ${articulo.cod_barra} - ${articulo.descripcion1} - Stock: ${articulo.cantidad || 0}
                                    </li>
                                `);
                        });
                    }
                }
            });
        } else {
            $('#suggestions' + editar).hide();
        }

        $(document).on('click', '.suggestion-item', function () {
            var id_articulo = $(this).data('id');
            $('#id_articulo').val(id_articulo).trigger('change');
            $('#suggestions').hide();
        });
    }
</script>