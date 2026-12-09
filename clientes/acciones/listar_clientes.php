<?php
require_once "../../includes/conex.php";

$conexion = new mysqli(BD_HOST, BD_USER, BD_PSW, BD_NAME);
if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}
mysqli_set_charset($conexion, "utf8");

// DataTables parameters
$draw = isset($_GET['draw']) ? intval($_GET['draw']) : 0;
$start = isset($_GET['start']) ? intval($_GET['start']) : 0;
$length = isset($_GET['length']) ? intval($_GET['length']) : 10;
$searchValue = isset($_GET['search']['value']) ? $conexion->real_escape_string($_GET['search']['value']) : '';
$orderColumnIndex = isset($_GET['order'][0]['column']) ? intval($_GET['order'][0]['column']) : 0;
$orderDir = isset($_GET['order'][0]['dir']) && in_array($_GET['order'][0]['dir'], ['asc', 'desc']) ? $_GET['order'][0]['dir'] : 'desc';

// Column mapping for ordering
$columns = [
    0 => 'nombre_fiscal',
    1 => 'cif',
    2 => 'direccion',
    3 => 'poblacion',
    4 => 'telefono',
    5 => 'movil',
    6 => 'email',
    7 => 'codigo_cliente'
];

// Total records
$sqlTotal = "SELECT COUNT(*) as total FROM clientes";
$resTotal = $conexion->query($sqlTotal);
$rowTotal = $resTotal->fetch_assoc();
$recordsTotal = $rowTotal['total'];

// Filtering
$where = "";
if (!empty($searchValue)) {
    $where = "WHERE nombre_fiscal LIKE '%$searchValue%' OR cif LIKE '%$searchValue%' OR direccion LIKE '%$searchValue%' OR poblacion LIKE '%$searchValue%' OR telefono LIKE '%$searchValue%' OR movil LIKE '%$searchValue%' OR email LIKE '%$searchValue%'";
}

// Total filtered records
$sqlFiltered = "SELECT COUNT(*) as total FROM clientes $where";
$resFiltered = $conexion->query($sqlFiltered);
$rowFiltered = $resFiltered->fetch_assoc();
$recordsFiltered = $rowFiltered['total'];

// Ordering and limit
$orderBy = isset($columns[$orderColumnIndex]) ? $columns[$orderColumnIndex] : 'nombre_fiscal';
$sql = "SELECT * FROM clientes $where ORDER BY $orderBy $orderDir LIMIT $start, $length";
$resultado = $conexion->query($sql);

$data = array();
if ($resultado && $resultado->num_rows > 0) {
    while ($row = $resultado->fetch_assoc()) {
        $data[] = $row;
    }
}
$conexion->close();

echo json_encode([
    "draw" => $draw,
    "recordsTotal" => intval($recordsTotal),
    "recordsFiltered" => intval($recordsFiltered),
    "data" => $data
]);
?>