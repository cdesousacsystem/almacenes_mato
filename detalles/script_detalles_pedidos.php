<script>
    function completarDetallePedido(nuevo) {
        var editar = "";

        if (!nuevo) {
            editar = "_e";
        }

        var proveedor = $('#select-proveedor-2_e').val();
        const id_articulo = document.getElementById('select-articulo_e').value;

        if (!id_articulo) {
            document.getElementById('id_articulo_e').value = '';
            document.getElementById('descripcion_articulo_e').value = '';
            document.getElementById('coste_articulo_e').value = '0';
            document.getElementById('dto_articulo_e').value = '0';
            return;
        }

        if (proveedor == null) {
            Swal.fire({
                title: 'Debe seleccionar un proveedor primero',
                icon: 'error',
                confirmButtonText: 'Ok!'
            });

            $('#select-articulo_e').val(null).trigger('change');
            return;
        }

        $.ajax({
            url: 'articulos/acciones/obtener_detalle_articulo.php',
            type: 'GET',
            data: {
                id: id_articulo,
                pedido: 'si',
                proveedor: proveedor
            },
            dataType: 'json',
            success: function (articulo) {
                if (articulo) {
                    document.getElementById('id_articulo_e').value = articulo.id_articulo || '';
                    document.getElementById('descripcion_articulo_e').value = articulo.descripcion1 || '';
                    document.getElementById('coste_articulo_e').value = articulo.coste !== null ? articulo.coste : articulo.precio_compra;
                    document.getElementById('dto_articulo_e').value = articulo.dto || '0';

                    document.getElementById('cantidad_articulo_e').focus();
                }
            }
        });
    }

    function calcimp(cant, precio, dto, importe) {
        let cantidad = parseFloat(document.getElementById(cant).value) || 0;
        let descuento = parseFloat(document.getElementById(dto).value) || 0;
        let valorUnitario = parseFloat(document.getElementById(precio).value) || 0;

        const valorBruto = cantidad * valorUnitario;
        const importeFinal = descuento !== 0 ? valorBruto * (1 - descuento / 100) : valorBruto;

        document.getElementById(importe).value = importeFinal.toFixed(2);
    }

    function suma2(nuevo) {
        var editar = "";

        if (!nuevo) {
            editar = "_e";
        }

        var canti = parseInt(document.getElementById('cantidad_articulo_e').value) || 0;
        var coste = parseFloat(document.getElementById('coste_articulo_e').value) || 0;
        var descuento = parseFloat(document.getElementById('dto_articulo_e').value) || 0;
        var vdesc = (canti * coste) * (descuento / 100);
        var total = (canti * coste) - parseFloat(vdesc);

        document.getElementById('importe_articulo_e').value = total.toFixed(2);
    }

    function addDetalle(e, nuevo) {
        e.preventDefault();

        var editar = "";

        if (!nuevo) {
            editar = "_e";
        }

        let id = $('#select-articulo_e').val();

        if (id == null) {
            id = $('#id_articulo_e').val();
        }

        let campos = [
            {nombre: 'ID del articulo', valor: id},
            {nombre: 'Nombre del articulo', valor: $('#descripcion_articulo_e').val()},
            {nombre: 'Cantidad del articulo', valor: $('#cantidad_articulo_e').val()},
            {nombre: 'Coste del articulo', valor: $('#coste_articulo_e').val()},
            {nombre: 'Descuento del articulo', valor: $('#dto_articulo_e').val() || 0},
            {nombre: 'Importe del articulo', valor: $('#importe_articulo_e').val()}
        ];

        let camposAComprobar = campos.filter(
            campo => campo.nombre !== 'ID del articulo'
        );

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

        let costeArticulo = campos[3].valor;
        var detalle = {
            id_articulo: campos[0].valor,
            descripcion: campos[1].valor,
            cantidad: campos[2].valor,
            coste: costeArticulo,
            precio: costeArticulo,
            dto: campos[4].valor,
            importe: campos[5].valor
        };

        $.ajax({
            url: 'detalles/acciones/insertar_detalle.php',
            method: 'POST',
            data: {
                "detalle": JSON.stringify(detalle),
                "tipo": $('#tipo_documento').val(),
                "id": $('#id_documento').val(),
                "iva": $('#select-iva_e').val(),
                "sub_almacen": $('#select-sub_almacen_e').val()
            },
            success: function (resp) {
                var response = JSON.parse(resp);

                if (response.success) {
                    $('#select-articulo_e').val(null).trigger('change');
                    document.getElementById('id_articulo_e').value = '';
                    document.getElementById('descripcion_articulo_e').value = '';
                    document.getElementById('cantidad_articulo_e').value = '';
                    document.getElementById('coste_articulo_e').value = '0';
                    document.getElementById('dto_articulo_e').value = '0';
                    document.getElementById('importe_articulo_e').value = '';


                    renderDetalles2(response.id);
                } else {
                    Swal.fire({
                        title: 'Error al insertar linea.',
                        text: response.message,
                        icon: 'error',
                        confirmButtonText: 'Cerrar'
                    });
                }
            }
        });
    }

    function renderDetalles2(id) {
        var estado_para_detalles_e = document.getElementById('estado_para_detalles_e').value;

        let tipo = $('#tipo_documento').val();
        let tabla = "pedidos_det",
            columna = "id_pedido",
            columna2 = "id_pedido_det";

        if (tipo === 'albaran_pedido') {
            tabla = "albaranes_pedidos_det";
            columna = "id_albaran_pedido";
            columna2 = "id_albaranp_det";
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
                    $('#div_detalle_e').empty();
                    $('#div_detalle_e').append(response.detalles);
                    setTimeout(function () {
                        calcularTotalDocumento();
                    }, 500);
                }
            }
        });
    }

    function parseNumber(value) {
        if (typeof value === 'string') {
            if (value.indexOf(',') !== -1) {
                value = value.replace(/\./g, '');
                value = value.replace(/,/g, '.');
            }
        }
        return parseFloat(value) || 0;
    }

    function asignarEventosCalculo(index) {
        var $fila = $('#div_detalle_e tr').eq(index);

        var cantidad = parseNumber($fila.find('td').eq(1).find('input').val());
        var coste = parseNumber($fila.find('td').eq(2).find('input').val());
        var descuento = parseNumber($fila.find('td').eq(3).find('input').val());

        var importe = cantidad * coste;
        if (descuento > 0) {
            importe -= importe * (descuento / 100);
        }

        $fila.find('td').eq(4).find('input').val(importe.toFixed(2));
    }

    function saveDetalleEdicion(e, index, idDetalle) {
        e.preventDefault();

        var $fila = $('#div_detalle_e tr').eq(index);
        var coste = $fila.find('td').eq(2).find('input').val();

        var detalle = {
            descripcion: $fila.find('td').eq(0).find('input').val(),
            cantidad: $fila.find('td').eq(1).find('input').val(),
            coste: coste,
            precio: coste,
            descuento: $fila.find('td').eq(3).find('input').val(),
            importe: $fila.find('td').eq(4).find('input').val()
        };

        if (!detalle.descripcion || !detalle.cantidad || !detalle.coste || !detalle.importe) {
            Swal.fire({
                title: 'Rellene los campos obligatorios',
                icon: 'error',
                confirmButtonText: 'Cerrar'
            });
            return;
        }

        $.ajax({
            type: 'POST',
            url: 'detalles/acciones/editar_detalle.php',
            data: {
                "detalle": JSON.stringify(detalle),
                "tipo": $('#tipo_documento').val(),
                "id_detalle": idDetalle,
                "sub_almacen": $('#select-sub_almacen_e').val()
            },
            success: function (resp) {
                var response = JSON.parse(resp);

                if (response.success) {
                    Swal.fire({
                        title: 'Linea editada correctamente.',
                        icon: 'success',
                        confirmButtonText: 'Cerrar'
                    });
                    setTimeout(function () {
                        renderDetalles2(response.id);
                        Swal.close();
                    }, 1000);
                } else {
                    Swal.fire({
                        title: 'Error al editar linea.',
                        text: response.message,
                        icon: 'error',
                        confirmButtonText: 'Cerrar'
                    });
                }
            }
        });
    }

    function deleteDetalle(e, idDetalle, index, idPedido) {
        e.preventDefault();

        $.ajax({
            url: 'detalles/borrar_det.php',
            method: 'POST',
            data: {
                "id_detalle": idDetalle,
                "tipo": $('#tipo_documento').val(),
                "sub_almacen": $('#select-sub_almacen_e').val()
            },
            success: function (resp) {
                var response = JSON.parse(resp);

                if (response.success) {
                    renderDetalles2(idPedido || $('#id_documento').val());
                } else {
                    Swal.fire({
                        title: 'Error al borrar linea.',
                        text: response.message,
                        icon: 'error',
                        confirmButtonText: 'Cerrar'
                    });
                }
            }
        });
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
                title: 'Error',
                text: 'No hay articulo seleccionado',
                icon: 'error',
                confirmButtonText: 'Cerrar'
            });
        }
    }

    function calcularTotalDocumento() {
        $.ajax({
            url: 'detalles/acciones/calcular_total_documento.php',
            method: 'POST',
            data: {
                "tipo": $('#tipo_documento').val(),
                "id": $('#id_documento').val(),
                "iva": $('#select-iva_e').val()
            },
            success: function (resp) {
                var response = JSON.parse(resp);

                var totalMateriales = response.total_materiales.toFixed(2);
                var totalDescuentos = response.total_descuentos.toFixed(2);
                var baseImponible = response.base_imponible.toFixed(2);
                var iva = response.iva.toFixed(2);
                var total = response.total.toFixed(2);

                document.getElementById('ma10_e').value = totalMateriales;
                document.getElementById('dto10_e').value = totalDescuentos;
                document.getElementById('base10_e').value = baseImponible;
                document.getElementById('tiva10_e').value = iva;
                document.getElementById('tot10_e').value = total;

                if (typeof window.opener !== "undefined" && window.opener !== null) {
                    window.opener.refrescarTabla();
                }
            }
        });
    }
</script>
