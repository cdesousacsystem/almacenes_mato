<?php
session_start();
require_once "../../includes/conex.php";
require_once "../../includes/funciones.php";

$conexion = new mysqli(BD_HOST, BD_USER, BD_PSW, BD_NAME);
if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}
mysqli_set_charset($conexion, "utf8");

// DataTables envía esta petición por POST.
$start = isset($_POST['start']) ? intval($_POST['start']) : 0;
$length = isset($_POST['length']) ? intval($_POST['length']) : 10;
$search = isset($_POST['search']['value']) ? $conexion->real_escape_string($_POST['search']['value']) : '';

// columnas de la tabla para realizar la busqueda y ordenamiento
$columns = [
    'numero_albaran',
    'numero_cliente',
    'nombre_fiscal_cliente',
    'total',
    'fecha'
];

$orderBy = [];
$ordenesSolicitados = isset($_GET['order']) && is_array($_GET['order']) ? $_GET['order'] : [];

foreach ($ordenesSolicitados as $ordenSolicitado) {
    $indiceColumna = isset($ordenSolicitado['column']) ? intval($ordenSolicitado['column']) : -1;
    if (!array_key_exists($indiceColumna, $columns)) {
        continue;
    }

    $direccion = isset($ordenSolicitado['dir']) && strtolower($ordenSolicitado['dir']) === 'asc'
        ? 'ASC'
        : 'DESC';
    $orderBy[] = $columns[$indiceColumna] . ' ' . $direccion;
}

if (empty($orderBy)) {
    $orderBy = ['p.fecha DESC', 'p.numero_albaran DESC'];
}

$orderSql = implode(', ', $orderBy);

$serieAlbaranSql = "CASE sa.tipo
    WHEN 1 THEN sv.serie_albaran_1
    WHEN 2 THEN sv.serie_albaran_2
    WHEN 3 THEN sv.serie_albaran_3
    WHEN 4 THEN sv.serie_albaran_4
    ELSE ''
END";

// filtros de busqueda
$where = "WHERE 1=1";

//Almacen
$delegacion = isset($_POST['delegacion']) ? intval($_POST['delegacion']) : 0;
if ($delegacion > 0) {
    $sql_almacen = "SELECT id_almacen FROM almacenes WHERE id_delegacion = '$delegacion'";
    $resultado_almacen = $conexion->query($sql_almacen);
    $row_almacen = $resultado_almacen->fetch_assoc();
    $id_almacen = $row_almacen['id_almacen'];

    $where .= " AND p.id_almacen = '$id_almacen'";
}

//Serie
$serie = isset($_POST['serie']) ? intval($_POST['serie']) : 1;
$where .= " AND p.id_sub_almacen IN (
            SELECT id_sub_almacen
            FROM sub_almacenes
            WHERE tipo = $serie
        )";

//Numero desde / hasta
$numeroDesde = $_POST['numero_desde'] ?? '';
$numeroHasta = $_POST['numero_hasta'] ?? '';

if ($numeroDesde !== '' && $numeroHasta !== '') {
    $numeroDesde = intval($numeroDesde);
    $numeroHasta = intval($numeroHasta);

    $where .= " AND p.numero_albaran BETWEEN $numeroDesde AND $numeroHasta";
} elseif ($numeroDesde !== '') {
    $numeroDesde = intval($numeroDesde);

    $where .= " AND p.numero_albaran >= $numeroDesde";
} elseif ($numeroHasta !== '') {
    $numeroHasta = intval($numeroHasta);

    $where .= " AND p.numero_albaran <= $numeroHasta";
}

if ($search != '') {
    $where .= " AND (
        p.numero_albaran LIKE '%$search%' OR
        CONCAT(COALESCE($serieAlbaranSql, ''), '-', p.numero_albaran) LIKE '%$search%' OR
        c.numero_cliente LIKE '%$search%' OR
        c.nombre_fiscal LIKE '%$search%' OR
        p.total LIKE '%$search%' OR
        p.fecha LIKE '%$search%'
    )";
}

// Total registros
$sqlTotal = "SELECT COUNT(*) as total FROM albaranes";
$resTotal = $conexion->query($sqlTotal);
$totalData = $resTotal->fetch_assoc()['total'];

// Total registros filtrados
$sqlFiltered = "SELECT COUNT(*) as total
    FROM albaranes p
    LEFT JOIN clientes c ON p.codigo_cliente = c.codigo_cliente
    LEFT JOIN series_venta sv ON p.id_serie = sv.id
    LEFT JOIN sub_almacenes sa ON p.id_sub_almacen = sa.id_sub_almacen
    LEFT JOIN delegaciones d ON sv.id_delegacion = d.id
    $where";

$resFiltered = $conexion->query($sqlFiltered);
$totalFiltered = $resFiltered->fetch_assoc()['total'];

// consulta principal con limite y orden
$sql = "SELECT 
    p.*, 
    c.nombre_fiscal AS nombre_fiscal_cliente,
    c.numero_cliente,
    sv.id_delegacion,
    d.descripcion AS nombre_delegacion,
    $serieAlbaranSql AS serie_albaran
    FROM albaranes p
    LEFT JOIN clientes c ON p.codigo_cliente = c.codigo_cliente
    LEFT JOIN series_venta sv ON p.id_serie = sv.id
    LEFT JOIN sub_almacenes sa ON p.id_sub_almacen = sa.id_sub_almacen
    LEFT JOIN delegaciones d ON sv.id_delegacion = d.id
    $where
    ORDER BY $orderSql
    LIMIT $start, $length";
$resultado = $conexion->query($sql);

$data = array();
if ($resultado->num_rows > 0) {
    while ($row = $resultado->fetch_assoc()) {
        $row['fecha'] = formatearFechaDmy($row['fecha']);
        $row['total'] = number_format($row['total'], 2);
        $data[] = $row;
    }
}

foreach ($data as $key => $value) {
    $data[$key]['numero_albaran'] = $value['serie_albaran'] . '-' . $value['numero_albaran'];
}

$conexion->close();

echo json_encode([
    "draw" => isset($_POST['draw']) ? intval($_POST['draw']) : 0,
    "recordsTotal" => intval($totalData),
    "recordsFiltered" => intval($totalFiltered),
    "data" => $data
]);
?>
