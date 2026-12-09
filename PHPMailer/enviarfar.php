<!--Author: Obed Alvarado
Author URL: http://obedalvarado.pw
License: Creative Commons Attribution 3.0 Unported
License URL: http://creativecommons.org/licenses/by/3.0/ !-->
<?php

$fra=$_REQUEST['numero_factura'];
//**************************
require('../includes/conex.php');
require('../includes/funciones.php');

 $tipod="fra";//$_REQUEST['tipo'];
 $id=$_REQUEST['id'];
 $id_factura=$_REQUEST['id_factura'];
 
 $email_cliente=$_REQUEST['email_cliente'];
 
 
if($_REQUEST['enviar']!='si'){
 ///formulario confirmar correo destino

 $sqlc="select email from facturas_rect, clientes where facturas_rect.codigo_cliente=clientes.codigo_cliente and facturas_rect.id_factura='$id_factura' limit 1";
 $resc=mysqli_query($conex,$sqlc);//(mysqli_error());
 $filac=mysqli_fetch_array($resc);
 $email_cliente=$filac['email'];
 
echo "
<form name='correo' action='#' method='POST'>
<table align='center'>
 <tr>
  <td align='center'>
  ENVIO DE FRA. RECT. NUMERO $fra.<br><br>
  CONFIRMAR/MODIFICAR CORREO DE DESTINATARIO.
  <br>
  <input type='text' name='email_cliente' size='50' value='$email_cliente'>
  <input type='hidden' name='id' value='$id'>
  <input type='hidden' name='enviar' value='si'>
  <input type='hidden' name='id_factura' value='$id_factura'>
  <br><br>
  <input type='submit' value='enviar'>
  </td>
 </tr>
</table>
</form>
";
 
 ///fin form
}
else
{
 
   if($_REQUEST['tipo']=="factura_rectc"){

     $logo='../img/logo_csystem_email.jpg';
     }
   else if($_REQUEST['tipo']=="factura_recte"){

     $logo='../img/logo_csystem_parts_email.jpg';
     }
   else {

     $logo='../img/empresa_logo_1.png';
     }

switch($tipod) {



	case 'fra':
	$doc="factura_rect";
	$dbdoc="facturas_rect";
	$iddoc="id_factura";
	$dbddet="facturas_rect_det";
	$iddet="id_factura_det";
    $tiponum="N? FACTURA REC.";
	break;




}


require('../fpdf/fpdf.php');

	$factura_rect= $_REQUEST['id_factura'];
//datos empresa
    	$strConsulta = "SELECT * from generales ";

	$facturas_rect = mysqli_query($conex,$strConsulta);

	$filae = mysqli_fetch_array($facturas_rect);



//datos documento
    	$strConsulta = "SELECT *,((total-recargos_valor)-((total-recargos_valor)/(1+(iva/100))))as valiva from facturas_rect where id_factura =  '$factura_rect'"; // echo $strConsulta;

	$facturas_rect = mysqli_query($conex,$strConsulta);//(mysqli_error());

	$filaf = mysqli_fetch_array($facturas_rect);
	 $fpago=$filaf['forma_pago'];
	 $sibanco=$filaf['sibanco'];
	 if($sibanco=='s'){
	  $sibanco=$filae['banco']." cuenta: ".$filae['cuenta']." \r\n ";
	 }
	 else
	 $sibanco="";

	 $numero_factura_rect=$filaf['numero_factura_rect'];
	 //forma pago

	 $sqlf="select * from formas_pago where forma_pago='$fpago'";
	 $resf=mysqli_query($conex,$sqlf);//(mysqli_error());
	 $filafp=mysqli_fetch_array($resf);
	 $formap=$filafp['nombre'];

///ver descuentos de lineas

    $sqld="select sum((cantidad*precio_uni)*(dto/100))as descd from facturas_rect_det where id_factura='$factura_rect'";
    $resd=mysqli_query($conex,$sqld);//(mysqli_error());
    $filad=mysqli_fetch_array($resd);
    $descd=$filad['descd'];




    $codigo_cliente=$filaf['codigo_cliente'];


		  $sqlcli="select * from clientes where codigo_cliente='$codigo_cliente' limit 1";
 $rescli=mysqli_query($conex,$sqlcli);//(mysqli_error());
 $filacli=mysqli_fetch_array($rescli);
           $propietario=$filacli['nombre_comercial'];
           $emailc=str_replace(" ","",$filacli['email']);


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
    global $filaf,$iddoc,$filav,$filae,$marca,$doc,$modelo,$propietario,$filacli,$tiponum;

	$nombrecli=substr($filacli['nombre_comercial'],0,72);
    $nombref=substr($filaf['nombre_fiscal'],0,72);
	$dirc=substr($filacli['direccion'],0,72);
	$cpc=substr($filacli['cp'],0,72);
	$provc=substr($filacli['provincia'],0,72);
	$pobc=substr($filacli['poblacion'],0,72);
    $propietario=utf8_decode($propietario);
    $dir=utf8_decode($filae['direccion']);
    //convertimos el numero del documento a string
     $numdoc=$filaf['numero_factura'];
     // reemplazamos el primer 0 por /
//	$numdoc=preg_replace('(0)','/',$numstr,1);

	$txtnumero=utf8_encode("N?mero");
	$txtnumero=utf8_decode($txtnumero);
    ///cuadro factura

///elegir imagen segun tipo factura
   if($_REQUEST['tipo']=="factura_rect"){
     $this->Image('../img/Cabecera_factura_appsanroque.jpg',8,18,105);
     $logo='../img/Cabecera_factura_appsanroque.jpg';
     }
   else if($_REQUEST['tipo']=="factura_rectc"){
     $this->Image('../img/Cabecera_factura_csystem.jpg',6,18,105);
     $logo='../img/logo_csystem.jpg';
     }
   else if($_REQUEST['tipo']=="facturae"){
     $this->Image('../img/Cabecera_factura_csystem.jpg',6,18,105);
     $logo='../img/logo_csystem_parts.jpg';
     }
   else if($_REQUEST['tipo']=="presupuesto"){
     $this->Image('../img/Cabecera_factura_appsanroque.jpg',8,18,105);
     $logo='../img/Cabecera_factura_appsanroque.jpg';
     }
   else if($_REQUEST['tipo']=="proforma"){
     $this->Image('../img/Cabecera_factura_appsanroque.jpg',8,18,105);
     $logo='../img/Cabecera_factura_appsanroque.jpg';
     }


    $this->SetFont('Arial','B',7);

    //datos empresa
  //  $this->text(11,55,"C.I.F.: ".$filae['cif']." - C-SYSTEM INFORMATICA PYT S.L.",0,'C',0);
   // $this->text(11,60,$dir." - ".$filae['cp']."  ".$filae['poblacion']);
   //$this->text($filae['cp']." - ".$filae['poblacion']);
   // $this->text(11,65,"Telef. y Fax: ".$filae['telefono'],0,'C',0);





    //datos cliente
    $this->Line(110,15,200,15);
    $this->Line(110,51,200,51);
    $this->Line(110,15,110,51);
    $this->Line(200,15,200,51);

    $this->text(111,20,utf8_decode($nombrecli),0,'C',0);
    $this->text(111,30,utf8_decode($dirc),0,'C',0);
    $this->text(111,35,$cpc." - ".utf8_decode($pobc),0,'C',0);
    $this->text(111,40,utf8_decode($provc),0,'C',0);
    $this->text(111,45,"".$filaf['nif_cliente'],0,'C',0);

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
    $this->text(45,58,$tiponum);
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

    $this->text(20,65,inverte_fecha($filaf['fecha']),0,'C',0);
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
    global $fin,$filaf,$sibanco,$descd,$formap;

    if($fin=="s")
    {

     $dto1=$descd;
     $dto=number_format($dto1,2,',','.');

     //$base=number_format($filaf['base'],2,',','.');
     $iva=number_format($filaf['iva'],2,',','.');
     $base1=$filaf['total']-$filaf['recargos_valor']-$filaf['valiva'];
     $base=number_format($base1,2,',','.');

     $suma=number_format(($base1+$dto1),2,',','.');

     $valiva=number_format($filaf['valiva'],2,',','.');
     $recargo=number_format($filaf['recargos_valor'],2,',','.');
     $total=number_format($filaf['total'],2,',','.')." ?";
	 $obs=utf8_decode($filaf['obs']);
	 $fpago=$formap;
	 $obs="F.PAGO: ".$fpago."\r\n".$sibanco." Obs.: ".$obs;
     $textos="texto";
	 $lopd="En cumplimiento de la Ley 15/1999 de Protecci?n de Datos Personales,le informamos que los datos  de este documento,forman parte de un fichero cuya finalidad es la gesti?n fiscal, contable  administrativa y comercial, as? como el env?o de informaci?n y ofertas con fines comerciales relativa a nuestros productos y servicios por cualquier v?a. Los derechos de acceso, rectificaci?n, cancelaci?n y oposici?n, podr? ejercerlos ante el responsable: C-SYSTEM INFORMATICA PROFESIONAL Y TELECOMUNICACIONES SL, en CALLE ISIDRO PACENSE, 54 BAJO, 06009, de BADAJOZ.";
     //dibujar pie con totales
    $this->SetFont('Arial','B',8);
    $this->Line(10,230,200,230);
    $this->Line(10,235,200,235);
    $this->Line(10,240,200,240);
    $this->Line(10,280,200,280);
    $this->Line(10,230,10,280);
    $this->Line(200,230,200,280);

    $this->Line(42,230,42,240);
    $this->Line(72,230,72,240);
    $this->Line(102,230,102,240);
    $this->Line(132,230,132,240);
    $this->Line(162,230,162,240);


    $this->text(15,233,"FORMA DE PAGO",0,'C',0);
    $this->text(45,233,"BASE IMPONIBLE",0,'C',0);
    $this->text(85,233,"IVA %",0,'C',0);
    $this->text(108,233,"VALOR IVA",0,'C',0);
    $this->text(138,233,"RECARGO",0,'C',0);
    $this->text(168,233,"TOTAL FACTURA",0,'C',0);

    $this->text(15,239,$fpago,0,'C',0);
    $this->text(50,239,$base,0,'C',0);
    $this->text(85,239,$iva,0,'C',0);
    $this->text(113,239,$valiva,0,'C',0);
    $this->text(143,239,$recargo,0,'C',0);
    $this->text(173,239,$total,0,'C',0);

    $this->SetFont('Arial','B',6);
    //$this->text(15,268,$lopd,0,'C',0);

	$this->SetY(-35);
    $this->SetX(15);
	$this->SetFont('Arial','B',5);
	//$this->Cell(1);
//	$this->MultiCell(180,2,$lopd,'0','J','true');
    $this->Image('../img/Pie_fra_ticket.jpg',10,265,160);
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
	WHERE $iddoc= '$factura' ";

	$historial = mysqli_query($conex,$strConsulta);
	$numfilas = mysqli_num_rows($historial);

	for ($i=0; $i<$numfilas; $i++)
		{
			$fila = mysqli_fetch_array($historial);
			$pvp=number_format($fila['precio_uni'],2,',','.');
			$importe=number_format($fila['importe'],2,',','.');
			$descrip=$fila['codigo_articulo']." ".utf8_decode($fila['descripcion']);
			$cantidad=$fila['cantidad'];
			$ivad=$fila['iva'];
			$ver=explode(".",$cantidad);
			if($ver[1]=="00")
			  $cantidad=$cantidad*1;
			else
			  $cantidad=number_format($cantidad,1,',','.');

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
function sendemail($mail_username,$mail_userpassword,$mail_setFromEmail,$mail_setFromName,$mail_addAddress,$txt_message,$mail_subject, $template, $archivo, $fra, $logo){
	require 'PHPMailerAutoload.php';
	$mail = new PHPMailer;
	$mail->isSMTP();                            // Establecer el correo electr?nico para utilizar SMTP
//	$mail->Host = 'mail.c-systemonline.com';             // Especificar el servidor de correo a utilizar
	$mail->Host = 'c-systemonline.vhost.interdominios.com';
	$mail->SMTPAuth = true;                     // Habilitar la autenticacion con SMTP
	$mail->Username = $mail_username;          // Correo electronico saliente ejemplo: tucorreo@gmail.com
	$mail->Password = $mail_userpassword; 		// Tu contrase?a de gmail
	$mail->SMTPSecure = 'tls';//'ssl';                  // Habilitar encriptacion, `ssl` es aceptada
	$mail->Port = 587;//465;                          // Puerto TCP  para conectarse
	$mail->setFrom($mail_setFromEmail, $mail_setFromName);//Introduzca la direcci?n de la que debe aparecer el correo electr?nico. Puede utilizar cualquier direcci?n que el servidor SMTP acepte como v?lida. El segundo par?metro opcional para esta funci?n es el nombre que se mostrar? como el remitente en lugar de la direcci?n de correo electr?nico en s?.
	$mail->addReplyTo($mail_setFromEmail, $mail_setFromName);//Introduzca la direcci?n de la que debe responder. El segundo par?metro opcional para esta funci?n es el nombre que se mostrar? para responder
	$mail->addAddress($mail_addAddress);   // Agregar quien recibe el e-mail enviado
    $mail->AddStringAttachment($archivo,"factura_rect.pdf",'base64', 'application/pdf');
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
	if(!$mail->send()) {
		echo '<p style="color:red">No se pudo enviar el mensaje..';
		echo 'Error de correo: ' . $mail->ErrorInfo;
		echo "</p>";
	} else {
		echo '<p style="color:green">factura_rect '.$fra.' ha sido enviada!</p>';
	}
}

if ($fra!=""){
				//include("sendemail.php");//Mando a llamar la funcion que se encarga de enviar el correo electronico

				/*Configuracion de variables para enviar el correo*/
                 $mail_username="programas@c-systemonline.com";
                 $mail_userpassword="Berengena2016";
                 $mail_setFromEmail="info@amalio.net";
                 $mail_setFromName="";
                 $txt_message="<div style='width:180px;height:60px;'><img src='$logo' width='80px'></div><br><br><br><p>DEPARTAMENTO COMERCIAL.</p><br><br>Adjuntamos a este correo el siguiente documento: <br>factura_rect - $fra <br> Un cordial saludo.<br><br>B06511877 - C-SYSTEM INFORMATICA PYT S.L.<br>CALLE ISIDRO PACENSE, 54 BAJO, 06009, Badajoz (Espa?a)<br>Tlfno. 0034 924 229 400 - Movil/Whatsapp  0034 642 865 017";
                 $mail_addAddress=$email_cliente;
                 $mail_subject="ENVIO DE FACTURA RECTIFICATIVA";
                 $template="";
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

				sendemail($mail_username,$mail_userpassword,$mail_setFromEmail,$mail_setFromName,$mail_addAddress,$txt_message,$mail_subject,$template, $archivo, $fra, $logo);//Enviar el mensaje
			}
}
?>
