<?php
session_start();
require_once "../../includes/conex.php";
require '../../PHPMailer/PHPMailerAutoload.php';

$conexion = new mysqli(BD_HOST, BD_USER, BD_PSW, BD_NAME);
if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}
mysqli_set_charset($conexion, "utf8");

$mail = new PHPMailer(true);

$id = $_REQUEST['id'];
$motivo = $_REQUEST['motivo'];
$id_anulacion = $_SESSION['login_id'];

$sql = "SELECT vacaciones.dias_seleccionados, vacaciones.id_usuario, vacaciones.id_anulacion, usuarios.email, usuarios.nombre
        FROM vacaciones JOIN usuarios ON vacaciones.id_usuario = usuarios.id_usuario WHERE id = '$id'";
$result = $conexion->query($sql);
$fila = $result->fetch_assoc();
$dias_seleccionados = $fila['dias_seleccionados'];
$id_usuario = $fila['id_usuario'];
$email = $fila['email'];
$nombre = $fila['nombre'];

$sql = mysqli_query($conexion, "UPDATE vacaciones SET estado = 'anulada' where id='$id' limit 1");

if ($motivo != '') {
    $sqlMotivo = mysqli_query($conexion, "UPDATE vacaciones SET id_anulacion = $id_anulacion, motivo = '$motivo' where id='$id' limit 1");
}

$sqlRestar = "UPDATE usuarios SET dias_vacaciones = dias_vacaciones + $dias_seleccionados WHERE id_usuario = '$id_usuario'";
$resultadoRestar = mysqli_query($conexion, $sqlRestar);

if ($sql) {
    if ($email != '') {
        enviarNotificacionAnulacionAceptada($email, clone $mail, $nombre);
    } else {
        echo json_encode(array('success' => true, 'message' => 'Solicitud anulada correctamente.', 'text' => 'Informe al empleado'));
    }
} else {
    echo json_encode(array('success' => false, 'message' => '¡Ha ocurrido un error!'));
}

function enviarNotificacionAnulacionAceptada($email, $mail, $nombre) {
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
                            Su solicitud de anulación ha sido aceptada.
                            <br>
                            Un saludo.</p>");
        if (!$mail->send()) {
            echo json_encode(array('success' => true, 'message' => 'Solicitud anulada correctamente.', 'text' => 'Informe al empleado'));
        } else {
            echo json_encode(array('success' => true, 'message' => '¡Solicitud anulada correctamente!'));
        }
        $mail->clearAddresses();
        $mail->clearAttachments();
    } catch (Exception $e) {
        echo json_encode(array('success' => true, 'message' => 'Solicitud anulada correctamente.', 'text' => 'Informe al empleado'));
    }
}