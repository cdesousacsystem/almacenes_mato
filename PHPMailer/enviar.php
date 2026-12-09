
<?php

$fra=$_REQUEST['numero_factura'];
//**************************
require('../includes/conex.php');
require('../includes/funciones.php');

 $tipod="fra";//$_REQUEST['tipo'];
 $id=$_REQUEST['id'];
 $id_factura=$_REQUEST['id_factura'];
 
 $email_cliente=$_REQUEST['email'];
 
 $tipo=$_REQUEST['tipo'];




 $id=$_REQUEST['id'];


switch($tipo) {



	case 'presupuesto':
	$doc="PRESUPUESTO";
	$dbdoc="presupuestos";
	$iddoc="id_presupuesto";
	$dbddet="presupuestos_det";
	$iddet="id_presupuesto_det";
	$tiponum="Nº PRESUPUESTO";
	$ndoc="numero_presupuesto";


    break;


	case 'proforma':
	$doc="FRA PROFORMA";
	$dbdoc="presupuestos";
	$iddoc="id_presupuesto";
	$dbddet="presupuestos_det";
	$iddet="id_presupuesto_det";
	$tiponum="Nº PROFORMA";
	$ndoc="numero_presupuesto";

    break;

	case 'factura':
	$doc="FACTURA";
	$dbdoc="facturas";
	$iddoc="id_factura";
	$dbddet="facturas_det";
	$iddet="id_factura_det";
	$tiponum="Nº FACTURA";
	$ndoc="numero_factura";

	break;

	case 'facturac':
	$doc="FACTURA";
	$dbdoc="facturas";
	$iddoc="id_factura";
	$dbddet="facturas_det";
	$iddet="id_factura_det";
	$tiponum="Nº FACTURA";
	$ndoc="numero_factura";

	break;

	case 'facturae':
	$doc="FACTURA";
	$dbdoc="facturas";
	$iddoc="id_factura";
	$dbddet="facturas_det";
	$iddet="id_factura_det";
	$tiponum="Nº FACTURA";
	$ndoc="numero_factura";

	break;


	case 'frar':
	$doc="FACTURA RECT.";
	$dbdoc="facturas_rect";
	$iddoc="id_factura";
	$dbddet="facturas_rect_det";
	$iddet="id_factura_det";
    $tiponum="Nº FACTURA REC.";
    $ndoc="numero_factura";

	break;

	case 'albaran':
	$doc="ALBARAN";
	$dbdoc="albaranes";
	$iddoc="id_albaran";
	$dbddet="albaranes_det";
	$iddet="id_albaran_det";
	$tiponum="Nº ALBARAN";
	$ndoc="numero_albaran";

	break;

	case 'ticket':
	$doc="ALBARAN";
	$dbdoc="albaranes";
	$iddoc="id_albaran";
	$dbddet="albaranes_det";
	$iddet="id_albaran_det";
	$tiponum="Nº NOTA CREDITO";
	$ndoc="numero_albaran";

	break;




}

 $id_factura=$_REQUEST[$iddoc];
 






require('../fpdf/fpdf.php');

	$factura= $_REQUEST[$iddoc];
//datos empresa
    	$strConsulta = "SELECT * from generales ";

	$presupuestos = mysqli_query($conex,$strConsulta);

	$filae = mysqli_fetch_array($presupuestos);



//datos documento
    	$strConsulta = "SELECT *,((total-recargos_valor)-((total-recargos_valor)/(1+(iva/100))))as valiva from $dbdoc where $iddoc =  '$factura'"; // echo $strConsulta;

	$presupuestos = mysqli_query($conex,$strConsulta);

	$filaf = mysqli_fetch_array($presupuestos);
	 $fpago=$filaf['forma_pago'];
	 $sibanco=$filaf['sibanco'];
	 if($sibanco=='s'){
	  $sibanco=$filae['banco']." cuenta: ".$filae['cuenta']." \r\n ";
	 }
	 else
	 $sibanco="";

	 $numero_presupuesto=$filaf[$ndoc];
	 //forma pago

	 $sqlf="select * from formas_pago where forma_pago='$fpago'";
	 $resf=mysqli_query($conex,$sqlf);
	 $filafp=mysqli_fetch_array($resf);
	 $formap=$filafp['nombre'];

///ver descuentos de lineas

    $sqld="select sum((cantidad*precio_uni)*(dto/100))as descd from $dbddet where $iddoc='$factura' and linea!=1 ";
    $resd=mysqli_query($conex,$sqld);
    $filad=mysqli_fetch_array($resd);
    $descd=$filad['descd'];




    $codigo_cliente=$filaf['codigo_cliente'];


		  $sqlcli="select * from clientes where codigo_cliente='$codigo_cliente' limit 1";
 $rescli=mysqli_query($conex,$sqlcli);
 $filacli=mysqli_fetch_array($rescli);
           $propietario=$filacli['nombre_fiscal'];

////si presupuesto rapido
IF($filacli['codigo_cliente']=="" AND $tipo=='presupuesto'){



  $filacli['nombre_fiscal']=$filaf['nombre_cliente'];
  $propietario=$filacli['nombre_fiscal']=$filaf['nombre_cliente'];
  $filacli['cif']=$filaf['cif_cliente'];
  $filacli['cp']=$filaf['cp_cliente'];
  $filacli['direccion']=$filaf['dir_cliente'];
  $filacli['poblacion']=$filaf['pob_cliente'];
  $filacli['provincia']=$filaf['prov_cliente'];
  $filacli['telefono']=$filaf['tel_cliente'];
  $filacli['email']=$filaf['email_cliente'];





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
	$this->widths=$w;
}

function SetAligns($a)
{
	//Set the array of column alignments
	$this->aligns=$a;
}

function Row($data)
{
	//Calculate the height of the row
	$nb=0;
	for($i=0;$i<count($data);$i++)
		$nb=max($nb,$this->NbLines($this->widths[$i],$data[$i]));
	$h=5*$nb;
	//Issue a page break first if needed
	$this->CheckPageBreak($h);
	//Draw the cells of the row
	for($i=0;$i<count($data);$i++)
	{
        if($i==0)$ali="L";else $ali="R";
		$w=$this->widths[$i];
		$a=isset($this->aligns[$i]) ? $this->aligns[$i] : $ali;
		//Save the current position
		$x=$this->GetX();
		$y=$this->GetY();
		//Draw the border

	//	$this->Rect($x,$y,$w,$h);

		$this->MultiCell($w,5,$data[$i],'',$a,'true');
		//Put the position to the right of the cell
		$this->SetXY($x+$w,$y);
	}
	//Go to the next line
	$this->Ln($h);
}

function CheckPageBreak($h)
{
	//If the height h would cause an overflow, add a new page immediately

	if($this->GetY()+$h+25>$this->PageBreakTrigger)
		$this->AddPage($this->CurOrientation);
}

function NbLines($w,$txt)
{
	//Computes the number of lines a MultiCell of width w will take
	$cw=&$this->CurrentFont['cw'];
	if($w==0)
		$w=$this->w-$this->rMargin-$this->x;
	$wmax=($w-2*$this->cMargin)*1000/$this->FontSize;
	$s=str_replace("\r",'',$txt);
	$nb=strlen($s);
	if($nb>0 and $s[$nb-1]=="\n")
		$nb--;
	$sep=-1;
	$i=0;
	$j=0;
	$l=0;
	$nl=1;
	while($i<$nb)
	{
		$c=$s[$i];
		if($c=="\n")
		{
			$i++;
			$sep=-1;
			$j=$i;
			$l=0;
			$nl++;
			continue;
		}
		if($c==' ')
			$sep=$i;
		$l+=$cw[$c];
		if($l>$wmax)
		{
			if($sep==-1)
			{
				if($i==$j)
					$i++;
			}
			else
				$i=$sep+1;
			$sep=-1;
			$j=$i;
			$l=0;
			$nl++;
		}
		else
			$i++;
	}
	return $nl;
}

function Header()
{
    global $filaf,$iddoc,$filav,$filae,$marca,$doc,$modelo,$propietario,$filacli,$tiponum,$ndoc;

	$nombrecli=substr($filacli['nombre_fiscal'],0,72);
    $nombref=substr($filaf['nombre_fiscal'],0,72);
	$dirc=substr($filacli['direccion'],0,72);
	$cpc=substr($filacli['cp'],0,72);
	$provc=substr($filacli['provincia'],0,72);
	$pobc=substr($filacli['poblacion'],0,72);
    $propietario=utf8_decode($propietario);
    $dir=utf8_decode($filae['direccion']);
    //convertimos el numero del documento a string
     $numdoc=$filaf["$ndoc"];
     // reemplazamos el primer 0 por /
//	$numdoc=preg_replace('(0)','/',$numstr,1);


	$txtnumero=utf8_encode("Número");
	$txtnumero=utf8_decode($txtnumero);
    ///cuadro factura

///elegir imagen segun tipo factura

     $this->Image('../img/logo.jpg',6,10,100);
     $logo='../img/cabecera.png';



    $this->SetFont('Arial','B',7);

    $this->text(11,38,"C.I.F.: ".$filae['cif']." - ".utf8_decode($filae['nombre_fiscal']),0,'C',0);
    $this->text(11,43,$dir);
    $this->text(11,46,$filae['cp']."  ".$filae['poblacion']);
    $this->text(11,49,$filae['provincia']);
    $this->text(11,52,"Telef.: ".$filae['telefono'],0,'C',0);
    $this->text(11,55,$filae['web'],0,'C',0);





    //datos cliente
    $this->Line(110,15,200,15);
    $this->Line(110,51,200,51);
    $this->Line(110,15,110,51);
    $this->Line(200,15,200,51);

    $this->text(111,20,utf8_decode($nombrecli),0,'C',0);
    $this->text(111,30,utf8_decode($dirc),0,'C',0);
    $this->text(111,35,$cpc." - ".utf8_decode($pobc),0,'C',0);
    $this->text(111,40,utf8_decode($provc),0,'C',0);
    $this->text(111,45,"".$filacli['cif'],0,'C',0);

    // columnas datos documento
    $this->Line(10,55,200,55);
    $this->Line(10,60,200,60);
    $this->Line(10,55,10,60);
    $this->Line(200,55,200,60);
    $this->Line(40,55,40,60);
    $this->Line(70,55,70,60);
    $this->Line(100,55,100,60);
    $this->Line(130,55,130,60);
    $this->Line(170,55,170,60);

    $this->text(20,58,"FECHA");
    $this->text(45,58,utf8_decode($tiponum));
    $this->text(80,58,"CLIENTE");
    $this->text(110,58,"NIF/CIF");
    $this->text(140,58,"TELEFONO");
    $this->text(180,58,"PAGINA");

    $this->Line(10,70,200,70);
    $this->Line(10,60,10,70);
    $this->Line(200,60,200,70);
    $this->Line(40,60,40,70);
    $this->Line(70,60,70,70);
    $this->Line(100,60,100,70);
    $this->Line(130,60,130,70);
    $this->Line(170,60,170,70);

    $this->text(20,65,formatearFechaDmy($filaf['fecha']),0,'C',0);
    $this->text(50,65,$numdoc,0,'C',0);
    $this->text(80,65,$filaf['codigo_cliente'],0,'C',0);
    $this->text(110,65,$filacli['cif'],0,'C',0);
    $this->text(140,65,$filacli['telefono'],0,'C',0);


    $this->text(180,65,''.$this->PageNo().'/{nb}',0,'C',0);


    //columnas listado

    $this->SetFont('Arial','B',7);
    $this->Line(10,75,200,75);

    $this->text(30,78,"ARTICULO",0,'C',0);
    $this->text(100,78,"P.UNI.",0,'C',0);
    $this->text(120,78,"CANT.",0,'C',0);
    $this->text(135,78,"IVA %",0,'C',0);
    $this->text(150,78,"RECARGO %",0,'C',0);
    $this->text(168,78,"DTO. %",0,'C',0);
    $this->text(180,78,"IMPORTE S/IVA",0,'C',0);
    $this->Line(10,80,200,80);
    $this->Line(10,75,10,80);
    $this->Line(98,75,98,80);
    $this->Line(118,75,118,80);
    $this->Line(133,75,133,80);
    $this->Line(148,75,148,80);
    $this->Line(166,75,166,80);
    $this->Line(178,75,178,80);
    $this->Line(200,75,200,80);
    $this->Ln(70);
}

function Footer()
{
    global $fin,$filaf,$sibanco,$descd,$formap,$filae;

    if($fin=="s")
    {

     $dto1=$descd;
     $dto=number_format($filaf['vdto'],2,',','.');

     //$base=number_format($filaf['base'],2,',','.');
     $iva=number_format($filaf['iva'],2,',','.');
     $base1=$filaf['total']-$filaf['recargos_valor']-$filaf['valiva'];
     $base=number_format($base1,2,',','.');

     $suma=number_format(($base1+$dto1),2,',','.');

     $valiva=number_format($filaf['valiva'],2,',','.');
     $recargo=number_format($filaf['recargos_valor'],2,',','.');

     $despla1=$filaf['despla'];
     $vdespla=number_format($despla1,2,',','.');

$viva=number_format($filaf['viva'],2,',','.');
$vmat=number_format($filaf['vmat'],2,',','.');
$vmano=number_format($filaf['vmano'],2,',','.');
$vdto=number_format($filaf['vdto'],2,',','.');
$vbase=number_format($filaf['vbase'],2,',','.');

     $iban=$filae['iban'];

     $total=number_format($filaf['total'],2,',','.')." ".chr(128);
	 $obs=utf8_decode($filaf['obs']);
	 $fpago=$formap;
	 $obs=" Obra.: ".$obs;
     $textos="texto";
	 $lopd="
     ";
     //dibujar pie con totales
    $this->SetFont('Arial','B',8);
    $this->Line(10,230,200,230);
    $this->Line(132,235,200,235);
    $this->Line(132,240,200,240);
   // $this->Line(10,280,200,280);
    $this->Line(10,230,10,265);
    //$this->Line(200,230,200,280);


   // $this->Line(102,230,102,240);
    $this->Line(132,230,132,240);
    $this->Line(172,230,172,265);


   // $this->Line(102,240,102,280);
   $this->Line(132,245,200,245);
   $this->Line(132,250,200,250);
   $this->Line(132,255,200,255);
   $this->Line(132,260,200,260);
   $this->Line(10,265,200,265);
   $this->Line(200,230,200,265);

    $this->Line(132,240,132,265);
    //$this->Line(162,240,162,265);






    /*
    if($despla1>0){
    $this->text(15,229,"DESPLAZAMIENTO:",0,'C',0);
    $this->text(45,229,$despla." �",0,'C',0);
    }
     */
    $this->text(11,234,"Forma de Pago: ".$fpago,0,'C',0);
    $this->text(11,239,"Num. Cuenta: ".$iban,0,'C',0);
    $this->text(11,244,$obs,0,'C',0);
    $this->text(95,260,"Firma Cliente",0,'C',0);

    $this->text(133,234,"TOTAL MATERIAL",0,'C',0);
        $this->SetY(230);
    $this->Cell(160);
    $this->Cell(28,6,$vmat,0,0,'R');
   // $this->text(173,234,$basea,0,'C',0);

    $this->text(133,239,"DESPLAZAMIENTO",0,'C',0);
        $this->SetY(235);
    $this->Cell(160);
    $this->Cell(28,6,$vdespla,0,0,'R');
   // $this->text(173,239,$vdespla,0,'C',0);

    $this->text(133,244,"MANO DE OBRA",0,'C',0);
        $this->SetY(240);
    $this->Cell(160);
    $this->Cell(28,6,$vmano,0,0,'R');
   // $this->text(173,244,$basem,0,'C',0);

    $this->text(133,249,"DTO",0,'C',0);
        $this->SetY(245);
    $this->Cell(160);
    $this->Cell(28,6,$dto,0,0,'R');
   // $this->text(173,249,$dto,0,'C',0);

    $this->text(133,254,"BASE IMPONIBLE",0,'C',0);
        $this->SetY(250);
    $this->Cell(160);
    $this->Cell(28,6,$vbase,0,0,'R');
   // $this->text(173,254,$base,0,'C',0);

    $this->text(133,259,"IVA",0,'C',0);
        $this->SetY(255);
    $this->Cell(160);
    $this->Cell(28,6,$viva,0,0,'R');
   // $this->text(173,259,$valiva,0,'C',0);

    $this->text(133,264,"TOTAL",0,'C',0);
    //$this->text(173,264,$total,0,'C',0);
    $this->SetY(260);
    $this->Cell(160);
    $this->Cell(28,6,$total,0,0,'R');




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
    $this->SetFont('Arial','B',6);
    //$this->text(15,268,$lopd,0,'C',0);

	$this->SetY(-35);
    $this->SetX(15);
	$this->SetFont('Arial','B',5);
	//$this->Cell(1);
//	$this->MultiCell(180,2,$lopd,'0','J','true');
    $this->Image('../img/Pie_fra_ticket.jpg',15,265,160);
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
     }
     else
     {
       $sig=$this->PageNo()+1;
	$this->SetY(-46);
	$this->SetFont('Arial','B',8);
	$this->Cell(1);
	$this->MultiCell(130,35,"CONTINUA EN LA PAGINA ".$sig,'T','J','true');
      //$this->text(111,-20,"CONTINUA EN LA PAGINA ".$sig,0,'C',0);
     }
}

}
///fin class pdf********************




	$pdf=new PDF('P','mm','A4');
	$pdf->Open();
	$pdf->AliasNbPages();
	$pdf->AddPage();
	$pdf->SetMargins(10,20,10);
	$pdf->Ln(0);
	$pdf->SetWidths(array(88, 20, 15, 15, 18, 12, 22));
	$pdf->SetFont('Arial','B',10);
	$pdf->SetFillColor(255,255,255);
    $pdf->SetTextColor(0);




	 $strConsulta = "SELECT * from $dbddet
	WHERE $iddoc= '$factura' and linea!=1 ";

	$historial = mysqli_query($conex,$strConsulta);
	$numfilas = mysqli_num_rows($historial);

	for ($i=0; $i<$numfilas; $i++)
		{
			$fila = mysqli_fetch_array($historial);
			$pvp=number_format($fila['precio_uni'],2,',','.');
			$importe=number_format($fila['importe'],2,',','.');

			 $descrip=$fila['descripcion'];
			$cantidad=$fila['cantidad'];
			$ivad=$fila['iva'];
			$ver=explode(".",$cantidad);
			if($ver[1]=="00")
			  $cantidad=$cantidad*1;
			else
			  $cantidad=number_format($cantidad,1,',','.');


           $univen=$fila['univen'];
           if($univen=="vcaja")
             $descrip.=" (CAJA) ";
           else if($univen=="vpalet")
             $descrip.=" (PALET) ";

			$pdf->SetFont('Arial','B',9);

			if($i%2 == 1)
			{
				$pdf->SetFillColor(255,255,255);
    			$pdf->SetTextColor(0);
				$pdf->Row(array($descrip, $pvp, $cantidad, $ivad, $recargo, $fila['dto'], $importe));
			}
			else
			{
				$pdf->SetFillColor(255,255,255);
    			$pdf->SetTextColor(0);
				$pdf->Row(array($descrip, $pvp, $cantidad, $ivad, $recargo, $fila['dto'], $importe));
			}
		}
		$fin="s";

$archivo = $pdf->Output('','S');

//****************************
function sendemail($doc,$mail_username,$mail_userpassword,$mail_setFromEmail,$mail_setFromName,$mail_addAddress,$txt_message,$mail_subject, $template, $archivo, $fra, $logo){
	require 'PHPMailerAutoload.php';
	$mail = new PHPMailer;
	$mail->isSMTP();                            // Establecer el correo electr?nico para utilizar SMTP
//	$mail->Host = 'mail.c-systemonline.com';             // Especificar el servidor de correo a utilizar
	$mail->Host = 'c-systemonline.vhost.interdominios.com';
//	$mail->Host = gethostbyname('mail.appsanroque.com');
	$mail->SMTPAuth = true;                     // Habilitar la autenticacion con SMTP
	$mail->Username = $mail_username;          // Correo electronico saliente ejemplo: tucorreo@gmail.com
	$mail->Password = $mail_userpassword; 		// Tu contrase?a de gmail
	$mail->SMTPSecure = 'tls';//'ssl';                  // Habilitar encriptacion, `ssl` es aceptada
	$mail->Port = 587;//465;                          // Puerto TCP  para conectarse
	$mail->setFrom($mail_setFromEmail, $mail_setFromName);//Introduzca la direcci?n de la que debe aparecer el correo electr?nico. Puede utilizar cualquier direcci?n que el servidor SMTP acepte como v?lida. El segundo par?metro opcional para esta funci?n es el nombre que se mostrar? como el remitente en lugar de la direcci?n de correo electr?nico en s?.
	$mail->addReplyTo($mail_setFromEmail, $mail_setFromName);//Introduzca la direcci?n de la que debe responder. El segundo par?metro opcional para esta funci?n es el nombre que se mostrar? para responder
	$mail->addAddress($mail_addAddress);   // Agregar quien recibe el e-mail enviado
    $mail->AddStringAttachment($archivo,"$doc.pdf",'base64', 'application/pdf');
    //$mail->Body = 'Embedded Image: <img alt="C-SYSTEM" src="'.$logo.'" width="150px"> ';
    $message =$txt_message;
/*
	$message = file_get_contents($template);
	$message = str_replace('{{first_name}}', $mail_setFromName, $message);
	$message = str_replace('{{message}}', $txt_message, $message);
	$message = str_replace('{{customer_email}}', $mail_setFromEmail, $message);
*/
	$mail->isHTML(true);  // Establecer el formato de correo electr?nico en HTML

	$mail->Subject = $mail_subject;
	$mail->msgHTML($message);
	if (!$mail->send()) {
        $error = $mail->ErrorInfo;
        echo json_encode(array('success' => false, 'message' => 'No se pudo enviar el mensaje.','text' => $error));
    } else {
            $mensaje = "Factura '$fra' ha sido enviado";
            echo json_encode(array('success' => true, 'message' => $mensaje));
    }
}

if ($fra!=""){
				//include("sendemail.php");//Mando a llamar la funcion que se encarga de enviar el correo electronico

				/*Configuracion de variables para enviar el correo*/
                $mail_username="admin@appsanroque.com";
                $mail_userpassword="4*6of05Gz";
                $mail_setFromEmail = "info@amalio.net";
                $mail_setFromName = "";
                $txt_message = "<div style='width:180px;height:60px;'><img src='$logo' width='550px' height='150px'></div><br><br><br><br><p>DEPARTAMENTO COMERCIAL.</p><br>Adjuntamos a este correo el siguiente documento: <br>$doc - $fra <br> Un cordial saludo.<br><br>$codigo - $nombre<br>$direccion<br>Tlfno. $telefono - Movil/Whatsapp:  $movil";
                $mail_addAddress = $email_cliente;
                $mail_subject = "ENVIO DE " . $doc;
                $template = "";
        //    echo     $archivo="http://localhost/appinformatica3/doc_pdf/$fra";
				
            /*
            	$mail_username="";//Correo electronico saliente ejemplo: tucorreo@gmail.com
				$mail_userpassword="";//Tu contrase?a de gmail
				$mail_addAddress="info@obedalvarado.pw";//correo electronico que recibira el mensaje
				$template="email_template.html";//Ruta de la plantilla HTML para enviar nuestro mensaje
            */
				/*Inicio captura de datos enviados por $_POST para enviar el correo */
            /*
            	$mail_setFromEmail=$_POST['customer_email'];
				$mail_setFromName=$_POST['customer_name'];
				$txt_message=$_POST['message'];
				$mail_subject=$_POST['subject'];
			*/

				sendemail($doc,$mail_username,$mail_userpassword,$mail_setFromEmail,$mail_setFromName,$mail_addAddress,$txt_message,$mail_subject,$template, $archivo, $fra, $logo);//Enviar el mensaje
			}
			
if($doc=="FACTURA"){
///INSERTAR DATOS DE ENVIO EN TABLA
  $sqle="select * from facturas where id_factura='$id_factura'";
  $rese=mysqli_query($conex,$sqle);//(mysqli_error());
  $filae=mysqli_fetch_array($rese);
  

  $id_factura=$factura;
  $numero_factura=$filae['numero_factura'];
   //  $tipo_envio
  $fecha_envio=date("Y-m-d");
  $fecha_factura=$filae['fecha'];
  $codigo_cliente=$filae['codigo_cliente'];
  $correo_destino=$email_cliente;
  
  $sqli="
  insert into envio_facturas
  (
   id_factura,
   numero_factura,
   tipo_envio,
   fecha_envio,
   fecha_factura,
   codigo_cliente,
   correo_destino
  )
  values
  (
   '$id_factura',
   '$numero_factura',
   '$tipo_envio',
   '$fecha_envio',
   '$fecha_factura',
   '$codigo_cliente',
   '$correo_destino'
  )
  ";
  $resi=mysqli_query($conex,$sqli);//(mysqli_error());
}
///FIN DATOS ENVIO
			

?>
