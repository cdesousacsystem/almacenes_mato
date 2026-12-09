<?php
require_once "../../includes/conex.php";
require_once "../../includes/funciones.php";
require '../../PHPMailer/PHPMailerAutoload.php';

$conexion = new mysqli(BD_HOST, BD_USER, BD_PSW, BD_NAME);
if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}
mysqli_set_charset($conexion, "utf8");

$mail = new PHPMailer(true);

$id = $_REQUEST['id'];

$sql = "SELECT vacaciones.dias_seleccionados, vacaciones.id_usuario, vacaciones.fecha_inicio, vacaciones.fecha_fin, usuarios.email, usuarios.nombre FROM vacaciones
        JOIN usuarios ON vacaciones.id_usuario = usuarios.id_usuario WHERE id = '$id'";
$result = $conexion->query($sql);
$fila = $result->fetch_assoc();
$dias_seleccionados = $fila['dias_seleccionados'];
$id_usuario = $fila['id_usuario'];
$email = $fila['email'];
$nombre = $fila['nombre'];
$fecha_inicio = formatearFechaDmy($fila['fecha_inicio']);
$fecha_fin = formatearFechaDmy($fila['fecha_fin']);

$sql = mysqli_query($conexion, "UPDATE vacaciones SET estado = 'confirmada' where id='$id' limit 1");

$sqlRestar = "UPDATE usuarios SET dias_vacaciones = dias_vacaciones - $dias_seleccionados WHERE id_usuario = '$id_usuario'";
$resultadoRestar = mysqli_query($conexion, $sqlRestar);

if ($sql) {
    if ($email != '') {
        enviarNotificacionAceptada($email, clone $mail, $nombre, $fecha_inicio, $fecha_fin);
    } else {
        echo json_encode(array('success' => true, 'message' => 'Solicitud aceptada correctamente.', 'text' => 'Informe al empleado'));
    }
} else {
    echo json_encode(array('success' => false, 'message' => '¡Ha ocurrido un error!'));
}

function enviarNotificacionAceptada($email, $mail, $nombre, $fecha_inicio, $fecha_fin) {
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
                            Sus vacaciones del $fecha_inicio al $fecha_fin han sido aceptadas.
                            <br>
                            Un saludo.</p>");
        if (!$mail->send()) {
            echo json_encode(array('success' => true, 'message' => 'Solicitud aceptada correctamente.', 'text' => 'Informe al empleado'));
        } else {
            echo json_encode(array('success' => true, 'message' => '¡Solicitud aceptada correctamente!'));
        }
        $mail->clearAddresses();
        $mail->clearAttachments();
    } catch (Exception $e) {
        echo json_encode(array('success' => true, 'message' => 'Solicitud aceptada correctamente.', 'text' => 'Informe al empleado'));
    }
}