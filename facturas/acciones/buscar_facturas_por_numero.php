<?php
require_once "../../includes/conex.php";

$conexion = new mysqli(BD_HOST, BD_USER, BD_PSW, BD_NAME);
if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}
mysqli_set_charset($conexion, "utf8");

// Recogemos el valor enviado por POST (numero) y GET (nuevo)
$numero = isset($_REQUEST["query"]) ? $_REQUEST["query"] : "";
$nuevo = isset($_GET["nuevo"]) ? $_GET["nuevo"] : false;
$html_content = "";

$sql = "SELECT *, clientes.nombre_fiscal FROM facturas INNER JOIN clientes 
    ON facturas.codigo_cliente = clientes.codigo_cliente WHERE numero_factura LIKE '$numero%' AND recibo != 's' AND facturas.forma_pago = '3'";
$resultado = $conexion->query($sql);

if ($resultado && $resultado->num_rows > 0) {
    $html_content .= "<div style='position:relative; height:100px; overflow:auto; font-size:8pt; font-weight:normal; background-color:#ffffff; top:0; Z-index:10000;'><ul>\n";

    while ($row = $resultado->fetch_assoc()) {
        // Escapar correctamente los valores que van dentro del HTML
        $numero_factura = $row["numero_factura"];
        $codigo_cliente = (int)$row["codigo_cliente"];
        $total_factura = $row["total"];
        $nombre_cliente = $row["nombre_fiscal"];

        $html_content .= "
            <table style='font-size:7pt;' border='1' width='250'>
                <tr>
                    <td class='suggestion-item' 
                        onclick='autorellenarCamposCliente({$codigo_cliente}, {$nuevo}, {$numero_factura}, {$total_factura}, true)'>
                        {$numero_factura} - {$nombre_cliente}
                    </td>
                </tr>
            </table>
        ";
    }

    $html_content .= "</ul></div>";
}

$conexion->close();

echo $html_content;
?>
