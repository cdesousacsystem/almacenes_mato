<?php
require_once "../../includes/conex.php";

$conexion = new mysqli(BD_HOST, BD_USER, BD_PSW, BD_NAME);
if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}
mysqli_set_charset($conexion, "utf8");

header('Content-Type: application/json');

function calcularDigitoEAN13($codigo12) {
    $suma = 0;

    for ($i = 0; $i < 12; $i++) {
        $num = intval($codigo12[$i]);
        $suma += ($i % 2 === 0) ? $num : $num * 3;
    }

    $resto = $suma % 10;
    return ($resto === 0) ? 0 : 10 - $resto;
}

if (empty($_POST['ids']) || !is_array($_POST['ids'])) {
    echo json_encode([
        'ok' => false,
        'error' => 'Lista de artículos no válida'
    ]);
    exit;
}

$ids = array_map('intval', $_POST['ids']);
$total = 0;

foreach ($ids as $id_articulo) {

    do {
        // Prefijo 84 (España) + 9 números aleatorios = 12 dígitos
        $base = '84' . str_pad(mt_rand(0, 999999999), 9, '0', STR_PAD_LEFT);
        $digito = calcularDigitoEAN13($base);
        $ean13 = $base . $digito;

        // Comprobar que no existe
        $check = mysqli_query($conexion, "
            SELECT 1 
            FROM articulos 
            WHERE cod_barra = '$ean13'
            LIMIT 1
        ");

    } while (mysqli_num_rows($check) > 0);

    // Guardar código
    mysqli_query($conexion, "
        UPDATE articulos 
        SET cod_barra = '$ean13'
        WHERE id_articulo = $id_articulo
    ");

    $total++;
}

echo json_encode([
    'ok' => true,
    'total' => $total
]);
