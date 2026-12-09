<?php
//ini_set('display_errors', 1);
//ini_set('display_startup_errors', 1);
//error_reporting(E_ALL);
session_start();
require_once "../../includes/conex.php";
require_once "../../includes/funciones.php";

if ($conex->connect_error) {
    die("Error de conexión: " . $conex->connect_error);
}
mysqli_set_charset($conex, "utf8");

// DataTables parameters
$draw = isset($_GET['draw']) ? intval($_GET['draw']) : 0;
$start = isset($_GET['start']) ? intval($_GET['start']) : 0;
$length = isset($_GET['length']) ? intval($_GET['length']) : 10;
$searchValue = isset($_GET['search']['value']) ? $_GET['search']['value'] : '';
$tipoFiltro = isset($_GET['filtro']) ? $_GET['filtro'] : 'borrador';
if ($tipoFiltro === 'borrador') {
    $columns = [
        'f.numero_borrador',
        'c.codigo_cliente',
        "COALESCE(NULLIF(c.nombre_fiscal, ''), 'Sin Asignar')",
        'f.total',
        'f.fecha',
        'f.estado',
        'f.id_factura'
    ];
    $columnaNumero = 'f.numero_borrador';
} else {
    $columns = [
        'f.numero_factura',
        'c.codigo_cliente',
        "COALESCE(NULLIF(c.nombre_fiscal, ''), 'Sin Asignar')",
        'f.total',
        'f.fecha',
        'f.estado',
        'f.id_factura'
    ];
    $columnaNumero = 'f.numero_factura';
}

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
    $orderBy = ['f.fecha DESC', $columnaNumero . ' DESC'];
}

$orderSql = implode(', ', $orderBy);

// Build WHERE clause
$where = "WHERE 1=1";
$tipoWhere = $tipoFiltro === 'borrador'
    ? " AND f.numero_factura = 0 AND f.numero_borrador != 0"
    : " AND f.numero_factura != 0";

if (!empty($searchValue)) {
    $searchValue = $conex->real_escape_string($searchValue);
    $where .= " AND (
        f.numero_factura LIKE '%$searchValue%' OR
        f.numero_borrador LIKE '%$searchValue%' OR
        c.codigo_cliente LIKE '%$searchValue%' OR
        f.total LIKE '%$searchValue%' OR
        f.fecha LIKE '%$searchValue%' OR
        f.estado LIKE '%$searchValue%' OR
        COALESCE(NULLIF(c.nombre_fiscal, ''), 'Sin Asignar') LIKE '%$searchValue%'
    )";
}

// Get total records
$totalRecordsQuery = "SELECT COUNT(*) as total FROM facturas f WHERE 1=1 $tipoWhere";
$totalRecordsResult = $conex->query($totalRecordsQuery);
$totalRecords = $totalRecordsResult->fetch_assoc()['total'];

// Get filtered records
$totalFilteredQuery = "SELECT COUNT(*) as total FROM facturas f 
                    LEFT JOIN clientes c ON f.codigo_cliente = c.codigo_cliente
                    $where $tipoWhere";
$totalFilteredResult = $conex->query($totalFilteredQuery);
$totalFiltered = $totalFilteredResult->fetch_assoc()['total'];

if ($tipoFiltro === 'borrador') {
    // Main data query
    $sql = "SELECT f.*, COALESCE(NULLIF(c.nombre_fiscal, ''), 'Sin Asignar') AS nombre_cliente,
            c.codigo_cliente, f.numero_borrador AS numero
            FROM facturas f LEFT JOIN clientes c ON f.codigo_cliente = c.codigo_cliente
            $where $tipoWhere ORDER BY $orderSql LIMIT $start, $length";
    $resultado = $conex->query($sql);
} else {
    // Main data query
    $sql = "SELECT f.*, COALESCE(NULLIF(c.nombre_fiscal, ''), 'Sin Asignar') AS nombre_cliente,
            c.codigo_cliente, f.numero_factura AS numero
            FROM facturas f LEFT JOIN clientes c ON f.codigo_cliente = c.codigo_cliente
            $where $tipoWhere ORDER BY $orderSql LIMIT $start, $length";
    $resultado = $conex->query($sql);
}

$data = array();

if ($resultado && $resultado->num_rows > 0) {
    while ($row = $resultado->fetch_assoc()) {
        $row['fecha'] = formatearFechaDmy($row['fecha']);
        $row['total'] = number_format($row['total'], 2);
        $row['nombre_cliente'] = $row['nombre_cliente'] ?? 'Sin Asignar';
        $data[] = $row;
    }
}

$conex->close();

echo json_encode([
    "draw" => $draw,
    "recordsTotal" => intval($totalRecords),
    "recordsFiltered" => intval($totalFiltered),
    "data" => $data
]);
?>
