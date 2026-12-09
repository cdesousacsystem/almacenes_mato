<?php
require_once "../../includes/conex.php";
// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
// error_reporting(E_ALL);

$conexion = new mysqli(BD_HOST, BD_USER, BD_PSW, BD_NAME);
if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}
mysqli_set_charset($conexion, "utf8");

$idProveedor = $_POST["id"];
$listaAlbaranes = array();

$sqlPedidos = "SELECT id_pedido FROM pedidos WHERE codigo_proveedor = '$idProveedor'";
$resultadoPedidos = $conexion->query($sqlPedidos);

while ($row = $resultadoPedidos->fetch_assoc()) {
    $sqlAlbaranes = "SELECT * FROM albaranes_pedidos WHERE id_pedido = " . $row['id_pedido'] . " and facturado != 'si'";
    $resultadoAlbaranes = $conexion->query($sqlAlbaranes);
    while ($rowAlbaranes = $resultadoAlbaranes->fetch_assoc()) {
        $listaAlbaranes[] = [
            "id" => $rowAlbaranes['id'],
            "id_pedido" => $rowAlbaranes['id_pedido'],
            "numero_albaran" => $rowAlbaranes['numero_albaran'],
        ];
    }
}

foreach ($listaAlbaranes as $albaran) {
    echo "<tr>";
    echo "<td><input type='checkbox' id='" . $albaran['id'] . "' data-pedido='\"" . $albaran['id_pedido'] ."\"' onclick='buscarPedido(\"" . $albaran['numero_albaran'] . "\", this.checked, this.id)'></td>";
    echo "<td>" . $albaran['numero_albaran'] . "</td>";
}