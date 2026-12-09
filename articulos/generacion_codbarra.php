<div class="card">
    <div class="card-body">
        <div style="display: flex; justify-content: space-between">
            <h5 class="card-title">Artículos sin código de barras</h5>
            <div class='btn-group'>
                <button class="btn btn-primary"
                        onclick="marcarTodos()">Marcar todos
                </button>
                <button id="btnGenerarCodigos" class="btn btn-success"
                        onclick="generarCodigos()">Generar códigos
                </button>
            </div>
        </div>
        <h6 class="card-subtitle mb-2 text-body-secondary">Filtros</h6>
        <div class="row mb-5">
            <div class="col-md-4">
                <label for="select-gama" class="form-label">Gama:</label>
                <select class="form-select" id="select-gama" data-placeholder="Busque una gama"
                        onchange="refrescarTabla();"></select>
            </div>
            <div class="col-md-4">
                <label for="select-familia" class="form-label">Familia:</label>
                <select class="form-select" id="select-familia" data-placeholder="Busque una familia"
                        onchange="refrescarTabla();"></select>
            </div>
            <div class="col-md-4">
                <label for="select-subfamilia" class="form-label">Sub familia:</label>
                <select class="form-select" id="select-subfamilia" data-placeholder="Busque una sub familia"
                        onchange="refrescarTabla();"></select>
            </div>
        </div>
        <table id="tabla_articulos_cb" class="table table-striped">
            <thead>
            <tr>
                <th>Descripción</th>
                <th>Gama</th>
                <th>Familia</th>
                <th>Subfamilia</th>
                <th>Marcar</th>
            </tr>
            </thead>
        </table>
    </div>
</div>
<script>
    //VARIABLES NECESARIAS
    let table = $('#tabla_articulos_cb');
    let listaSeleccionados = [];

    //METODOS GENERALES
    $(document).ready(function () {
        iniciarTabla();
        inicializarSelects();
    });

    function iniciarTabla() {
        table.DataTable({
            "ajax": {
                "url": "articulos/acciones_codigo_barras/listar_articulos.php",
                "type": "POST",  // Método POST para enviar los parámetros
                "data": function (d) {
                    // Agregar los valores de los campos como parámetros adicionales
                    d.gama = $('#select-gama').val();
                    d.familia = $('#select-familia').val();
                    d.subfamilia = $('#select-subfamilia').val();
                }
            },
            "columns": [
                {"data": "descripcion1"},
                {"data": "nombre_gama"},
                {"data": "nombre_familia"},
                {"data": "sub_familia"},
                {
                    "data": "id_articulo",
                    "render": function (data, type, row, meta) {
                        const checked = listaSeleccionados.includes(data.toString()) ? 'checked' : '';
                        return `<input type="checkbox" class="chk-pedido" id="art_${data}" value="${data}" ${checked}>`;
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
    }

    function refrescarTabla() {
        table.DataTable().ajax.reload(null, false); // false = mantener la paginación
    }

    $(document).on('change', '.chk-pedido', function () {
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
        const btn = document.getElementById('btnGenerarCodigos');

        if (total > 0) {
            btn.innerHTML = `Generar códigos (${total})`;
        } else {
            btn.innerHTML = `Generar códigos`;
        }
    }

    function marcarTodos() {
        $.ajax({
            url: 'articulos/acciones_codigo_barras/marcar_todos.php',
            method: 'POST',
            data: {
                "gama": $('#select-gama').val(),
                "familia": $('#select-familia').val(),
                "subfamilia": $('#select-subfamilia').val()
            },
            success: function (resp) {
                let response = JSON.parse(resp);

                // Recorremos los IDs que vienen del servidor
                response.data.forEach(item => {
                    const id = item.id_articulo.toString();

                    if (!listaSeleccionados.includes(id)) {
                        listaSeleccionados.push(id);
                    }
                });

                // Marcar los checkboxes visibles de la tabla
                $('.chk-pedido').each(function () {
                    if (listaSeleccionados.includes($(this).val())) {
                        $(this).prop('checked', true);
                    }
                });

                actualizarBoton();
                refrescarTabla();
            }
        });
    }

    function generarCodigos() {

        if (listaSeleccionados.length === 0) {
            Swal.fire({
                title: 'No hay artículos seleccionados',
                icon: 'error',
                confirmButtonText: 'Cerrar'
            });
            return;
        }

        $.ajax({
            url: 'articulos/acciones_codigo_barras/generar_codigos.php',
            method: 'POST',
            dataType: 'json',
            data: {
                ids: listaSeleccionados
            },
            success: function (response) {
                if (response.ok) {
                    Swal.fire({
                        title: `Códigos generados correctamente (${response.total})`,
                        icon: 'success',
                        confirmButtonText: 'Cerrar'
                    });
                    listaSeleccionados = [];
                    actualizarBoton();
                    refrescarTabla();
                } else {
                    Swal.fire({
                        title: 'Error',
                        text: response.error,
                        icon: 'error',
                        confirmButtonText: 'Cerrar'
                    });
                }
            }
        });
    }


    function inicializarSelects() {
        var selectGama = $('#select-gama');
        var selectFamilia = $('#select-familia');
        var selectSubFamilia = $('#select-subfamilia');

        selectGama.select2({
            theme: "bootstrap-5",
            width: $(this).data('width') ? $(this).data('width') : $(this).hasClass('w-100') ? '100%' : 'style',
            placeholder: $(this).data('placeholder'),
            allowClear: true,
            ajax: {
                url: 'gamas/acciones/select2_gamas.php',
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
            ajax: {
                url: 'familias/acciones/select2_familias.php',
                dataType: 'json',
                delay: 250,
                data: function (params) {
                    let idGama = selectGama.val();
                    return {
                        q: params.term,
                        id_gama: idGama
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
        selectGama.on('change', function () {
            selectFamilia.val(null).trigger('change');
            selectSubFamilia.val(null).trigger('change');
        });

        selectSubFamilia.select2({
            theme: "bootstrap-5",
            width: $(this).data('width') ? $(this).data('width') : $(this).hasClass('w-100') ? '100%' : 'style',
            placeholder: $(this).data('placeholder'),
            allowClear: true,
            ajax: {
                url: 'sub_familias/acciones/select2_subfamilias.php',
                dataType: 'json',
                delay: 250,
                data: function (params) {
                    let idFamilia = selectFamilia.val();
                    return {
                        q: params.term,
                        id_familia: idFamilia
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

        selectFamilia.on('change', function () {
            selectSubFamilia.val(null).trigger('change');
        });
    }
</script>