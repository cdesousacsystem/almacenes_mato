<?php
include '../../includes/conex.php';
include '../../includes/funciones.php';

$conex = mysqli_connect(BD_HOST, BD_USER, BD_PSW, BD_NAME);

if (!$conex) {
    die("Error de conexión: " . mysqli_connect_error());
}
mysqli_set_charset($conex, "utf8");

$id_usuario = $_POST["id_usuario"];
$fecha_inicio = $_POST["fecha_inicio"];
$fecha_fin = $_POST["fecha_fin"];
$estado = $_POST["estado"];
$criterios = "";

if ($id_usuario != "" && $id_usuario != null) {
    $criterios = "AND id_usuario = '$id_usuario'";
}

if ($estado != '' && $estado != null) {
    $criterios .= "AND estado = '$estado'";
}

$sql = "SELECT * FROM vacaciones 
        WHERE (fecha_inicio BETWEEN '$fecha_inicio' AND '$fecha_fin' 
        OR fecha_fin BETWEEN '$fecha_inicio' AND '$fecha_fin' 
        OR (fecha_inicio <= '$fecha_inicio' AND fecha_fin >= '$fecha_fin'))
        $criterios 
        ORDER BY fecha_inicio DESC";
$resultado = $conex->query($sql);

$data = array();

if ($resultado->num_rows > 0) {
    while ($row = $resultado->fetch_assoc()) {
        $data[] = $row;
    }
}

foreach ($data as $key => $value) {
    $sqlProv = "SELECT nombre FROM usuarios WHERE id_usuario = " . $value['id_usuario'];
    $resultProv = $conex->query($sqlProv);

    $row = $resultProv->fetch_assoc();
    $data[$key]['usuario'] = $row['nombre'];

    switch ($value['estado']) {
        case 'pendiente':
            $estado = "<div><span class='badge rounded-pill text-bg-warning'><i class='fa-solid fa-circle fa-xs'></i>&nbsp;Pendiente aceptación</span></div>";
            break;
        case 'confirmada':
            $estado = '<div><span class="badge rounded-pill text-bg-success"><i class="fa-solid fa-circle fa-xs"></i>&nbsp;Confirmada</span></div>';
            break;
        case 'rechazada':
            $estado = '<div><span class="badge rounded-pill text-bg-danger"><i class="fa-solid fa-circle fa-xs"></i>&nbsp;Rechazada</span></div>';
            break;
        case 'pendiente_a':
            $estado = "<div><span class='badge rounded-pill text-bg-secondary'><i class='fa-solid fa-circle fa-xs'></i>&nbsp;Pendiente anulación</span></div>";
            break;
        case 'anulada':
            $estado = '<div><span class="badge rounded-pill text-bg-dark"><i class="fa-solid fa-circle fa-xs"></i>&nbsp;Anulada</span></div>';
            break;
    }
    $data[$key]['row_estado'] = $estado;

    $data[$key]['fecha_inicio_formateada'] = "<div><span style='display: none'>" . $value['fecha_inicio'] . "</span>" . formatearFechaDmy($value['fecha_inicio']) . "</div>";
    $data[$key]['fecha_fin_formateada'] = "<div><span style='display: none'>" . $value['fecha_fin'] . "</span>" . formatearFechaDmy($value['fecha_fin']) . "</div>";
}

$conex->close();

echo json_encode(array("data" => $data));
?>