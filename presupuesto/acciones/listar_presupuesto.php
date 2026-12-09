<?php
session_start();
require_once "../../includes/conex.php";
require_once "../../includes/funciones.php";

$conexion = new mysqli(BD_HOST, BD_USER, BD_PSW, BD_NAME);
if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}
mysqli_set_charset($conexion, "utf8");

// DataTables parameters
$start = isset($_GET['start']) ? intval($_GET['start']) : 0;
$length = isset($_GET['length']) ? intval($_GET['length']) : 10;
$search = isset($_GET['search']['value']) ? $conexion->real_escape_string($_GET['search']['value']) : '';

// columnas de la tabla para realizar la busqueda y ordenamiento
$columns = [
    'p.numero_presupuesto',
    'c.codigo_cliente',
    'c.nombre_fiscal',
    'p.total',
    'p.fecha',
    'p.estado',
    'p.id_presupuesto'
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
    $orderBy = ['p.fecha DESC', 'p.numero_presupuesto DESC'];
}

$orderSql = implode(', ', $orderBy);

// filtros de busqueda
$where = "WHERE 1=1";
if ($search != '') {
    $where .= " AND (
        p.numero_presupuesto LIKE '%$search%' OR
        c.codigo_cliente LIKE '%$search%' OR
        c.nombre_fiscal LIKE '%$search%' OR
        p.total LIKE '%$search%' OR
        p.fecha LIKE '%$search%' OR
        p.estado LIKE '%$search%'
    )";
}

// Total registros
$sqlTotal = "SELECT COUNT(*) as total FROM presupuestos p 
                LEFT JOIN clientes c ON p.codigo_cliente = c.codigo_cliente
                $where";
$resTotal = $conexion->query($sqlTotal);
$totalData = $resTotal->fetch_assoc()['total'];

// consulta principal con limite y orden
$sql = "SELECT 
    p.*, 
    c.nombre_fiscal AS nombre_fiscal_cliente,
    c.codigo_cliente,
    EXISTS (
        SELECT 1
        FROM convertidos co
        WHERE co.id_presupuesto = p.id_presupuesto
          AND co.id_albaran IS NOT NULL
    ) AS tiene_albaran
    FROM presupuestos p
    LEFT JOIN clientes c ON p.codigo_cliente = c.codigo_cliente
    $where
    ORDER BY $orderSql
    LIMIT $start, $length";
$resultado = $conexion->query($sql);

$data = array();
if ($resultado->num_rows > 0) {
    while ($row = $resultado->fetch_assoc()) {
        $row['fecha'] = formatearFechaDmy($row['fecha']);
        $row['total'] = number_format($row['total'], 2);
        $row['tiene_albaran'] = (bool)$row['tiene_albaran'];
        $data[] = $row;
    }
}

$conexion->close();

echo json_encode([
    "draw" => isset($_GET['draw']) ? intval($_GET['draw']) : 0,
    "recordsTotal" => intval($totalData),
    "recordsFiltered" => intval($totalData),
    "data" => $data
]);
?>
