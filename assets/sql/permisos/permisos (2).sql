-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1:3306
-- Tiempo de generación: 30-01-2025 a las 09:26:51
-- Versión del servidor: 5.7.40
-- Versión de PHP: 7.4.26

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `ferreteria`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `permisos`
--

DROP TABLE IF EXISTS `permisos`;
CREATE TABLE IF NOT EXISTS `permisos` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nombre` varchar(255) COLLATE utf8_spanish_ci NOT NULL,
  `descripcion` varchar(255) COLLATE utf8_spanish_ci DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `nombre` (`nombre`)
) ENGINE=MyISAM AUTO_INCREMENT=622 DEFAULT CHARSET=utf8 COLLATE=utf8_spanish_ci;

--
-- Volcado de datos para la tabla `permisos`
--

INSERT INTO `permisos` (`id`, `nombre`, `descripcion`) VALUES
(1, 'administracion', 'Control total sobre el programa'),
(2, 'ver_inicio', 'Permiso para visualizar el menú de Inicio'),
(3, 'ver_almacenes', 'Permiso para visualizar el menú de Almacenes'),
(4, 'ver_obras', 'Permiso para visualizar el menú de Obras'),
(5, 'ver_ventas', 'Permiso para visualizar el menú de Ventas'),
(6, 'ver_compras', 'Permiso para visualizar el menú de Compras'),
(7, 'ver_informes', 'Permiso para visualizar el menú de Informes'),
(8, 'ver_entorno', 'Permiso para visualizar el menú de Entorno'),
(9, 'ver_fichajes', 'Permiso para visualizar el menú de Fichajes'),
(10, 'ver_personal', 'Permiso para visualizar el menú de Personal'),
(11, 'ver_contabilidad', 'Permiso para visualizar el menú de Contabilidad'),
(12, 'ver_recibos', 'Permiso para visualizar el menú de Recibos'),
(100, 'ver_submenu_inicio_tareas', 'Permiso para ver el submenú Tareas en Inicio'),
(101, 'ver_submenu_almacenes_almacenes', 'Permiso para ver el submenú Almacenes en Almacenes'),
(102, 'ver_submenu_almacenes_movimientos-manuales', 'Permiso para ver el submenú Movimientos manuales en Almacenes'),
(103, 'ver_submenu_almacenes_traspaso-de-almacen', 'Permiso para ver el submenú Traspaso de Almacen en Almacenes'),
(104, 'ver_submenu_almacenes_gama', 'Permiso para ver el submenú Gama en Almacenes'),
(105, 'ver_submenu_almacenes_familias', 'Permiso para ver el submenú Familias en Almacenes'),
(106, 'ver_submenu_almacenes_sub-familias', 'Permiso para ver el submenú Sub familias en Almacenes'),
(107, 'ver_submenu_almacenes_ubicaciones', 'Permiso para ver el submenú Ubicaciones en Almacenes'),
(108, 'ver_submenu_almacenes_articulos', 'Permiso para ver el submenú Artículos en Almacenes'),
(109, 'ver_submenu_obras_gestion-de-obras', 'Permiso para ver el submenú Gestión de Obras en Obras'),
(110, 'ver_submenu_obras_ordenes-de-trabajo', 'Permiso para ver el submenú Ordenes de Trabajo en Obras'),
(111, 'ver_submenu_ventas_clientes', 'Permiso para ver el submenú Clientes en Ventas'),
(112, 'ver_submenu_ventas_gestion-de-documentos', 'Permiso para ver el submenú Gestión de documentos en ventas'),
(113, 'ver_submenu_compras_proveedores', 'Permiso para ver el submenú Proveedores en Compras'),
(114, 'ver_submenu_compras_acreedores', 'Permiso para ver el submenú Acreedores en Compras'),
(115, 'ver_submenu_informes_informe-albaranes', 'Permiso para ver el submenú Informe de albaranes en Informes'),
(116, 'ver_submenu_informes_informe-facturas', 'Permiso para ver el submenú Informe de facturas emitidas en Informes'),
(117, 'ver_submenu_informes_ventas-stock', 'Permiso para ver el submenú Informe de Ventas/Stock en Informes'),
(118, 'ver_submenu_informes_articulo-trazabilidad', 'Permiso para ver el submenú Informe de trazabilidad artículos en Informes'),
(119, 'ver_submenu_informes_inventario-almacen', 'Permiso para ver el submenú Informe de inventario almacén en Informes'),
(120, 'ver_submenu_informes_informe-movimientos', 'Permiso para ver el submenú Informe de movimientos manuales en Informes'),
(121, 'ver_submenu_informes_proveedor-pedido', 'Permiso para ver el submenú Informe de pedidos a proveedor en Informes'),
(122, 'ver_submenu_entorno_datos-de-empresa', 'Permiso para ver el submenú Datos de empresa en Entorno'),
(123, 'ver_submenu_entorno_formas-de-pago', 'Permiso para ver el submenú Formas de pago en Entorno'),
(124, 'ver_submenu_entorno_tipos-de-cliente', 'Permiso para ver el submenú Tipos de cliente en Entorno'),
(125, 'ver_submenu_entorno_subtipos-de-cliente', 'Permiso para ver el submenú Subtipos de cliente en Entorno'),
(126, 'ver_submenu_entorno_mano-de-obra', 'Permiso para ver el submenú Mano de obra en Entorno'),
(127, 'ver_submenu_entorno_tipos-de-iva', 'Permiso para ver el submenú Tipos de IVA en Entorno'),
(128, 'ver_submenu_entorno_situaciones', 'Permiso para ver el submenú Situaciones en Entorno'),
(129, 'ver_submenu_fichajes_informe-de-fichajes', 'Permiso para ver el submenú Informe de fichajes en Fichajes'),
(130, 'ver_submenu_fichajes_informe-de-incidencias', 'Permiso para ver el submenú Informe de incidencias en Fichajes'),
(131, 'ver_submenu_personal_usuarios', 'Permiso para ver el submenú Usuarios en Personal'),
(132, 'ver_submenu_personal_horarios', 'Permiso para ver el submenú Horarios en Personal'),
(133, 'ver_submenu_personal_razones-de-incidencia', 'Permiso para ver el submenú Razones de Incidencia en Personal'),
(134, 'ver_submenu_personal_roles', 'Permiso para ver el submenú Roles en Personal'),
(135, 'ver_submenu_contabilidad_movimientos-de-caja', 'Permiso para ver el submenú Movimientos de caja en Contabilidad'),
(136, 'ver_submenu_contabilidad_listado-de-caja', 'Permiso para ver el submenú Listado de caja en Contabilidad'),
(137, 'ver_submenu_contabilidad_gestion-de-cobros', 'Permiso para ver el submenú Gestión de cobros en Contabilidad'),
(138, 'ver_submenu_recibos_gestion-de-recibos', 'Permiso para ver el submenú Gestión de recibos en Recibos'),
(139, 'ver_submenu_recibos_generar-recibos', 'Permiso para ver el submenú Generar recibos en Recibos'),
(140, 'ver_submenu_recibos_generar-ficheros', 'Permiso para ver el submenú Generar ficheros en Recibos'),
(200, 'ver_subsubmenu_ventas_gestion-de-documentos_gestion-de-presupuestos', 'Permiso para ver el sub-submenú Gestión de Presupuestos en Gestión de Documentos en Ventas'),
(201, 'ver_subsubmenu_ventas_gestion-de-documentos_gestion-de-pedidos-clientes', 'Permiso para ver el sub-submenú Gestión de Pedidos de clientes en Gestión de Documentos en Ventas'),
(202, 'ver_subsubmenu_ventas_gestion-de-documentos_gestion-de-albaranes', 'Permiso para ver el sub-submenú Gestión de Albaranes en Gestión de Documentos en Ventas'),
(203, 'ver_subsubmenu_ventas_gestion-de-documentos_facturar-albaranes', 'Permiso para ver el sub-submenú Facturar Albaranes en Gestión de Documentos en Ventas'),
(204, 'ver_subsubmenu_ventas_gestion-de-documentos_gestion-de-facturas', 'Permiso para ver el sub-submenú Gestión de Facturas en Gestión de Documentos en Ventas'),
(205, 'ver_subsubmenu_ventas_gestion-de-documentos_gestion-de-facturas-rectificativas', 'Permiso para ver el sub-submenú Gestión de Facturas rectificativas en Gestión de Documentos en Ventas'),
(206, 'ver_subsubmenu_compras_proveedores_gestion', 'Permiso para ver el sub-submenú Gestión en Proveedores en Compras'),
(207, 'ver_subsubmenu_compras_proveedores_pedidos', 'Permiso para ver el sub-submenú Pedidos en Proveedores en Compras'),
(208, 'ver_subsubmenu_compras_proveedores_mantenimiento-de-facturas', 'Permiso para ver el sub-submenú Mantenimiento de facturas en Proveedores en Compras'),
(209, 'ver_subsubmenu_compras_proveedores_ver-pagos', 'Permiso para ver el sub-submenú Ver pagos en Proveedores en Compras'),
(210, 'ver_subsubmenu_compras_acreedores_gestion', 'Permiso para ver el sub-submenú Gestión en Acreedores en Compras'),
(211, 'ver_subsubmenu_compras_acreedores_mantenimiento-de-facturas', 'Permiso para ver el sub-submenú Mantenimiento de facturas en Acreedores en Compras'),
(212, 'ver_subsubmenu_compras_acreedores_ver-pagos', 'Permiso para ver el sub-submenú Ver pagos en Acreedores en Compras'),
(300, 'crear_tarea', 'Permiso para crear tarea desde el listado de tareas'),
(301, 'crear_almacen', 'Permiso para crear un almacén desde listado de almacenes'),
(302, 'crear_movimiento-almacen', 'Permiso para crear un movimiento desde listado de Movimientos'),
(303, 'crear_traspaso', 'Permiso para crear un traspaso de almacen desde listado de Traspasos'),
(304, 'crear_familia', 'Permiso para crear una familia desde listado de familias'),
(305, 'crear_sub-familia', 'Permiso para crear una sub-familia desde listado de sub-familias'),
(306, 'crear_ubicacion', 'Permiso para crear una ubicación desde listado de ubicaciones'),
(307, 'crear_articulo', 'Permiso para crear un articulo desde listado de artículos'),
(308, 'crear_obra', 'Permiso para crear una obra desde listado de Obras'),
(309, 'crear_orden', 'Permiso para crear una orden desde listado de Órdenes de trabajo'),
(311, 'crear_cliente', 'Permiso para crear un cliente desde el listado de clientes'),
(312, 'crear_presupuesto', 'Permiso para crear un presupuesto desde el listado de presupuestos'),
(313, 'crear_albaran', 'Permiso para crear un albarán desde el listado de albaranes'),
(314, 'crear_factura', 'Permiso para crear una factura desde el listado de facturas'),
(315, 'crear_factura-rectificativa', 'Permiso para crear una factura rectificativa desde el listado de facturas rectificativas'),
(316, 'crear_proveedor', 'Permiso para crear un proveedor desde el listado de proveedores'),
(317, 'crear_pedido', 'Permiso para crear un pedido desde el listado de pedidos'),
(318, 'crear_acreedor', 'Permiso para crear un acreedor desde el listado de acreedores'),
(319, 'crear_recibo', 'Permiso para crear un recibo desde el listado de recibos'),
(320, 'crear_forma-pago', 'Permiso para crear una forma de pago desde el listado de formas de pago'),
(321, 'crear_tipo-cliente', 'Permiso para crear un tipo de cliente desde el listado de tipos de clientes'),
(322, 'crear_mano-obra', 'Permiso para crear una mano de obra desde el listado de manos de obra'),
(323, 'crear_tipo-iva', 'Permiso para crear un tipo de IVA desde el listado de tipos de IVA'),
(324, 'crear_situacion', 'Permiso para crear una situación desde el listado de situaciones'),
(325, 'crear_motivo-incidencia', 'Permiso para crear un motivo de incidencia desde el listado de motivos de incidencias'),
(326, 'crear_usuario', 'Permiso para crear un usuario desde el listado de usuarios'),
(327, 'crear_horario', 'Permiso para crear un horario desde el listado de horarios'),
(328, 'crear_rol', 'Permiso para crear un rol desde el listado de roles'),
(329, 'crear_gama', 'Permiso para crear Gamas desde el listado de Gamas'),
(330, 'crear_movimiento-caja', 'Permiso para crear Movimientos de Caja desde el listado de Movimientos de Caja'),
(400, 'listar_horarios', 'Permite listar los horarios de los demás trabajadores'),
(500, 'borrar_tarea', 'Permiso para borrar tarea desde el listado de tareas'),
(501, 'borrar_almacen', 'Permiso para borrar almacén desde el listado de almacén'),
(502, 'borrar_movimiento-almacen', 'Permiso para borrar movimientos de almacén desde el listado de movimientos de almacén'),
(503, 'borrar_gama', 'Permiso para borrar gamas desde el listado de gamas'),
(504, 'borrar_familia', 'Permiso para borrar familias desde el listado de familias'),
(505, 'borrar_sub-familia', 'Permiso para borrar Subfamilias desde el listado de Subfamilias'),
(506, 'borrar_ubicacion', 'Permiso para borrar Ubicaciones desde el listado de Ubicaciones'),
(507, 'borrar_articulo', 'Permiso para borrar Artículos desde el listado de Artículos'),
(508, 'borrar_obra', 'Permiso para borrar Obras desde el listado de Obras'),
(509, 'borrar_orden-de-trabajo', 'Permiso para borrar Orden de Trabajo desde el listado de Ordenes de Trabajo'),
(510, 'borrar_cliente', 'Permiso para borrar Clientes desde el listado de Clientes'),
(511, 'borrar_proveedor', 'Permiso para borrar Proveedores desde el listado de Proveedores'),
(512, 'borrar_acreedor', 'Permiso para borrar Acreedores desde el listado de Acreedores'),
(513, 'borrar_recibo', 'Permiso para borrar Recibos desde el listado de Recibos'),
(514, 'borrar_forma-pago', 'Permiso para borrar Formas de Pago desde el listado de Formas de Pago'),
(515, 'borrar_tipo-cliente', 'Permiso para borrar Tipos de Cliente desde el listado de Tipos de Cliente'),
(331, 'crear_sub-tipo-cliente', 'Permiso para crear Sub-Tipos de Cliente desde el listado de Sub-Tipos de Cliente'),
(516, 'borrar_sub-tipo-cliente', 'Permiso para borrar Subtipos de Cliente desde el listado de Subtipo de Clientes'),
(517, 'borrar_mano-de-obra', 'Permiso para borrar Mano de Obra desde el listado de Mano de Obra'),
(518, 'borrar_tipo-iva', 'Permiso para borrar Tipo de Iva desde el listado de Tipos de Iva'),
(519, 'borrar_situacion', 'Permiso para borrar Situaciones desde el listado de Situaciones'),
(520, 'borrar_usuario', 'Permiso para borrar Usuarios desde el listado de Usuarios'),
(521, 'borrar_horario', 'Permiso para borrar Horarios desde el listado de Horarios'),
(522, 'borrar_motivo-de-incidencia', 'Permiso para borrar Motivo de Incidencia desde el listado de Motivos de Incidencias'),
(523, 'borrar_rol', 'Permiso para borrar Rol desde el listado de Roles'),
(600, 'editar_tarea', 'Permiso para editar Tareas desde el listado de Tareas'),
(601, 'editar_almacen', 'Permiso para editar Almacenes desde el listado de Almacenes'),
(602, 'editar_movimiento-almacen', 'Permiso para editar Movimientos de Almacén desde el listado de Movimientos de Almacén'),
(603, 'editar_gama', 'Permiso para editar Gama desde el listado de Gama'),
(604, 'editar_familia', 'Permiso para editar Familia desde el listado de Familias'),
(605, 'editar_sub-familia', 'Permiso para editar Sub Familia desde el listado de Sub Familias'),
(606, 'editar_ubicacion', 'Permiso para editar Ubicación desde el listado de Ubicación'),
(607, 'editar_articulo', 'Permiso para editar Artículo desde el listado de Artículos'),
(608, 'editar_obra', 'Permiso para editar Obra desde el listado de Obras'),
(609, 'editar_orden-de-trabajo', 'Permiso para editar Orden de Trabajo desde el listado de Ordenes de Trabajo'),
(610, 'editar_cliente', 'Permiso para editar Cliente desde el listado de Clientes'),
(611, 'editar_presupuesto', 'Permiso para editar Presupuesto desde el listado de Presupuestos'),
(612, 'editar_pedido-cliente', 'Permiso para editar Pedido de Cliente desde el listado de Pedido de Clientes'),
(613, 'editar_albaran', 'Permiso para editar Albarán desde el listado de Albaranes'),
(614, 'editar_factura', 'Permiso para editar Factura desde el listado de Facturas'),
(615, 'editar_factura-rectificativa', 'Permiso para editar Factura Rectificativa desde el listado de Facturas Rectificativas'),
(616, 'editar_proveedor', 'Permiso para editar Proveedor desde el listado de Proveedores'),
(617, 'editar_pedido', 'Permiso para editar Pedido desde el listado de Pedidos'),
(618, 'editar_acreedor', 'Permiso para editar Acreedor desde el listado de Acreedores'),
(619, 'editar_recibo', 'Permiso para editar Recibo desde el listado de Recibos'),
(620, 'editar_horario', 'Permiso para editar Horario desde el listado de Horarios'),
(621, 'editar_detalle', 'Permiso para editar Detalles desde cualquier documento que tenga Detalles');
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
