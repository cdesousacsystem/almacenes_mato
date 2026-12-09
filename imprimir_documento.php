<?php
require('includes/conex.php');
require('includes/funciones.php');


$tipo = $_REQUEST['tipo'];


$id = $_REQUEST['id'];


switch ($tipo) {


    case 'presupuesto':
        $doc = "PRESUPUESTO";
        $dbdoc = "presupuestos";
        $iddoc = "id_presupuesto";
        $dbddet = "presupuestos_det";
        $iddet = "id_presupuesto_det";
        $tiponum = "Nº PRESUPUESTO";
        $ndoc = "numero_presupuesto";

        break;


    case 'pedido_cliente':
        $doc = "PEDIDO_CLIENTE";
        $dbdoc = "pedidos_clientes";
        $iddoc = "id_pedido_cliente";
        $dbddet = "pedidos_clientes_det";
        $iddet = "id_pedido_det";
        $tiponum = "Nº PEDIDO CLIENTE";
        $ndoc = "numero_pedido";

        break;


    case 'proforma':
        $doc = "FRA PROFORMA";
        $dbdoc = "presupuestos";
        $iddoc = "id_presupuesto";
        $dbddet = "presupuestos_det";
        $iddet = "id_presupuesto_det";
        $tiponum = "Nº PROFORMA";
        $ndoc = "numero_presupuesto";

        break;

    case 'factura':
        $doc = "FACTURA";
        $dbdoc = "facturas";
        $iddoc = "id_factura";
        $dbddet = "facturas_det";
        $iddet = "id_factura_det";
        $tiponum = "Nº FACTURA";
        $ndoc = "numero_factura";

        break;

    case 'factura_b':
        $doc = "FACTURA B";
        $dbdoc = "facturas_b";
        $iddoc = "id_factura";
        $dbddet = "facturas_b_det";
        $iddet = "id_factura_det";
        $tiponum = "Nº FACTURA B";
        $ndoc = "numero_factura";

        break;

    case 'factura_c':
        $doc = "FACTURA C";
        $dbdoc = "facturas_c";
        $iddoc = "id_factura";
        $dbddet = "facturas_c_det";
        $iddet = "id_factura_det";
        $tiponum = "Nº FACTURA C";
        $ndoc = "numero_factura";

        break;

    case 'factura_s':
        $doc = "FACTURA S";
        $dbdoc = "facturas_s";
        $iddoc = "id_factura";
        $dbddet = "facturas_s_det";
        $iddet = "id_factura_det";
        $tiponum = "Nº FACTURA S";
        $ndoc = "numero_factura";

        break;

    case 'facturac':
        $doc = "FACTURA";
        $dbdoc = "facturas";
        $iddoc = "id_factura";
        $dbddet = "facturas_det";
        $iddet = "id_factura_det";
        $tiponum = "Nº FACTURA";
        $ndoc = "numero_factura";

        break;

    case 'facturae':
        $doc = "FACTURA";
        $dbdoc = "facturas";
        $iddoc = "id_factura";
        $dbddet = "facturas_det";
        $iddet = "id_factura_det";
        $tiponum = "Nº FACTURA";
        $ndoc = "numero_factura";

        break;


    case 'frar':
        $doc = "FACTURA RECT.";
        $dbdoc = "facturas_rect";
        $iddoc = "id_factura";
        $dbddet = "facturas_rect_det";
        $iddet = "id_factura_det";
        $tiponum = "Nº FACTURA REC.";
        $ndoc = "numero_factura";

        break;

    case 'albaran':
        $doc = "ALBARAN";
        $dbdoc = "albaranes";
        $iddoc = "id_albaran";
        $dbddet = "albaranes_det";
        $iddet = "id_albaran_det";
        $tiponum = "Nº ALBARAN";
        $ndoc = "numero_albaran";

        break;

    case 'ticket':
        $doc = "ALBARAN";
        $dbdoc = "albaranes";
        $iddoc = "id_albaran";
        $dbddet = "albaranes_det";
        $iddet = "id_albaran_det";
        $tiponum = "Nº NOTA CREDITO";
        $ndoc = "numero_albaran";

        break;
}


require('fpdf/fpdf.php');

$factura = $_REQUEST[$iddoc];
//datos empresa
$strConsulta = "SELECT * from generales ";

$presupuestos = mysqli_query($conex, $strConsulta);

$filae = mysqli_fetch_array($presupuestos);


//datos documento
$strConsulta = "SELECT *,((total-recargos_valor)-((total-recargos_valor)/(1+(iva/100))))as valiva from $dbdoc where $iddoc =  '$factura'"; // echo $strConsulta;

$presupuestos = mysqli_query($conex, $strConsulta);

$filaf = mysqli_fetch_array($presupuestos);
$fpago = $filaf['forma_pago'];
$sibanco = $filaf['sibanco'];
$recargo = $filaf['recargos_valor'];
if ($sibanco == 's') {
    $sibanco = $filae['banco'] . " cuenta: " . $filae['cuenta'] . " \r\n ";
} else
    $sibanco = "";

$numero_presupuesto = $filaf[$ndoc];
//forma pago

$sqlf = "select * from formas_pago where forma_pago='$fpago'";
$resf = mysqli_query($conex, $sqlf);
$filafp = mysqli_fetch_array($resf);
$formap = $filafp['nombre'];

///ver descuentos de lineas

$sqld = "select sum((cantidad*precio_uni)*(dto/100))as descd from $dbddet where $iddoc='$factura' and linea!=1 ";
$resd = mysqli_query($conex, $sqld);
$filad = mysqli_fetch_array($resd);
$descd = $filad['descd'];


$codigo_cliente = $filaf['codigo_cliente'];


$sqlcli = "select * from clientes where codigo_cliente='$codigo_cliente' limit 1";
$rescli = mysqli_query($conex, $sqlcli);
$filacli = mysqli_fetch_array($rescli);
$propietario = $filacli['nombre_comercial'];

////si presupuesto rapido
if ($filacli['codigo_cliente'] == "" and $tipo == 'presupuesto') {


    $filacli['nombre_fiscal'] = $filaf['nombre_cliente'];
    $propietario = $filacli['nombre_comercial'] = $filaf['nombre_cliente'];
    $filacli['cif'] = $filaf['cif_cliente'];
    $filacli['cp'] = $filaf['cp_cliente'];
    $filacli['direccion'] = $filaf['dir_cliente'];
    $filacli['poblacion'] = $filaf['pob_cliente'];
    $filacli['provincia'] = $filaf['prov_cliente'];
    $filacli['telefono'] = $filaf['tel_cliente'];
    $filacli['email'] = $filaf['email_cliente'];


}

////********************


//class pdf*****************
class PDF extends FPDF
{
    var $widths;
    var $aligns;

    function SetWidths($w)
    {
        //Set the array of column widths
        $this->widths = $w;
    }

    function SetAligns($a)
    {
        //Set the array of column alignments
        $this->aligns = $a;
    }

    function Row($data)
    {
        //Calculate the height of the row
        $nb = 0;
        for ($i = 0; $i < count($data); $i++)
            $nb = max($nb, $this->NbLines($this->widths[$i], $data[$i]));
        $h = 5 * $nb;
        //Issue a page break first if needed
        $this->CheckPageBreak($h);
        //Draw the cells of the row
        for ($i = 0; $i < count($data); $i++) {
            if ($i == 0) $ali = "L"; else $ali = "R";
            $w = $this->widths[$i];
            $a = isset($this->aligns[$i]) ? $this->aligns[$i] : $ali;
            //Save the current position
            $x = $this->GetX();
            $y = $this->GetY();
            //Draw the border

            //	$this->Rect($x,$y,$w,$h);

            $this->MultiCell($w, 5, $data[$i], '', $a, 'true');
            //Put the position to the right of the cell
            $this->SetXY($x + $w, $y);
        }
        //Go to the next line
        $this->Ln($h);
    }

    function CheckPageBreak($h)
    {
        //If the height h would cause an overflow, add a new page immediately

        if ($this->GetY() + $h + 25 > $this->PageBreakTrigger)
            $this->AddPage($this->CurOrientation);
    }

    function NbLines($w, $txt)
    {
        //Computes the number of lines a MultiCell of width w will take
        $cw =& $this->CurrentFont['cw'];
        if ($w == 0)
            $w = $this->w - $this->rMargin - $this->x;
        $wmax = ($w - 2 * $this->cMargin) * 1000 / $this->FontSize;
        $s = str_replace("\r", '', $txt);
        $nb = strlen($s);
        if ($nb > 0 and $s[$nb - 1] == "\n")
            $nb--;
        $sep = -1;
        $i = 0;
        $j = 0;
        $l = 0;
        $nl = 1;
        while ($i < $nb) {
            $c = $s[$i];
            if ($c == "\n") {
                $i++;
                $sep = -1;
                $j = $i;
                $l = 0;
                $nl++;
                continue;
            }
            if ($c == ' ')
                $sep = $i;
            $l += $cw[$c];
            if ($l > $wmax) {
                if ($sep == -1) {
                    if ($i == $j)
                        $i++;
                } else
                    $i = $sep + 1;
                $sep = -1;
                $j = $i;
                $l = 0;
                $nl++;
            } else
                $i++;
        }
        return $nl;
    }

    function Header()
    {
        global $filaf, $iddoc, $filav, $filae, $marca, $doc, $modelo, $propietario, $filacli, $tiponum, $ndoc;

        $nombrecli = substr($filacli['nombre_comercial'], 0, 72);
        $nombref = substr($filaf['nombre_fiscal'], 0, 72);
        $dirc = substr($filacli['direccion'], 0, 72);
        $cpc = substr($filacli['cp'], 0, 72);
        $provc = substr($filacli['provincia'], 0, 72);
        $pobc = substr($filacli['poblacion'], 0, 72);
        $propietario = utf8_decode($propietario);
        $dir = utf8_decode($filae['direccion']);
        //convertimos el numero del documento a string
        $numdoc = $filaf["$ndoc"];
        // reemplazamos el primer 0 por /
//	$numdoc=preg_replace('(0)','/',$numstr,1);


        $txtnumero = utf8_encode("Número");
        $txtnumero = utf8_decode($txtnumero);
        ///cuadro factura

///elegir imagen segun tipo factura

        $this->Image('img/logo.jpg', 16, 5, 30);
        $logo = 'img/cabecera.png';


        $this->SetFont('Arial', 'B', 7);

        $this->text(11, 38, "C.I.F.: " . $filae['cif'] . " - " . utf8_decode($filae['nombre_fiscal']), 0, 'C', 0);
        $this->text(11, 43, $dir);
        $this->text(11, 46, $filae['cp'] . "  " . $filae['poblacion']);
        $this->text(11, 49, $filae['provincia']);
        $this->text(11, 52, "Telef.: " . $filae['telefono'], 0, 'C', 0);
        $this->text(11, 55, $filae['web'], 0, 'C', 0);


        //datos cliente
        $this->Line(110, 15, 200, 15);
        $this->Line(110, 51, 200, 51);
        $this->Line(110, 15, 110, 51);
        $this->Line(200, 15, 200, 51);

        $this->text(111, 20, utf8_decode($nombrecli), 0, 'C', 0);
        $this->text(111, 30, utf8_decode($dirc), 0, 'C', 0);
        $this->text(111, 35, $cpc . " - " . utf8_decode($pobc), 0, 'C', 0);
        $this->text(111, 40, utf8_decode($provc), 0, 'C', 0);
        $this->text(111, 45, "" . $filacli['cif'], 0, 'C', 0);

        // columnas datos documento
        $this->Line(10, 55, 200, 55);
        $this->Line(10, 60, 200, 60);
        $this->Line(10, 55, 10, 60);
        $this->Line(200, 55, 200, 60);
        $this->Line(40, 55, 40, 60);
        $this->Line(70, 55, 70, 60);
        $this->Line(100, 55, 100, 60);
        $this->Line(130, 55, 130, 60);
        $this->Line(170, 55, 170, 60);

        $this->text(20, 58, "FECHA");
        $this->text(45, 58, utf8_decode($tiponum));
        $this->text(80, 58, "CLIENTE");
        $this->text(110, 58, "NIF/CIF");
        $this->text(140, 58, "TELEFONO");
        $this->text(180, 58, "PAGINA");

        $this->Line(10, 70, 200, 70);
        $this->Line(10, 60, 10, 70);
        $this->Line(200, 60, 200, 70);
        $this->Line(40, 60, 40, 70);
        $this->Line(70, 60, 70, 70);
        $this->Line(100, 60, 100, 70);
        $this->Line(130, 60, 130, 70);
        $this->Line(170, 60, 170, 70);

        $this->text(20, 65, formatearFechaDmy($filaf['fecha']), 0, 'C', 0);
        $this->text(50, 65, $numdoc, 0, 'C', 0);
        $this->text(80, 65, $filaf['codigo_cliente'], 0, 'C', 0);
        $this->text(110, 65, $filacli['cif'], 0, 'C', 0);
        $this->text(140, 65, $filacli['telefono'], 0, 'C', 0);


        $this->text(180, 65, '' . $this->PageNo() . '/{nb}', 0, 'C', 0);


        //columnas listado

        if ($_REQUEST['tipo'] == 'pedido_cliente') {
            $this->SetFont('Arial', 'B', 7);
            $this->Line(10, 75, 200, 75); // Linea horizontal superior

            $this->text(15, 78, "ARTICULO", 0, 'C', 0);
            $this->text(127, 78, "PEDIDO", 0, 'C', 0);
            $this->text(153, 78, "ENTREGADO", 0, 'C', 0);
            $this->text(175, 78, "A ENTREGAR", 0, 'C', 0);

            $this->Line(10, 80, 200, 80); // Linea horizontal inferior
            $this->Line(10, 75, 10, 80); // Linea vertical izquierda
            $this->Line(125, 75, 125, 80); // Linea vertical entre ARTICULO y PEDIDO
            $this->Line(150, 75, 150, 80); // Linea vertical entre PEDIDO y ENTREGADO
            $this->Line(170, 75, 170, 80); // Linea vertical entre ENTREGADO y A ENTREGAR
            $this->Line(200, 75, 200, 80); // Linea vertical derecha
            $this->Ln(70); // Salto de linea
        } else {
            $this->SetFont('Arial', 'B', 7);
            $this->Line(10, 75, 200, 75);

            $this->text(30, 78, "ARTICULO", 0, 'C', 0);
            $this->text(100, 78, "P.UNI.", 0, 'C', 0);
            $this->text(120, 78, "CANT.", 0, 'C', 0);
            $this->text(135, 78, "IVA %", 0, 'C', 0);
            $this->text(150, 78, "RECARGO %", 0, 'C', 0);
            $this->text(168, 78, "DTO. %", 0, 'C', 0);
            $this->text(180, 78, "IMPORTE S/IVA", 0, 'C', 0);
            $this->Line(10, 80, 200, 80);
            $this->Line(10, 75, 10, 80);
            $this->Line(98, 75, 98, 80);
            $this->Line(118, 75, 118, 80);
            $this->Line(133, 75, 133, 80);
            $this->Line(148, 75, 148, 80);
            $this->Line(166, 75, 166, 80);
            $this->Line(178, 75, 178, 80);
            $this->Line(200, 75, 200, 80);
            $this->Ln(70);
        }
    }

    function Footer()
    {
        global $fin, $filaf, $sibanco, $descd, $formap, $filae, $conex;

        if ($fin == "s") {
            if ($_REQUEST['tipo'] == 'pedido_cliente') {
                //sacamos el presupuesto al que pertenece para obtener los valores de los precios
                $origen = $filaf['origen'];
                $strConsulta = "SELECT *,((total-recargos_valor)-((total-recargos_valor)/(1+(iva/100))))as valiva from presupuestos where id_presupuesto =  '$origen'"; // echo $strConsulta;
                $presupuestos = mysqli_query($conex, $strConsulta);

                $filaf = mysqli_fetch_array($presupuestos);
            }

            $dto1 = $descd;
            $dto = number_format($filaf['vdto'], 2, ',', '.');

            //$base=number_format($filaf['base'],2,',','.');
            $iva = number_format($filaf['iva'], 2, ',', '.');
            $base1 = $filaf['total'] - $filaf['recargos_valor'] - $filaf['valiva'];
            $base = number_format($base1, 2, ',', '.');

            $suma = number_format(($base1 + $dto1), 2, ',', '.');

            $valiva = number_format($filaf['valiva'], 2, ',', '.');
            $recargo = number_format($filaf['recargos_valor'], 2, ',', '.');

            $despla1 = $filaf['despla'];
            $vdespla = number_format($despla1, 2, ',', '.');

            $viva = number_format($filaf['viva'], 2, ',', '.');
            $vmat = number_format($filaf['vmat'], 2, ',', '.');
            $vmano = number_format($filaf['vmano'], 2, ',', '.');
            $vdto = number_format($filaf['vdto'], 2, ',', '.');
            $vbase = number_format($filaf['vbase'], 2, ',', '.');

            $iban = $filae['iban'];

            $total = number_format($filaf['total'], 2, ',', '.') . " " . chr(128);
            $obs = utf8_decode($filaf['obs']);
            $fpago = $formap;
            $obs = " Obra.: " . $obs;
            $textos = "texto";
            $lopd = "
En cumplimiento de la normativa vigente en materia de protecci�n de datos de car�cter personal, el Reglamento UE 2016/679, de 27 de abril del Parlamento Europeo y del Consejo (RGPD), la Ley Org�nica 3/2018, de 5 de Diciembre, de Protecci�n de Datos Personales y Garant�a de los Derechos Digitales (LOPDGDD), resto de normativas actuales; y la Ley 34/2002, de 11 de Julio, de Servicios de la Sociedad de la Informaci�n y del Comercio Electr�nico (LSSICE), le informamos que los datos personales que nos ha facilitado, han sido incluidos en el sistema de tratamiento de la informaci�n del Responsable del Tratamiento, en adelante RT. Asimismo, le informamos que el RT guardar� y utilizar� estos datos con la finalidad de realizar gestiones administrativas, as� como de remitirle informaci�n comercial de sus servicios y promociones. Finalmente, le informamos que si no desea recibir m�s informaci�n, podr� ejercitar gratuitamente los derechos de acceso, rectificaci�n, supresi�n, oposici�n, portabilidad, limitaci�n del tratamiento, (art. 13 del RGPD, y el art. 12 de la LOPDGDD), dirigi�ndose a AMALIO MATERIALES DE CONSTRUCCI�N S.L., CTRA. DE OLIVENZA, KM. 2,5, 06011, BADAJOZ, BADAJOZ, ESPA�A , mediante comunicaci�n por escrito o mediante correo electr�nico a la direcci�n administracion@amalio.net, indicando en la comunicaci�n la concreci�n de la petici�n y acompa�ada de los documentos acreditativos. Tambi�n puede presentar reclamaci�n ante la AEPD.
Este mensaje va dirigido, de manera exclusiva, a su destinatario y contiene informaci�n confidencial cuya divulgaci�n no est� permitida por la ley. En caso de haber recibido este mensaje por error, le rogamos que, de forma inmediata, nos lo comunique mediante correo electr�nico y proceda a su eliminaci�n, as� como a la de cualquier documento adjunto al mismo.
		";
            //dibujar pie con totales
            $this->SetFont('Arial', 'B', 8);
            $this->Line(10, 230, 200, 230);
            $this->Line(132, 235, 200, 235);
            $this->Line(132, 240, 200, 240);
            // $this->Line(10,280,200,280);
            $this->Line(10, 230, 10, 265);
            //$this->Line(200,230,200,280);


            // $this->Line(102,230,102,240);
            $this->Line(132, 230, 132, 240);
            $this->Line(172, 230, 172, 265);


            // $this->Line(102,240,102,280);
            $this->Line(132, 245, 200, 245);
            $this->Line(132, 250, 200, 250);
            $this->Line(132, 255, 200, 255);
            $this->Line(132, 260, 200, 260);
            $this->Line(10, 265, 200, 265);
            $this->Line(200, 230, 200, 265);

            $this->Line(132, 240, 132, 265);
            //$this->Line(162,240,162,265);


            /*
            if($despla1>0){
            $this->text(15,229,"DESPLAZAMIENTO:",0,'C',0);
            $this->text(45,229,$despla." �",0,'C',0);
            }
                */
            $this->text(11, 234, "Forma de Pago: " . $fpago, 0, 'C', 0);
            $this->text(11, 239, "Num. Cuenta: " . $iban, 0, 'C', 0);
            $this->text(11, 244, $obs, 0, 'C', 0);
            $this->text(95, 260, "Firma Cliente", 0, 'C', 0);

            $this->text(133, 234, "TOTAL MATERIAL", 0, 'C', 0);
            $this->SetY(230);
            $this->Cell(160);
            $this->Cell(28, 6, $vmat, 0, 0, 'R');
            // $this->text(173,234,$basea,0,'C',0);

            $this->text(133, 239, "DESPLAZAMIENTO", 0, 'C', 0);
            $this->SetY(235);
            $this->Cell(160);
            $this->Cell(28, 6, $vdespla, 0, 0, 'R');
            // $this->text(173,239,$vdespla,0,'C',0);

            $this->text(133, 244, "MANO DE OBRA", 0, 'C', 0);
            $this->SetY(240);
            $this->Cell(160);
            $this->Cell(28, 6, $vmano, 0, 0, 'R');
            // $this->text(173,244,$basem,0,'C',0);

            $this->text(133, 249, "DTO", 0, 'C', 0);
            $this->SetY(245);
            $this->Cell(160);
            $this->Cell(28, 6, $dto, 0, 0, 'R');
            // $this->text(173,249,$dto,0,'C',0);

            $this->text(133, 254, "BASE IMPONIBLE", 0, 'C', 0);
            $this->SetY(250);
            $this->Cell(160);
            $this->Cell(28, 6, $vbase, 0, 0, 'R');
            // $this->text(173,254,$base,0,'C',0);

            $this->text(133, 259, "IVA", 0, 'C', 0);
            $this->SetY(255);
            $this->Cell(160);
            $this->Cell(28, 6, $viva, 0, 0, 'R');
            // $this->text(173,259,$valiva,0,'C',0);

            $this->text(133, 264, "TOTAL", 0, 'C', 0);
            //$this->text(173,264,$total,0,'C',0);
            $this->SetY(260);
            $this->Cell(160);
            $this->Cell(28, 6, $total, 0, 0, 'R');


            // $this->text(85,233,"IVA %",0,'C',0);
            // $this->text(108,233,"VALOR IVA",0,'C',0);
            //$this->text(138,233,"RECARGO",0,'C',0);
            // $this->text(168,233,"TOTAL PRESUPUESTO",0,'C',0);
            /*
            $this->text(20,239,$fpago,0,'C',0);
            $this->text(50,239,$base,0,'C',0);
            $this->text(85,239,$iva,0,'C',0);
            $this->text(113,239,$valiva,0,'C',0);
            $this->text(143,239,$recargo,0,'C',0);
            $this->text(173,239,$total,0,'C',0);
            */
            $this->SetFont('Arial', 'B', 6);
            //$this->text(15,268,$lopd,0,'C',0);

            $this->SetY(-35);
            $this->SetX(15);
            $this->SetFont('Arial', 'B', 5);
            //$this->Cell(1);
//	$this->MultiCell(180,2,$lopd,'0','J','true');
            $this->Image('img/Pie_fra_ticket.jpg', 15, 266, 160);
            /*
            $this->SetY(-46);
            $this->SetFont('Arial','B',8);
            $this->Cell(1);
            $this->MultiCell(130,5,$obs,'T','J','true');
            $this->SetY(-20);
            $this->SetFont('Arial','B',5);
            $this->MultiCell(130,3,$textos,'T','J','true');
            $this->SetFont('Arial','B',4);
            $this->MultiCell(130,2,$lopd,'T','J','true');
            $this->SetFont('Arial','B',8);
            $this->SetY(-46);
            $this->Cell(131);
            $this->Cell(30,6,'IMPORTE',1,0,'L');
            $this->Cell(1);
            $this->Cell(28,6,$suma,1,0,'R');
            $this->Ln(6);
            $this->Cell(131);
            $this->Cell(30,7,'DTO.',1,0,'L');
            $this->Cell(1);
            $this->Cell(28,7,$dto,1,0,'R');
            $this->Ln(7);
            $this->Cell(131);
            $this->Cell(30,7,'BASE IMPONIBLE',1,0,'L');
                $this->Cell(1);
            $this->Cell(28,7,$base,1,0,'R');
            $this->Ln(7);
            $this->Cell(131);
            $this->Cell(30,7,'IVA % '.$iva,1,0,'L');
                $this->Cell(1);
            $this->Cell(28,7,$val_iva,1,0,'R');
            $this->Ln(7);
            $this->Cell(131);
            $this->Cell(30,7,'RECARGO',1,0,'L');
                $this->Cell(1);
            $this->Cell(28,7,$recargo,1,0,'R');
            $this->Ln(7);
            $this->Cell(131);
                $this->SetFont('Arial','B',10);
            $this->Cell(30,7,'TOTAL',1,0,'L');
                $this->Cell(1);

            $this->Cell(28,7,$total,1,0,'R');
            */
            $this->Ln(10);
        } else {
            $sig = $this->PageNo() + 1;
            $this->SetY(-46);
            $this->SetFont('Arial', 'B', 8);
            $this->Cell(1);
            $this->MultiCell(130, 35, "CONTINUA EN LA PAGINA " . $sig, 'T', 'J', 'true');
            //$this->text(111,-20,"CONTINUA EN LA PAGINA ".$sig,0,'C',0);
        }
    }

}

///fin class pdf********************


$pdf = new PDF('P', 'mm', 'A4');
$pdf->Open();
$pdf->AliasNbPages();
$pdf->AddPage();
$pdf->SetMargins(10, 20, 10);
$pdf->Ln(0);
$pdf->SetWidths(array(88, 20, 15, 15, 18, 12, 22));
$pdf->SetFont('Arial', 'B', 10);
$pdf->SetFillColor(255, 255, 255);
$pdf->SetTextColor(0);


$strConsulta = "SELECT * from $dbddet
	WHERE $iddoc= '$factura' and linea!=1 ";
$historial = mysqli_query($conex, $strConsulta);
$numfilas = mysqli_num_rows($historial);
$rowPosition = 85;

for ($i = 0; $i < $numfilas; $i++) {
    if ($_REQUEST['tipo'] == 'pedido_cliente') {
        $fila = mysqli_fetch_array($historial);

        $id_articulo = (int)($fila['id_articulo'] ?? 0);

        $sqld = mysqli_query($conex, "select descripcion1 from articulos where  id_articulo='$id_articulo' limit 1");
        $filad = mysqli_fetch_array($sqld);
        $descrip = $fila['descripcion'] ?? $filad['descripcion1'] ?? '';
        $cantidadPedida = $fila['cantidad'];
        //comprobar si los articulos de este pedido han sido albaranados
        $id_pedido_cliente = $_REQUEST['id_pedido_cliente'];
        $sqlPedidoCliente = "select * from pedidos_clientes where id_pedido_cliente='$id_pedido_cliente'";
        $resultPedidoCliente = mysqli_query($conex, $sqlPedidoCliente);
        $filaPedidoCliente = mysqli_fetch_array($resultPedidoCliente);
        $fechaPedidoCliente = $filaPedidoCliente['fecha'];
        $codigoCliente = $filaPedidoCliente['codigo_cliente'];
        $sqlAlbaran = "select id_albaran from albaranes where codigo_cliente='$codigoCliente' and fecha_pedido='$fechaPedidoCliente'";
        $resultAlbaran = mysqli_query($conex, $sqlAlbaran);
        $idAlbaran = array();

        while ($filaAlbaran = mysqli_fetch_array($resultAlbaran)) {
            $idAlbaran[] = $filaAlbaran['id_albaran'];
        }

        $filaAlbaranDet = [];
        if ($id_articulo > 0 && !empty($idAlbaran)) {
            $idAlbaranList = implode(',', $idAlbaran);
            $sqlAlbaranDet = "select sum(cantidad)as total from albaranes_det where id_articulo='$id_articulo' and id_albaran in ($idAlbaranList)";
            $resultAlbaranDet = mysqli_query($conex, $sqlAlbaranDet);
            $filaAlbaranDet = mysqli_fetch_array($resultAlbaranDet);
        }

        if (isset($filaAlbaranDet['total'])) {
            $cantidad_albaranada = $filaAlbaranDet['total'];
        } else {
            $cantidad_albaranada = '0';
        }

        $cantidadEntregada = number_format($fila['precio_uni'], 2, '.', ',') + number_format($cantidad_albaranada, 2, '.', ',');
        $cantidadPendiente = number_format($fila['importe'], 2, '.', ',') - number_format($cantidad_albaranada, 2, '.', ',');

        $pdf->SetFont('Arial', 'B', 9);
        $columnPositions = [15, 127, 153, 175];
        $row = array($descrip, $cantidadPedida, $cantidadEntregada, $cantidadPendiente);

        if ($i % 2 == 1) {
            $pdf->SetFillColor(255, 255, 255);
            $pdf->SetTextColor(0);
            foreach ($row as $key => $value) {
                $pdf->text($columnPositions[$key], $rowPosition, $value, 0, 'C', 0);
            }
            $rowPosition += 7;
        } else {
            $pdf->SetFillColor(255, 255, 255);
            $pdf->SetTextColor(0);
            foreach ($row as $key => $value) {
                $pdf->text($columnPositions[$key], $rowPosition, $value, 0, 'C', 0);
            }
            $rowPosition += 7;
        }
    } else {
        $fila = mysqli_fetch_array($historial);
        $pvp = number_format($fila['precio_uni'], 2, ',', '.');
        $importe = number_format($fila['importe'], 2, ',', '.');

        $descrip = $fila['descripcion'];
        $cantidad = $fila['cantidad'];
        $ivad = $fila['iva'];
        $ver = explode(".", $cantidad);
        if ($ver[1] == "00")
            $cantidad = $cantidad * 1;
        else
            $cantidad = number_format($cantidad, 1, ',', '.');


        $univen = $fila['univen'];
        if ($univen == "vcaja")
            $descrip .= " (CAJA) ";
        else if ($univen == "vpalet")
            $descrip .= " (PALET) ";

        $pdf->SetFont('Arial', 'B', 9);

        if ($i % 2 == 1) {
            $pdf->SetFillColor(255, 255, 255);
            $pdf->SetTextColor(0);
            $pdf->Row(array($descrip, $pvp, $cantidad, $ivad, $recargo, $fila['dto'], $importe));
        } else {
            $pdf->SetFillColor(255, 255, 255);
            $pdf->SetTextColor(0);
            $pdf->Row(array($descrip, $pvp, $cantidad, $ivad, $recargo, $fila['dto'], $importe));
        }
    }
}
$fin = "s";
$pdf->Output('doc_pdf/' . $doc . '_' . $numero_presupuesto . '.pdf', 'F');
$pdf->Output();
?>
