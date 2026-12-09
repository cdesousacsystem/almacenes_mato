<?php
require_once "../../includes/conex.php";
require_once "../../includes/funciones.php";

$conexion = new mysqli(BD_HOST, BD_USER, BD_PSW, BD_NAME);
if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}
mysqli_set_charset($conexion, "utf8");

$idUsuario = $_REQUEST["id_usuario"];
$nombre = $_REQUEST["nombre"];
$username = $_REQUEST["user"];
$nif = $_REQUEST["nif"];
$pin = $_REQUEST["pin"];
$fechaNacimiento = $_REQUEST["fecha_nac"];
$sexo = $_REQUEST["sexo"];
$direccion = $_REQUEST["direccion"];
$cp = $_REQUEST["cp"];
$poblacion = $_REQUEST["poblacion"];
$provincia = $_REQUEST["provincia"];
$telefono = $_REQUEST["tlfn"];
$movil = $_REQUEST["movil"];
$email = $_REQUEST["email"];
$admin = $_REQUEST["admin"] ?? '';
$secSoc = $_REQUEST["sec_soc"];
$banco = $_REQUEST["banco"];
$obs = $_REQUEST["obs"];
$id_horario = $_REQUEST["horario"];
$rol = $_REQUEST["rol"];

$sqlActualizar = "UPDATE usuarios SET
    nombre = '$nombre',
    user = '$username',
    admin = '$admin',
    nif = '$nif',
    banco = '$banco',
    sexo = '$sexo',
    direccion = '$direccion',
    cp = '$cp',
    poblacion = '$poblacion',
    provincia = '$provincia',
    telefonos = '$telefono',
    movil = '$movil',
    email = '$email',
    fecha_nac = '$fechaNacimiento',
    obs = '$obs',
    sec_soc = '$secSoc',
    id_horario = '$id_horario',
    pin = '$pin',
    id_rol = '$rol'
    WHERE id_usuario = '$idUsuario'";

$resultadoActualizar = mysqli_query($conexion, $sqlActualizar);


if (isset($_FILES['img_usuario']) && $_FILES['img_usuario']['error'] === UPLOAD_ERR_OK) {
    $uploaddir = "../img_usu/";
    $uploadfile = $uploaddir . $idUsuario . ".jpg";

    // Verifica si la carpeta existe, si no, créala
    if (!is_dir($uploaddir)) {
        mkdir($uploaddir, 0777, true);
    }

    if (is_uploaded_file($_FILES['img_usuario']['tmp_name'])) {
        // Revisamos que sea jpg, gif, o png
        if ($_FILES['img_usuario']['type'] == "image/jpeg" ||
            $_FILES['img_usuario']['type'] == "image/pjpeg" ||
            $_FILES['img_usuario']['type'] == "image/gif" ||
            $_FILES['img_usuario']['type'] == "image/png") {

            // Comprobar si ya existe una imagen con el mismo nombre
            if (file_exists($uploadfile)) {
                // Eliminar el archivo existente
                unlink($uploadfile);
            }

            // Para subir la imagen redimensionada
            $max = 448; // Anchura o altura que no quieres que se pase
            $pic = $_FILES['img_usuario']['tmp_name']; // o lo que te llega por HTTP

            // Cargar la imagen basada en su tipo
            if ($_FILES['img_usuario']['type'] == "image/gif") {
                $im = imagecreatefromgif($pic);
            } else if ($_FILES['img_usuario']['type'] == "image/png") {
                $im = imagecreatefrompng($pic);
            } else {
                $im = imagecreatefromjpeg($pic);
            }

            $x = imagesx($im);
            $y = imagesy($im);
            if ($x >= $y) {
                $nx = $max;
                $ny = $max * $y / $x;
            } else {
                $ny = $max;
                $nx = $max * $x / $y;
            }

            // Redimensionar y guardar la imagen basada en su tipo
            if ($_FILES['img_usuario']['type'] == "image/gif") {
                $img = imagecreate($nx, $ny);
                $blanco = imagecolorallocate($img, 255, 255, 255);
                imagecolortransparent($img, $blanco);
                imagecopyresampled($img, $im, 0, 0, 0, 0, $nx, $ny, $x, $y);
                imagegif($img, $uploadfile);
            } else if ($_FILES['img_usuario']['type'] == "image/png") {
                $img = imagecreatetruecolor($nx, $ny);
                imagealphablending($img, false);
                imagecopyresampled($img, $im, 0, 0, 0, 0, $nx, $ny, $x, $y);
                imagesavealpha($img, true);
                imagepng($img, $uploadfile);
            } else {
                $img = imagecreatetruecolor($nx, $ny);
                imagecopyresampled($img, $im, 0, 0, 0, 0, $nx, $ny, $x, $y);
                imagejpeg($img, $uploadfile, 80);
            }

            imagedestroy($img);
        }
    }
}
?>