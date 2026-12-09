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

$mi_id = $_SESSION['login_id'];

$id_usuario = $_POST['empleado'];
$fechas = $_POST['fechas'];
$dias_seleccionados = $_POST['dias_seleccionados'];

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

$sql = "INSERT INTO vacaciones (id_usuario, fecha_inicio, fecha_fin, dias_seleccionados, estado, id_creador) VALUES ('$id_usuario', '$fecha_inicio', '$fecha_fin', '$dias_seleccionados', 'confirmada', '$mi_id')";
$resultado = mysqli_query($conex, $sql);

$sqlRestar = "UPDATE usuarios SET dias_vacaciones = dias_vacaciones - $dias_seleccionados WHERE id_usuario = '$id_usuario'";
$resultadoRestar = mysqli_query($conex, $sqlRestar);

if ($resultado) {
    if ($email != '') {
        enviarNotificacionVacaciones($email, clone $mail, $nombre, $fecha_inicio_formateada, $fecha_fin_formateada);
    } else {
        echo json_encode(array('success' => true, 'message' => 'Vacaciones asignadas correctamente.', 'text' => 'Informe al empleado'));
    }
}

function enviarNotificacionVacaciones($email, $mail, $nombre, $fecha_inicio, $fecha_fin) {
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
                            Se le han dado vacaciones del dia <b>$fecha_inicio al $fecha_fin</b>.
                            <br>
                            Un saludo.</p>");
        if (!$mail->send()) {
            echo json_encode(array('success' => true, 'message' => 'Vacaciones asignadas correctamente.', 'text' => 'Informe al empleado'));
        } else {
            echo json_encode(array('success' => true, 'message' => '¡Vacaciones asignadas correctamente!'));
        }
        $mail->clearAddresses();
        $mail->clearAttachments();
    } catch (Exception $e) {
        echo json_encode(array('success' => true, 'message' => 'Vacaciones asignadas correctamente.', 'text' => 'Informe al empleado'));
    }
}