<form enctype="multipart/form-data" id="form_informe_articulos" action='informes/articulo_trazabilidad2.php' target="_blank" method="post">
    <div class="row">
        <div class="col-md-6 offset-3">
            <div class="card p-3">
                <h5 class="card-title">Informe de trazabilidad de articulos</h5>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="fecha1" class="form-label">Desde<span class="required"> * </span>:</label>
                        <input type="date" class="form-control" id="fecha1" name="fecha1">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="fecha2" class="form-label">Hasta<span class="required"> * </span>:</label>
                        <input type="date" class="form-control" id="fecha2" name="fecha2">
                    </div>
                    <div class="col-md-8 mb-3">
                        <label for="select-articulo" class="form-label">Articulo:</label>
                        <select name="codigo" class="form-select" id="select-articulo"
                                data-placeholder="Elija un articulo">
                        </select>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label for="select-familia" class="form-label">Familia:</label>
                        <select name="familia" class="form-select" id="select-familia"
                                data-placeholder="Elija un familia">
                        </select>
                    </div>
                    <div class="col-md-12 text-center">
                        <button class="btn btn-primary" onclick="listar(event)">Listar</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</form>
<script>
    $(document).ready(function () {
        inicializarSelects();
    });

    function inicializarSelects() {
        var selectFamilia = $('#select-familia');
        var selectArticulo = $('#select-articulo');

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
    }

    function listar(e) {
        e.preventDefault();

        if ($('#fecha1').val() !== '' && $('#fecha2').val() !== '') {
            $('#form_informe_articulos').submit();
        } else {
            Swal.fire({
                title: 'Rellene los campos obligatorios.',
                icon: 'error',
                confirmButtonText: 'Cerrar'
            });
        }
    }
</script>