<?php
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
$orderColumnIndex = isset($_GET['order'][0]['column']) ? intval($_GET['order'][0]['column']) : 0;
$orderColumn = 'numero_factura'; // Default column
$orderDir = isset($_GET['order'][0]['dir']) && $_GET['order'][0]['dir'] === 'asc' ? 'ASC' : 'DESC';

// Map DataTables column index to DB column
$columns = [
    'numero_factura',
    'codigo_cliente',
    'nombre_cliente', // This will be handled after fetching
    'total',
    'fecha',
    'estado',
    'id_factura'
];
if (isset($columns[$orderColumnIndex])) {
    $orderColumn = $columns[$orderColumnIndex];
    if ($orderColumn == 'nombre_cliente') $orderColumn = 'codigo_cliente'; // fallback
}

// Build WHERE clause
$where = "WHERE 1=1";
if (!empty($searchValue)) {
    $searchValue = $conex->real_escape_string($searchValue);
    $where .= " AND (
        numero_factura LIKE '%$searchValue%' OR
        codigo_cliente LIKE '%$searchValue%' OR
        total LIKE '%$searchValue%' OR
        fecha LIKE '%$searchValue%' OR
        estado LIKE '%$searchValue%'
    )";
}

// Get total records
$totalRecordsQuery = "SELECT COUNT(*) as total FROM facturas_rect";
$totalRecordsResult = $conex->query($totalRecordsQuery);
$totalRecords = $totalRecordsResult->fetch_assoc()['total'];

// Get filtered records
$totalFilteredQuery = "SELECT COUNT(*) as total FROM facturas_rect $where";
$totalFilteredResult = $conex->query($totalFilteredQuery);
$totalFiltered = $totalFilteredResult->fetch_assoc()['total'];

// Main data query
$sql = "SELECT * FROM facturas_rect $where ORDER BY $orderColumn $orderDir LIMIT $start, $length";
$resultado = $conex->query($sql);

$data = array();

if ($resultado && $resultado->num_rows > 0) {
    while ($row = $resultado->fetch_assoc()) {
        $nombreCliente = 'Sin Asignar';
        if (!empty($row['codigo_cliente'])) {
            $cliente_sql = "SELECT nombre_fiscal, nombre_comercial FROM clientes WHERE codigo_cliente='" . $row['codigo_cliente'] . "'";
            $cliente_resultado = $conex->query($cliente_sql);
            if ($cliente_resultado && $cliente_resultado->num_rows > 0) {
                $cliente_row = $cliente_resultado->fetch_assoc();
                if (!empty($cliente_row['nombre_fiscal'])) {
                    $nombreCliente = $cliente_row['nombre_fiscal'];
                } else {
                    $nombreCliente = $cliente_row['nombre_comercial'];
                }
            }
        }
        $row['fecha'] = formatearFechaDmy($row['fecha']);
        $row['total'] = number_format($row['total'], 2);
        $row['nombre_cliente'] = $nombreCliente;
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