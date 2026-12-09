<?php
// Mostrar errores para depuración
// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
// error_reporting(E_ALL);

require_once "../includes/conex.php";

// Validar que id_articulo y id_proveedor estén presentes en la URL
if (!isset($_GET['id_articulo']) || empty($_GET['id_articulo']) || !isset($_GET['id_cliente']) || empty($_GET['id_cliente'])) {
    die("Error: id_articulo o id_cliente no especificado.");
}

$idArticulo = $_GET['id_articulo'];
$idCliente = $_GET['id_cliente'];
$tipo = $_GET['tipo'];

// Preparar y ejecutar consulta para obtener los detalles de los albaranes del artículo para el proveedor
if ($tipo == 'albaran') {
    $sqlPedidos = $conex->prepare("
        SELECT ad.*, 'albaran' AS tipo
        FROM albaranes_det ad
        INNER JOIN albaranes alb ON ad.id_albaran = alb.id_albaran
        WHERE ad.id_articulo = ? AND alb.codigo_cliente = ?
    ");
    if ($sqlPedidos) {
        $sqlPedidos->bind_param("ii", $idArticulo, $idCliente);
        $sqlPedidos->execute();
        $resultPedidos = $sqlPedidos->get_result();
    } else {
        die("Error en la preparación de la consulta: " . $conex->error);
    }
} else if ($tipo == 'factura') {
    $sqlPedidos = $conex->prepare("
        SELECT fd.*, 'factura' AS tipo
        FROM facturas_det fd
        INNER JOIN facturas f ON fd.id_factura = f.id_factura
        WHERE fd.id_articulo = ? AND f.codigo_cliente = ?
    ");
    if ($sqlPedidos) {
        $sqlPedidos->bind_param("ii", $idArticulo, $idCliente);
        $sqlPedidos->execute();
        $resultPedidos = $sqlPedidos->get_result();
    } else {
        die("Error en la preparación de la consulta: " . $conex->error);
    }
} else {
    $sqlPedidos = $conex->prepare("
        SELECT alb.fecha AS fecha, ad.id_articulo, ad.descripcion, ad.coste, ad.univen, ad.cantidad, ad.precio_uni, ad.dto, ad.importe, ad.iva, 'albaran' AS tipo
        FROM albaranes_det ad
        INNER JOIN albaranes alb ON ad.id_albaran = alb.id_albaran
        WHERE ad.id_articulo = ? AND alb.codigo_cliente = ?
        UNION ALL
        SELECT f.fecha AS fecha, fd.id_articulo, fd.descripcion, fd.coste, fd.univen, fd.cantidad, fd.precio_uni, fd.dto, fd.importe, fd.iva, 'factura' AS tipo
        FROM facturas_det fd
        INNER JOIN facturas f ON fd.id_factura = f.id_factura
        WHERE fd.id_articulo = ? AND f.codigo_cliente = ?
    ");
    if ($sqlPedidos) {
        $sqlPedidos->bind_param("iiii", $idArticulo, $idCliente, $idArticulo, $idCliente);
        $sqlPedidos->execute();
        $resultPedidos = $sqlPedidos->get_result();
    } else {
        die("Error en la preparación de la consulta: " . $conex->error);
    }
}
// Generar tabla de resultados con barra de búsqueda y selección de parámetro
echo '
<div class="card">
    <div class="input-group mb-3">
        <select id="searchParameterPedidos" class="form-select" onchange="filterTable(&#39;searchPedidos&#39;, &#39;pedidosTable&#39;, &#39;searchParameterPedidos&#39;)">
            <option value="0">fecha_compra</option> <!-- Asegúrate de que este índice sea correcto -->
            <option value="1">descripcion</option>
            <option value="2">procedencia</option>
            <option value="3">coste</option>
            <option value="4">unidad_venta</option>
            <option value="5">cantidad</option>
            <option value="6">precio_uni</option>
            <option value="7">dto</option>
            <option value="8">importe</option>
            <option value="9">precio_iva</option>
            <option value="10">iva</option>
        </select>
        <input type="text" id="searchPedidos" onkeyup="filterTable(&quot;searchPedidos&quot;, &quot;pedidosTable&quot;, &quot;searchParameterPedidos&quot;)" placeholder="Buscar en pedidos..." class="form-control">
    </div>
    <!-- Inputs para rango de fechas -->
    <div class="input-group mb-3" id="dateRangeFilter" style="display: none;">
        <input type="date" id="startDate" class="form-control"  placeholder="Desde" onchange="filterTable(&#39;searchPedidos&#39;, &#39;pedidosTable&#39;, &#39;searchParameterPedidos&#39;)">
        <input type="date" id="endDate" class="form-control"  placeholder="Hasta" onchange="filterTable(&#39;searchPedidos&#39;, &#39;pedidosTable&#39;, &#39;searchParameterPedidos&#39;)">
    </div>
    <table class="table table-striped" id="pedidosTable">
        <thead>
            <tr>
                <th>fecha_compra</th>
                <th>descripcion</th>
                <th>procedencia</th>
                <th>coste</th>
                <th>univen</th>
                <th>cantidad</th>
                <th>precio_uni</th>
                <th>dto</th>
                <th>importe</th>
                <th>precio_con_iva</th>
                <th>iva</th>
            </tr>
        </thead>
        <tbody>';

while ($pedido = $resultPedidos->fetch_assoc()) {
    echo '<tr>
        <td>' . htmlspecialchars($pedido["fecha"]) . '</td>
        <td>' . htmlspecialchars($pedido["descripcion"]) . '</td>
        <td>' . htmlspecialchars($pedido["tipo"]) . '</td>
        <td>' . htmlspecialchars($pedido["coste"]) . '</td>
        <td>' . htmlspecialchars($pedido["univen"]) . '</td>
        <td>' . htmlspecialchars($pedido["cantidad"]) . '</td>
        <td>' . htmlspecialchars($pedido["precio_uni"]) . '</td>
        <td>' . htmlspecialchars($pedido["dto"]) . '</td>
        <td>' . htmlspecialchars($pedido["importe"]) . '</td>
        <td>' . htmlspecialchars($pedido["cantidad"] * $pedido['precio_uni'] * (1 - $pedido['dto'] / 100) * (1 + $pedido['iva'] / 100)) . '</td>
        <td>' . htmlspecialchars($pedido["iva"]) . '</td>
    </tr>';
}

echo '</tbody></table></div>';


?>
