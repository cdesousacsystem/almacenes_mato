<?php
require_once '../includes/conex.php';
global $html;
$email = $_REQUEST['email'];
$archivo2 = "a";
$numeroDoc = "";

$conexion = new mysqli(BD_HOST, BD_USER, BD_PSW, BD_NAME);
if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}
mysqli_set_charset($conexion, "utf8");

switch ($_REQUEST['tipo']) {
    case 'presupuesto':
        $tipoDoc = "presupuesto";
        $id_presupuesto = $_REQUEST["id_presupuesto"];
        $numeroDoc = $_REQUEST["numero_presupuesto"];
        $nombreDoc = "PPTO_";
        ob_start();
        include("../presupuesto/presupuesto_pdf.php");
        $html = ob_get_clean();
        break;
    case 'proforma':
        $tipoDoc = "proforma";
        $id_presupuesto = $_REQUEST["id_presupuesto"];
        $numeroDoc = $_REQUEST["numero_presupuesto"];
        $nombreDoc = "PROFORMA_";
        ob_start();
        include("../presupuesto/presupuesto_pdf.php");
        $html = ob_get_clean();
        break;
    case 'albaran':
        $tipoDoc = "albarán";
        $id_albaran = $_REQUEST["id_albaran"];
        $numeroDoc = $_REQUEST["numero_albaran"];
        $nombreDoc = "ALB_";
        ob_start();
        include("../gestion_albaranes/albaran_pdf.php");
        $html = ob_get_clean();
        break;
    case 'nota':
        $tipoDoc = "nota de cliente";
        $id_nota = $_REQUEST["id_nota"];
        $numeroDoc = $_REQUEST["numero_nota"];
        $nombreDoc = "NOTA_";
        ob_start();
        include("../notas/nota_pdf.php");
        $html = ob_get_clean();
        break;
    case 'pedido':
        $tipoDoc = "pedido";
        $id_pedido = $_REQUEST["id_pedido"];
        $numeroDoc = $_REQUEST["numero_pedido"];
        $nombreDoc = "PED_";
        ob_start();
        include("../pedidos/pedidos_pdf.php");
        $html = ob_get_clean();
        break;
    case 'factura':
        $tipoDoc = "factura";
        $id_factura = $_REQUEST["id_factura"];
        $numeroDoc = $_REQUEST["numero_factura"];
        $nombreDoc = "FRA_";
        ob_start();
        include("../facturas/factura_pdf.php");
        $html = ob_get_clean();
        break;
    case 'factura_b':
        $tipoDoc = "factura b";
        $id_factura = $_REQUEST["id_factura"];
        $numeroDoc = $_REQUEST["numero_factura"];
        $nombreDoc = "FRA_";
        ob_start();
        include("../facturas_b/factura_pdf.php");
        $html = ob_get_clean();
        break;
    case 'factura_c':
        $tipoDoc = "factura c";
        $id_factura = $_REQUEST["id_factura"];
        $numeroDoc = $_REQUEST["numero_factura"];
        $nombreDoc = "FRA_";
        ob_start();
        include("../facturas_c/factura_pdf.php");
        $html = ob_get_clean();
        break;
    case 'factura_s':
        $tipoDoc = "factura d";
        $id_factura = $_REQUEST["id_factura"];
        $numeroDoc = $_REQUEST["numero_factura"];
        $nombreDoc = "FRA_";
        ob_start();
        include("../facturas_s/factura_pdf.php");
        $html = ob_get_clean();
        break;
    case 'factura_rect':
        $tipoDoc = "factura rectificativa";
        $id_factura = $_REQUEST["id_factura"];
        $numeroDoc = $_REQUEST["numero_factura"];
        $nombreDoc = "FRA_";
        ob_start();
        include("../facturas_rectificativas/factura_pdf.php");
        $html = ob_get_clean();
        break;
    case 'factura_simplificada':
        $tipoDoc = "factura simplificada";
        $id_factura = $_REQUEST["id_factura"];
        $numeroDoc = $_REQUEST["numero_factura"];
        $nombreDoc = "TICKET_";
        ob_start();
        include("../facturas_simplificadas/ticket_pdf.php");
        $html = ob_get_clean();
        break;
    case 'factura_proforma':
        $tipoDoc = "factura proforma";
        $id_factura = $_REQUEST["id_factura"];
        $numeroDoc = $_REQUEST["numero_factura"];
        $nombreDoc = "PROFORMA_";
        ob_start();
        include("../facturas_proforma/factura_pdf.php");
        $html = ob_get_clean();
        break;
}

require_once '../vendor/autoload.php';

use Mpdf\Mpdf;
use Mpdf\MpdfException;

try {
    // Crear una instancia de mPDF
    $mpdf = new Mpdf([
        'format' => 'A4',
        'orientation' => 'P', // P = portrait, L = landscape
        'default_font_size' => 10,
        'default_font' => 'dejavusans', // Compatible con UTF-8
    ]);

    ini_set('pcre.backtrack_limit', '10000000');

    // Escribir el HTML
    $mpdf->WriteHTML($html);

    // Nombre del archivo PDF
    $nombref = $nombreDoc . $numeroDoc . ".pdf";
    $archivo2 .= "," . $nombref;

    // Guardar el archivo PDF
    $mpdf->Output($nombref, \Mpdf\Output\Destination::FILE); // Guardar en disco

    // Procesar como array para tu lógica
    $archivo2 = str_replace("a,", "", $archivo2);
    $archivo2 = explode(",", $archivo2);
    $archivo = $archivo2;

} catch (MpdfException $e) {
    die("Error al generar PDF: " . $e->getMessage());
}

function sendemail($mail_username, $mail_userpassword, $mail_setFromEmail, $mail_setFromName, $mail_addAddress, $txt_message, $mail_subject, $template, $archivo, $numeroDoc, $tipoDoc, $conexion)
{
    require 'PHPMailerAutoload.php';
    $mail = new PHPMailer;
    $mail->isSMTP();
    $mail->Host = 'c-systemonline.vhost.interdominios.com';
    $mail->SMTPAuth = true;
    $mail->Username = $mail_username;
    $mail->Password = $mail_userpassword;
    $mail->SMTPSecure = 'tls';//'ssl';
    $mail->Port = 25;//465;
    $mail->setFrom($mail_setFromEmail, $mail_setFromName);
    $mail->addReplyTo($mail_setFromEmail, $mail_setFromName);
    $mail->addAddress($mail_addAddress);

    $i = 0;
    foreach ($archivo as $rutas_archivos) {
        $mail->AddAttachment($rutas_archivos);
//            $mail->AddStringAttachment($rutas_archivos,"FACTURA_$i.pdf",'base64', 'application/pdf');
//            $i++;
    }

    $message = $txt_message;
    $mail->isHTML(true);  // Establecer el formato de correo electr�nico en HTML

    $mail->Subject = $mail_subject;
    $mail->msgHTML($message);

    if (!$mail->send()) {
        $error = $mail->ErrorInfo;
        echo json_encode(array('success' => false, 'message' => 'No se pudo enviar el mensaje.', 'text' => $error));
    } else {
        $mensaje = "Documento de " . $tipoDoc . " número '$numeroDoc' ha sido enviado";

        if ($tipoDoc == "pedido") {
            //cambiamos el estado del pedido despues de enviar
            $sql_cerrar = "UPDATE pedidos SET estado = 'enviado' WHERE numero_pedido = '$numeroDoc'";
            $resultado_cerrar = mysqli_query($conexion, $sql_cerrar);
            if (!$resultado_cerrar) {
                $mensaje .= ". No se cambia el estado por " . $conexion->error;
            }
        }

        echo json_encode(array('success' => true, 'message' => $mensaje));
    }
}

//////////////////////************************************************************
if ($numeroDoc != "") {
    /*Configuracion de variables para enviar el correo*/
    $mail_username="admin@appsanroque.com";
    $mail_userpassword="4*6of05Gz";
    $mail_setFromEmail="info@amalio.net";
    $mail_setFromName = "";
    $txt_message = "<div style='width:180px;height:60px;'><img src='../img/Cabecera_factura_appsanroque.jpg' style='width:110px;'></div>
                 <br><br><br><p>DEPARTAMENTO COMERCIAL.</p><br><br>Adjuntamos a este correo el siguiente documento:
                 <br> Un cordial saludo.<br>
                 <br>AMALIO MATERIALES DE CONSTRUCCION S.L.<br> Badajoz (Espa&ntilde;a)";
    $mail_addAddress = $email;
    $mail_subject = "ENVIO DE DOCUMENTO";
    $template = "";

    sendemail($mail_username, $mail_userpassword, $mail_setFromEmail, $mail_setFromName, $mail_addAddress, $txt_message, $mail_subject, $template, $archivo, $numeroDoc, $tipoDoc, $conexion);//Enviar el mensaje
}