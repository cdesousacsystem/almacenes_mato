<form enctype="multipart/form-data" id="form_informe_facturas" action='informes/informe_facturas2.php' target="_blank"
      method="post" style="overflow-x: hidden;">
    <div class="row">
        <div class="col-md-6 offset-3">
            <div class="card p-3">
                <h5 class="card-title">Informe de facturas emitidas</h5>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="fecha1" class="form-label">Desde<span class="required"> * </span>:</label>
                        <input type="date" class="form-control" id="fecha1" name="fecha1">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="fecha2" class="form-label">Hasta<span class="required"> * </span>:</label>
                        <input type="date" class="form-control" id="fecha2" name="fecha2">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="select-cliente" class="form-label">Cliente:</label>
                        <select class="form-select" name="codigo" id="select-cliente"
                                data-placeholder="Elija un cliente">
                        </select>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="sipago" class="form-label">Estado:</label>
                        <select id="sipago" name="sipago" class="form-select">
                            <option value='to'>Todas</option>
                            <option value='pa'>Pagadas</option>
                            <option value='av'>A vencer</option>
                            <option value='ve'>Vencidas</option>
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
        var selectCliente = $('#select-cliente');

        selectCliente.select2({
            theme: "bootstrap-5",
            width: $(this).data('width') ? $(this).data('width') : $(this).hasClass('w-100') ? '100%' : 'style',
            placeholder: $(this).data('placeholder'),
            allowClear: true,
            ajax: {
                url: 'facturas/acciones/select2_clientes.php',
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
            $('#form_informe_facturas').submit();
        } else {
            Swal.fire({
                title: 'Rellene los campos obligatorios.',
                icon: 'error',
                confirmButtonText: 'Cerrar'
            });
        }
    }
</script>