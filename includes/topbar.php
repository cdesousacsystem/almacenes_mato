<?php
//traemos el cif de la tabla generales
include_once 'includes/conex.php';
$sql = "SELECT cif FROM generales";
$result = $conex->query($sql);
$row = $result->fetch_assoc();
$cif = $row['cif'];
?>
<div class="header-text m-0 p-0">
    <div class="d-flex">
        <img src="img/csystem-pro.png" alt="C-SYSTEM PRO" class="mx-2 my-1"
             style="width: 32px; height: 32px; object-fit: contain;">
        <h5><strong>C-SYSTEM PRO </strong></h5>
        <h6 class="mt-1"> &nbsp;versión 1.0</h6>
    </div>
    <div class="d-flex">
        <h5><strong>LICENCIA:</strong></h5>
        <h6 class="mt-1">JOSE ANTONIO RIVERO MATOS - <strong>NIF.</strong> <?php echo $cif ?></h6>
    </div>
</div>
<nav class="navbar navbar-expand-lg bg-light p-0 m-0 border-start border-end border-top">
    <div class="container-fluid p-0">
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                data-bs-target="#navbarSupportedContent"
                aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarSupportedContent">
            <ul class="navbar-nav me-auto m-0 p-0 nav nav-tabs border-0" role="tablist">
                <?php if (comprobarPermiso('ver_inicio')): ?>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link px-3 py-1 rounded-0 border-top-0" id="tab-inicio-link"
                                data-bs-toggle="tab" data-bs-target="#tab-inicio" type="button" role="tab"
                                aria-controls="tab-inicio" aria-selected="false">
                            <i class="fa-solid fa-home"></i>&nbsp;Inicio
                        </button>
                    </li>
                <?php endif; ?>
                <?php if (comprobarPermiso('ver_almacenes')): ?>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link px-3 py-1 rounded-0" id="tab-almacenes-link" data-bs-toggle="tab"
                                data-bs-target="#tab-almacenes" type="button" role="tab"
                                aria-controls="tab-almacenes" aria-selected="false">
                            <i class="fa-solid fa-warehouse"></i>&nbsp;Almacenes
                        </button>
                    </li>
                <?php endif; ?>
                <?php if (comprobarPermiso('ver_ventas')): ?>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link px-3 py-1 rounded-0" id="tab-ventas-link" data-bs-toggle="tab"
                                data-bs-target="#tab-ventas" type="button" role="tab"
                                aria-controls="tab-ventas" aria-selected="false">
                            <i class="fa-solid fa-shopping-cart"></i>&nbsp;Ventas
                        </button>
                    </li>
                <?php endif; ?>
                <?php if (comprobarPermiso('ver_compras')): ?>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link px-3 py-1 rounded-0" id="tab-compras-link" data-bs-toggle="tab"
                                data-bs-target="#tab-compras" type="button" role="tab"
                                aria-controls="tab-compras" aria-selected="false">
                            <i class="fa-solid fa-truck"></i>&nbsp;Compras
                        </button>
                    </li>
                <?php endif; ?>
                <?php if (comprobarPermiso('ver_informes')): ?>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link px-3 py-1 rounded-0" id="tab-informes-link" data-bs-toggle="tab"
                                data-bs-target="#tab-informes" type="button" role="tab"
                                aria-controls="tab-informes" aria-selected="false">
                            <i class="fa-solid fa-chart-bar"></i>&nbsp;Informes
                        </button>
                    </li>
                <?php endif; ?>
                <?php if (comprobarPermiso('ver_entorno')): ?>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link px-3 py-1 rounded-0" id="tab-entorno-link" data-bs-toggle="tab"
                                data-bs-target="#tab-entorno" type="button" role="tab"
                                aria-controls="tab-entorno" aria-selected="false">
                            <i class="fa-solid fa-gear"></i>&nbsp;Entorno
                        </button>
                    </li>
                <?php endif; ?>
                <?php if (comprobarPermiso('ver_personal')): ?>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link px-3 py-1 rounded-0" id="tab-personal-link" data-bs-toggle="tab"
                                data-bs-target="#tab-personal" type="button" role="tab"
                                aria-controls="tab-personal" aria-selected="false">
                            <i class="fa-solid fa-users"></i>&nbsp;Personal
                        </button>
                    </li>
                <?php endif; ?>
            </ul>
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link" href="logout.php">
                        <i class="fa-solid fa-right-from-bracket"></i>&nbsp;<?php echo ucfirst($_SESSION['username']) ?>
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<div class="tab-content border bg-light" id="topbarTabsContent">
    <!-- Tab Inicio -->
    <?php if (comprobarPermiso('ver_inicio')): ?>
        <div class="tab-pane" id="tab-inicio" role="tabpanel" aria-labelledby="tab-inicio-link" tabindex="0">
            <div class="d-flex align-items-end p-2">
                <!-- Grupo Tareas -->
                <?php if (comprobarPermiso('ver_submenu_inicio_tareas')): ?>
                    <div class="d-flex flex-column border-end pe-3 me-3">
                        <div class="d-flex align-items-end gap-2">
                            <a href="inicio.php?page=tareas/listado"
                               class="btn btn-light text-center d-flex flex-column align-items-center px-2 py-1">
                                <i class="fa-solid fa-tasks fa-2x text-icons mb-1"></i>
                                <small class="text-dark">Tareas<br>&nbsp;</small>
                            </a>
                        </div>
                        <div class="text-center border-top mt-2 pt-1">
                            <small class="text-muted">Tareas</small>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    <?php endif; ?>

    <!-- Tab Almacenes -->
    <?php if (comprobarPermiso('ver_almacenes')): ?>
        <div class="tab-pane" id="tab-almacenes" role="tabpanel" aria-labelledby="tab-almacenes-link" tabindex="0">
            <div class="d-flex align-items-end p-2">
                <!-- Grupo Almacenes -->
                <div class="d-flex flex-column border-end pe-3 me-3">
                    <div class="d-flex align-items-end gap-2">
                        <?php if (comprobarPermiso('ver_submenu_almacenes_almacenes')): ?>
                            <a href="inicio.php?page=almacenes/listado"
                               class="btn btn-light text-center d-flex flex-column align-items-center px-2 py-1">
                                <i class="fa-solid fa-warehouse fa-2x text-icons mb-1"></i>
                                <small class="text-dark">Almacenes<br>&nbsp;</small>
                            </a>
                        <?php endif; ?>
                        <?php if (comprobarPermiso('ver_submenu_almacenes_movimientos-manuales')): ?>
                            <a href="inicio.php?page=movimientos_almacen/listado"
                               class="btn btn-light text-center d-flex flex-column align-items-center px-2 py-1">
                                <i class="fa-solid fa-arrows-alt fa-2x text-icons mb-1"></i>
                                <small class="text-dark">Movimientos<br>manuales</small>
                            </a>
                        <?php endif; ?>
                        <?php if (comprobarPermiso('ver_submenu_almacenes_traspaso-de-almacen')): ?>
                            <a href="inicio.php?page=traspasos_almacen/listado"
                               class="btn btn-light text-center d-flex flex-column align-items-center px-2 py-1">
                                <i class="fa-solid fa-exchange-alt fa-2x text-icons mb-1"></i>
                                <small class="text-dark">Traspaso de<br>Almacen</small>
                            </a>
                        <?php endif; ?>
                    </div>
                    <div class="text-center border-top mt-2 pt-1">
                        <small class="text-muted">Almacenes</small>
                    </div>
                </div>
                <!-- Grupo Categorías -->
                <div class="d-flex flex-column border-end pe-3 me-3">
                    <div class="d-flex align-items-end gap-2">
                        <?php if (comprobarPermiso('ver_submenu_almacenes_gama')): ?>
                            <a href="inicio.php?page=gamas/listado"
                               class="btn btn-light text-center d-flex flex-column align-items-center px-2 py-1">
                                <i class="fa-solid fa-palette fa-2x text-icons mb-1"></i>
                                <small class="text-dark">Gama<br>&nbsp;</small>
                            </a>
                        <?php endif; ?>
                        <?php if (comprobarPermiso('ver_submenu_almacenes_familias')): ?>
                            <a href="inicio.php?page=familias/listado"
                               class="btn btn-light text-center d-flex flex-column align-items-center px-2 py-1">
                                <i class="fa-solid fa-layer-group fa-2x text-icons mb-1"></i>
                                <small class="text-dark">Familias<br>&nbsp;</small>
                            </a>
                        <?php endif; ?>
                        <?php if (comprobarPermiso('ver_submenu_almacenes_sub-familias')): ?>
                            <a href="inicio.php?page=sub_familias/listado"
                               class="btn btn-light text-center d-flex flex-column align-items-center px-2 py-1">
                                <i class="fa-solid fa-sitemap fa-2x text-icons mb-1"></i>
                                <small class="text-dark">Sub<br>familias</small>
                            </a>
                        <?php endif; ?>
                    </div>
                    <div class="text-center border-top mt-2 pt-1">
                        <small class="text-muted">Categorías</small>
                    </div>
                </div>
                <!-- Grupo Artículos -->
                <div class="d-flex flex-column border-end pe-3 me-3">
                    <div class="d-flex align-items-end gap-2">
                        <?php if (comprobarPermiso('ver_submenu_almacenes_articulos')): ?>
                            <a href="inicio.php?page=articulos/listado"
                               class="btn btn-light text-center d-flex flex-column align-items-center px-2 py-1">
                                <i class="fa-solid fa-boxes-stacked fa-2x text-icons mb-1"></i>
                                <small class="text-dark">Artículos<br>&nbsp;</small>
                            </a>
                        <?php endif; ?>
                        <a href="inicio.php?page=articulos/generacion_codbarra"
                           class="btn btn-light text-center d-flex flex-column align-items-center px-2 py-1">
                            <i class="fa-solid fa-barcode fa-2x text-icons mb-1"></i>
                            <small class="text-dark">Generar códigos<br>pendientes</small>
                        </a>
                    </div>
                    <div class="text-center border-top mt-2 pt-1">
                        <small class="text-muted">Artículos</small>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>

    <!-- Tab Ventas -->
    <?php if (comprobarPermiso('ver_ventas')): ?>
        <div class="tab-pane" id="tab-ventas" role="tabpanel" aria-labelledby="tab-ventas-link" tabindex="0">
            <div class="d-flex align-items-end p-2">
                <!-- Grupo Clientes -->
                <?php if (comprobarPermiso('ver_submenu_ventas_clientes')): ?>
                    <div class="d-flex flex-column border-end pe-3 me-3">
                        <div class="d-flex align-items-end gap-2">
                            <a href="inicio.php?page=clientes/listado"
                               class="btn btn-light text-center d-flex flex-column align-items-center px-2 py-1">
                                <i class="fa-solid fa-users fa-2x text-icons mb-1"></i>
                                <small class="text-dark">Clientes<br>&nbsp;</small>
                            </a>
                        </div>
                        <div class="text-center border-top mt-2 pt-1">
                            <small class="text-muted">Clientes</small>
                        </div>
                    </div>
                <?php endif; ?>
                <!-- Grupo Documentos -->
                <?php if (comprobarPermiso('ver_submenu_ventas_gestion-de-documentos')): ?>
                    <div class="d-flex flex-column border-end pe-3 me-3">
                        <div class="d-flex align-items-end gap-2">
                            <?php if (comprobarPermiso('ver_subsubmenu_ventas_gestion-de-documentos_gestion-de-presupuestos')): ?>
                                <a href="inicio.php?page=presupuesto/listado"
                                   class="btn btn-light text-center d-flex flex-column align-items-center px-2 py-1">
                                    <i class="fa-solid fa-file-invoice-dollar fa-2x text-icons mb-1"></i>
                                    <small class="text-dark">Presupuestos<br>&nbsp;</small>
                                </a>
                            <?php endif; ?>
                        </div>
                        <div class="text-center border-top mt-2 pt-1">
                            <small class="text-muted">Documentos</small>
                        </div>
                    </div>
                    <!-- Grupo Albaranes -->
                    <div class="d-flex flex-column border-end pe-3 me-3">
                        <div class="d-flex align-items-end gap-2">
                            <?php if (comprobarPermiso('ver_subsubmenu_ventas_gestion-de-documentos_gestion-de-albaranes')): ?>
                                <a href="inicio.php?page=gestion_albaranes/listado"
                                   class="btn btn-light text-center d-flex flex-column align-items-center px-2 py-1">
                                    <i class="fa-solid fa-file-lines fa-2x text-icons mb-1"></i>
                                    <small class="text-dark">Gestión<br>Albaranes</small>
                                </a>
                            <?php endif; ?>
                            <?php if (comprobarPermiso('ver_subsubmenu_ventas_gestion-de-documentos_facturar-albaranes')): ?>
                                <a href="inicio.php?page=facturar_albaranes/listado"
                                   class="btn btn-light text-center d-flex flex-column align-items-center px-2 py-1">
                                    <i class="fa-solid fa-file-circle-check fa-2x text-icons mb-1"></i>
                                    <small class="text-dark">Facturar<br>Albaranes</small>
                                </a>
                            <?php endif; ?>
                        </div>
                        <div class="text-center border-top mt-2 pt-1">
                            <small class="text-muted">Albaranes</small>
                        </div>
                    </div>
                    <!-- Grupo Facturas -->
                    <div class="d-flex flex-column border-end pe-3 me-3">
                        <div class="d-flex align-items-end gap-2">
                            <?php if (comprobarPermiso('ver_subsubmenu_ventas_gestion-de-documentos_gestion-de-facturas')): ?>
                                <a href="inicio.php?page=facturas/listado"
                                   class="btn btn-light text-center d-flex flex-column align-items-center px-2 py-1">
                                    <i class="fa-solid fa-file-invoice fa-2x text-icons mb-1"></i>
                                    <small class="text-dark">Facturas<br>&nbsp;</small>
                                </a>
                                <a href="inicio.php?page=facturas/ver_cobros"
                                   class="btn btn-light text-center d-flex flex-column align-items-center px-2 py-1">
                                    <i class="fa-solid fa-money-check-dollar fa-2x text-icons mb-1"></i>
                                    <small class="text-dark">Ver cobros<br>&nbsp;</small>
                                </a>
                            <?php endif; ?>
                            <?php if (comprobarPermiso('ver_subsubmenu_ventas_gestion-de-documentos_gestion-de-facturas-rectificativas')): ?>
                                <a href="inicio.php?page=facturas_rectificativas/listado"
                                   class="btn btn-light text-center d-flex flex-column align-items-center px-2 py-1">
                                    <i class="fa-solid fa-file-circle-exclamation fa-2x text-icons mb-1"></i>
                                    <small class="text-dark">Facturas<br>Rectificativas</small>
                                </a>
                            <?php endif; ?>
                        </div>
                        <div class="text-center border-top mt-2 pt-1">
                            <small class="text-muted">Facturación</small>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    <?php endif; ?>

    <!-- Tab Compras -->
    <?php if (comprobarPermiso('ver_compras')): ?>
        <div class="tab-pane" id="tab-compras" role="tabpanel" aria-labelledby="tab-compras-link" tabindex="0">
            <div class="d-flex align-items-end p-2">
                <!-- Grupo Proveedores -->
                <?php if (comprobarPermiso('ver_submenu_compras_proveedores')): ?>
                    <div class="d-flex flex-column border-end pe-3 me-3">
                        <div class="d-flex align-items-end gap-2">
                            <?php if (comprobarPermiso('ver_subsubmenu_compras_proveedores_gestion')): ?>
                                <a href="inicio.php?page=proveedores/listado"
                                   class="btn btn-light text-center d-flex flex-column align-items-center px-2 py-1">
                                    <i class="fa-solid fa-truck fa-2x text-icons mb-1"></i>
                                    <small class="text-dark">Gestión<br>Proveedores</small>
                                </a>
                            <?php endif; ?>
                            <?php if (comprobarPermiso('ver_subsubmenu_compras_proveedores_pedidos')): ?>
                                <a href="inicio.php?page=pedidos/listado"
                                   class="btn btn-light text-center d-flex flex-column align-items-center px-2 py-1">
                                    <i class="fa-solid fa-clipboard-list fa-2x text-icons mb-1"></i>
                                    <small class="text-dark">Pedidos<br>&nbsp;</small>
                                </a>
                                <a href="inicio.php?page=albaranes_pedidos/listado"
                                   class="btn btn-light text-center d-flex flex-column align-items-center px-2 py-1">
                                    <i class="fa-solid fa-file-lines fa-2x text-icons mb-1"></i>
                                    <small class="text-dark">Albaranes<br>&nbsp;</small>
                                </a>

                            <?php endif; ?>
                            <?php if (comprobarPermiso('ver_subsubmenu_compras_proveedores_mantenimiento-de-facturas')): ?>
                                <a href="inicio.php?page=facturas_compra_proveedor/listado"
                                   class="btn btn-light text-center d-flex flex-column align-items-center px-2 py-1">
                                    <i class="fa-solid fa-file-invoice fa-2x text-icons mb-1"></i>
                                    <small class="text-dark">Mantenimiento<br>Facturas</small>
                                </a>
                            <?php endif; ?>
                            <?php if (comprobarPermiso('ver_subsubmenu_compras_proveedores_ver-pagos')): ?>
                                <a href="inicio.php?page=pedidos/ver_pagos"
                                   class="btn btn-light text-center d-flex flex-column align-items-center px-2 py-1">
                                    <i class="fa-solid fa-money-check fa-2x text-icons mb-1"></i>
                                    <small class="text-dark">Ver pagos<br>&nbsp;</small>
                                </a>
                            <?php endif; ?>
                        </div>
                        <div class="text-center border-top mt-2 pt-1">
                            <small class="text-muted">Proveedores</small>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    <?php endif; ?>

    <!-- Tab Informes -->
    <?php if (comprobarPermiso('ver_informes')): ?>
        <div class="tab-pane" id="tab-informes" role="tabpanel" aria-labelledby="tab-informes-link" tabindex="0">
            <div class="d-flex align-items-end p-2">
                <div class="d-flex align-items-end p-2">
                    <!-- Grupo Albaranes y Facturas -->
                    <div class="d-flex flex-column border-end pe-3 me-3">
                        <div class="d-flex align-items-end gap-2">
                            <a href="inicio.php?page=informes/informe_facturas"
                               class="btn btn-light text-center d-flex flex-column align-items-center px-2 py-1">
                                <i class="fa-solid fa-file-invoice fa-2x text-icons mb-1"></i>
                                <small class="text-dark">Informe Facturas<br>emitidas</small>
                            </a>
                            <a href="inicio.php?page=informes/informe_facturasp"
                               class="btn btn-light text-center d-flex flex-column align-items-center px-2 py-1">
                                <i class="fa-solid fa-file-invoice fa-2x text-icons mb-1"></i>
                                <small class="text-dark">Informe Facturas<br>recibidas</small>
                            </a>
                            <a href="inicio.php?page=informes/articulo_trazabilidad"
                               class="btn btn-light text-center d-flex flex-column align-items-center px-2 py-1">
                                <i class="fa-solid fa-route fa-2x text-icons mb-1"></i>
                                <small class="text-dark">Trazabilidad<br>artículos</small>
                            </a>
                        </div>
                        <div class="text-center border-top mt-2 pt-1">
                            <small class="text-muted">Documentos</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>

    <!-- Tab Entorno -->
    <?php if (comprobarPermiso('ver_entorno')): ?>
        <div class="tab-pane" id="tab-entorno" role="tabpanel" aria-labelledby="tab-entorno-link" tabindex="0">
            <div class="d-flex align-items-end p-2">
                <!-- Grupo Empresa -->
                <?php if (comprobarPermiso('ver_submenu_entorno_datos-de-empresa')): ?>
                    <div class="d-flex flex-column border-end pe-3 me-3">
                        <div class="d-flex align-items-end gap-2">
                            <a href="inicio.php?page=datos_empresa/datos_empresa"
                               class="btn btn-light text-center d-flex flex-column align-items-center px-2 py-1">
                                <i class="fa-solid fa-building fa-2x text-icons mb-1"></i>
                                <small class="text-dark">Datos de<br>Empresa</small>
                            </a>
                        </div>
                        <div class="text-center border-top mt-2 pt-1">
                            <small class="text-muted">Empresa</small>
                        </div>
                    </div>
                <?php endif; ?>
                <!-- Grupo Configuración -->
                <div class="d-flex flex-column border-end pe-3 me-3">
                    <div class="d-flex align-items-end gap-2">
                        <?php if (comprobarPermiso('ver_submenu_entorno_formas-de-pago')): ?>
                            <a href="inicio.php?page=formas_pago/listado"
                               class="btn btn-light text-center d-flex flex-column align-items-center px-2 py-1">
                                <i class="fa-solid fa-credit-card fa-2x text-icons mb-1"></i>
                                <small class="text-dark">Formas de<br>Pago</small>
                            </a>
                        <?php endif; ?>
                        <?php if (comprobarPermiso('ver_submenu_entorno_tipos-de-cliente')): ?>
                            <a href="inicio.php?page=tipo_cliente/listado"
                               class="btn btn-light text-center d-flex flex-column align-items-center px-2 py-1">
                                <i class="fa-solid fa-user-tag fa-2x text-icons mb-1"></i>
                                <small class="text-dark">Tipos de<br>Cliente</small>
                            </a>
                        <?php endif; ?>
                        <?php if (comprobarPermiso('ver_submenu_entorno_subtipos-de-cliente')): ?>
                            <a href="inicio.php?page=sub_tipos/listado"
                               class="btn btn-light text-center d-flex flex-column align-items-center px-2 py-1">
                                <i class="fa-solid fa-users-cog fa-2x text-icons mb-1"></i>
                                <small class="text-dark">Subtipos de<br>Cliente</small>
                            </a>
                        <?php endif; ?>
                        <?php if (comprobarPermiso('ver_submenu_entorno_tipos-de-iva')): ?>
                            <a href="inicio.php?page=tipos_iva/listado"
                               class="btn btn-light text-center d-flex flex-column align-items-center px-2 py-1">
                                <i class="fa-solid fa-percent fa-2x text-icons mb-1"></i>
                                <small class="text-dark">Tipos de<br>IVA</small>
                            </a>
                        <?php endif; ?>
                    </div>
                    <div class="text-center border-top mt-2 pt-1">
                        <small class="text-muted">Configuración</small>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>

    <!-- Tab Personal -->
    <?php if (comprobarPermiso('ver_personal')): ?>
        <div class="tab-pane" id="tab-personal" role="tabpanel" aria-labelledby="tab-personal-link" tabindex="0">
            <div class="d-flex align-items-end p-2">
                <!-- Grupo Usuarios -->
                <div class="d-flex flex-column border-end pe-3 me-3">
                    <div class="d-flex align-items-end gap-2">
                        <?php if (comprobarPermiso('ver_submenu_personal_usuarios')): ?>
                            <a href="inicio.php?page=usuarios/listado"
                               class="btn btn-light text-center d-flex flex-column align-items-center px-2 py-1">
                                <i class="fa-solid fa-users-gear fa-2x text-icons mb-1"></i>
                                <small class="text-dark">Usuarios<br>&nbsp;</small>
                            </a>
                        <?php endif; ?>
                        <?php if (comprobarPermiso('ver_submenu_personal_roles')): ?>
                            <a href="inicio.php?page=roles/listado"
                               class="btn btn-light text-center d-flex flex-column align-items-center px-2 py-1">
                                <i class="fa-solid fa-user-shield fa-2x text-icons mb-1"></i>
                                <small class="text-dark">Roles<br>&nbsp;</small>
                            </a>
                        <?php endif; ?>
                    </div>
                    <div class="text-center border-top mt-2 pt-1">
                        <small class="text-muted">Personal</small>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>
<!-- script para mantener el menú abierto -->
<script>
    // Guardar y restaurar la pestaña activa usando localStorage
    document.addEventListener('DOMContentLoaded', function () {
        // Restaurar pestaña activa
        const lastTab = localStorage.getItem('topbarActiveTab');
        if (lastTab) {
            // Remover la clase 'active show' de todas las pestañas y botones
            document.querySelectorAll('.tab-pane').forEach(function (pane) {
                pane.classList.remove('active', 'show');
            });
            document.querySelectorAll('.nav-link').forEach(function (btn) {
                btn.classList.remove('active');
                btn.setAttribute('aria-selected', 'false');
            });
            // Activar la pestaña guardada
            const tabPane = document.querySelector(lastTab);
            if (tabPane) {
                tabPane.classList.add('active', 'show');
            }
            // Activar el botón correspondiente
            const tabBtn = document.querySelector(`[data-bs-target="${lastTab}"]`);
            if (tabBtn) {
                tabBtn.classList.add('active');
                tabBtn.setAttribute('aria-selected', 'true');
            } else {
                // Si no se encuentra la pestaña guardada, activar la primera por defecto
                const firstTab = document.querySelector('.tab-pane');
                if (firstTab) {
                    firstTab.classList.add('active', 'show');
                    const firstBtn = document.querySelector(`[data-bs-target="#${firstTab.id}"]`);
                    if (firstBtn) {
                        firstBtn.classList.add('active');
                        firstBtn.setAttribute('aria-selected', 'true');
                    }
                }
            }
        }

        // Escuchar cambios de pestaña
        document.querySelectorAll('.nav-link[data-bs-toggle="tab"]').forEach(function (btn) {
            btn.addEventListener('shown.bs.tab', function (e) {
                const target = btn.getAttribute('data-bs-target');
                localStorage.setItem('topbarActiveTab', target);
            });
        });
    });
</script>
