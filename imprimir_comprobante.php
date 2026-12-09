<?php
session_start();
require('includes/conex.php');
require('includes/funciones.php');
require('fpdf/fpdf.php');

$tipo = $_REQUEST['tipo'];

if ($tipo == 'presupuesto') $logo = "logotipo"; else $logo = "logotipo";
$id_presupuesto = $_REQUEST['id_presupuesto'];

$sql3 = "select * from presupuestos where id_presupuesto=$id_presupuesto";
$result3 = mysqli_query($conex, $sql3);
$fila3 = mysqli_fetch_array($result3);
$numero_presupuesto = $fila3['numero_presupuesto'];
$id_vendedor = $fila3['id_vendedor'];
$fecha = formatearFechaDmy($fila3['fecha']);
$fechap = formatearFechaDmy($fila3['fecha_entrega']);
$fp2 = $fila3['forma_entrega'];


$sqlu = "select * from usuarios where id_usuario='" . $id_vendedor . "' limit 1";
$resu = mysqli_query($conex, $sqlu);
$filau = mysqli_fetch_array($resu);
$vendedor = $filau['nombre'];

$sqlcli = "select * from clientes where codigo_cliente='" . $fila3['codigo_cliente'] . "' limit 1";
$rescli = mysqli_query($conex, $sqlcli);
$filacli = mysqli_fetch_array($rescli);

$sqle = "select * from generales order by id_general desc limit 1";
$rese = mysqli_query($conex, $sqle);
$filae = mysqli_fetch_array($rese);


$sqlfp = "select * from formas_pago where forma_pago='$fp2'";
$resfp = mysqli_query($conex, $sqlfp);
$filafp = mysqli_fetch_array($resfp);


//class pdf*****************
class PDF extends FPDF
{
    function Header()
    {
        global $fila3, $filacli, $filae, $fecha, $filafp, $fechap;
        $this->Image('img/recibo.png', 6, 10, 200);
        $logo = 'img/recibo.png';


        $nombrecli = substr($filacli['nombre_comercial'], 0, 72);
        $cifcli = $filacli['cif'];
        $nombref = substr($filaf['nombre_fiscal'], 0, 72);
        $dirc = substr($filacli['direccion'], 0, 72);
        $cpc = substr($filacli['cp'], 0, 72);
        $provc = substr($filacli['provincia'], 0, 72);
        $pobc = substr($filacli['poblacion'], 0, 72);
        $propietario = utf8_decode($propietario);
        $dir = utf8_decode($filae['direccion']);

        $numpre = STR_PAD($fila3['numero_presupuesto'], 5, "0", STR_PAD_LEFT);

//        $this->Image('img/logo.jpg', 10, 6, 30);
        $logo = 'img/cabecera.png';

        $this->SetFont('Arial', 'B', 7);


        $this->text(12, 18, utf8_decode($filae['nombre_fiscal']), 0, 'C', 0);
        $this->text(12, 21, $dir);
        $this->text(12, 24, $filae['cp'] . "  " . $filae['poblacion']);
        $this->text(12, 27, $filae['provincia']);
        $this->text(12, 30, "Telef.: " . $filae['telefono'], 0, 'C', 0);
        // $this->text(12,33,$filae['web'],0,'C',0);

        $this->SetFont('Arial', 'B', 8);

        $this->text(140, 18, $filae['cif'], 0, 'C', 0);
        $this->text(140, 24, $fila3['numero_presupuesto'], 0, 'C', 0);
        $this->text(140, 30, $fecha, 0, 'C', 0);

        $this->text(32, 42, $nombrecli, 0, 'C', 0);
        $this->text(140, 42, $cifcli, 0, 'C', 0);
        $this->text(45, 48, number_format($fila3['valor_cobrado'], 2, ',', '.'), 0, 'C', 0);
        $this->text(45, 55, "ENTREGA A CUENTA REFERENTE A PRESUPUESTO NUMERO: $numpre , CON FECHA DE  " . $fecha, 0, 'C', 0);

        $this->text(50, 120, $filafp['nombre'], 0, 'C', 0);
        $this->text(50, 125, $fechap, 0, 'C', 0);

    }
}

$pdf = new PDF('P', 'mm', 'A4');
$pdf->Open();
$pdf->AliasNbPages();
$pdf->AddPage();
$pdf->SetMargins(10, 20, 10);
$pdf->Ln(0);
//	$pdf->SetWidths(array(88, 20, 15, 15, 18, 12, 22));
$pdf->SetFont('Arial', 'B', 10);
$pdf->SetFillColor(255, 255, 255);
$pdf->SetTextColor(0);


//$pdf->Output('doc_pdf/'.$doc.'_'.$numero_presupuesto.'.pdf', 'F');
$pdf->Output();

?>

