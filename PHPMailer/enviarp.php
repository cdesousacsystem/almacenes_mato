<?php
require('../includes/conex.php');
require('../includes/funciones.php');

$fra = $_REQUEST['numero_presupuesto'];
$tipod = "pre";//$_REQUEST['tipo'];
$id = $_REQUEST['id'];
$id_presupuesto = $_REQUEST['id_presupuesto'];
$id_pedido_cliente = $_REQUEST['id_pedido_cliente'];
$sqlOrigen = "select origen from pedidos_clientes where id_pedido_cliente='$id_pedido_cliente'";
$resOrigen = mysqli_query($conex, $sqlOrigen);
$filaOrigen = mysqli_fetch_array($resOrigen);
$origen = $filaOrigen['origen'];

if ($_REQUEST['tipo'] == 'pedido_cliente') {
    $tipod = "pedido_cliente";
    $id_presupuesto = $origen;
}

$email_cliente = $_REQUEST['email'];


if ($_REQUEST['tipo'] == "facturac") {
    $logo = '../img/logo_csystem_email.jpg';
} else if ($_REQUEST['tipo'] == "facturae") {
    $logo = '../img/logo_csystem_parts_email.jpg';
} else {
    $logo = '../img/Cabecera_factura_appsanroque.jpg';
}

switch ($tipod) {

    case 'pre':
        $doc = "PRESUPUESTO";
        $dbdoc = "presupuestos";
        $iddoc = "id_presupuesto";
        $dbddet = "presupuestos_det";
        $iddet = "id_presupuesto_det";
        $tiponum = "Nº PRESUPUESTO";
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

}


require('../fpdf/fpdf.php');

$factura = $id_presupuesto;
//datos empresa
$strConsulta = "SELECT * from generales ";

$presupuestos = mysqli_query($conex, $strConsulta);

$filae = mysqli_fetch_array($presupuestos);


//datos documento
$strConsulta = "SELECT *,((total-recargos_valor)-((total-recargos_valor)/(1+(iva/100))))as valiva from presupuestos where id_presupuesto =  '$factura'"; // echo $strConsulta;

$presupuestos = mysqli_query($conex, $strConsulta);

$filaf = mysqli_fetch_array($presupuestos);
$fpago = $filaf['forma_pago'];
$sibanco = $filaf['sibanco'];

if ($sibanco == 's') {
    $sibanco = $filae['banco'] . " cuenta: " . $filae['cuenta'] . " \r\n ";
} else
    $sibanco = "";

$numero_presupuesto = $filaf['numero_presupuesto'];

$sqlf = "select * from formas_pago where forma_pago='$fpago'";
$resf = mysqli_query($conex, $sqlf);
$filafp = mysqli_fetch_array($resf);
$formap = $filafp['nombre'];

//ver descuentos de lineas
$sqld = "select sum((cantidad*precio_uni)*(dto/100))as descd from presupuestos_det where id_presupuesto='$factura' and linea!=1 ";
$resd = mysqli_query($conex, $sqld);
$filad = mysqli_fetch_array($resd);
$descd = $filad['descd'];

$codigo_cliente = $filaf['codigo_cliente'];

$sqlcli = "select * from clientes where codigo_cliente='$codigo_cliente' limit 1";
$rescli = mysqli_query($conex, $sqlcli);
$filacli = mysqli_fetch_array($rescli);
$propietario = $filacli['nombre_fiscal'];
$emailc = str_replace(" ", "", $filacli['email']);


//class pdf*****************
class PDF extends FPDF
{
    var $widths;
    var $aligns;

    function SetWidths($w)
    {
        $this->widths = $w;
    }

    function SetAligns($a)
    {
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
        global $filaf, $iddoc, $filav, $filae, $marca, $doc, $modelo, $propietario, $filacli, $tiponum;

        $nombrecli = substr($filacli['nombre_fiscal'], 0, 72);
        $nombref = substr($filaf['nombre_fiscal'], 0, 72);
        $dirc = substr($filacli['direccion'], 0, 72);
        $cpc = substr($filacli['cp'], 0, 72);
        $provc = substr($filacli['provincia'], 0, 72);
        $pobc = substr($filacli['poblacion'], 0, 72);
        $propietario = utf8_decode($propietario);
        $dir = utf8_decode($filae['direccion']);
        //convertimos el numero del documento a string
        $numdoc = $filaf['numero_presupuesto'];

        $txtnumero = utf8_encode("N?mero");
        $txtnumero = utf8_decode($txtnumero);
        ///cuadro factura

        //elegir imagen segun tipo factura
        if ($_REQUEST['tipo'] == "facturac") {
            $this->Image('../img/logo_csystem.jpg', 10, 18, 105);
            $logo = '../img/logo_csystem.jpg';
        } else if ($_REQUEST['tipo'] == "facturae") {
            $this->Image('../img/logo_csystem_parts.jpg', 10, 18, 105);
            $logo = '../img/logo_csystem_parts.jpg';
        } else if ($_REQUEST['tipo'] == "presupuesto") {
            $this->Image('../img/Cabecera_factura_appsanroque.jpg', 8, 18, 105);
            $logo = '../img/Cabecera_factura_appsanroque.jpg';
        } else if ($_REQUEST['tipo'] == "pedido_cliente") {
            $this->Image('../img/Cabecera_factura_appsanroque.jpg', 8, 18, 105);
            $logo = '../img/Cabecera_factura_appsanroque.jpg';
        } else if ($_REQUEST['tipo'] == "proforma") {
            $this->Image('../img/Cabecera_factura_appsanroque.jpg', 10, 18, 105);
            $logo = '../img/Cabecera_factura_appsanroque.jpg';
        }


        $this->SetFont('Arial', 'B', 7);

        //datos cliente
        $this->Line(110, 15, 200, 15);
        $this->Line(110, 51, 200, 51);
        $this->Line(110, 15, 110, 51);
        $this->Line(200, 15, 200, 51);

        $this->text(111, 20, utf8_decode($nombrecli), 0, 'C', 0);
        $this->text(111, 30, utf8_decode($dirc), 0, 'C', 0);
        $this->text(111, 35, $cpc . " - " . utf8_decode($pobc), 0, 'C', 0);
        $this->text(111, 40, utf8_decode($provc), 0, 'C', 0);
        $this->text(111, 45, "" . $filaf['nif_cliente'], 0, 'C', 0);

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

            $this->text(15, 78, "COD.PROPIO", 0, 'C', 0);
            $this->text(35, 78, "ARTICULO", 0, 'C', 0);
            $this->text(127, 78, "PEDIDO", 0, 'C', 0);
            $this->text(153, 78, "ENTREGADO", 0, 'C', 0);
            $this->text(175, 78, "A ENTREGAR", 0, 'C', 0);

            $this->Line(10, 80, 200, 80); // Linea horizontal inferior
            $this->Line(10, 75, 10, 80); // Linea vertical izquierda
            $this->Line(33, 75, 33, 80); // Linea vertical entre COD.PROPIO y ARTICULO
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
        global $fin, $filaf, $sibanco, $descd, $formap;

        if ($fin == "s") {

            $dto1 = $descd;
            $dto = number_format($dto1, 2, ',', '.');

            $iva = number_format($filaf['iva'], 2, ',', '.');
            $base1 = $filaf['total'] - $filaf['recargos_valor'] - $filaf['valiva'];
            $base = number_format($base1, 2, ',', '.');

            $suma = number_format(($base1 + $dto1), 2, ',', '.');

            $valiva = number_format($filaf['valiva'], 2, ',', '.');
            $recargo = number_format($filaf['recargos_valor'], 2, ',', '.');
            $total = number_format($filaf['total'], 2, ',', '.') . " ?";
            $fpago = $formap;

            //dibujar pie con totales
            $this->SetFont('Arial', 'B', 8);
            $this->Line(10, 230, 200, 230);
            $this->Line(10, 235, 200, 235);
            $this->Line(10, 240, 200, 240);
            $this->Line(10, 280, 200, 280);
            $this->Line(10, 230, 10, 280);
            $this->Line(200, 230, 200, 280);

            $this->Line(42, 230, 42, 240);
            $this->Line(72, 230, 72, 240);
            $this->Line(102, 230, 102, 240);
            $this->Line(132, 230, 132, 240);
            $this->Line(162, 230, 162, 240);


            $this->text(15, 233, "FORMA DE PAGO", 0, 'C', 0);
            $this->text(45, 233, "BASE IMPONIBLE", 0, 'C', 0);
            $this->text(85, 233, "IVA %", 0, 'C', 0);
            $this->text(108, 233, "VALOR IVA", 0, 'C', 0);
            $this->text(138, 233, "RECARGO", 0, 'C', 0);
            $this->text(168, 233, "TOTAL PRESUPUESTO", 0, 'C', 0);

            $this->text(20, 239, $fpago, 0, 'C', 0);
            $this->text(50, 239, $base, 0, 'C', 0);
            $this->text(85, 239, $iva, 0, 'C', 0);
            $this->text(113, 239, $valiva, 0, 'C', 0);
            $this->text(143, 239, $recargo, 0, 'C', 0);
            $this->text(173, 239, $total, 0, 'C', 0);

            $this->SetFont('Arial', 'B', 6);

            $this->SetY(-35);
            $this->SetX(15);
            $this->SetFont('Arial', 'B', 5);
            $this->Image('../img/Pie_fra_ticket.jpg', 20, 242, 160);

            $this->Ln(10);
        } else {
            $sig = $this->PageNo() + 1;
            $this->SetY(-46);
            $this->SetFont('Arial', 'B', 8);
            $this->Cell(1);
            $this->MultiCell(130, 35, "CONTINUA EN LA PAGINA " . $sig, 'T', 'J', 'true');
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


if ($_REQUEST['tipo'] == 'pedido_cliente') {
    $factura = $id_pedido_cliente;
}

$strConsulta = "SELECT * from $dbddet WHERE $iddoc='$factura' and linea!=1 ";

$historial = mysqli_query($conex, $strConsulta);
$numfilas = mysqli_num_rows($historial);
$rowPosition = 85;

for ($i = 0; $i < $numfilas; $i++) {
    if ($_REQUEST['tipo'] == 'pedido_cliente') {
        $fila = mysqli_fetch_array($historial);

        $codigo_articulo = $fila['codigo_articulo'];

        $sqld = mysqli_query($conex, "select descripcion1 from articulos where  codigo_articulo='$codigo_articulo' limit 1");
        $filad = mysqli_fetch_array($sqld);
        $descrip = $filad['descripcion1'];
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

        if (!empty($idAlbaran)) {
            $idAlbaranList = implode(',', $idAlbaran);
            $sqlAlbaranDet = "select sum(cantidad)as total from albaranes_det where codigo_articulo='$codigo_articulo' and id_albaran in ($idAlbaranList)";
            $resultAlbaranDet = mysqli_query($conex, $sqlAlbaranDet);
            $filaAlbaranDet = mysqli_fetch_array($resultAlbaranDet);
        }

        if ($filaAlbaranDet['total'] != "") {
            $cantidad_albaranada = $filaAlbaranDet['total'];
        } else {
            $cantidad_albaranada = '0';
        }

        $cantidadEntregada = number_format($fila['precio_uni'], 2, '.', ',') + number_format($cantidad_albaranada, 2, '.', ',');
        $cantidadPendiente = number_format($fila['importe'], 2, '.', ',') - number_format($cantidad_albaranada, 2, '.', ',');

        $pdf->SetFont('Arial', 'B', 9);
        $columnPositions = [15, 35, 127, 153, 175];
        $row = array($codigo_articulo, $descrip, $cantidadPedida, $cantidadEntregada, $cantidadPendiente);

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

        $descrip = $fila['codigo_articulo'] . " " . utf8_decode($fila['descripcion']);
        $cantidad = $fila['cantidad'];
        $ivad = $fila['iva'];
        $ver = explode(".", $cantidad);
        if ($ver[1] == "00")
            $cantidad = $cantidad * 1;
        else
            $cantidad = number_format($cantidad, 1, ',', '.');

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


$archivo = $pdf->Output('', 'S');

//****************************
function sendemail($mail_username, $mail_userpassword, $mail_setFromEmail, $mail_setFromName, $mail_addAddress, $txt_message, $mail_subject, $template, $archivo, $fra, $logo)
{
    require 'PHPMailerAutoload.php';
    $mail = new PHPMailer;
    $mail->isSMTP();                            // Establecer el correo electr?nico para utilizar SMTP
//	$mail->Host = 'mail.c-systemonline.com';             // Especificar el servidor de correo a utilizar
    $mail->Host = 'c-systemonline.vhost.interdominios.com';
    $mail->SMTPAuth = true;                     // Habilitar la autenticacion con SMTP
    $mail->Username = $mail_username;          // Correo electronico saliente ejemplo: tucorreo@gmail.com
    $mail->Password = $mail_userpassword;        // Tu contrase?a de gmail
    $mail->SMTPSecure = 'tls';//'ssl';                  // Habilitar encriptacion, `ssl` es aceptada
    $mail->Port = 587;//465;                          // Puerto TCP  para conectarse
    $mail->setFrom($mail_setFromEmail, $mail_setFromName);//Introduzca la direcci?n de la que debe aparecer el correo electr?nico. Puede utilizar cualquier direcci?n que el servidor SMTP acepte como v?lida. El segundo par?metro opcional para esta funci?n es el nombre que se mostrar? como el remitente en lugar de la direcci?n de correo electr?nico en s?.
    $mail->addReplyTo($mail_setFromEmail, $mail_setFromName);//Introduzca la direcci?n de la que debe responder. El segundo par?metro opcional para esta funci?n es el nombre que se mostrar? para responder
    $mail->addAddress($mail_addAddress);   // Agregar quien recibe el e-mail enviado
    $mail->AddStringAttachment($archivo, $doc . ".pdf", 'base64', 'application/pdf');
    //$mail->Body = 'Embedded Image: <img alt="C-SYSTEM" src="'.$logo.'" width="150px"> ';
    $message = $txt_message;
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
        if ($_REQUEST['tipo'] == 'pedido_cliente') {
            $mensaje = "Pedido de cliente '$fra' ha sido enviado";
            echo json_encode(array('success' => true, 'message' => $mensaje));
        } else {
            $mensaje = "Presupuesto '$fra' ha sido enviado";
            echo json_encode(array('success' => true, 'message' => $mensaje));
        }
    }
}

if ($fra != "") {

    $configFile = '../conf/config.json'; // Ruta relativa al archivo de configuracion desde el script PHP

    // Lee el archivo de configuracion
    $configData = json_decode(file_get_contents($configFile), true);

    // Obtener datos de la empresa
    $empresa = 'amalio'; // Cambia esto segun la empresa que estes procesando
    $codigo = $configData[$empresa]['codigo'];
    $nombre = $configData[$empresa]['nombre'];
    $direccion = $configData[$empresa]['direccion'];
    $telefono = $configData[$empresa]['telefono'];
    $movil = $configData[$empresa]['movil'];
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

    sendemail($mail_username, $mail_userpassword, $mail_setFromEmail, $mail_setFromName, $mail_addAddress, $txt_message, $mail_subject, $template, $archivo, $fra, $logo);//Enviar el mensaje
}
?>
