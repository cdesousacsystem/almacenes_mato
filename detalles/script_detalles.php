<script>
    function completarDetalle(nuevo, id_articulo) {
        var editar = "";

        if (!nuevo) {
            editar = "_e";
        }

        // Limpiar los campos y el select si no hay un artículo seleccionado
        if (!id_articulo) {
            document.getElementById('id_articulo' + editar).value = '';
            document.getElementById('tipo_articulo' + editar).value = '';
            document.getElementById('descripcion_articulo' + editar).value = '';
            document.getElementById('coste_articulo' + editar).value = '0';
            document.getElementById('precio_articulo' + editar).value = '';
            configurarUnidadVenta(nuevo, 0);
            calcularMultiplicadorDetalle(nuevo);
            
            return; // Salir de la función si no hay un artículo seleccionado
        }

        // Realizar una petición AJAX para obtener los datos del artículo seleccionado
        $.ajax({
            url: 'articulos/acciones/obtener_detalle_articulo.php', // Cambia esta URL al endpoint que devuelve los datos del artículo
            type: 'GET',
            data: {
                id: id_articulo
            },
            dataType: 'json',
            success: function (articulo) {
                if (articulo) {
                    // Asignar los valores a los campos
                    document.getElementById('id_articulo' + editar).value = articulo.id_articulo || '';
                    document.getElementById('tipo_articulo' + editar).value = articulo.tipo || '';
                    document.getElementById('descripcion_articulo' + editar).value = articulo.descripcion1 || '';
                    document.getElementById('coste_articulo' + editar).value = articulo.precio_compra || '';
                    configurarUnidadVenta(nuevo, articulo.unidades_caja);
                    calcularMultiplicadorDetalle(nuevo);
                    var tarifa = document.getElementById('tarifa_activa' + editar).value;

                    // si precio de los pvp del 2 al 10 es 0 o null o undefined poner tarifa 1
                    articulo.pvp2 = parseFloat(articulo.pvp2).toFixed(2);

                    if (articulo['pvp' + tarifa] < 0.0000001 || articulo.pvp2 == null) {
                        tarifa = 1;
                    }

                    switch (tarifa) {
                        case '1':
                            document.getElementById('precio_articulo' + editar).value = articulo.pvp1 || '';
                            break;
                        case '2':
                            document.getElementById('precio_articulo' + editar).value = articulo.pvp2 || '';
                            break;
                        case '3':
                            document.getElementById('precio_articulo' + editar).value = articulo.pvp3 || '';
                            break;    
                        default:
                            document.getElementById('precio_articulo' + editar).value = articulo.pvp1 || '';
                            break;
                    }

                    let codigocliente = document.getElementById('select-cliente' + editar).value;
                    let fecha = document.getElementById('fecha' + editar).value;

                    // Al cambiar de artículo no se arrastra el descuento del anterior
                    document.getElementById('dto_articulo' + editar).value = '0';
                    recalcularImporteDetalle(nuevo);

                    // Descuento del cliente para este artículo (artículo > familia > general)
                    $.ajax({
                        url: 'detalles/acciones/obtener_descuento_cliente.php',
                        type: 'POST',
                        data: {
                            id_articulo: id_articulo,
                            id_cliente: codigocliente,
                            fecha: fecha
                        },
                        dataType: 'json',
                        success: function (data) {
                            // Si mientras tanto se ha elegido otro artículo, no se aplica
                            if (!data.success || document.getElementById('id_articulo' + editar).value != id_articulo) {
                                return;
                            }
                            if (data.dto) {
                                document.getElementById('dto_articulo' + editar).value = data.dto;
                            } else if (data.descuento_euros) {
                                var campoPrecio = document.getElementById('precio_articulo' + editar);
                                var precioConDescuento = Math.max(0, parseNumeroDetalle(campoPrecio.value) - parseFloat(data.descuento_euros));
                                campoPrecio.value = parseFloat(precioConDescuento.toFixed(4));
                            }
                            recalcularImporteDetalle(nuevo);
                        },
                    });

                    if ($('#tipo_documento').val() === 'albaran') {
                        document.getElementById('kilos_unidad').value = articulo.kilos_unidad || '0';
                    }

                    $('#cantidad_articulo_e').focus();
                }
            }
        });
    }

    function parseNumeroDetalle(value) {
        if (typeof value === 'string') {
            if (value.includes(',')) {
                value = value.replace(/\./g, '');
                value = value.replace(/,/g, '.');
            }
        }

        return parseFloat(value) || 0;
    }

    function manejarTeclaDetalle(event, nuevo) {
        if (event.key !== 'Enter' || event.isComposing || event.repeat) {
            return;
        }

        var $objetivo = $(event.target);
        if ($('.select2-container--open').length || $objetivo.is('button, textarea')) {
            return;
        }

        event.preventDefault();
        addDetalle(event, nuevo);
    }

    var detalleEnProceso = {
        nuevo: false,
        editar: false
    };

    function configurarUnidadVenta(nuevo, unidadesCaja) {
        var editar = nuevo ? "" : "_e";
        var selectUnidad = document.getElementById('unidad_venta' + editar);
        var unidadesCajaInput = document.getElementById('unidades_caja' + editar);

        if (!selectUnidad || !unidadesCajaInput) {
            return;
        }

        unidadesCaja = parseNumeroDetalle(unidadesCaja);
        unidadesCajaInput.value = unidadesCaja;

        var opcionCaja = selectUnidad.querySelector('option[value="caja"]');
        if (!opcionCaja) {
            return;
        }

        opcionCaja.disabled = unidadesCaja <= 0;

        if (unidadesCaja <= 0 && selectUnidad.value === 'caja') {
            selectUnidad.value = selectUnidad.querySelector('option:not([disabled])').value;
        }
    }

    function calcularMultiplicadorDetalle(nuevo) {
        var editar = nuevo ? "" : "_e";
        var selectUnidad = document.getElementById('unidad_venta' + editar);
        var unidadesCajaInput = document.getElementById('unidades_caja' + editar);
        var multiplicadorInput = document.getElementById('multiplicador' + editar);

        if (!selectUnidad || !multiplicadorInput) {
            return 1;
        }

        var unidadesCaja = unidadesCajaInput ? parseNumeroDetalle(unidadesCajaInput.value) : 0;
        var multiplicador = selectUnidad.value === 'caja' && unidadesCaja > 0 ? unidadesCaja : 1;
        multiplicadorInput.value = multiplicador;

        return multiplicador;
    }

    function recalcularImporteDetalle(nuevo) {
        var editar = nuevo ? "" : "_e";
        calcularMultiplicadorDetalle(nuevo);
        calcimp('cantidad_articulo' + editar, 'precio_articulo' + editar, 'dto_articulo' + editar, 'importe_articulo' + editar);
    }

    function obtenerMultiplicadorDesdeCantidad(cant) {
        var editar = cant.endsWith('_e') ? "_e" : "";
        var multiplicadorInput = document.getElementById('multiplicador' + editar);

        if (!multiplicadorInput) {
            return 1;
        }

        return parseNumeroDetalle(multiplicadorInput.value) || 1;
    }

    function calcimp(cant, precio, dto, importe) {
        // Obtener los elementos por su ID
        let cantidad = parseNumeroDetalle(document.getElementById(cant).value);
        let valorUnitario = parseNumeroDetalle(document.getElementById(precio).value);
        let multiplicador = obtenerMultiplicadorDesdeCantidad(cant);
        let editar = cant.endsWith('_e') ? '_e' : '';

        // Cálculo del importe con o sin descuento
        const valorBruto = (cantidad * multiplicador) * valorUnitario;
        const importeFinal = aplicarDescuentoArticulo(valorBruto, obtenerValorDetalle(dto));

        // Asignar el importe calculado al campo correspondiente
        document.getElementById(importe).value = importeFinal.toFixed(2); // Redondear a dos decimales
    }

    function aplicarDescuentoArticulo(importe, descuento) {
        importe = parseNumeroDetalle(importe);
        descuento = parseNumeroDetalle(descuento);

        return descuento !== 0 ? importe * (1 - descuento / 100) : importe;
    }

    function obtenerValorDetalle(id) {
        var elemento = document.getElementById(id);
        return elemento ? elemento.value : 0;
    }

    function suma2(nuevo) {
        var editar = "";

        if (!nuevo) {
            editar = "_e";
        }

        canti = parseNumeroDetalle(document.getElementById('cantidad_articulo' + editar).value);
        precio = parseNumeroDetalle(document.getElementById('precio_articulo' + editar).value);
        multiplicador = calcularMultiplicadorDetalle(nuevo);
        total = aplicarDescuentoArticulo(
            (canti * multiplicador) * precio,
            obtenerValorDetalle('dto_articulo' + editar)
        );

        document.getElementById('importe_articulo' + editar).value = total.toFixed(2);

    }

    async function addDetalle(e, nuevo) {
        e.preventDefault();

        var editar = "";
        var tipoDetalle = nuevo ? 'nuevo' : 'editar';

        if (!nuevo) {
            editar = "_e";
        }

        if (detalleEnProceso[tipoDetalle]) {
            return;
        }

        let id = $('#select-articulo' + editar).val();

        if (id == null) {
            id = $('#id_articulo' + editar).val();
        }

        let campos = [
            {nombre: 'ID del artículo', valor: id},
            {nombre: 'Nombre del artículo', valor: $('#descripcion_articulo' + editar).val()},
            {nombre: 'Unidad de venta', valor: $('#unidad_venta' + editar).val()},
            {nombre: 'Cantidad del artículo', valor: $('#cantidad_articulo' + editar).val()},
            {nombre: 'Coste del artículo', valor: $('#coste_articulo' + editar).val()},
            {nombre: 'Precio del artículo', valor: $('#precio_articulo' + editar).val()},
            {nombre: 'Descuento del artículo', valor: $('#dto_articulo' + editar).val() || 0},
            {nombre: 'Importe del artículo', valor: $('#importe_articulo' + editar).val()}
        ];

        let camposAComprobar = campos.filter(
            campo => campo.nombre !== 'ID del artículo' &&
                !campo.nombre.startsWith('Descuento ')
        );

        // si campo id articulo esta vacio poner el valor a 0
        if (!campos[0].valor) {
            campos[0].valor = 0;
        }

        let campoVacio = camposAComprobar.find(campo => !campo.valor);

        if (campoVacio) {
            Swal.fire({
                title: 'Rellene todos los campos.',
                icon: 'error',
                confirmButtonText: 'Cerrar'
            });
            return;
        }

        let idArticulo = campos[0].valor;
        let nomArticulo = campos[1].valor;
        let uniVenta = campos[2].valor;
        let cantArticulo = campos[3].valor;
        let costeArticulo = campos[4].valor;
        let precioArticulo = campos[5].valor;
        let dtoArticulo = campos[6].valor;
        let importeArticulo = campos[7].valor;

        if (String($('#tipo_articulo_e').val() || '').trim().toLowerCase() === 'lote') {
            detalleEnProceso[tipoDetalle] = true;
            $('#btn-add-detalle' + editar).prop('disabled', true);
            const modalDetalle = $('#btn-add-detalle' + editar).closest('.modal')[0] || document.body;

            const resultadoLote = await Swal.fire({
                target: modalDetalle,
                title: 'Lote de fabricacion',
                text: 'Introduzca el lote de fabricacion del articulo.',
                input: 'text',
                inputPlaceholder: 'Lote de fabricacion',
                returnFocus: false,
                showCancelButton: true,
                cancelButtonText: 'Cancelar',
                confirmButtonText: 'Aceptar',
                didOpen: function () {
                    const inputLote = Swal.getInput();
                    if (inputLote) {
                        inputLote.focus();
                    }
                },
                inputValidator: function (valor) {
                    if (!valor || !valor.trim()) {
                        return 'Debe introducir el lote de fabricacion.';
                    }

                    if ((nomArticulo + ' - LOTE: ' + valor.trim()).length > 255) {
                        return 'La descripcion con el lote no puede superar los 255 caracteres.';
                    }
                }
            });

            if (!resultadoLote.isConfirmed) {
                detalleEnProceso[tipoDetalle] = false;
                $('#btn-add-detalle' + editar).prop('disabled', false);
                return;
            }

            nomArticulo += ' - LOTE: ' + resultadoLote.value.trim();
        }

        let multiplicador = calcularMultiplicadorDetalle(nuevo);
        let cantidadCalculada = parseNumeroDetalle(cantArticulo) * multiplicador;
        let brutoCalculado = cantidadCalculada * parseNumeroDetalle(precioArticulo);
        let importeCalculado = aplicarDescuentoArticulo(brutoCalculado, dtoArticulo);

        var detalle = {
            id_articulo: idArticulo,
            descripcion: nomArticulo,
            uni_venta: uniVenta,
            cantidad: cantidadCalculada,
            coste: costeArticulo,
            precio: precioArticulo,
            dto: dtoArticulo,

            importe: importeCalculado.toFixed(2),
            multiplicador: multiplicador
        };

        detalleEnProceso[tipoDetalle] = true;
        $('#btn-add-detalle' + editar).prop('disabled', true);

        $.ajax({
            url: 'detalles/acciones/insertar_detalle.php',
            method: 'POST',
            data: {
                "detalle": JSON.stringify(detalle),
                "tipo": $('#tipo_documento').val(),
                "id": $('#id_documento').val(),
                "iva": $('#select-iva' + editar).val(),
                "almacen": $('#select-almacen_e').val(),
                "sub_almacen": $('#select-sub_almacen_e').val()
            },
            success: function (resp) {
                var response = JSON.parse(resp);

                if (response.success) {
                    if ($('#tipo_documento').val() === 'albaran') {
                        let pesoArticulo = parseFloat($('#kilos_unidad').val()) * detalle.cantidad;
                        let peso = parseFloat($('#peso_e').val());
                        $('#peso_e').val((peso + pesoArticulo).toFixed(2));
                    }

                    $('#select-articulo' + editar).val(null).trigger('change');
                    document.getElementById('id_articulo' + editar).value = '';
                    document.getElementById('tipo_articulo' + editar).value = '';
                    document.getElementById('descripcion_articulo' + editar).value = '';
                    document.getElementById('cantidad_articulo' + editar).value = '';
                    document.getElementById('coste_articulo' + editar).value = '0';
                    document.getElementById('precio_articulo' + editar).value = '';
                    document.getElementById('dto_articulo' + editar).value = '0';

                    document.getElementById('importe_articulo' + editar).value = '';
                    configurarUnidadVenta(nuevo, 0);
                    calcularMultiplicadorDetalle(nuevo);


                    renderDetalles2(nuevo, response.tabla, response.columna, response.columna2, response.id, true);
                    setTimeout(function () {
                        calcularTotales(false);
                    }, 500);
                } else {
                    Swal.fire({
                        title: 'Error al insertar línea.',
                        text: response.message,
                        icon: 'error',
                        confirmButtonText: 'Cerrar'
                    });
                }
            },
            complete: function () {
                detalleEnProceso[tipoDetalle] = false;
                $('#btn-add-detalle' + editar).prop('disabled', false);
            }
        });
    }

    function bloquearSelectDetallesSinDeshabilitar(selector, bloquear) {
        var $select = $(selector);

        // Un select deshabilitado no se incluye al serializar el formulario.
        $select.prop('disabled', false)
            .toggleClass('select-bloqueado-detalles', bloquear)
            .attr('aria-readonly', bloquear ? 'true' : null)
            .attr('data-bloqueado-detalles', bloquear ? 'true' : null)
            .off('.bloqueoDetalles');

        $select.each(function () {
            var $elemento = $(this);
            var instanciaSelect2 = $elemento.data('select2');
            var $contenedor = instanciaSelect2
                ? instanciaSelect2.$container
                : $elemento.next('.select2-container');

            $contenedor
                .css('pointer-events', bloquear ? 'none' : '')
                .attr('aria-disabled', bloquear ? 'true' : null);

            if (bloquear) {
                $elemento
                    .on('select2:opening.bloqueoDetalles', function (evento) {
                        evento.preventDefault();
                    })
                    .on('mousedown.bloqueoDetalles keydown.bloqueoDetalles', function (evento) {
                        evento.preventDefault();
                    });
            }
        });
    }

    function renderDetalles2(nuevo, tabla, columna, columna2, id, calcular) {
        var editar = "";

        var estado_para_detalles_e = document.getElementById('estado_para_detalles_e').value;

        if (!nuevo) {
            editar = "_e";
        }

        $.ajax({
            url: 'detalles/acciones/listar_detalles.php',
            method: 'POST',
            data: {
                "tabla": tabla,
                "columna": columna,
                "columna2": columna2,
                "id": id,
                "estado": estado_para_detalles_e
            },
            success: function (resp) {
                var response = JSON.parse(resp);

                if (response.success) {
                    var tieneLineas = typeof response.detalles === 'string' && response.detalles.trim() !== '';
                    if (tabla !== 'presupuestos_det') {
                        bloquearSelectDetallesSinDeshabilitar('#select-almacen_e', tieneLineas);
                        bloquearSelectDetallesSinDeshabilitar('#select-sub_almacen_e', tieneLineas);
                    }

                    $('#div_detalle' + editar).empty();
                    $('#div_detalle' + editar).append(response.detalles);
                    setTimeout(function () {
                        calcularTotales(false);
                        if (calcular) {
                            calcularTotalDocumento();
                        }
                    }, 500);
                }
            }
        });
    }

    function asignarEventosCalculo(index, subDetalle) {
        // Buscar la fila correspondiente por el índice
        var $fila;
        if (subDetalle) {
            $fila = $('#div_detalle_sub tr').eq(index);
        } else {
            $fila = $('#div_detalle_e tr').eq(index);
        }

        // Recoger los datos editados de la fila
        var detalle = {
            index: index,
            descripcion: $fila.find('td').eq(0).find('input').val(),
            cantidad: $fila.find('td').eq(1).find('input').val(),
            coste: $fila.find('td').eq(2).find('input').val(),
            precio: $fila.find('td').eq(3).find('input').val(),
            descuento: $fila.find('td').eq(4).find('input').val(),
            importe: $fila.find('td').eq(5).find('input').val()
        };

        // Función para convertir el valor a número
        function parseNumber(value) {
            if (typeof value === 'string') {
                value = value.replace(/\./g, ''); // Eliminar puntos de miles
                value = value.replace(/,/g, '.'); // Reemplazar comas por puntos decimales
            }
            return parseFloat(value) || 0;
        }

        var cantidad = detalle.cantidad;
        var precio = detalle.precio;
        var importe = aplicarDescuentoArticulo(cantidad * precio, detalle.descuento);

        // Actualizar el campo importe en la fila
        $fila.find('td').eq(5).find('input').val(importe.toFixed(2));
    }

    function saveDetalleEdicion(e, index, idDetalle) {
        e.preventDefault();

        var editar = "_e";
        var $fila = $('#div_detalle' + editar + ' tr').eq(index);

        // Recoger los datos editados de la fila
        var detalle = {
            descripcion: $fila.find('td').eq(0).find('input').val(),
            cantidad: $fila.find('td').eq(1).find('input').val(),
            coste: $fila.find('td').eq(2).find('input').val(),
            precio: $fila.find('td').eq(3).find('input').val(),
            descuento: $fila.find('td').eq(4).find('input').val(),
            importe: $fila.find('td').eq(5).find('input').val()
        };

        // Validar campos obligatorios
        if (!detalle.descripcion || !detalle.cantidad || !detalle.precio || !detalle.importe) {
            Swal.fire({
                title: 'Rellene los campos obligatorios',
                icon: 'error',
                confirmButtonText: 'Cerrar'
            });
            return;
        }

        // Enviar los datos al servidor para guardar la edición
        $.ajax({
            type: 'POST',
            url: 'detalles/acciones/editar_detalle.php',
            data: {
                "detalle": JSON.stringify(detalle),
                "tipo": $('#tipo_documento').val(),
                "id_detalle": idDetalle,
                "almacen": $('#select-almacen_e').val(),
                "sub_almacen": $('#select-sub_almacen_e').val()
            },
            success: function (resp) {
                var response = JSON.parse(resp);

                if (response.success) {
                    Swal.fire({
                        title: 'Línea editada correctamente.',
                        icon: 'success',
                        confirmButtonText: 'Cerrar'
                    });
                    setTimeout(function () {
                        renderDetalles2(false, response.tabla, response.columna, response.columna2, response.id, true);
                        calcularTotales(false);
                        Swal.close();
                    }, 1000);
                } else {
                    Swal.fire({
                        title: 'Error al editar línea.',
                        text: response.message,
                        icon: 'error',
                        confirmButtonText: 'Cerrar'
                    });
                }
            }
        });
    }

    //funcion para calcular Ttal Costes Total Valor Total beneficios Y Desglose iva
    function calcularTotales(nuevo) {
        if (nuevo) {
            nuevo = "";
        } else {
            nuevo = "_e";
        }

        var total_costo = 0;
        var total_valor = 0;
        var total_beneficio = 0;

        $('#div_detalle' + nuevo + ' tr').each(function () {
            // Intentar obtener la cantidad desde el texto de la celda
            // Obtener cantidad
            var cantidad = parseFloat($(this).find('td').eq(1).text()) || 0;
            if (!cantidad) {
                var inputCantidad = $(this).find('td').eq(1).find('input');
                if (inputCantidad.length) {
                    cantidad = parseFloat(inputCantidad.val()) || 0;
                }
            }
            // Obtener coste
            var coste = parseFloat($(this).find('td').eq(2).text()) || 0;
            if (!coste) {
                var inputCoste = $(this).find('td').eq(2).find('input');
                if (inputCoste.length) {
                    coste = parseFloat(inputCoste.val()) || 0;
                }
            }

            // Obtener precio
            var precio = parseFloat($(this).find('td').eq(3).text()) || 0;
            if (!precio) {
                var inputPrecio = $(this).find('td').eq(3).find('input');
                if (inputPrecio.length) {
                    precio = parseFloat(inputPrecio.val()) || 0;
                }
            }
            var descuento = parseFloat($(this).find('td').eq(4).text()) || 0;
            if (!descuento) {
                descuento = parseFloat($(this).find('td').eq(4).find('input').val()) || 0;
            }
            // Obtener importe
            var importe = parseFloat($(this).find('td').eq(5).text()) || 0;
            if (!importe) {
                var inputImporte = $(this).find('td').eq(5).find('input');
                if (inputImporte.length) {
                    importe = parseFloat(inputImporte.val()) || 0;
                }
            }

            total_costo += cantidad * coste;
            total_valor += importe;

            // Aplicar descuento y beneficio
            let precio_desc = aplicarDescuentoArticulo(precio, descuento);
            let beneficio_unitario = precio_desc - coste;

            total_beneficio += beneficio_unitario * cantidad;
        });

        document.getElementById('total_costo' + nuevo).value = total_costo.toFixed(2);
        document.getElementById('total_valor' + nuevo).value = total_valor.toFixed(2);
        document.getElementById('total_beneficio' + nuevo).value = total_beneficio.toFixed(2);
    }

    function calcularTotalDocumento() {
        $.ajax({
            url: 'detalles/acciones/calcular_total_documento.php',
            method: 'POST',
            data: {
                "tipo": $('#tipo_documento').val(),
                "id": $('#id_documento').val(),
                "iva": $('#select-iva_e').val(),
                "recargos": $('#porcentaje_recargos_e').length ? $('#porcentaje_recargos_e').val() : 0,
            },
            success: function (resp) {
                var response = JSON.parse(resp);

                var totalMateriales = response.total_materiales.toFixed(2);
                var totalDescuentos = response.total_descuentos.toFixed(2);
                var baseImponible = response.base_imponible.toFixed(2);
                var iva = response.iva.toFixed(2);
                var recargo = response.recargo.toFixed(2);
                var total = response.total.toFixed(2);

                document.getElementById('ma10_e').value = totalMateriales;
                document.getElementById('dto10_e').value = totalDescuentos;
                document.getElementById('base10_e').value = baseImponible;
                document.getElementById('tiva10_e').value = iva;
                document.getElementById('recargos_e').value = recargo;
                document.getElementById('tot10_e').value = total;

                if (typeof window.opener !== "undefined" && window.opener !== null) {
                    window.opener.refrescarTabla();
                }
            }
        });
    }

    function buscarDetallePorCodigoBarras(nuevo) {

        let editar = "";

        if (!nuevo) {
            editar = "_e";
        }
        var codigo = $('#cod_barra' + editar).val().trim();

        if (codigo) {
            $.ajax({
                url: 'articulos/acciones/buscar_articulos_por_codigo_barras.php',
                type: 'POST',
                data: {
                    codigo: codigo,
                    subalmacen: $('#select-sub_almacen' + editar).val() || 0
                },
                success: function (resp) {
                    const {data: articulos} = JSON.parse(resp);
                    const articulo = articulos.find(item => item.cod_barra === codigo);
                    if (articulo) {
                        completarDetalle(nuevo, articulo.id_articulo);
                    }

                    $('#cod_barra' + editar).val("");
                    $('#div_cod_barras').hide();
                }
            });
        }
    }

    function verArticulo(e, idArticulo) {
        if (idArticulo === null) {
            idArticulo = $('#select-articulo_e').val();
        }

        if (idArticulo !== null && idArticulo !== '') {
            sessionStorage.setItem('id_articulo', idArticulo);
            window.open('inicio.php?page=articulos/listado', '', 'toolbar=no,location=no,status=no,menubar=no,scrollbars=yes,resizable=yes,width=1200,height=800');
            sessionStorage.removeItem('id_articulo');
        } else {
            Swal.fire({
                title: '¡Error!',
                text: 'No hay artículo seleccionado',
                icon: 'error',
                confirmButtonText: 'Cerrar'
            });
        }
    }

    function comprobarDatosArticuloRapido(e) {
        e.preventDefault();

        var validado = true;

        if ($('#descripcion').val() === '') {
            validado = false;
        }

        if (validado) {
            guardarArticuloRapido();
        } else {
            Swal.fire({
                title: 'Rellene los campos obligatorios.',
                icon: 'error',
                confirmButtonText: 'Cerrar'
            });
        }
    }

    function guardarArticuloRapido() {
        $.ajax({
            url: 'articulos/acciones/crear_articulo_ventas.php',
            method: 'POST',
            data: {
                "descripcion": $('#descripcion').val(),
                "coste": $('#coste').val(),
                "pvp1": $('#pvp1').val(),
                "proveedor": $('#select-proveedor').val(),
            },
            success: function (resp) {
                var response = JSON.parse(resp);

                if (response.success) {
                    Swal.fire({
                        title: response.message,
                        icon: 'success',
                        confirmButtonText: 'Ok!'
                    });

                    document.getElementById('id_articulo_e').value = response.id_articulo || '';
                    document.getElementById('descripcion_articulo_e').value = response.descripcion || '';
                    document.getElementById('coste_articulo_e').value = response.coste || '';
                    document.getElementById('precio_articulo_e').value = response.precio || '';

                    setTimeout(function () {
                        Swal.close();
                        document.getElementById('cantidad_articulo_e').focus();
                    })
                } else {
                    Swal.fire({
                        title: response.title,
                        text: response.message,
                        icon: 'error',
                        confirmButtonText: 'Cerrar'
                    });
                }
            }
        });
    }

    function mostrarInputCodBarra(e) {
        e.preventDefault();
        $('#div_cod_barras').toggle();
    }

    function abrirFichaCliente(idCliente) {
        sessionStorage.setItem('id_cliente', idCliente);
        window.open('inicio.php?page=clientes/listado', '', 'toolbar=no,location=no,status=no,menubar=no,scrollbars=yes,resizable=yes,width=1300,height=800');
        sessionStorage.removeItem('id_cliente');
    }
</script>
