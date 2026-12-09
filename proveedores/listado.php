<div class="card">
    <div class="card-body">
        <div style="display: flex; justify-content: space-between">
            <h5 class="card-title">Listado de proveedores</h5>
            <?php if (comprobarPermiso('crear_proveedor')): ?>
                <button class="btn btn-success"
                        onclick="sessionStorage.setItem('nuevo_proveedor', true);modalNuevoProveedor(false)"><i
                            class="fa-solid fa-plus"></i>&nbsp;Nuevo
                    proveedor
                </button>
            <?php endif; ?>
        </div>
        <h6 class="card-subtitle mb-2 text-body-secondary">Filtros</h6>
        <table id="tabla_proveedores" class="table table-striped">
            <thead>
            <tr>
                <th>Nº Proveedor</th>
                <th>Nombre fiscal</th>
                <th>Subtitular</th>
                <th>Cif</th>
                <th>Dirección</th>
                <th>Acciones</th>
            </tr>
            </thead>
        </table>
    </div>
</div>
<!-- Modal Crear Proveedor-->
<div class="modal" id="modal_nuevo_proveedor" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-fullscreen">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Gestión de proveedores nuevos</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"
                        onclick="window.close();"></button>
            </div>
            <div class="modal-body" id="body_modal_nuevo_proveedor">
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
<!-- Modal Editar Proveedor-->
<div class="modal" id="modal_editar_proveedor" tabindex="-1" aria-labelledby="exampleModalLabel"
     aria-hidden="true">
    <div class="modal-dialog modal-fullscreen">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Editar proveedor</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"
                        onclick="window.close();"></button>
            </div>
            <div class="modal-body" id="body_modal_editar_proveedor">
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
<!-- Modal para detalles de articulos -->
<div class="modal" id="articuloModal" tabindex="-1" aria-labelledby="articuloModalLabel" aria-hidden="true"
     style="background-color: rgba(255,255,255,0.8)">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="articuloModalLabel">Detalles del Artículo</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="articuloModalBody" style="max-height: 70vh; overflow-y: auto;">
                <!-- Article details will be loaded here -->
            </div>
            <div class="modal-footer">
                <div class="w-100" style="display: flex; justify-content: space-between">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal"><i
                                class="fa-solid fa-times"></i>&nbsp;Cancelar
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
    //VARIABLES NECESARIAS
    let table = $('#tabla_proveedores');
    let contactosList = [];
    let contactosListEditar = [];

    //METODOS GENERALES
    $(document).ready(function () {
        iniciarTabla();
        const ultimoIdProveedor = sessionStorage.getItem('id_proveedor');
        const nuevoProveedor = sessionStorage.getItem('nuevo_proveedor');
        if (ultimoIdProveedor) {
            modalEditarProveedor(ultimoIdProveedor, true);
            sessionStorage.removeItem('id_proveedor');
        }
        if (nuevoProveedor) {
            modalNuevoProveedor(true);
            sessionStorage.removeItem('nuevo_proveedor');
        }
        sessionStorage.removeItem('id_proveedor');
        sessionStorage.removeItem('nuevo_proveedor');
    });

    function iniciarTabla() {
        table.DataTable({
            "ajax": "proveedores/acciones/listar_proveedores.php",
            "columns": [
                {"data": "numero_proveedor"},
                {"data": "nombre_fiscal"},
                {"data": "subtitular"},
                {"data": "cif"},
                {"data": "direccion"},
                {
                    "data": "id",
                    "render": function (data, type, row, meta) {
                        return `<div style="display: flex; justify-content: left; gap: 5px;">
                                    <button class="btn btn-warning" onclick="modalEditarProveedor('${data}',false)"><i class="fa-solid fa-pen-to-square"></i> Editar</button>
                                    <button class="btn btn-danger" onclick="borrarProveedor('${data}')"><i class="fa-solid fa-trash-can"></i> Borrar</button>
                                </div>
                            `;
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
        $('#tabla_proveedores tbody').on('click', 'tr', function () {

            $(this).addClass('table-primary').siblings().removeClass('table-primary');

        });

        //doble click para editar aviso
        $('#tabla_proveedores tbody').on('dblclick', 'tr', function () {
            const data = table.DataTable().row(this).data(); // Obtener los datos de la fila seleccionada
            id_proveedor = data.id;
            modalEditarProveedor(id_proveedor, false);
        });
    }

    function refrescarTabla() {
        table.DataTable().ajax.reload(null, false); // false = mantener la paginación
    }

    function comprobarDatos(e, nuevo) {
        e.preventDefault();

        var editar = "";

        if (!nuevo) {
            editar = "_e";
        }

        var validado = true;

        if ($('#nombre_fiscal' + editar).val() === '') {
            validado = false;
        }
        if ($('#cif' + editar).val() === '') {
            validado = false;
        }

        if (validado) {
            if (nuevo) {
                guardarProveedor();
            } else {
                editarProveedor();
            }
        } else {
            Swal.fire({
                title: 'Rellene los campos obligatorios.',
                icon: 'error',
                confirmButtonText: 'Cerrar'
            });
        }
    }

    function addContacto(e, nuevo) {
        e.preventDefault();

        var editar = "";

        if (!nuevo) {
            editar = "_e";
        }

        var contactoNombre = $('#nombre_contacto' + editar).val();
        var contactoTelefono = $('#telefono_contacto' + editar).val();
        var contactoEmail = $('#email_contacto' + editar).val();

        if (!contactoNombre && !contactoTelefono && !contactoEmail) {
            Swal.fire({
                title: 'Rellene al menos un campo del contacto.',
                icon: 'error',
                confirmButtonText: 'Cerrar'
            });
            return;
        }

        var contacto = {
            nombre: contactoNombre,
            telefono: contactoTelefono,
            email: contactoEmail
        };

        if (nuevo) {
            contactosList.push(contacto);
        } else {
            contactosListEditar.push(contacto);
        }
        renderContactos(nuevo);

        $('#nombre_contacto' + editar).val('');
        $('#telefono_contacto' + editar).val('');
        $('#email_contacto' + editar).val('');
    }

    function renderContactos(nuevo) {
        var editar = "";

        if (!nuevo) {
            editar = "_e";
        }

        $('#div_contactos' + editar).empty();
        const contactosData = [];

        if (nuevo) {
            contactosList.forEach(function (contacto, index) {
                $('#div_contactos' + editar).append(`
                    <tr id="contacto-${index}">
                        <td>${contacto.nombre}</td>
                        <td>${contacto.telefono}</td>
                        <td>${contacto.email}</td>
                        <td>
                            <button class="btn btn-danger" onclick="removeContacto(event, ${index}, true)"><i class="fa fa-trash"></i></button>
                        </div>
                    </tr>
                `);
                contactosData.push(contacto);
            });
        } else {
            contactosListEditar.forEach(function (contacto, index) {
                if (contacto.id != null) {
                    $('#div_contactos' + editar).append(`
                    <tr id="contacto-${index}">
                        <td>${contacto.nombre}</td>
                        <td>${contacto.telefono}</td>
                        <td>${contacto.email}</td>
                        <td>
                                <button class="btn btn-danger" onclick="deleteContacto(event, ${contacto.id}, ${index})"><i class="fa fa-trash"></i></button>
                        </div>
                    </tr>
                `);
                } else {
                    $('#div_contactos' + editar).append(`
                    <tr id="contacto-${index}">
                        <td>${contacto.nombre}</td>
                        <td>${contacto.telefono}</td>
                        <td>${contacto.email}</td>
                        <td>
                            <button class="btn btn-danger" onclick="removeContacto(event, ${index}, false)"><i class="fa fa-trash"></i></button>
                        </div>
                    </tr>
                `);
                }
                contactosData.push(contacto);
            });
        }

        $('input[name="contactos"]').val(JSON.stringify(contactosData));
    }

    window.removeContacto = function (e, index, nuevo) {
        e.preventDefault();
        if (nuevo) {
            contactosList.splice(index, 1);
        } else {
            contactosListEditar.splice(index, 1);
        }
        renderContactos(nuevo);
    }

    function deleteContacto(e, id_contacto, index) {
        e.preventDefault();

        Swal.fire({
            title: "¿Está seguro de que desea borrar el contacto?",
            showCancelButton: true,
            cancelButtonText: "No",
            confirmButtonText: "Sí",
            icon: "warning"
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: 'proveedores/acciones/borrar_contacto.php',
                    method: 'POST',
                    data: {
                        "id_contacto": id_contacto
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
                                removeContacto(e, index, false);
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

    //METODOS PARA CREAR PROVEEDORES
    function modalNuevoProveedor(ventana) {
        var modal = $('#modal_nuevo_proveedor');

        $.ajax({
            url: 'proveedores/body_crear_proveedor.php',
            method: 'POST',
            success: function (resp) {
                if (ventana) {
                    // Cargar la respuesta HTML en el cuerpo del modal
                    $('#body_modal_nuevo_proveedor').html(resp);
                    // Mostrar el modal
                    modal.modal('show');

                    //script para autocompletar el codigo postal
                    $(document).ready(function () {
                        $('#cp').simpleAutoComplete('includes/insertar_cep_ajax.php', {
                            autoCompleteClassName: 'autocomplete',
                            selectedClassName: 'sel',
                            attrCallBack: 'rel',
                            identifier: 't_municipios.CodPostal'
                        }, codigoCallback);
                    });

                    function codigoCallback(par) {
                        $("#cp").val(par[0]);
                        $("#provincia").val(par[1]);
                        $("#poblacion").val(par[2]);
                        document.getElementById('direccion').focus();
                    }

                    //script para autocompletar el codigo postal
                    $(document).ready(function () {
                        $('#cp_almacen').simpleAutoComplete('includes/insertar_cep_ajax.php', {
                            autoCompleteClassName: 'autocomplete',
                            selectedClassName: 'sel',
                            attrCallBack: 'rel',
                            identifier: 't_municipios.CodPostal'
                        }, codigoCallback2);
                    });

                    function codigoCallback2(par) {
                        $("#cp_almacen").val(par[0]);
                        $("#provincia_almacen").val(par[1]);
                        $("#poblacion_almacen").val(par[2]);
                        document.getElementById('direccion_almacen').focus();
                    }
                } else {
                    window.open('inicio.php?page=proveedores/listado', '', 'toolbar=no,location=no,status=no,menubar=no,scrollbars=yes,resizable=yes,width=1200,height=800');
                    sessionStorage.removeItem('nuevo_proveedor');
                }
            }
        });
    }

    function guardarProveedor() {
        // Obtener el formulario
        var form = document.getElementById('form_crear_proveedor');

        // Crear un nuevo objeto FormData
        var formData = new FormData(form);

        $.ajax({
            url: 'proveedores/acciones/crear_proveedor.php',
            method: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function (resp) {
                var response = JSON.parse(resp);

                if (response.success) {
                    var ultimoId = response.ultimoId;

                    Swal.fire({
                        title: '¡Proveedor creado correctamente!',
                        icon: 'success',
                        confirmButtonText: 'Ok!'
                    });

                    $('#modal_nuevo_proveedor').modal('hide');

                    modalEditarProveedor(ultimoId, true);

                    setTimeout(function () {
                        Swal.close();
                        if (typeof window.opener !== "undefined" && window.opener !== null) {
                            window.opener.refrescarTabla();
                        }
                    }, 1500);
                } else {
                    Swal.fire({
                        title: response.mensaje,
                        icon: 'error',
                        confirmButtonText: 'Ok!'
                    });
                }
            }
        });
    }

    //METODOS PARA EDITAR PROVEEDORES
    function modalEditarProveedor(id, ventana) {
        contactosListEditar = [];

        var modal = $('#modal_editar_proveedor');

        $.ajax({
            url: 'proveedores/body_editar_proveedor.php',
            method: 'POST',
            data: {
                "id_proveedor": id,
            },
            success: function (response) {
                // Parsear la respuesta JSON
                var resp = JSON.parse(response);
                if (ventana) {
                    // Cargar la respuesta HTML en el cuerpo del modal
                    $('#body_modal_editar_proveedor').html(resp.htmlContent);

                    // Mostrar el modal
                    modal.modal('show');

                    $(document).ready(function () {
                        $('#cp_e').simpleAutoComplete('includes/insertar_cep_ajax.php', {
                            autoCompleteClassName: 'autocomplete',
                            selectedClassName: 'sel',
                            attrCallBack: 'rel',
                            identifier: 't_municipios.CodPostal'
                        }, codigoCallback);
                    });

                    function codigoCallback(par) {
                        $("#cp_e").val(par[0]);
                        $("#provincia_e").val(par[1]);
                        $("#poblacion_e").val(par[2]);
                        document.getElementById('direccion_e').focus();
                    }

                    //script para autocompletar el codigo postal
                    $(document).ready(function () {
                        $('#cp_almacen_e').simpleAutoComplete('includes/insertar_cep_ajax.php', {
                            autoCompleteClassName: 'autocomplete',
                            selectedClassName: 'sel',
                            attrCallBack: 'rel',
                            identifier: 't_municipios.CodPostal'
                        }, codigoCallback2);
                    });

                    function codigoCallback2(par) {
                        $("#cp_almacen_e").val(par[0]);
                        $("#provincia_almacen_e").val(par[1]);
                        $("#poblacion_almacen_e").val(par[2]);
                        document.getElementById('direccion_almacen_e').focus();
                    }
                } else {
                    sessionStorage.setItem('id_proveedor', id);
                    //abrimos una ventana nueva
                    window.open('inicio.php?page=proveedores/listado', '', 'toolbar=no,location=no,status=no,menubar=no,scrollbars=yes,resizable=yes,width=1200,height=800');
                    //borramos el session storage
                    sessionStorage.removeItem('id_proveedor');
                }


                // Ahora puedes usar la variable 'resp.proveedores' en tu código JavaScript
                var contactos = resp.contactos;

                // Procesar los contactos (aquí puedes agregar tu lógica)
                contactos.forEach(function (contacto) {
                    var itemContacto = {
                        id: contacto.id,
                        nombre: contacto.nombre,
                        telefono: contacto.telefono,
                        email: contacto.email
                    };

                    contactosListEditar.push(contacto);
                });

                renderContactos(false);

            }
        });
    }

    function editarProveedor() {
        // Obtener el formulario
        var form = document.getElementById('form_editar_proveedor');

        // Crear un nuevo objeto FormData
        var formData = new FormData(form);

        $.ajax({
            url: 'proveedores/acciones/editar_proveedor.php',
            method: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function (resp) {
                // Convertir la respuesta JSON en un objeto JavaScript
                var data = JSON.parse(resp);

                if (data.success) {
                    Swal.fire({
                        title: '¡Proveedor actualizado correctamente!',
                        icon: 'success',
                        confirmButtonText: 'Ok!'
                    });

                    setTimeout(function () {
                        Swal.close();
                        if (typeof window.opener !== "undefined" && window.opener !== null) {
                            window.opener.refrescarTabla();
                        }
                    }, 1500);
                } else {
                    Swal.fire({
                        title: data.mensaje,
                        icon: 'error',
                        confirmButtonText: 'Ok!'
                    });
                }

            }
        });
    }

    function borrarProveedor(id) {
        Swal.fire({
            title: "¿Está seguro de que desea borrar el proveedor?",
            showCancelButton: true,
            cancelButtonText: "No",
            confirmButtonText: "Sí",
            icon: "warning"
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: 'proveedores/acciones/borrar_proveedor.php',
                    method: 'POST',
                    data: {
                        "id_proveedor": id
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
</script>