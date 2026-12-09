<?php
//alerta de errores
// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
// error_reporting(E_ALL);
session_start();
require_once "../../includes/conex.php";
require_once "../../includes/funciones.php";
//control de errores

if ($conex->connect_error) {
    die("Error de conexión: " . $conex->connect_error);
}
mysqli_set_charset($conex, "utf8");
$values = [
    'id_factura' => $_POST['id_factura'] ?? '',
    'fecha_acuerdo' => $_POST['fecha_acuerdo'] ?? '',
    'fecha_acuerdo2' => $_POST['fecha_acuerdo2'] ?? '',
    'texto_legal' => $_POST['texto_legal'] ?? ''
];

    $sql = "UPDATE facturas SET
                fecha_acuerdo = '{$values['fecha_acuerdo']}',
                fecha_acuerdo2 = '{$values['fecha_acuerdo2']}',
                texto_legal = '{$values['texto_legal']}',
                codigo_organo_gestor = '{$_POST['codigo_organo_gestor']}',
                codigo_unidad_tramitadora = '{$_POST['codigo_unidad_tramitadora']}',
                codigo_oficina_contable = '{$_POST['codigo_oficina_contable']}',
                nombre_organo_gestor = '{$_POST['nombre_organo_gestor']}',
                nombre_unidad_tramitadora = '{$_POST['nombre_unidad_tramitadora']}',
                nombre_oficina_contable = '{$_POST['nombre_oficina_contable']}'
            WHERE id_factura = '{$values['id_factura']}'";
    $resultActualizar = $conex->query($sql);


    if ($resultActualizar) {
        echo json_encode(['success' => true, 'id_factura' => $values['id_factura']]);
    } else {
        echo json_encode(['success' => false, 'error' => $conex->error]);
    }
$conex->close();
?>

