<!DOCTYPE html>
<html lang="es">
<head>
    <link rel="icon" href="../img/logo-c-system.png" type="image/png">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="../includes/style.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <link rel="stylesheet" href="../assets/fontawesome/css/all.min.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- SweetAlert -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.12.0/dist/sweetalert2.all.min.js"></script>
    <!-- Select2 -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2@4.0.13/dist/css/select2.min.css" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" />
    <script src="https://cdn.jsdelivr.net/npm/select2@4.0.13/dist/js/select2.full.min.js"></script>
    <title>Control de Stock</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            padding: 0 !important;
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
            background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #e2e8f0;
        }

        .container_mobile {
            width: 100%;
            max-width: 500px;
            background: #1e293b;
            border-radius: 16px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.5);
            overflow: hidden;
            display: flex;
            flex-direction: column;
            height: 100vh;
            max-height: 800px;
        }

        .header {
            background: linear-gradient(135deg, #e24854 0%, #ba3c46 100%);
            padding: 20px;
            text-align: center;
            border-bottom: 2px solid #ba3c46;
        }

        .header h1 {
            font-size: 24px;
            font-weight: 700;
            letter-spacing: -0.5px;
        }

        .content {
            flex: 1;
            display: flex;
            flex-direction: column;
            overflow: hidden;
        }

        .barcode-section {
            padding: 16px;
            border-bottom: 1px solid #334155;
        }

        .barcode-section label {
            display: block;
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
            color: #94a3b8;
            margin-bottom: 8px;
            letter-spacing: 0.5px;
        }

        .barcode-input {
            width: 100%;
            padding: 12px 14px;
            border: 2px solid #475569;
            border-radius: 8px;
            background: #0f172a;
            color: #e2e8f0;
            font-size: 16px;
            transition: all 0.3s ease;
        }

        .barcode-input:focus {
            outline: none;
            border-color: #e24854;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
        }

        .icon-btn {
            width: 32px;
            height: 32px;
            border: none;
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.2s ease;
            vertical-align: middle;
            padding: 0;
        }

        .icon-btn i {
            color: #fff; /* icono blanco */
            pointer-events: none;
        }

        /* Botón tipo información */
        .icon-btn.info {
            background-color: #3b82f6; /* azul */
        }

        .icon-btn.info:hover {
            box-shadow: 0 0 6px rgba(59, 130, 246, 0.6);
        }

        /* Botón tipo alerta */
        .icon-btn.danger {
            background-color: #dc2626; /* rojo */
        }

        .icon-btn.danger:hover {
            box-shadow: 0 0 6px rgba(220, 38, 38, 0.6);
        }

        /* Popover estilo oscuro, para integrarse con tu fondo */
        .popover {
            font-size: 13px;
            background-color: #1e293b;
            border: 1px solid #475569;
            color: #e2e8f0;
        }

        .popover .popover-body {
            color: #e2e8f0;
        }

        .popover.bs-popover-end > .popover-arrow::before {
            border-right-color: #475569;
        }

        .list-section {
            flex: 1;
            overflow-y: auto;
            padding: 12px;
            border-bottom: 1px solid #334155;
        }

        .list-section::-webkit-scrollbar {
            width: 6px;
        }

        .list-section::-webkit-scrollbar-track {
            background: transparent;
        }

        .list-section::-webkit-scrollbar-thumb {
            background: #475569;
            border-radius: 3px;
        }

        .stock-item {
            background: #0f172a;
            border: 1px solid #334155;
            border-radius: 8px;
            padding: 12px;
            margin-bottom: 8px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            animation: slideIn 0.3s ease;
        }

        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .stock-item-info {
            flex: 1;
        }

        .stock-item-barcode {
            font-size: 13px;
            color: #94a3b8;
            margin-bottom: 4px;
            font-family: 'Courier New', monospace;
        }

        .stock-item-quantity {
            font-size: 18px;
            font-weight: 700;
            color: #3b82f6;
        }

        .stock-item-delete {
            background: #ef4444;
            color: white;
            border: none;
            border-radius: 6px;
            padding: 8px 12px;
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s ease;
            margin-left: 8px;
        }

        .stock-item-delete:active {
            background: #dc2626;
            transform: scale(0.95);
        }

        .empty-state {
            text-align: center;
            padding: 24px;
            color: #64748b;
            font-size: 14px;
        }

        .numeric-pad {
            padding: 12px;
            border-bottom: 1px solid #334155;
        }

        .numeric-pad-label {
            font-size: 11px;
            font-weight: 600;
            text-transform: uppercase;
            color: #94a3b8;
            margin-bottom: 8px;
            letter-spacing: 0.5px;
        }

        .quantity-display {
            background: #0f172a;
            border: 2px solid #334155;
            border-radius: 8px;
            padding: 12px;
            text-align: center;
            font-size: 24px;
            font-weight: 700;
            color: #3b82f6;
            margin-bottom: 8px;
            font-family: 'Courier New', monospace;
            min-height: 44px;
        }

        .pad-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 6px;
            margin-bottom: 6px;
        }

        .pad-button {
            background: #334155;
            color: #e2e8f0;
            border: none;
            border-radius: 8px;
            padding: 12px;
            font-size: 18px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s ease;
            active: bold;
        }

        .pad-button:active {
            background: #475569;
            transform: scale(0.95);
        }

        .pad-button.delete {
            background: #ef4444;
            grid-column: 1 / 2;
        }

        .pad-button.delete:active {
            background: #dc2626;
        }

        .pad-button.zero {
            grid-column: 2 / 3;
        }

        .pad-button.confirm {
            background: #10b981;
            grid-column: 3 / 4;
        }

        .pad-button.confirm:active {
            background: #059669;
        }

        .action-buttons {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
            padding: 16px;
            border-top: 1px solid #334155;
        }

        .btn {
            padding: 14px 16px;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .btn-add {
            background: #3b82f6;
            color: white;
        }

        .btn-add:active {
            background: #1e40af;
            transform: scale(0.95);
        }

        .btn-generate {
            background: #10b981;
            color: white;
            grid-column: 1 / -1;
        }

        .btn-generate:active {
            background: #059669;
            transform: scale(0.95);
        }

        .btn:disabled {
            opacity: 0.5;
            cursor: not-allowed;
        }

        @media (max-height: 600px) {
            .list-section {
                flex: 0.5;
            }

            .numeric-pad {
                padding: 8px;
            }
        }
    </style>
</head>
<body>
<div class="container_mobile">
    <div class="header">
        <h1>Control de Stock</h1>
    </div>

    <div class="content">
        <div class="barcode-section">
            <label for="barcode">Código de Barras&nbsp;
                <button id="tooltip_articulo" type="button" class="icon-btn info" data-bs-toggle="popover"
                        data-bs-placement="right" data-bs-container="body" style="display: none;">
                    <i class="fa-solid fa-info fa-xs" style="margin-right: 2%;"></i>
                </button>
                <button id="tooltip_crear" type="button" class="icon-btn danger" data-bs-toggle="popover"
                        data-bs-placement="right" data-bs-container="body" data-bs-html="true" style="display: none;">
                    <i class="fa-solid fa-exclamation fa-xs" style="margin-right: 2%;"></i>
                </button>
            </label>

            <input type="text" id="barcode" class="barcode-input" placeholder="Escanear código..." autocomplete="off">
        </div>

        <div class="list-section" id="listSection">
            <div class="empty-state">Sin artículos agregados</div>
        </div>

        <div class="numeric-pad">
            <div class="numeric-pad-label">Cantidad</div>
            <div class="quantity-display" id="quantityDisplay">0</div>
            <div class="pad-grid">
                <button class="pad-button">1</button>
                <button class="pad-button">2</button>
                <button class="pad-button">3</button>
                <button class="pad-button">4</button>
                <button class="pad-button">5</button>
                <button class="pad-button">6</button>
                <button class="pad-button">7</button>
                <button class="pad-button">8</button>
                <button class="pad-button">9</button>
                <button class="pad-button delete">⌫</button>
                <button class="pad-button zero">0</button>
                <button class="pad-button confirm">✓</button>
            </div>
        </div>

        <div class="action-buttons">
            <button class="btn btn-generate" id="generateBtn">Generar Cambios</button>
        </div>
    </div>
</div>
<!-- Modal Crear Articulo-->
<div class="modal fade" id="modal_nuevo_articulo" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Crear artículo</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="body_modal_nuevo_articulo">
            </div>
            <div class="modal-footer">
                <div class="w-100" style="display: flex; justify-content: space-between">
                    <button type="button" class="btn btn-danger" data-bs-dismiss="modal"><i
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

<script>
    let currentQuantity = 0;
    let currentBarcode = '';
    const popoverTriggerList = document.querySelectorAll('[data-bs-toggle="popover"]')
    const popoverList = [...popoverTriggerList].map(popoverTriggerEl => new bootstrap.Popover(popoverTriggerEl))

    const barcodeInput = document.getElementById('barcode');
    const quantityDisplay = document.getElementById('quantityDisplay');
    const listSection = document.getElementById('listSection');
    const generateBtn = document.getElementById('generateBtn');
    const padButtons = document.querySelectorAll('.pad-button');

    $(document).ready(function () {
        renderStockList();
    });

    // Numeric pad functionality
    padButtons.forEach(button => {
        button.addEventListener('click', () => {
            if (button.textContent === '⌫') {
                currentQuantity = Math.floor(currentQuantity / 10);
            } else if (button.textContent === '✓') {
                confirmQuantity();
            } else if (button.textContent !== '') {
                const digit = parseInt(button.textContent);
                if (currentQuantity < 999) {
                    currentQuantity = currentQuantity * 10 + digit;
                }
            }
            updateQuantityDisplay();
        });
    });

    // Barcode input handling
    barcodeInput.addEventListener('keypress', (e) => {
        if (e.key === 'Enter') {
            e.preventDefault();
            currentBarcode = barcodeInput.value.trim();
            if (currentBarcode) {
                barcodeInput.focus();
                currentQuantity = 0;
                comprobarArticulo();
                updateQuantityDisplay();
            }
        }
    });

    function comprobarArticulo() {
        $.ajax({
            url: '../articulos/acciones/comprobar_articulo_existente.php',
            method: 'POST',
            data: {codigo: currentBarcode},
            success: function (resp) {
                let data = JSON.parse(resp);

                $('#tooltip_articulo').hide();
                $('#tooltip_crear').hide();

                $('[data-bs-toggle="popover"]').popover('dispose');

                if (data.existe) {
                    $('#tooltip_articulo')
                        .attr('data-bs-content', 'Artículo encontrado:<br><strong>' + data.articulo + '</strong>')
                        .show();
                } else {
                    let mensaje = `
                    No existe un artículo con ese código.<br>
                    Puede crear uno <a href="#" class="crear-articulo-link text-decoration-underline text-primary">aquí</a>.
                `;
                    $('#tooltip_crear')
                        .attr('data-bs-content', mensaje)
                        .show();
                }

                $('[data-bs-toggle="popover"]').popover({
                    html: true,
                    trigger: 'click',
                    container: 'body'
                });
            }
        });
    }

    // Escucha clics en el enlace del popover aunque se genere dinámicamente
    $(document).on('click', '.crear-articulo-link', function (e) {
        e.preventDefault(); // evita que el enlace recargue o cambie el foco
        if (typeof currentBarcode !== 'undefined') {
            modalNuevoArticulo(currentBarcode);
        } else {
            console.warn('currentBarcode no está definido');
        }
        // Cierra el popover después de abrir el modal (opcional)
        $('[data-bs-toggle="popover"]').popover('hide');
    });

    // Generate button functionality
    generateBtn.addEventListener('click', () => {
        generateChanges();
    });

    function confirmQuantity() {
        if (currentBarcode && currentQuantity > 0) {
            addStockItem();
        }
    }

    function updateQuantityDisplay() {
        quantityDisplay.textContent = currentQuantity.toString() || '0';
    }

    function addStockItem() {
        const item = {
            barcode: currentBarcode,
            quantity: currentQuantity
        };

        $.ajax({
            url: 'acciones/insertar_linea.php',
            method: 'POST',
            data: {
                "item": JSON.stringify(item)
            },
            success: function (resp) {
                var response = JSON.parse(resp);

                if (response.success) {
                    renderStockList();
                    barcodeInput.value = '';
                    currentBarcode = '';
                    currentQuantity = 0;
                    updateQuantityDisplay();
                    barcodeInput.focus();
                    $('#tooltip_articulo').hide();
                    $('#tooltip_crear').hide();
                } else {
                    Swal.fire({
                        title: 'Error al insertar línea.',
                        icon: 'error',
                        confirmButtonText: 'Cerrar'
                    });
                }
            }
        });
    }

    function deleteStockItem(id) {
        $.ajax({
            url: 'acciones/borrar_linea.php',
            method: 'POST',
            data: {
                "id": id
            },
            success: function (resp) {
                var data = JSON.parse(resp);

                if (data.success) {
                    renderStockList();
                } else {
                    Swal.fire({
                        title: 'Error al borrar la linea',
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

    function renderStockList() {
        $.ajax({
            url: 'acciones/listar_lineas.php',
            method: 'POST',
            success: function (resp) {
                var response = JSON.parse(resp);

                listSection.innerHTML = response.html
            }
        });
    }

    function deleteFromUI(id) {
        deleteStockItem(id);
    }

    function generateChanges() {
        $.ajax({
            url: 'acciones/generar_cambios.php',
            method: 'POST',
            success: function (resp) {
                var response = JSON.parse(resp);

                Swal.fire({
                    title: 'Cambios generados correctamente',
                    text: 'Artículos realizados: ' + response.articulos_realizados + ', artículos no encontrados: ' + response.articulos_no_encontrados,
                    icon: 'success',
                    confirmButtonText: 'Cerrar'
                });

                renderStockList();
                barcodeInput.value = '';
                currentBarcode = '';
                currentQuantity = 0;
                updateQuantityDisplay();
                barcodeInput.focus();
                $('#tooltip_articulo').hide();
                $('#tooltip_crear').hide();
            }
        });
    }

    // Initial focus on barcode input
    barcodeInput.focus();

    //Crear artículo rápido
    function modalNuevoArticulo(codigoBarras) {
        var modal = $('#modal_nuevo_articulo');

        $.ajax({
            url: '../articulos/body_crear_articulo_rapido.php',
            method: 'POST',
            data: {'codigo_barras': codigoBarras},
            success: function (resp) {
                // Cargar la respuesta HTML en el cuerpo del modal
                $('#body_modal_nuevo_articulo').html(resp);
                // Mostrar el modal
                modal.modal('show');

                $('#select-articulo').select2({
                    theme: "bootstrap-5",
                    width: $(this).data('width') ? $(this).data('width') : $(this).hasClass('w-100') ? '100%' : 'style',
                    placeholder: $(this).data('placeholder'),
                    allowClear: true,
                    dropdownParent: modal,
                    ajax: {
                        url: '../articulos/acciones/select2_articulos.php',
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
        });
    }

    function asignarCodigo(idArticulo) {
        Swal.fire({
            title: "¿Desea asignarle este código de barras a este artículo?",
            showCancelButton: true,
            cancelButtonText: "No",
            confirmButtonText: "Sí",
            icon: "warning"
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: 'acciones/asignar_codigo.php',
                    method: 'POST',
                    data: {
                        "id_articulo": idArticulo,
                        "codigo": $('#codigo_barra').val()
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
                                $('#modal_nuevo_articulo').modal('hide');
                                comprobarArticulo();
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

    function comprobarDatos(e) {
        e.preventDefault();

        var validado = true;

        if ($('#descripcion').val() === '') {
            validado = false;
        }

        if (validado) {
            guardarArticulo();
        } else {
            Swal.fire({
                title: 'Rellene los campos obligatorios.',
                icon: 'error',
                confirmButtonText: 'Cerrar'
            });
        }
    }

    function guardarArticulo() {
        // Obtener el formulario
        var form = document.getElementById('form_crear_articulo');

        // Crear un nuevo objeto FormData
        var formData = new FormData(form);

        $.ajax({
            url: '../articulos/acciones/crear_articulo.php',
            method: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function (resp) {
                var response = JSON.parse(resp);

                if (response.success) {
                    $('#tooltip_crear').hide();

                    Swal.fire({
                        title: '¡Artículo creado correctamente!',
                        icon: 'success',
                        confirmButtonText: 'Ok!'
                    });
                }
            }
        });
    }
</script>
</body>
</html>