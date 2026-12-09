<div class="card p-3">
    <h5 class="card-title">Gestión de pagos a proveedor</h5>
    <div class="row">
        <div class="col-md-6 mb-3">
            <label for="fecha1" class="form-label">Desde<span class="required"> * </span>:</label>
            <input type="date" class="form-control" id="fecha1" name="fecha1">
        </div>
        <div class="col-md-6 mb-3">
            <label for="fecha2" class="form-label">Hasta<span class="required"> * </span>:</label>
            <input type="date" class="form-control" id="fecha2" name="fecha2">
        </div>
        <div class="col-md-12 mb-3">
            <label for="select-proveedor" class="form-label">Acreedor:</label>
            <select class="form-select" name="codigo_proveedor" id="select-proveedor"
                    data-placeholder="Elija un proveedor">
            </select>
        </div>
        <div class="col-md-12 text-center">
            <button class="btn btn-primary" onclick="listar(event)">Ver pagos</button>
        </div>
        <div class="col-md-12 mt-5" id="div_detalles"></div>
    </div>
</div>
<script>
    $(document).ready(function () {
        inicializarSelects();
    });

    function inicializarSelects() {
        var selectAcreedor = $('#select-proveedor');

        selectAcreedor.select2({
            theme: "bootstrap-5",
            width: $(this).data('width') ? $(this).data('width') : $(this).hasClass('w-100') ? '100%' : 'style',
            placeholder: $(this).data('placeholder'),
            allowClear: true,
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
    }

    function listar(e) {
        e.preventDefault();

        if ($('#fecha1').val() !== '' && $('#fecha2').val() !== '') {
            let fecha1 = $('#fecha1').val(),
                fecha2 = $('#fecha2').val(),
                proveedor = $('#select-proveedor').val();

            cargarPagos(fecha1, fecha2, proveedor);
        } else {
            Swal.fire({
                title: 'Rellene los campos obligatorios.',
                icon: 'error',
                confirmButtonText: 'Cerrar'
            });
        }
    }

    function cargarPagos(fecha1, fecha2, proveedor) {
        $.ajax({
            url: 'pedidos/cal_pagos.php',
            type: 'GET',
            data: {
                fecha1: fecha1,
                fecha2: fecha2,
                codigo_proveedor: proveedor
            },
            success: function (response) {
                // Cargar la respuesta dentro del div 'div_detalles'
                $('#div_detalles').html(response);
            }
        });
    }
</script>