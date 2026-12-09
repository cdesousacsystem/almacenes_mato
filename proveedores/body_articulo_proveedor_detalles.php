<?php
// Mostrar errores para depuración
// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
// error_reporting(E_ALL);

require_once "../includes/conex.php";

// Validar que id_articulo y id_proveedor estén presentes en la URL
if (!isset($_GET['id_articulo']) || empty($_GET['id_articulo']) || !isset($_GET['id_proveedor']) || empty($_GET['id_proveedor'])) {
    die("Error: id_articulo o id_proveedor no especificado.");
}

$idArticulo = $_GET['id_articulo'];
$idProveedor = $_GET['id_proveedor'];

// Preparar y ejecutar consulta para obtener los detalles de los pedidos del artículo para el proveedor
$sqlPedidos = $conex->prepare("
    SELECT pd.* 
    FROM pedidos_det pd
    INNER JOIN pedidos p ON pd.id_pedido = p.id_pedido
    WHERE pd.id_articulo = ? AND p.codigo_proveedor = ?
");
$sqlPedidos->bind_param("ii", $idArticulo, $idProveedor);
$sqlPedidos->execute();
$resultPedidos = $sqlPedidos->get_result();

// Verificar si hay resultados
if ($resultPedidos->num_rows === 0) {
    die("No se encontraron detalles de pedidos para el artículo y proveedor especificados.");
}

// Generar tabla de resultados con barra de búsqueda y selección de parámetro
echo '
<div class="card">
    <div class="input-group mb-3">
        <select id="searchParameterPedidos" class="form-select" onchange="toggleDateInputs()">
            <option value="0">descripcion</option>
            <option value="1">coste</option>
            <option value="2">univen</option>
            <option value="3">cantidad</option>
            <option value="4">cantidad_recibido</option>
            <option value="5">precio_uni</option>
            <option value="6">dto</option>
            <option value="7">importe</option>
            <option value="8">fecha_recepcion</option>
            <option value="9">iva</option>
        </select>
        <input type="text" id="searchPedidos" onkeyup="filterTable(\'searchPedidos\', \'pedidosTable\', \'searchParameterPedidos\')" placeholder="Buscar en pedidos..." class="form-control">
    </div>
    <div class="input-group mb-3" id="dateRangeFilter" style="display: none;">
        <input type="date" id="startDate" class="form-control"  placeholder="Desde" onchange="filterTable(&#39;searchPedidos&#39;, &#39;pedidosTable&#39;, &#39;searchParameterPedidos&#39;)">
        <input type="date" id="endDate" class="form-control"  placeholder="Hasta" onchange="filterTable(&#39;searchPedidos&#39;, &#39;pedidosTable&#39;, &#39;searchParameterPedidos&#39;)">
    </div>
    <table class="table table-striped" id="pedidosTable">
        <thead>
            <tr>
                <th>descripcion</th>
                <th>coste</th>
                <th>univen</th>
                <th>cantidad</th>
                <th>cantidad_recibido</th>
                <th>precio_uni</th>
                <th>dto</th>
                <th>importe</th>
                <th>fecha_recepcion</th>
                <th>iva</th>
            </tr>
        </thead>
        <tbody>';

while ($pedido = $resultPedidos->fetch_assoc()) {
    echo '<tr>
        <td>' . htmlspecialchars($pedido["descripcion"]) . '</td>
        <td>' . htmlspecialchars($pedido["coste"]) . '</td>
        <td>' . htmlspecialchars($pedido["univen"]) . '</td>
        <td>' . htmlspecialchars($pedido["cantidad"]) . '</td>
        <td>' . htmlspecialchars($pedido["cantidad_recibido"]) . '</td>
        <td>' . htmlspecialchars($pedido["precio_uni"]) . '</td>
        <td>' . htmlspecialchars($pedido["dto"]) . '</td>
        <td>' . htmlspecialchars($pedido["importe"]) . '</td>
        <td>' . htmlspecialchars($pedido["fecha_recepcion"]) . '</td>
        <td>' . htmlspecialchars($pedido["iva"]) . '</td>
    </tr>';
}

echo '</tbody></table></div>';

?>