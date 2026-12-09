<?php
require_once "../../includes/conex.php";
require_once "../../includes/funciones.php";

mysqli_set_charset($conex, "utf8");

$expedidor_nombre = $_REQUEST['expedidor_nombre'];
$expedidor_nif = $_REQUEST['expedidor_nif'];
$expedidor_telefono = $_REQUEST['expedidor_telefono'];
$expedidor_direccion = $_REQUEST['expedidor_direccion'];
$expedidor_cp = $_REQUEST['expedidor_cp'];
$expedidor_ciudad = $_REQUEST['expedidor_ciudad'];
$expedidor_provincia = $_REQUEST['expedidor_provincia'];

$cargador_nombre = $_REQUEST['cargador_nombre'];
$cargador_nif = $_REQUEST['cargador_nif'];
$cargador_telefono = $_REQUEST['cargador_telefono'];
$cargador_direccion = $_REQUEST['cargador_direccion'];
$cargador_cp = $_REQUEST['cargador_cp'];
$cargador_ciudad = $_REQUEST['cargador_ciudad'];
$cargador_provincia = $_REQUEST['cargador_provincia'];

$cliente_nombre = $_REQUEST['cliente_nombre'];
$cliente_nif = $_REQUEST['cliente_nif'];
$cliente_telefono = $_REQUEST['cliente_telefono'];
$cliente_direccion = $_REQUEST['cliente_direccion'];
$cliente_cp = $_REQUEST['cliente_cp'];
$cliente_ciudad = $_REQUEST['cliente_ciudad'];
$cliente_provincia = $_REQUEST['cliente_provincia'];

$transportista_nombre = $_REQUEST['transportista_nombre'] ?? '';
$transportista_matricula = $_REQUEST['transportista_matricula'] ?? '';

$fecha_carga = $_REQUEST['fecha_carga'] != '' ? formatearFechaDmy($_REQUEST['fecha_carga']) : '';
$localidad_carga = $_REQUEST['localidad_carga'];
$localidad_descarga = $_REQUEST['localidad_descarga'];

$articulos_categoria_1 = [];
$articulos_categoria_2 = [];
$articulos_categoria_3 = [];

foreach ($_REQUEST['id_articulo'] as $key => $value) {
    $sql = "SELECT descripcion_carta, grupo_embalaje, categoria_transporte FROM articulos WHERE id_articulo = '$value'";
    $result = mysqli_query($conex, $sql);
    $row = mysqli_fetch_assoc($result);
    $descripcion_completa = $row['descripcion_carta'] . ', G.E. ' . $row['grupo_embalaje'];
    $n_bultos = $_REQUEST['detalle_bultos'][$key];
    $tipo_bultos = $_REQUEST['detalle_tipo_bultos'][$key];
    $peso = $_REQUEST['detalle_peso'][$key];

    switch ($row['categoria_transporte']) {
        case '1':
            $peso_calculado = $peso * 50;

            $articulos_categoria_1[] = [
                'descripcion' => $descripcion_completa,
                'n_bultos' => $n_bultos,
                'tipo_bultos' => $tipo_bultos,
                'peso' => $peso,
                'peso_calculado' => $peso_calculado
            ];
            break;
        case '2':
            $peso_calculado = $peso * 3;

            $articulos_categoria_2[] = [
                'descripcion' => $descripcion_completa,
                'n_bultos' => $n_bultos,
                'tipo_bultos' => $tipo_bultos,
                'peso' => $peso,
                'peso_calculado' => $peso_calculado
            ];
            break;
        case '3':
            $peso_calculado = $peso * 1;

            $articulos_categoria_3[] = [
                'descripcion' => $descripcion_completa,
                'n_bultos' => $n_bultos,
                'tipo_bultos' => $tipo_bultos,
                'peso' => $peso,
                'peso_calculado' => $peso_calculado
            ];
            break;
    }
}

ob_start();
include 'plantilla_carta_de_porte.php';
$plantilla = ob_get_clean();

echo $plantilla;
