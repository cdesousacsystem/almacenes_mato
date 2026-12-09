<?php
$id_almacen = 1;
$id_sub_almacen = 1;
require '../vendor/autoload.php'; // Cargar la librería de código de barras
require_once "../includes/conex.php";

use Picqer\Barcode\BarcodeGeneratorPNG;

// Obtenemos su id de la URL
$id_articulo = $_REQUEST['id_articulo'];

// Obtenemos su código
$sql = "SELECT * FROM articulos WHERE id_articulo='$id_articulo'";
$result = mysqli_query($conex, $sql);

$codigoBarras = "";
while ($filas = mysqli_fetch_array($result)) {
    $codigoBarras = $filas['cod_barra'];
    $descripcion = $filas['descripcion1'];
    $pvp = $filas['pvp1'];
}

// Asegurarnos de que el código tenga 13 dígitos
if (strlen($codigoBarras) == 12) {
    $codigoBarras = calcularEAN13($codigoBarras);
} elseif (strlen($codigoBarras) != 12) {
    die("Error: El código debe tener 12 dígitos.");
}

// Generar código de barras con tamaño optimizado
$generator = new BarcodeGeneratorPNG();
$barcode = $generator->getBarcode($codigoBarras, $generator::TYPE_EAN_13, 3, 100); // Tamaño mejorado

// Mostrar el código de barras correctamente
echo '<body style="width: auto; border: 0px solid #000; padding: 10px; text-align: center;">';
echo '<img onload="window.print();" src="data:image/png;base64,' . base64_encode($barcode) . '" />';
echo '<p style="margin: 0; font-size: 16px; font-weight: bold;">' . $codigoBarras . '
<br>' . $descripcion . '<br><span style="font-size: 2em">' . number_format($pvp, 2, ',', '.') . '€</span></p>'; // Solo una línea
echo '</body>';

// Función para calcular el dígito de control de EAN-13
function calcularEAN13($codigo)
{
    if (strlen($codigo) != 12) {
        return false;
    }

    $suma = 0;
    for ($i = 0; $i < 12; $i++) {
        $digito = (int)$codigo[$i];
        $suma += ($i % 2 === 0) ? $digito : $digito * 3;
    }

    $digito_control = (10 - ($suma % 10)) % 10;
    return $codigo . $digito_control;
}

?>
