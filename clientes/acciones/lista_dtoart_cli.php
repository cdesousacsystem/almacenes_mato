<?
include("../../includes/conex.php");
include("../../includes/funciones.php");
header('Content-type: application/vnd.ms-excel');
header("Content-Disposition: attachment; filename=informe_descuentos.xls");
?>

<?
$conexion = new mysqli(BD_HOST, BD_USER, BD_PSW, BD_NAME);
if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}
mysqli_set_charset($conexion, "utf8");
$pag = 1;
$cliente = $_REQUEST['cliente'];
$sqlcli = mysqli_query($conexion, "select nombre_fiscal from clientes where codigo_cliente='$cliente'");
$filacli = mysqli_fetch_array($sqlcli);

echo "
<table border='1'>
<tr><td ><font size=3>INFORME DE DESCUENTOS ARTICULOS</font></td></tr>
<tr><td >Cliente: " . $filacli['nombre_fiscal'] . "</td>
<tr><td>

 <table>
    <tr>
        <td>Descripcion</td>
        <td>Dto (%)</td>
        <td>Dto (&#128;)</td>
    </tr>";

$sql = "select * from clientes_articulos,articulos
        where clientes_articulos.id_articulo=articulos.id_articulo and codigo_cliente='" . $cliente . "'
        order by articulos.descripcion1, articulos.id_articulo";

$qry = mysqli_query($conexion, $sql);//(mysqli_error());   $n=0;

while ($fila = mysqli_fetch_array($qry)) {
    $descrip = $fila['descripcion1'];
    $id_det = $fila['id'];
    $dto = $fila['dto'];
    $dto_valor = $fila['dto_valor'];

    $n++;
    echo "
    <tr>
        <td>" . $descrip . "</td>
        <td align='right'>" . $dto . "</td>
        <td align='right'>" . $dto_valor . "</td>
    </tr>
";

}
echo "</table></td></tr>
</table>";
?>

