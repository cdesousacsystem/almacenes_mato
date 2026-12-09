<?php
session_start();
include '../../includes/conex.php';
include '../../includes/funciones.php';
require '../../PHPMailer/PHPMailerAutoload.php';

$conex = mysqli_connect(BD_HOST, BD_USER, BD_PSW, BD_NAME);

if (!$conex) {
    die("Error de conexión: " . mysqli_connect_error());
}
mysqli_set_charset($conex, "utf8");

$mail = new PHPMailer(true);

$sqlEmpresa = "SELECT * FROM generales";
$result = $conex->query($sqlEmpresa);
$filaEmpresa = mysqli_fetch_array($result);
$emailEmpresa = $filaEmpresa['email'];

$id_usuario = $_SESSION['login_id'];
$fechas = $_POST['fechas'];
$dias_seleccionados = $_POST['dias_seleccionados'];

$fechas_separadas = explode("-", $fechas);
$fecha_inicio = formatearFechaYmd2(trim($fechas_separadas[0]));
$fecha_fin = formatearFechaYmd2(trim($fechas_separadas[1]));

$sql = "INSERT INTO vacaciones (id_usuario, fecha_inicio, fecha_fin, dias_seleccionados, estado, id_creador) VALUES ('$id_usuario', '$fecha_inicio', '$fecha_fin', '$dias_seleccionados', 'pendiente', '$id_usuario')";
$resultado = mysqli_query($conex, $sql);
if ($resultado) {
    if ($emailEmpresa != '') {
        enviarNotificacion($emailEmpresa, clone $mail);
    } else {
        echo json_encode(array('success' => true, 'message' => 'Solicitud enviada correctamente.', 'text' => 'Informe al administrador'));
    }
}


function enviarNotificacion($email, $mail)
{
    try {
        $mail->isSMTP();

        $mail->Host = 'c-systemonline.vhost.interdominios.com';
        $mail->SMTPAuth = true;

        $mail->Username = 'admin@appsanroque.com';
        $mail->Password = '4*6of05Gz';

        $mail->SMTPSecure = 'tls';
        $mail->Port = 587;

        $mail->setFrom('admin@appsanroque.com');
        $mail->addAddress($email);

        $mail->isHTML(true);
        $mail->Subject = "NOTIFICACION CONTROL HORARIO";
        $mail->Body = utf8_decode("<p>Hola administrador,<br>
                            Tiene nuevas solicitudes de vacaciones en su aplicación, por favor entre para consultarlas.
                            <br>
                            Un saludo.</p>");
        if (!$mail->send()) {
            echo json_encode(array('success' => true, 'message' => 'Solicitud enviada correctamente.', 'text' => 'Informe al administrador'));
        } else {
            echo json_encode(array('success' => true, 'message' => '¡Solicitud enviada correctamente!'));
        }
        $mail->clearAddresses();
        $mail->clearAttachments();
    } catch (Exception $e) {
        echo json_encode(array('success' => true, 'message' => 'Solicitud enviada correctamente.', 'text' => 'Informe al administrador'));
    }
}