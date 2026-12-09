<div class="card">
    <div class="card-body">
        <div style="display: flex; justify-content: space-between">
            <h5 class="card-title">Facturar albaranes</h5>
        </div>

        <h6 class="card-subtitle mb-2 text-body-secondary">Filtros</h6>

        <form id="form_filtros">
            <div class="row">
                <div class="col-md-2 mb-2">
                    <label for="fecha_desde" class="form-label">Fecha desde:</label>
                    <input type="date" class="form-control" id="fecha_desde"
                           name="fecha_desde">
                </div>
                <div class="col-md-2 mb-2">
                    <label for="fecha_hasta" class="form-label">Fecha hasta:</label>
                    <input type="date" class="form-control" id="fecha_hasta"
                           name="fecha_hasta">
                </div>
                <div class="col-md-4 mb-2">
                    <label for="select-cliente" class="form-label">Cliente:</label>
                    <select class="form-select" name="codigo_cliente" id="select-cliente"
                            data-placeholder="Elija un cliente">
                    </select>
                </div>
                <div class="col-md-4 mb-2" style="margin-top: 1.65rem">
                    <div class='btn-group'>
                        <button type="button" class="btn btn-secondary" onclick="limpiarFiltrosFacturarAlbaranes()">
                            <i class="fa-solid fa-eraser"></i>&nbsp;Limpiar
                        </button>
                        <button type="button" class="btn btn-primary" onclick="refrescarTablaFacturarAlbaranes()">
                            <i class="fa-solid fa-magnifying-glass"></i>&nbsp;Buscar
                        </button>
                        <button class="btn btn-info" type="button"
                                onclick="marcarTodos()"><i class="fa-solid fa-circle-check"></i>&nbsp;Marcar todos
                        </button>
                    </div>
                </div>
            </div>
        </form>

        <table id="tabla" class="table table-striped">
            <thead>
            <tr>
                <th>Número</th>
                <th>Cliente</th>
                <th>Nombre de cliente</th>
                <th>Total</th>
                <th>Fecha</th>
                <th>Estado</th>
                <th>#</th>
            </tr>
            </thead>
        </table>

        <div class="row mt-3">
            <div class="col-md-9 mb-2 d-flex align-items-end justify-content-end">
                <button id="btnFacturarMarcados" type="button" class="btn btn-success"
                        onclick="facturarMarcados()">Facturar marcados
                </button>
            </div>
            <div class="col-md-3 mb-2">
                <label for="fecha_factura" class="form-label">Fecha factura:</label>
                <input type="date" class="form-control" id="fecha_factura"
                       name="fecha_factura" value="<?= date('Y-m-d') ?>">
            </div>
        </div>
    </div>
</div>

<script>
    let tableFacturarAlbaranes = $('#tabla');
    let listaSeleccionados = [];

    $(document).ready(function () {
        iniciarSelects();
        iniciarTablaFacturarAlbaranes();
    });

    function iniciarSelects() {
        var selectCliente = $('#select-cliente');

        selectCliente.select2({
            theme: "bootstrap-5",
            width: $(this).data('width') ? $(this).data('width') : $(this).hasClass('w-100') ? '100%' : 'style',
            placeholder: $(this).data('placeholder'),
            allowClear: true,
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
        });
    }

    function iniciarTablaFacturarAlbaranes() {
        tableFacturarAlbaranes.DataTable({
            processing: true,
            serverSide: true,
            searching: true,
            detectType: false,
            searchDelay: 350,
            ajax: {
                url: "facturar_albaranes/acciones/listar_albaranes.php",
                type: "POST",
                data: function (d) {
                    // Cliente
                    d.cliente = $("#select-cliente").val();

                    // Fechas
                    d.fecha_desde = $("#fecha_desde").val();
                    d.fecha_hasta = $("#fecha_hasta").val();
                }
            },
            columns: [
                {"data": "numero_albaran"},
                {"data": "codigo_cliente", "type": "string"},
                {"data": "nombre_fiscal_cliente"},
                {
                    "data": "total",
                    "className": "text-end"
                },
                {"data": "fecha"},
                {"data": "estado"},
                {
                    "data": "id_albaran",
                    "render": function (data, type, row, meta) {
                        const checked = listaSeleccionados.includes(data.toString()) ? 'checked' : '';
                        return `<input type="checkbox" class="chk-cambio" id="alb_${data}" value="${data}" ${checked}>`;
                    }
                }
            ],
            columnDefs: [
                {
                    targets: 6,
                    orderable: false,
                    searchable: false
                }
            ],
            order: [
                [4, 'desc'],
                [0, 'desc']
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

    function refrescarTablaFacturarAlbaranes() {
        tableFacturarAlbaranes.DataTable().ajax.reload();
    }

    function limpiarFiltrosFacturarAlbaranes() {
        const form = document.getElementById('form_filtros');
        form.reset();
        $('#select-cliente').val(null).trigger('change');
        $('#select-agente').val(null).trigger('change');
        refrescarTablaFacturarAlbaranes();
    }

    $(document).on('change', '.chk-cambio', function () {
        const id = $(this).val();

        if (this.checked) {
            if (!listaSeleccionados.includes(id)) {
                listaSeleccionados.push(id);
            }
        } else {
            listaSeleccionados = listaSeleccionados.filter(item => item !== id);
        }

        actualizarBoton();
    });

    function actualizarBoton() {
        const total = listaSeleccionados.length;
        const btn = document.getElementById('btnFacturarMarcados');

        if (total > 0) {
            btn.innerHTML = `Facturar marcados (${total})`;
        } else {
            btn.innerHTML = `Facturar marcados`;
        }
    }

    function facturarMarcados() {
        if (listaSeleccionados.length === 0) {
            Swal.fire({
                title: 'No hay registros seleccionados',
                icon: 'error',
                confirmButtonText: 'Cerrar'
            });
            return;
        }

        $.ajax({
            url: 'facturar_albaranes/acciones/facturar.php',
            method: 'POST',
            data: {
                "fecha_factura": $('#fecha_factura').val(),
                "serie_facturar": $('#serie_factura').val(),
                "albaranes": listaSeleccionados
            },
            success: function (resp) {
                if (resp.success) {
                    Swal.fire({
                        title: resp.message,
                        icon: 'success',
                        confirmButtonText: 'Ok!'
                    });
                    refrescarTablaFacturarAlbaranes();
                    listaSeleccionados = [];
                } else {
                    Swal.fire({
                        title: resp.message,
                        icon: 'error',
                        confirmButtonText: 'Cerrar'
                    });
                    refrescarTablaFacturarAlbaranes();
                    listaSeleccionados = [];
                }

                actualizarBoton();
            }
        });
    }

    function obtenerFiltrosFacturarAlbaranes() {
        return {
            fecha_desde: $("#fecha_desde").val(),
            fecha_hasta: $("#fecha_hasta").val(),
            cliente: $("#select-cliente").val()
        };
    }

    function marcarTodos() {
        $.ajax({
            url: 'facturar_albaranes/acciones/marcar_todos.php',
            method: 'POST',
            data: obtenerFiltrosFacturarAlbaranes(),
            success: function (resp) {
                let response = JSON.parse(resp);

                const ids = response.data.map(item => item.id_albaran.toString());
                const estanTodosMarcados = ids.length > 0 && ids.every(id => listaSeleccionados.includes(id));

                if (estanTodosMarcados) {
                    listaSeleccionados = listaSeleccionados.filter(id => !ids.includes(id));
                } else {
                    ids.forEach(id => {
                        if (!listaSeleccionados.includes(id)) {
                            listaSeleccionados.push(id);
                        }
                    });
                }

                $('.chk-cambio').each(function () {
                    $(this).prop('checked', listaSeleccionados.includes($(this).val()));
                });

                actualizarBoton();
                refrescarTablaFacturarAlbaranes();
            }
        });
    }
</script>
