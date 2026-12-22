<div class="card">
    <div class="card-body">
        <div style="display: flex; justify-content: space-between">
            <h5 class="card-title">Listado de artículos</h5>
            <?php if (comprobarPermiso('crear_articulo')):?>
                <button class="btn btn-success"
                        onclick="sessionStorage.setItem('nuevo_articulo', true);modalNuevoArticulo(false)"><i
                            class="fa-solid fa-plus"></i>&nbsp;Nuevo
                    artículo
                </button>
            <?php endif;?>
        </div>
        <h6 class="card-subtitle mb-2 text-body-secondary">Filtros</h6>
        <table id="tabla_articulos" class="table table-striped">
            <thead>
            <tr>
                <th>Código de barras</th>
                <th>Descripción</th>
                <th>PVP</th>
                <th>Ubicación</th>
                <th>Acciones</th>
            </tr>
            </thead>
        </table>
    </div>
</div>
<!-- Modal Crear Articulo-->
<div class="modal fade" id="modal_nuevo_articulo" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-fullscreen">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Gestión de artículos nuevos</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"
                        onclick="window.close()"></button>
            </div>
            <div class="modal-body" id="body_modal_nuevo_articulo">
            </div>
            <div class="modal-footer">
                <div class="w-100" style="display: flex; justify-content: space-between">
                    <button type="button" class="btn btn-danger" data-bs-dismiss="modal" onclick="window.close()"><i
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
<!-- Modal Editar Articulo-->
<div class="modal fade" id="modal_editar_articulo" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-fullscreen">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Editar artículo</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"
                        onclick="window.close()"></button>
            </div>
            <div class="modal-body" id="body_modal_editar_articulo">
            </div>
            <div class="modal-footer">
                <div class="w-100" style="display: flex; justify-content: space-between">
                    <button type="button" class="btn btn-danger" data-bs-dismiss="modal" onclick="window.close()"><i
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

<script>
    //VARIABLES NECESARIAS
    var table = $('#tabla_articulos');
    var proveedoresList = [];
    var proveedoresListEditar = [];

    //METODOS GENERALES
    $(document).ready(function () {
        iniciarTabla();
        const ultimoIdArticulo = sessionStorage.getItem('id_articulo');
        const nuevoArticulo = sessionStorage.getItem('nuevo_articulo');
        if (ultimoIdArticulo) {
            modalEditarArticulo(ultimoIdArticulo, true);
            sessionStorage.removeItem('id_articulo');
        }
        if (nuevoArticulo) {
            modalNuevoArticulo(true);
            sessionStorage.removeItem('nuevo_articulo');
        }
        sessionStorage.removeItem('id_articulo');
        sessionStorage.removeItem('nuevo_articulo');
    });

    function iniciarTabla() {
        <?php if (comprobarPermiso('borrar_articulo')):?>
            display = "";
        <?php else:?>
            display = "style=display:none";
        <?php endif;?>
        table.DataTable({
            "ajax": "articulos/acciones/listar_articulos.php",
            "columns": [
                {"data": "cod_barra"},
                {"data": "descripcion1"},
                {"data": "pvp1"},
                {"data": "ubicacion"},
                {
                    "data": "id_articulo",
                    "render": function (data, type, row, meta) {

                        let disabledCodigo = (!row.cod_barra || row.cod_barra.trim() === '') ? 'disabled' : '';
                        let onclickCodigo = (!row.cod_barra || row.cod_barra.trim() === '')
                            ? ''
                            : `onclick="imprimirCodigoBarra('${data}')"`;

                        return `
                        <div style="display: flex; justify-content: center; gap: 5px;">
                            <button class="btn btn-warning" onclick="modalEditarArticulo('${data}', false)">
                                <i class="fa-solid fa-pen-to-square"></i> Editar
                            </button>

                            <button class="btn btn-info" ${disabledCodigo} ${onclickCodigo}>
                                <i class="fa-solid fa-barcode"></i> Imprimir código
                            </button>

                            <button class="btn btn-danger" ${display} onclick="borrarArticulo('${data}')">
                                <i class="fa-solid fa-trash"></i> Borrar
                            </button>
                        </div>`;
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
        $('#tabla_articulos tbody').on('click', 'tr', function () {

            $(this).addClass('table-primary').siblings().removeClass('table-primary');

        });

        //doble click para editar aviso
        $('#tabla_articulos tbody').on('dblclick', 'tr', function () {
            const data = table.DataTable().row(this).data(); // Obtener los datos de la fila seleccionada
            id_articulo = data.id_articulo;
            modalEditarArticulo(id_articulo, false);
        });
    }

    function refrescarTabla() {
        table.DataTable().ajax.reload(null, false); // false = mantener la paginación
    }

    function inicializarSelects(nuevo, modal) {
        var editar = "";
        var idGama = "";
        var idFamilia = "";
        var idSubFamilia = "";

        if (!nuevo) {
            editar = "_e";
            idGama = $('#gama').val();
            idFamilia = $('#familia').val();
            idSubFamilia = $('#sub_familia').val();
        }
        var selectGama = $('#select-gama' + editar);
        var selectFamilia = $('#select-familia' + editar);
        var selectSubFamilia = $('#select-sub_familia' + editar);
        var selectProveedor = $('#select-proveedor' + editar);

        selectGama.select2({
            theme: "bootstrap-5",
            width: $(this).data('width') ? $(this).data('width') : $(this).hasClass('w-100') ? '100%' : 'style',
            placeholder: $(this).data('placeholder'),
            allowClear: true,
            dropdownParent: modal,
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
            dropdownParent: modal,
            ajax: {
                url: 'familias/acciones/select2_familias.php',
                dataType: 'json',
                delay: 250,
                data: function (params) {
                    let idGama = selectGama.val();
                    return {
                        q: params.term,
                        id_gama: idGama                   };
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
            dropdownParent: modal,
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

        selectProveedor.select2({
            theme: "bootstrap-5",
            width: $(this).data('width') ? $(this).data('width') : $(this).hasClass('w-100') ? '100%' : 'style',
            placeholder: $(this).data('placeholder'),
            allowClear: true,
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

        if (!nuevo) {
            // Cargar el valor inicial seleccionado
            $.ajax({
                url: 'gamas/acciones/get_gama_by_id.php',
                data: {id: idGama},
                dataType: 'json',
                success: function (data) {
                    // Crear una nueva opción si no existe
                    if (selectGama.find("option[value='" + data.id + "']").length) {
                        selectGama.val(data.id).trigger('change');
                    } else {
                        var newOption = new Option(data.text, data.id, true, true);
                        selectGama.append(newOption).trigger('change');
                    }
                    // Ejecutar la siguiente llamada AJAX después de completar la anterior para que los selects no se vacien unos a otros
                    $.ajax({
                        url: 'familias/acciones/get_familia_by_id.php',
                        data: {id: idFamilia},
                        dataType: 'json',
                        success: function (data) {
                            // Crear una nueva opción si no existe
                            if (selectFamilia.find("option[value='" + data.id + "']").length) {
                                selectFamilia.val(data.id).trigger('change');
                            } else {
                                var newOption = new Option(data.text, data.id, true, true);
                                selectFamilia.append(newOption).trigger('change');
                            }
                            // Ejecutar la siguiente llamada AJAX después de completar la anterior
                            $.ajax({
                                url: 'sub_familias/acciones/get_subfamilia_by_id.php',
                                data: {id: idSubFamilia},
                                dataType: 'json',
                                success: function (data) {
                                    // Crear una nueva opción si no existe
                                    if (selectSubFamilia.find("option[value='" + data.id + "']").length) {
                                        selectSubFamilia.val(data.id).trigger('change');
                                    } else {
                                        var newOption = new Option(data.text, data.id, true, true);
                                        selectSubFamilia.append(newOption).trigger('change');
                                    }
                                }
                            });
                        }
                    });
                }
            });
        }
    }

    function generarCodBarras(e, codigo) {
        e.preventDefault();

        if ($('#codigo_barra').val() === '') {
            $('#codigo_barra').val(codigo);
        }
    }

    function calCoste(nuevo) {
        let editar = "";

        if (!nuevo) {
            editar = "_e"
        }

        let coste = $('#coste' + editar).val();

        $('#pvp1' + editar).val(coste * (1 + $('#margen1' + editar).val() / 100));
        $('#pvp2' + editar).val(coste * (1 + $('#margen2' + editar).val() / 100));
        actualizarPvp3DesdeMargen(nuevo);
        $('#pvp4' + editar).val(coste * (1 + $('#margen4' + editar).val() / 100));
        $('#pvp5' + editar).val(coste * (1 + $('#margen5' + editar).val() / 100));
    }

    function calcPorcent(coste, pvp) {
        return ((pvp / coste) - 1) * 100;
    }

    // El PVP 3 se ve y se escribe con IVA (#pvp3 / #pvp3_e), pero lo que se guarda
    // es el precio sin IVA del campo oculto (#pvp3_sin_iva / #pvp3_sin_iva_e).
    // El margen 3 se calcula siempre sobre el precio sin IVA.
    function obtenerIvaArticulo(nuevo) {
        var iva = nuevo ? $('#select-iva').val() : $('#iva_e').val();
        return parseFloat(iva) || 0;
    }

    function actualizarPvp3DesdeMargen(nuevo) {
        var editar = nuevo ? '' : '_e';
        var coste = parseFloat($('#coste' + editar).val()) || 0;
        var margen = parseFloat($('#margen3' + editar).val()) || 0;
        var pvpSinIva = coste * (1 + margen / 100);

        $('#pvp3_sin_iva' + editar).val(pvpSinIva.toFixed(4));
        $('#pvp3' + editar).val((pvpSinIva * (1 + obtenerIvaArticulo(nuevo) / 100)).toFixed(2));
    }

    function actualizarPvp3DesdePvp(nuevo) {
        var editar = nuevo ? '' : '_e';
        var coste = parseFloat($('#coste' + editar).val()) || 0;
        var pvpConIva = parseFloat($('#pvp3' + editar).val()) || 0;
        var pvpSinIva = pvpConIva / (1 + obtenerIvaArticulo(nuevo) / 100);

        $('#pvp3_sin_iva' + editar).val(pvpSinIva.toFixed(4));
        if (coste > 0) {
            $('#margen3' + editar).val(calcPorcent(coste, pvpSinIva).toFixed(2));
        }
    }

    // Al cambiar el IVA se mantiene el precio sin IVA y se recalcula el que se muestra.
    function actualizarPvp3PorIva(nuevo) {
        var editar = nuevo ? '' : '_e';
        var pvpSinIva = parseFloat($('#pvp3_sin_iva' + editar).val());

        if (!isNaN(pvpSinIva)) {
            $('#pvp3' + editar).val((pvpSinIva * (1 + obtenerIvaArticulo(nuevo) / 100)).toFixed(2));
        }
    }

    function addProveedor(e, nuevo) {
        e.preventDefault();

        var editar = "";

        if (!nuevo) {
            editar = "_e";
        }

        var proveedorId = $('#select-proveedor' + editar).val();
        var proveedorNombre = $('#select-proveedor' + editar + ' option:selected').text();
        var coste = $('#coste_prov' + editar).val();
        var porDefecto = $('#defecto' + editar).is(':checked') ? 's' : 'n';

        if (!proveedorId || !coste) {
            Swal.fire({
                title: 'Debe seleccionar un proveedor y especificar un coste.',
                icon: 'error',
                confirmButtonText: 'Cerrar'
            });
            return;
        }

        // El buscador devuelve también el nombre y el número del proveedor por separado
        var datosSelect = $('#select-proveedor' + editar).select2('data')[0] || {};

        var proveedor = {
            id: proveedorId,
            nombre: proveedorNombre,
            nombre_proveedor: datosSelect.nombre !== undefined ? datosSelect.nombre : proveedorNombre,
            numero: datosSelect.numero !== undefined ? datosSelect.numero : '',
            coste: coste,
            defecto: porDefecto
        };

        if (nuevo) {
            proveedoresList.push(proveedor);
        } else {
            proveedoresListEditar.push(proveedor);
        }
        renderProveedores(nuevo);

        $('#select-proveedor' + editar).val(null).trigger('change');
        $('#coste_prov' + editar).val('');
        $('#defecto' + editar).prop('checked', false);
    }

    function renderProveedores(nuevo) {
        var editar = "";

        if (!nuevo) {
            editar = "_e";
        }

        $('#div_proveedores' + editar).empty();
        const proveedoresData = [];

        if (nuevo) {
            proveedoresList.forEach(function (proveedor, index) {
                $('#div_proveedores' + editar).append(`
                    <tr id="proveedor-${index}">
                        <td>${proveedor.nombre}</td>
                        <td>${proveedor.coste}</td>
                        <td>
                            <button class="btn btn-danger" onclick="removeProveedor(${index}, true)"><i class="fa fa-trash"></i></button>
                        </div>
                    </tr>
                `);
                proveedoresData.push(proveedor);
            });
        } else {
            proveedoresListEditar.forEach(function (proveedor, index) {
                $('#div_proveedores' + editar).append(`
                    <tr id="proveedor-${index}">
                        <td>${proveedor.nombre}</td>
                        <td>${proveedor.coste}</td>
                        <td>
                            <?php if (comprobarPermiso('editar_articulo')):?>
                                <button class="btn btn-danger" onclick="removeProveedor(${index}, false)"><i class="fa fa-trash"></i></button>
                            <?php endif;?>
                        </div>
                    </tr>
                `);
                proveedoresData.push(proveedor);
            });
        }

        $('input[name="proveedores"]').val(JSON.stringify(proveedoresData));
        actualizarFabricante(nuevo);
    }

    // Fabricante y Referencia fabricante (Datos generales) = nombre y número del proveedor del artículo:
    // el marcado "por defecto" y, si no hay, el primero que se asignó.
    function actualizarFabricante(nuevo) {
        var editar = nuevo ? '' : '_e';
        var lista = nuevo ? proveedoresList : proveedoresListEditar;
        var proveedor = lista.find(function (p) { return p.defecto === 's'; }) || lista[0];

        // Los que vienen de la base de datos traen el nombre en "nombre"; los añadidos ahora, en "nombre_proveedor"
        $('#fabricante' + editar).val(proveedor ? (proveedor.nombre_proveedor !== undefined ? proveedor.nombre_proveedor : proveedor.nombre) : '');
        $('#ref_fabricante' + editar).val(proveedor ? (proveedor.numero || '') : '');
    }

    window.removeProveedor = function (index, nuevo) {
        if (nuevo) {
            proveedoresList.splice(index, 1);
        } else {
            proveedoresListEditar.splice(index, 1);
        }
        renderProveedores(nuevo);
    }

    function comprobarDatos(e, nuevo) {
        e.preventDefault();

        var editar = "";

        if (!nuevo) {
            editar = "_e";
        }

        var validado = true;

        if ($('#descripcion' + editar).val() === '') {
            validado = false;
        }

        if ($('#margen1' + editar).val() === '') {
            validado = false;
        }

        if ($('#pvp1' + editar).val() === '') {
            validado = false;
        }

        if (validado) {
            if (nuevo) {
                guardarArticulo();
            } else {
                editarArticulo();
            }
        } else {
            Swal.fire({
                title: 'Rellene los campos obligatorios.',
                icon: 'error',
                confirmButtonText: 'Cerrar'
            });
        }
    }

    //METODOS PARA CREAR ARTICULO
    function modalNuevoArticulo(ventana) {
        proveedoresList = [];

        var modal = $('#modal_nuevo_articulo');

        $.ajax({
            url: 'articulos/body_crear_articulo.php',
            method: 'POST',
            success: function (resp) {
                if (ventana) {
                    // Cargar la respuesta HTML en el cuerpo del modal
                    $('#body_modal_nuevo_articulo').html(resp);
                    // Mostrar el modal
                    modal.modal('show');
                } else {
                    window.open('inicio.php?page=articulos/listado', '', 'toolbar=no,location=no,status=no,menubar=no,scrollbars=yes,resizable=yes,width=1200,height=800');
                    sessionStorage.removeItem('nuevo_articulo');
                }
                inicializarSelects(true, modal);

                document.getElementById('img_articulo').addEventListener('change', function (event) {
                    var divImagen = document.getElementById('div_imagen');
                    divImagen.innerHTML = ''; // Limpiar el contenido anterior

                    var file = event.target.files[0];
                    if (file) {
                        var reader = new FileReader();
                        reader.onload = function (e) {
                            var img = document.createElement('img');
                            img.src = e.target.result;
                            img.alt = 'Imagen subida';
                            img.style.maxWidth = '100%';
                            img.style.maxHeight = '320px';
                            divImagen.appendChild(img);
                        };
                        reader.readAsDataURL(file);
                    }
                });
            }
        });
    }

    function guardarArticulo() {
        // Obtener el formulario
        var form = document.getElementById('form_crear_articulo');

        // Crear un nuevo objeto FormData
        var formData = new FormData(form);

        $.ajax({
            url: 'articulos/acciones/crear_articulo.php',
            method: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function (resp) {
                var response = JSON.parse(resp);

                if (response.success) {
                    var ultimoId = response.ultimoId;


                    $('#modal_nuevo_articulo').modal('hide');

                    modalEditarArticulo(ultimoId);

                    Swal.fire({
                        title: '¡Artículo creado correctamente!',
                        icon: 'success',
                        confirmButtonText: 'Ok!'
                    });
                } else {
                    Swal.fire({
                        title: 'Error',
                        icon: 'error',
                        confirmButtonText: 'Cerrar'
                    });
                }

                setTimeout(function () {
                    Swal.close();
                    if (typeof window.opener !== "undefined" && window.opener !== null) {
                        window.opener.refrescarTabla();
                        refrescarTabla();
                    }
                }, 1500);
            }
        });
    }

    //METODOS PARA EDITAR ARTICULO
    function modalEditarArticulo(id, ventana) {
        proveedoresListEditar = [];

        var modal = $('#modal_editar_articulo');

        $.ajax({
            url: 'articulos/body_editar_articulo.php',
            method: 'POST',
            data: {
                "id_articulo": id,
            },
            success: function (response) {
                // Parsear la respuesta JSON
                var resp = JSON.parse(response);
                if (ventana) {
                    // Cargar la respuesta HTML en el cuerpo del modal
                    $('#body_modal_editar_articulo').html(resp.htmlContent);

                    // Mostrar el modal
                    modal.modal('show');
                } else {
                    sessionStorage.setItem('id_articulo', id);
                    window.open('inicio.php?page=articulos/listado', '', 'toolbar=no,location=no,status=no,menubar=no,scrollbars=yes,resizable=yes,width=1200,height=800');
                    sessionStorage.removeItem('id_articulo');
                }


                // Ahora puedes usar la variable 'resp.proveedores' en tu código JavaScript
                var proveedores = resp.proveedores;

                // Procesar los proveedores (aquí puedes agregar tu lógica)
                proveedores.forEach(function (proveedor) {
                    var itemProveedor = {
                        id: proveedor.id,
                        nombre: proveedor.nombre,
                        coste: proveedor.coste,
                        defecto: proveedor.defecto
                    };

                    proveedoresListEditar.push(proveedor);
                });

                renderProveedores(false);

                inicializarSelects(false, modal);

                document.getElementById('img_articulo_e').addEventListener('change', function (event) {
                    var divImagen = document.getElementById('div_imagen_e');
                    divImagen.innerHTML = ''; // Limpiar el contenido anterior

                    var file = event.target.files[0];
                    if (file) {
                        $('#imagen_articulo').hide();
                        var reader = new FileReader();
                        reader.onload = function (e) {
                            var img = document.createElement('img');
                            img.src = e.target.result;
                            img.alt = 'Imagen subida';
                            img.style.maxWidth = '100%';
                            img.style.maxHeight = '320px';
                            divImagen.appendChild(img);
                        };
                        reader.readAsDataURL(file);
                    }
                });

            }
        });
    }

    function deleteFile(e, urlArchivo, idArticulo) {
        e.preventDefault();

        $.ajax({
            url: 'articulos/acciones/borrar_archivo.php',
            type: 'POST',
            data: {'urlArchivo': urlArchivo},
            success: function (response) {
                // Convertir la respuesta JSON en un objeto JavaScript
                var data = JSON.parse(response);

                // Verificar si la operación fue exitosa
                if (data.success) {
                    // Mostrar un mensaje de éxito
                    Swal.fire({
                        title: data.message,
                        icon: 'success',
                        confirmButtonText: 'Ok!'
                    });
                    setTimeout(function () {
                        $('#modal_editar_articulo').modal('hide');

                        // Esperar a que el modal termine de cerrarse y luego abrirlo de nuevo con el nuevo contenido
                        $('#modal_editar_articulo').on('hidden.bs.modal', function () {
                            modalEditarArticulo(idArticulo, true); // Abre el modal con el contenido cambiado
                            $(this).off('hidden.bs.modal'); // Desactiva el evento para que no se dispare cada vez que cierres el modal
                        });
                        Swal.close();
                    }, 1500);
                } else {
                    // Mostrar un mensaje de error
                    Swal.fire({
                        title: data.message,
                        icon: 'error',
                        confirmButtonText: 'Ok!'
                    });
                }

            },
            error: function () {
                // Mostrar un mensaje de error si ocurre un problema al borrar el archivo
                Swal.fire({
                    title: 'Se produjo un error al intentar borrar el archivo.',
                    icon: 'error',
                    confirmButtonText: 'Ok!'
                });
            }
        });
    }

    function editarArticulo() {
        // Obtener el formulario
        var form = document.getElementById('form_editar_articulo');

        // Crear un nuevo objeto FormData
        var formData = new FormData(form);

        $.ajax({
            url: 'articulos/acciones/editar_articulo.php',
            method: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function (resp) {
                var data = JSON.parse(resp);

                Swal.fire({
                    title: '¡Artículo actualizado correctamente!',
                    icon: 'success',
                    confirmButtonText: 'Ok!'
                });

                setTimeout(function () {
                    $('#modal_editar_articulo').modal('hide');

                    // Esperar a que el modal termine de cerrarse y luego abrirlo de nuevo con el nuevo contenido
                    $('#modal_editar_articulo').on('hidden.bs.modal', function () {
                        modalEditarArticulo(data.id_articulo, true); // Abre el modal con el contenido cambiado
                        $(this).off('hidden.bs.modal'); // Desactiva el evento para que no se dispare cada vez que cierres el modal
                    });
                    //actualizamos cualquier ventana del navegador que tenga la pagina aviso listado abierta.
                    if (typeof window.opener !== "undefined" && window.opener !== null) {
                        window.opener.refrescarTabla();
                    }
                    Swal.close();
                }, 1500);
            }
        });
    }

    function borrarArticulo(id) {
        Swal.fire({
            title: "¿Está seguro de que desea borrar el articulo?",
            showCancelButton: true,
            cancelButtonText: "No",
            confirmButtonText: "Sí",
            icon: "warning"
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: 'articulos/acciones/borrar_articulo.php',
                    method: 'POST',
                    data: {
                        "id_articulo": id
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

    function imprimirCodigoBarra(id) {
        window.open('articulos/impresion_codigos.php?id_articulo=' + id, '', 'toolbar=no,location=no,status=no,menubar=no,scrollbars=yes,resizable=yes,width=600,height=600');
    }
</script>