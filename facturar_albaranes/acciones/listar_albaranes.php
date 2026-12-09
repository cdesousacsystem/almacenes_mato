<?php
session_start();
require_once "../../includes/conex.php";
require_once "../../includes/funciones.php";

header('Content-Type: application/json; charset=utf-8');

$conexion = new mysqli(BD_HOST, BD_USER, BD_PSW, BD_NAME);
if ($conexion->connect_error) {
    http_response_code(500);
    echo json_encode([
        'draw' => isset($_POST['draw']) ? intval($_POST['draw']) : 0,
        'recordsTotal' => 0,
        'recordsFiltered' => 0,
        'data' => [],
        'error' => 'Error de conexión con la base de datos.'
    ]);
    exit;
}
$conexion->set_charset('utf8');

$draw = isset($_POST['draw']) ? intval($_POST['draw']) : 0;
$start = isset($_POST['start']) ? max(0, intval($_POST['start'])) : 0;
$length = isset($_POST['length']) ? intval($_POST['length']) : 10;
$length = $length === -1 ? 1000000 : max(1, $length);
$search = isset($_POST['search']['value']) ? trim($_POST['search']['value']) : '';
$orderColumnIndex = isset($_POST['order'][0]['column']) ? intval($_POST['order'][0]['column']) : 5;
$orderDir = isset($_POST['order'][0]['dir']) && in_array($_POST['order'][0]['dir'], ['asc', 'desc'], true)
    ? $_POST['order'][0]['dir']
    : 'desc';

$columns = [
    'p.numero_albaran',
    'p.codigo_cliente',
    'nombre_fiscal_cliente',
    'p.total',
    'p.fecha',
    'p.estado',
    'p.id_albaran'
];
$orderColumn = isset($columns[$orderColumnIndex]) ? $columns[$orderColumnIndex] : 'p.fecha';

$conditions = [
    "NOT EXISTS (
        SELECT 1
        FROM convertidos cv
        WHERE cv.id_albaran = CONVERT(p.id_albaran USING latin1)
          AND cv.id_factura != '0'
    )"
];

$conditions[] = "p.contado =  '0'";

// Filtros disponibles en facturar_albaranes/listado.php.
if (isset($_POST['cliente']) && $_POST['cliente'] !== '') {
    $cliente = $conexion->real_escape_string($_POST['cliente']);
    $conditions[] = "p.codigo_cliente = '$cliente'";
}

if (isset($_POST['fecha_desde']) && $_POST['fecha_desde'] !== '') {
    $fechaDesde = $conexion->real_escape_string($_POST['fecha_desde']);
    $conditions[] = "p.fecha >= '$fechaDesde'";
}

if (isset($_POST['fecha_hasta']) && $_POST['fecha_hasta'] !== '') {
    $fechaHasta = $conexion->real_escape_string($_POST['fecha_hasta']);
    $conditions[] = "p.fecha <= '$fechaHasta'";
}

$baseWhere = 'WHERE ' . implode(' AND ', $conditions);
$where = $baseWhere;

if ($search !== '') {
    $search = $conexion->real_escape_string($search);
    $where .= " AND (
        p.numero_albaran LIKE '%$search%' OR
        p.codigo_cliente LIKE '%$search%' OR
        c.nombre_fiscal LIKE '%$search%' OR
        c.nombre_comercial LIKE '%$search%' OR
        p.total LIKE '%$search%' OR
        p.fecha LIKE '%$search%' OR
        DATE_FORMAT(p.fecha, '%d/%m/%Y') LIKE '%$search%' OR
        p.estado LIKE '%$search%'
    )";
}

$from = "FROM albaranes p
    LEFT JOIN clientes c ON c.codigo_cliente = p.codigo_cliente";

$sqlTotal = "SELECT COUNT(*) AS total FROM albaranes p $baseWhere";
$resTotal = $conexion->query($sqlTotal);
$totalData = $resTotal ? intval($resTotal->fetch_assoc()['total']) : 0;

$sqlFiltered = "SELECT COUNT(*) AS total $from $where";
$resFiltered = $conexion->query($sqlFiltered);
$totalFiltered = $resFiltered ? intval($resFiltered->fetch_assoc()['total']) : 0;

$sql = "SELECT
            p.id_albaran,
            p.numero_albaran,
            p.codigo_cliente,
            COALESCE(
                NULLIF(TRIM(c.nombre_fiscal), ''),
                NULLIF(TRIM(c.nombre_comercial), ''),
                'Sin asignar'
            ) AS nombre_fiscal_cliente,
            p.total,
            p.fecha,
            p.estado
        $from
        $where
        ORDER BY $orderColumn $orderDir
        LIMIT $start, $length";

$resultado = $conexion->query($sql);
$data = [];

if ($resultado) {
    while ($row = $resultado->fetch_assoc()) {
        $row['fecha'] = formatearFechaDmy($row['fecha']);
        $row['total'] = number_format((float)$row['total'], 2, '.', '');
        $data[] = $row;
    }
}

if (!$resTotal || !$resFiltered || !$resultado) {
    http_response_code(500);
    $error = 'No se pudieron consultar los albaranes.';
} else {
    $error = null;
}

$conexion->close();

$response = [
    'draw' => $draw,
    'recordsTotal' => $totalData,
    'recordsFiltered' => $totalFiltered,
    'data' => $data
];

if ($error !== null) {
    $response['error'] = $error;
}

echo json_encode($response, JSON_UNESCAPED_UNICODE);
?>