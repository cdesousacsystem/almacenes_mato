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

$id = $_POST['id'];
$id_usuario = $_POST['empleado'];
$fechas = $_POST['fechas'];
$dias_seleccionados = $_POST['dias_seleccionados'];

$sqlDias = "SELECT dias_seleccionados, fecha_inicio, fecha_fin FROM vacaciones WHERE id = '$id'";
$resultDias = mysqli_query($conex, $sqlDias);
$filaDias = mysqli_fetch_array($resultDias);
$dias_anterior = $filaDias['dias_seleccionados'];
$fecha_inicio_p = formatearFechaDmy($filaDias['fecha_inicio']);
$fecha_fin_p = formatearFechaDmy($filaDias['fecha_fin']);

$sqlUser = "SELECT nombre, email FROM usuarios WHERE id_usuario = '$id_usuario'";
$resultUser = mysqli_query($conex, $sqlUser);
$filaUser = mysqli_fetch_array($resultUser);
$nombre = $filaUser['nombre'];
$email = $filaUser['email'];

$fechas_separadas = explode("-", $fechas);
$fecha_inicio = formatearFechaYmd2(trim($fechas_separadas[0]));
$fecha_inicio_formateada = substr(formatearFechaDmy(trim($fechas_separadas[0])), 2);
$fecha_fin = formatearFechaYmd2(trim($fechas_separadas[1]));
$fecha_fin_formateada = substr(formatearFechaDmy(trim($fechas_separadas[1])), 2);

$sql = "UPDATE vacaciones SET id_usuario = '$id_usuario', fecha_inicio = '$fecha_inicio', fecha_fin = '$fecha_fin', dias_seleccionados = '$dias_seleccionados' WHERE id = '$id'";
$resultado = mysqli_query($conex, $sql);

$sqlRestar = "UPDATE usuarios SET dias_vacaciones = dias_vacaciones + '$dias_anterior' - '$dias_seleccionados' WHERE id_usuario = '$id_usuario'";
$resultadoRestar = mysqli_query($conex, $sqlRestar);

if ($resultado) {
    if ($email != '') {
        enviarNotificacionModificacion($email, clone $mail, $nombre, $fecha_inicio_p, $fecha_fin_p, $fecha_inicio_formateada, $fecha_fin_formateada);
    } else {
        echo json_encode(array('success' => true, 'message' => 'Solicitud editada correctamente.', 'text' => 'Informe al empleado'));
    }
}

function enviarNotificacionModificacion($email, $mail, $nombre, $fecha_inicio_p, $fecha_fin_p, $fecha_inicio, $fecha_fin) {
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
        $mail->Body = utf8_decode("<p>Hola $nombre,<br>
                            Sus vacaciones del <b>$fecha_inicio_p al $fecha_fin_p</b> han sido modificadas a los dias del <b>$fecha_inicio al $fecha_fin</b>.
                            <br>
                            Un saludo.</p>");
        if (!$mail->send()) {
            echo json_encode(array('success' => true, 'message' => 'Solicitud editada correctamente.', 'text' => 'Informe al empleado'));
        } else {
            echo json_encode(array('success' => true, 'message' => '¡Solicitud editada correctamente!'));
        }
        $mail->clearAddresses();
        $mail->clearAttachments();
    } catch (Exception $e) {
        echo json_encode(array('success' => true, 'message' => 'Solicitud editada correctamente.', 'text' => 'Informe al empleado'));
    }
}