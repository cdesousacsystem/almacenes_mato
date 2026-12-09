<!--Author: Obed Alvarado
Author URL: http://obedalvarado.pw
License: Creative Commons Attribution 3.0 Unported
License URL: http://creativecommons.org/licenses/by/3.0/ !-->
<?php

$fra=$_REQUEST['numero_aviso'];
//**************************
require('../includes/conex.php');
require('../includes/funciones.php');

 $tipod="fra";//$_REQUEST['tipo'];
 $id=$_REQUEST['id'];
 $id_aviso=$_REQUEST['id_aviso'];
 
 $email_cliente=$_REQUEST['email_cliente'];
 
 
if($_REQUEST['enviar']!='si'){
 ///formulario confirmar correo destino

 $sqlc="select clientes.email from avisos, clientes where avisos.codigo_cliente=clientes.codigo_cliente and avisos.id_aviso='$id_aviso' limit 1";
 $resc=mysqli_query($conex,$sqlc);//(mysqli_error());
 $filac=mysqli_fetch_array($resc);
 $email_cliente=$filac['email'];
 
echo "
<form name='correo' action='#' method='POST'>
<table align='center'>
 <tr>
  <td align='center'>
  ENVIO DE RE1SGUARDO NUMERO $fra.<br><br>
  CONFIRMAR/MODIFICAR CORREO DE DESTINATARIO.
  <br>
  <input type='text' name='email_cliente' size='50' value='$email_cliente'>
  <input type='hidden' name='id' value='$id'>
  <input type='hidden' name='enviar' value='si'>
  <input type='hidden' name='id_aviso' value='$id_aviso'>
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
 
 $tipod="aviso";//$_REQUEST['tipo'];
 $id=$_REQUEST['id'];


switch($tipod) {



	case 'aviso':
	$doc="aviso";
	$dbdoc="avisos";
	$iddoc="id_aviso";
	$dbddet="avisos_det";
	$iddet="id_aviso_det";

	break;




}


require('../fpdf/fpdf.php');

	$aviso= $_GET['id_aviso'];
//datos empresa
    	$strConsulta = "SELECT * from generales ";

	$avisos = mysqli_query($conex,$strConsulta);

	$filae = mysqli_fetch_array($avisos);



//datos documento
    	$strConsulta = "SELECT *,((total-recargos_valor)-((total-recargos_valor)/(1+(iva/100))))as valiva from avisos where id_aviso =  '$aviso'"; // echo $strConsulta;

	$avisos = mysqli_query($conex,$strConsulta);//(mysqli_error());

	$filaf = mysqli_fetch_array($avisos);
	 $fpago=$filaf['forma_pago'];
	 $sibanco=$filaf['sibanco'];
	 if($sibanco=='s'){
	  $sibanco=$filae['banco']." cuenta: ".$filae['cuenta']." \r\n ";
	 }
	 else
	 $sibanco="";

	 $numero_aviso=$filaf['numero_aviso'];
	 //forma pago

	 $sqlf="select * from formas_pago where forma_pago='$fpago'";
	 $resf=mysqli_query($conex,$sqlf);//(mysqli_error());
	 $filafp=mysqli_fetch_array($resf);
	 $formap=$filafp['nombre'];

///ver descuentos de lineas

    $sqld="select sum((cantidad*precio_uni)*(dto/100))as descd from avisos_det where id_aviso='$aviso' and linea!=1 ";
    $resd=mysqli_query($conex,$sqld);//(mysqli_error());
    $filad=mysqli_fetch_array($resd);
    $descd=$filad['descd'];




    $codigo_cliente=$filaf['codigo_cliente'];


		  $sqlcli="select * from clientes where codigo_cliente='$codigo_cliente' limit 1";
 $rescli=mysqli_query($conex,$sqlcli);//(mysqli_error());
 $filacli=mysqli_fetch_array($rescli);
           $propietario=$filacli['nombre_fiscal'];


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

	if($this->GetY()+$h+80>$this->PageBreakTrigger)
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
    global $filaf,$iddoc,$filav,$filae,$marca,$doc,$modelo,$propietario,$filacli;

	$nombrecli=substr($filacli['nombre_fiscal'],0,72);
    $nombref=substr($filaf['nombre_fiscal'],0,72);
	$dirc=substr($filacli['direccion'],0,72);
	$cpc=substr($filacli['cp'],0,72);
	$provc=substr($filacli['provincia'],0,72);
	$pobc=substr($filacli['poblacion'],0,72);
    $propietario=utf8_decode($propietario);
    $dir=utf8_decode($filae['direccion']);
    //convertimos el numero del documento a string
     $numstr=(string)$filaf['numero_aviso'];
     // reemplazamos el primer 0 por /
//	$numdoc=preg_replace('(0)','/',$numstr,1);
    $numdoc=$numstr;

	$txtnumero=utf8_encode("N?mero");
	$txtnumero=utf8_decode($txtnumero);
    ///cuadro aviso
    if($filaf['tipo_aviso']=="a")
   $tipoa="AVISO";
else
   $tipoa="REPARACION";




     $this->Image('../img/Cabecera_factura_appsanroque.jpg',61,10,90);


    $this->SetFont('Arial','B',7);

    //datos empresa


    $this->text(45,49,"***** ATENCI?N!!! HAY QUE TRAER ESTE RESGUARDO EN EL MOMENTO DE LA RECOGIDA!! *****",0,'C',0);

    // columnas datos documento
    $this->Line(10,50,200,50);
    $this->Line(10,55,200,55);
    $this->Line(10,50,10,55);
    $this->Line(200,50,200,55);
    $this->Line(40,50,40,55);
    $this->Line(70,50,70,55);
    $this->Line(100,50,100,55);
    $this->Line(130,50,130,55);
    $this->Line(170,50,170,55);

    $this->text(20,53,"FECHA");
    $this->text(45,53,"N? REPARACION");
    $this->text(80,53,"CLIENTE");
    $this->text(110,53,"NIF/CIF");
    $this->text(140,53,"TELEFONO");
    $this->text(180,53,"PAGINA");

    $this->Line(10,60,200,60);

    $this->Line(10,50,10,60);
    $this->Line(200,50,200,60);
    $this->Line(40,50,40,60);
    $this->Line(70,50,70,60);
    $this->Line(100,50,100,60);
    $this->Line(130,50,130,60);
    $this->Line(170,50,170,60);

    $this->text(20,58,inverte_fecha($filaf['fecha_recibido']),0,'C',0);
    $this->text(50,58,$numdoc,0,'C',0);
    $this->text(80,58,$filaf['codigo_cliente'],0,'C',0);
    $this->text(110,58,$filacli['cif'],0,'C',0);
    $this->text(140,58,$filacli['telefono']." ".$filacli['movil'],0,'C',0);


    $this->text(180,58,''.$this->PageNo().'/{nb}',0,'C',0);


    //cliente
    $this->text(10,65,"DATOS DEL CLIENTE:");
    $this->text(10,68,$filacli['nombre_fiscal'],0,'C',0);
    $this->text(120,68,"N? CLIENTE: ".$filacli['codigo_cliente'],0,'C',0);
    $this->text(10,71,$filacli['direccion'],0,'C',0);
    $this->text(120,71,"CIF: ".$filacli['cif'],0,'C',0);
    $this->text(10,74,$filacli['cp']." ".$filacli['poblacion']." ".$filacli['provincia'],0,'C',0);
    $this->text(120,74,"TELEFONOS: ".$filacli['telefono']." ".$filacli['movil'],0,'C',0);

    $this->Line(10,80,200,80);

    $this->text(10,85,"TRABAJOS SOLICITADOS:");
   // $this->text(10,88,$filaf['trabajo_realizar'],0,'C',0);
    $this->text(10,100,"TIPO: ".$tipoa,0,'C',0);
    $this->text(10,103,"MARCA: ".$filaf['marca'],0,'C',0);
    $this->text(10,106,"MODELO: ".$filaf['modelo'],0,'C',0);
    $this->text(10,109,"SERIE: ".$filaf['serie'],0,'C',0);

    $fcom=inverte_fecha($filaf['fecha_compra']);

    $this->text(120,103,"GARANTIA: ".$filaf['garantia'],0,'C',0);
    $this->text(120,106,"FECHA COMPRA: ".$fcom,0,'C',0);
    $this->text(120,109,"VENDEDOR: ".$filaf['serie'],0,'C',0);

    $fea=inverte_fecha($filaf['fecha_recibido']);
    $fec=inverte_fecha($filaf['fecha_cita']);

    $this->Line(10,115,200,115);
    $this->text(10,118,"DATOS REPARACION:");
    $this->text(10,121,"N? REPARACION: ".$filaf['numero_aviso'],0,'C',0);
    $this->text(10,124,"FECHA AVISO: ".$fea,0,'C',0);
    $this->text(10,127,"FECHA PREVISTA: ".$fec,0,'C',0);
    $this->text(10,130,"PERSONA CONTACTO: ".$filaf['persona'],0,'C',0);

    $this->text(120,121,"TIPO: ".$tipoa,0,'C',0);
    $this->text(120,124,"TECNICO: ".$filaf['tecnico'],0,'C',0);
   // $this->text(120,127,"FECHA PREVISTA: ".$fec,0,'C',0);

    $this->Line(10,135,200,135);
    $this->text(10,138,"TRABAJO REALIZADO:");
    $this->text(10,141,$filaf['tra_re'],0,'C',0);

    $this->Line(10,150,200,150);
    $this->text(10,153,"Observaciones:");
    $this->text(10,156,$filaf['comentarios'],0,'C',0);



    //columnas listado

    $this->SetFont('Arial','B',7);
    $this->Line(10,165,200,165);

    $this->text(30,168,"ARTICULO",0,'C',0);
    $this->text(120,168,"P.UNI.",0,'C',0);
    $this->text(145,168,"CANT.",0,'C',0);
  //  $this->text(135,88,"IVA %",0,'C',0);
 //   $this->text(150,168,"RECAGO %",0,'C',0);
  //  $this->text(168,88,"DTO. %",0,'C',0);
    $this->text(175,168,"IMPORTE S/IVA",0,'C',0);
   /*   $this->Line(10,90,200,90);
    $this->Line(10,85,10,90);
    $this->Line(98,85,98,90);
    $this->Line(118,85,118,90);
    $this->Line(133,85,133,90);
    $this->Line(148,85,148,90);
    $this->Line(166,85,166,90);
    $this->Line(178,85,178,90);
    $this->Line(200,85,200,90);     */
    $this->Ln(160);

}

function Footer()
{
    global $fin,$filaf,$sibanco,$descd,$formap,$aviso;

    if($fin=="s")
    {

     $dto1=$descd;
     $dto=number_format($dto1,2,',','.');

     //$base=number_format($filaf['base'],2,',','.');
     $iva=number_format($filaf['iva'],2,',','.');
     $base1=$filaf['total']-$filaf['recargos_valor']-$filaf['valiva'];
     $base=number_format($base1,2,',','.');
     $numero_aviso=$filaf['numero_aviso'];
     $suma=number_format(($base1+$dto1),2,',','.');

     $valiva=number_format($filaf['valiva'],2,',','.');
     $recargo=number_format($filaf['recargos_valor'],2,',','.');
     $total=number_format($filaf['total'],2,',','.')." ?";
	 $obs=utf8_decode($filaf['obs']);
	 $fpago=$formap;
	 $obs="F.PAGO: ".$fpago."\r\n".$sibanco." Obs.: ".$obs;
     $textos="texto";
	 $lopd="De conformidad con la Ley Org?nica 15/1999, de 13 de Diciembre, de Protecci?n de Datos de Car?cter Personal, le informamos que los datos personales facilitados en este documento para la reparaci?n del equipo ser?n incluidos en un fichero cuyo responsable es la empresa identificada en este documento, con fines de seguimiento de la relaci?n  contractual y asistencia post-venta. Asimismo, autoriza la utilizaci?n  de los citados datos para recibir de la empresa APP INFORMATICA - SAN ROQUE,  (a?n despu?s de finalizada la garant?a de la reparaci?n) por cualquier medio,   incluido el correo electr?nico o medio electr?nico equivalente, informaciones   publicitarias de esta empresa sobre sus servicios, as? como encuestas de   calidad y/o satisfacci?n sobre los servicios recibidos.   Vd. podr? ejercitar los derechos de acceso a sus datos de car?cter personal,   rectificaci?n, cancelaci?n u oposici?n al tratamiento de los mismos mediante   solicitud escrita acompa?ada de fotocopia del D.N.I o de otro documento oficial   de identificaci?n personal, dirigida a la direcci?n de la citada empresa que   figura en este documento.";

   ///firmas
     $sino="Si renuncia al presupuesto expr?sese de pu?o";
     $sino2=" y letra \"renuncio al presupuesto\"";
     $sisi="Solicito presupuesto previo a la reparaci?n";

     $this->text(30,200,$sino,0,'C',0);
     $this->text(30,203,$sino2,0,'C',0);

     $this->text(100,200,$sisi,0,'C',0);

     $this->text(40,240,"FIRMA CLIENTE",0,'C',0);
     $this->text(110,240,"FIRMA CLIENTE",0,'C',0);

        $sql="select count(documento)as num from capturas where documento='aviso_sin_$numero_aviso'";
        $res=mysqli_query($conex,$sql);
        $fila=mysqli_fetch_array($res);
        $ns=$fila['num'];

        if($ns>0){
          $imgs="../captura/aviso_sin_".$numero_aviso.".png";
        //  echo "<img src='$img?$rand2'width='120px'>";
          }
          else
          $imgs="../captura/blanco.png";

   $this->Image($imgs,35,210,25);


        $sql="select count(documento)as num from capturas where documento='aviso_con_$numero_aviso'";
        $res=mysqli_query($conex,$sql);
        $fila=mysqli_fetch_array($res);
        $ns=$fila['num'];

        if($ns>0){
          $imgs="../captura/aviso_con_".$numero_aviso.".png";
        //  echo "<img src='$img?$rand2'width='120px'>";
          }
          else
          $imgs="../captura/blanco.png";

   $this->Image($imgs,105,210,25);

     //dibujar pie con totales
    $this->SetFont('Arial','B',8);
   // $this->Line(10,250,200,250);
   // $this->Line(10,255,200,255);
    $this->Line(10,260,200,260);
    $this->Line(10,270,200,270);
    $this->Line(10,260,10,270);
    $this->Line(200,260,200,270);

    //$this->Line(42,250,42,260);
    //$this->Line(72,250,72,260);
    //$this->Line(102,250,102,260);
    //$this->Line(132,250,132,260);
    //$this->Line(162,250,162,260);


    $this->text(150,203,"TOTAL MATERIAL",0,'C',0);
    $this->text(150,207,"DESPLAZAMIENTO",0,'C',0);
    $this->text(150,211,"MANO DE OBRA",0,'C',0);
    $this->text(150,215,"RECARGO",0,'C',0);
    $this->text(150,219,"DTO",0,'C',0);
    $this->text(150,223,"BASE IMPONIBLE",0,'C',0);
    $this->text(150,227,"IVA 21%",0,'C',0);
    $this->text(150,231,"TOTAL",0,'C',0);

    $sqldmo = "SELECT sum(importe)as basemo,sum(importe*(iva/100))as valivamo,sum((precio_uni*cantidad)*(dto/100))as dtomo from avisos_det
	WHERE tipoa='m' and id_aviso= '$aviso'  and linea!=1 ";
	$resdmo = mysqli_query($conex,$sqldmo);//(mysqli_error());
	$filadmo=mysqli_fetch_array($resdmo);

    $sqlda = "SELECT sum(importe)as base,sum(importe*(iva/100))as valiva,sum((precio_uni*cantidad)*(dto/100))as dto from avisos_det
	WHERE tipoa!='m' and id_aviso= '$aviso'  and linea!=1 ";
	$resda = mysqli_query($conex,$sqlda);//(mysqli_error());
	$filaa=mysqli_fetch_array($resda);


	$material= number_format($filaa['base'],2,",","");
    $material=str_pad($material,15,".",STR_PAD_LEFT);

	$mano= number_format($filadmo['basemo'],2,",","");
    $mano=str_pad($mano,15,".",STR_PAD_LEFT);

    $despla=number_format($filaf['despla'],2,",","");
    $despla=str_pad($despla,15,".",STR_PAD_LEFT);

    $total=number_format($filaf['total'],2,",","");
    $total=str_pad($total,15,".",STR_PAD_LEFT);

    $recargo=number_format($filaf['recargos_valor'],2,",","");
    $recargo=str_pad($recargo,15,".",STR_PAD_LEFT);

    $dto=$filadmo['dtomo']+$filaa['dto'];
    $dto=number_format($dto,2,",","");
    $dto=str_pad($dto,15,".",STR_PAD_LEFT);

    $valiva1=$filadmo['valivamo']+$filaa['valiva'];
    $valiva=number_format($valiva1,2,",","");
    $valiva=str_pad($valiva,15,".",STR_PAD_LEFT);

    $base=$filaf['total']-$valiva1;
    $base=number_format($base,2,",","");
    $base=str_pad($base,15,".",STR_PAD_LEFT);

    $this->text(180,203,$material,0,'C',0);
    $this->text(180,207,$despla,0,'C',0);
    $this->text(180,211,$mano,0,'C',0);
    $this->text(180,215,$recargo,0,'C',0);
    $this->text(180,219,$dto,0,'C',0);
    $this->text(180,223,$base,0,'C',0);
    $this->text(180,227,$valiva,0,'C',0);
    $this->text(180,231,$total,0,'C',0);

    $clausulas="    1. El cliente esta obligado a pagar 15,00 euros por diagnostico de averia si no efectua la reparacion una vez presupuestada.
    2. Transcurridos 30 d?as desde la fecha de este documento,si el cliente no lo ha retirado, tendra que abonar 1? por d?a transcurrido en concepto de almacenaje.
    3. Transcurridos 90 d?as desde la fecha de este documento,si el cliente no lo ha retirado, este renuncia a su propiedad y se procedera a su deposito en un centro de reciclado.
    4. Todas nuestras reparaciones tiene 3 meses de garantia en las piezas sustituidas.
    5. No nos hacemos responsables de la informacion de discos duros y memorias flash de los aparatos depositados en este SAT. El cliente tiene la obligacion de hacer copias de seguridad de sus datos previas al deposito en este SAT.";

    //$this->text(41,249,$clausulas,0,'C',0);
    $this->text(41,279,"***** ATENCI?N!!! HAY QUE TRAER ESTE RESGUARDO EN EL MOMENTO DE LA RECOGIDA!! *****",0,'C',0);



   // $this->text(20,282,"***** CLAUSULAS *****",0,'C',0);
	$this->SetY(-52);
    $this->SetX(15);
	$this->SetFont('Arial','B',6);
	//$this->Cell(1);
	$this->MultiCell(180,2,$clausulas,'0','L','true');




    $this->SetFont('Arial','B',6);
    //$this->text(15,268,$lopd,0,'C',0);



	$this->SetY(-37);
    $this->SetX(15);
	$this->SetFont('Arial','B',4);
	//$this->Cell(1);
	//$this->MultiCell(180,2,$lopd,'0','J','true');
	$this->Image('../img/Pie_fra_ticket.jpg',10,242,190);


   	$this->SetY(87);
    $this->SetX(10);
    $this->SetFont('Arial','B',7);
    $this->Cell(1);
    $this->MultiCell(180,2,$filaf['trabajo_realizar'],'0','J','true');


         $this->Ln(10);
     }
     else
     {

   	$this->SetY(87);
    $this->SetX(10);
    $this->SetFont('Arial','B',7);
    $this->Cell(1);
    $this->MultiCell(180,2,$filaf['trabajo_realizar'],'0','J','true');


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
	$pdf->SetWidths(array(88, 30, 25, 42));
	$pdf->SetFont('Arial','B',10);
	$pdf->SetFillColor(255,255,255);
    $pdf->SetTextColor(0);




	 $strConsulta = "SELECT * from $dbddet
	WHERE $iddoc= '$aviso'  and linea!=1 ";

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

			$pdf->SetFont('Arial','B',6);

			if($i%4 == 1)
			{
				$pdf->SetFillColor(255,255,255);
    			$pdf->SetTextColor(0);
				$pdf->Row(array($descrip, $pvp, $cantidad, $importe));

			}
			else
			{
				$pdf->SetFillColor(255,255,255);
    			$pdf->SetTextColor(0);
				$pdf->Row(array($descrip, $pvp, $cantidad,$importe));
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
	$mail->Host = gethostbyname('mail.appsanroque.com');
	$mail->SMTPAuth = true;                     // Habilitar la autenticacion con SMTP
	$mail->Username = $mail_username;          // Correo electronico saliente ejemplo: tucorreo@gmail.com
	$mail->Password = $mail_userpassword; 		// Tu contrase?a de gmail
	$mail->SMTPSecure = 'tls';//'ssl';                  // Habilitar encriptacion, `ssl` es aceptada
	$mail->Port = 587;//465;                          // Puerto TCP  para conectarse
	$mail->setFrom($mail_setFromEmail, $mail_setFromName);//Introduzca la direcci?n de la que debe aparecer el correo electr?nico. Puede utilizar cualquier direcci?n que el servidor SMTP acepte como v?lida. El segundo par?metro opcional para esta funci?n es el nombre que se mostrar? como el remitente en lugar de la direcci?n de correo electr?nico en s?.
	$mail->addReplyTo($mail_setFromEmail, $mail_setFromName);//Introduzca la direcci?n de la que debe responder. El segundo par?metro opcional para esta funci?n es el nombre que se mostrar? para responder
	$mail->addAddress($mail_addAddress);   // Agregar quien recibe el e-mail enviado
    $mail->AddStringAttachment($archivo,"aviso.pdf",'base64', 'application/pdf');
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
		echo '<p style="color:green">aviso '.$fra.' ha sido enviado!</p>';
	}
}

if ($fra!=""){
				//include("sendemail.php");//Mando a llamar la funcion que se encarga de enviar el correo electronico

				/*Configuracion de variables para enviar el correo*/
                 $mail_username="admin@appsanroque.com";
                 $mail_userpassword="Berengena2016";
                 $mail_setFromEmail="admin@appsanroque.com";
                 $mail_setFromName="";
                 $txt_message="<div style='width:180px;height:60px;'><img src='$logo' width='80px'></div><br><br><br><p>DEPARTAMENTO COMERCIAL.</p><br><br>Adjuntamos a este correo el siguiente documento: <br>aviso - $fra <br> Un cordial saludo.<br><br>B06511877 - C-SYSTEM INFORMATICA PYT S.L.<br>Calle Isidro Pacense 54 Bajo<br>06009 Badajoz (Espa?a)<br>Tlfno. 0034 924 229 400 - Movil/Whatsapp  0034 642 865 017";
                 $mail_addAddress=$email_cliente;
                 $mail_subject="ENVIO DE RESGUARDO_";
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
