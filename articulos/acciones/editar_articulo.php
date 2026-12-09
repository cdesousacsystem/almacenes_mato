<?php
require_once "../../includes/conex.php";

$conexion = new mysqli(BD_HOST, BD_USER, BD_PSW, BD_NAME);
if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}
if (!isset($_REQUEST['vcaja'])) {
    $_REQUEST['vcaja'] = "0";
}
if (!isset($_REQUEST['vpalet'])) {
    $_REQUEST['vpalet'] = "0";
}
if (!isset($_REQUEST['unidad_envase'])) {
    $_REQUEST['unidad_envase'] = "0";
}
if (!isset($_REQUEST['vunidad'])) {
    $_REQUEST['vunidad'] = "0";
}
mysqli_set_charset($conexion, "utf8");

$idArticulo = $_POST["id_articulo"];

$codBarra = $_REQUEST["codigo_barra"];
$descripcion = $_REQUEST["descripcion"];
$fabricante = $_REQUEST["fabricante"];
$refFabricante = $_REQUEST["ref_fabricante"];
$gama = $_REQUEST["gama"];
$familia = $_REQUEST["familia"];
$subFamilia = $_REQUEST["sub_familia"];
$ubicacion = $_REQUEST["ubicacion"];
$stockMax = $_REQUEST["stock_maximo"];
$stockMin = $_REQUEST["stock_minimo"];
$stockActual = $_REQUEST["stock_actual"];
$coste = $_REQUEST["coste"];
$coste2 = $_REQUEST["coste2"];
$iva = $_REQUEST["iva"];
$margen1 = $_REQUEST["margen1"];
$pvp1 = $_REQUEST["pvp1"];
$margen2 = $_REQUEST["margen2"];
$pvp2 = $_REQUEST["pvp2"];
$margen3 = $_REQUEST["margen3"];
$pvp3 = $_REQUEST["pvp3"];
$margen4 = $_REQUEST["margen4"];
$pvp4 = $_REQUEST["pvp4"];
$margen5 = $_REQUEST["margen5"];
$pvp5 = $_REQUEST["pvp5"];
$obs = $_REQUEST["obs"];
$metros = $_REQUEST["metros"];
$tipoMedida = $_REQUEST["tipo_medida"];
$peso = $_REQUEST["peso"];
$calibre = $_REQUEST["calibre"];
$uniCaja = $_REQUEST["uni_caja"];
$cajaPalet = $_REQUEST["caja_palet"];
$vUnidad = $_REQUEST["vunidad"];
$vCaja = $_REQUEST["vcaja"];
$vPalet = $_REQUEST["vpalet"];
$color = $_REQUEST["color"];
$tono = $_REQUEST["tono"];
$unidadEnvase = $_REQUEST["unidad_envase"];

$proveedores = json_decode($_REQUEST['proveedores']);

$sqlUpdate = "UPDATE articulos SET
                          descripcion1 = '$descripcion',
                          tipo_iva = '$iva',
                          ubicacion = '$ubicacion',
                          peso = '$peso',
                          unidad_compra = '1',
                          unidad_venta = '1',
                          gama = '$gama',
                          familia = '$familia',
                          maximo = '$stockMax',
                          minimo = '$stockMin',
                          precio_compra = '$coste',
                          precio_compra2 = '$coste2',
                          pvp1 = '$pvp1',
                          pvp2 = '$pvp2',
                          pvp3 = '$pvp3',
                          pvp4 = '$pvp4',
                          pvp5 = '$pvp5',
                          porcent1 = '$margen1',
                          porcent2 = '$margen2',
                          porcent3 = '$margen3',
                          porcent4 = '$margen4',
                          porcent5 = '$margen5',
                          cod_barra = '$codBarra',
                          obs = '$obs',
                          activo = 'si',
                          fabricante = '$fabricante',
                          ref_fabricante = '$refFabricante',
                          sub_familia = '$subFamilia',
                          tipo_medida = '$tipoMedida',
                          uni_caja = '$uniCaja',
                          caja_palet = '$cajaPalet',
                          tono = '$tono',
                          color = '$color',
                          calibre = '$calibre',
                          metros = '$metros',
                          vunidad = '$vUnidad',
                          vcaja = '$vCaja',
                          vpalet = '$vPalet'
                        WHERE id_articulo = '$idArticulo'";

$resultEditar = mysqli_query($conexion, $sqlUpdate);

if (sizeof($proveedores) > 0) {
    // Obtener todos los proveedores actuales de la base de datos para el artículo
    $sqlObtenerProveedores = "SELECT codigo_proveedor FROM articulos_proveedores WHERE id_articulo = '$idArticulo'";
    $resultObtenerProveedores = mysqli_query($conexion, $sqlObtenerProveedores);

    $proveedoresDB = array();
    while ($row = mysqli_fetch_assoc($resultObtenerProveedores)) {
        $proveedoresDB[] = $row['codigo_proveedor'];
    }

    // Crear un array de los IDs de proveedores que se van a procesar
    $proveedoresProcesar = array();

    foreach ($proveedores as $proveedor) {
        $idProveedor = $proveedor->id;
        $costeProveedor = $proveedor->coste;
        $defectoProveedor = $proveedor->defecto;

        // Añadir el proveedor al array de proveedores a procesar
        $proveedoresProcesar[] = $idProveedor;

        // Comprobar si ya existe el registro
        $sqlComprobar = "SELECT * FROM articulos_proveedores WHERE id_articulo = '$idArticulo' AND codigo_proveedor = '$idProveedor'";
        $resultComprobar = mysqli_query($conexion, $sqlComprobar);

        if (mysqli_num_rows($resultComprobar) > 0) {
            // Si existe, actualizar el registro
            $sqlActualizarProveedor = "UPDATE articulos_proveedores SET coste = '$costeProveedor', defecto = '$defectoProveedor' WHERE id_articulo = '$idArticulo' AND codigo_proveedor = '$idProveedor'";
            $resultActualizarProveedor = mysqli_query($conexion, $sqlActualizarProveedor);
        } else {
            // Si no existe, insertar el registro
            $sqlInsertarProveedor = "INSERT INTO articulos_proveedores (id_articulo, codigo_proveedor, coste, defecto) VALUES ('$idArticulo', '$idProveedor', '$costeProveedor', '$defectoProveedor')";
            $resultInsertarProveedor = mysqli_query($conexion, $sqlInsertarProveedor);
        }
    }

    // Identificar los proveedores que deben ser eliminados
    $proveedoresEliminar = array_diff($proveedoresDB, $proveedoresProcesar);

    if (!empty($proveedoresEliminar)) {
        foreach ($proveedoresEliminar as $idProveedorEliminar) {
            $sqlEliminarProveedor = "DELETE FROM articulos_proveedores WHERE id_articulo = '$idArticulo' AND codigo_proveedor = '$idProveedorEliminar'";
            $resultEliminarProveedor = mysqli_query($conexion, $sqlEliminarProveedor);
        }
    }
}


if (isset($_FILES['img_articulo']) && $_FILES['img_articulo']['error'] === UPLOAD_ERR_OK) {
    $uploaddir = "../img_art/";
    $uploadfile = $uploaddir . $idArticulo . ".jpg";

    // Verifica si la carpeta existe, si no, créala
    if (!is_dir($uploaddir)) {
        mkdir($uploaddir, 0777, true);
    }

    if (is_uploaded_file($_FILES['img_articulo']['tmp_name'])) {
        // Revisamos que sea jpg, gif, o png
        if ($_FILES['img_articulo']['type'] == "image/jpeg" ||
            $_FILES['img_articulo']['type'] == "image/pjpeg" ||
            $_FILES['img_articulo']['type'] == "image/gif" ||
            $_FILES['img_articulo']['type'] == "image/png") {

            // Comprobar si ya existe una imagen con el mismo nombre
            if (file_exists($uploadfile)) {
                // Eliminar el archivo existente
                unlink($uploadfile);
            }

            // Para subir la imagen redimensionada
            $max = 448; // Anchura o altura que no quieres que se pase
            $pic = $_FILES['img_articulo']['tmp_name']; // o lo que te llega por HTTP

            // Cargar la imagen basada en su tipo
            if ($_FILES['img_articulo']['type'] == "image/gif") {
                $im = imagecreatefromgif($pic);
            } else if ($_FILES['img_articulo']['type'] == "image/png") {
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
            if ($_FILES['img_articulo']['type'] == "image/gif") {
                $img = imagecreate($nx, $ny);
                $blanco = imagecolorallocate($img, 255, 255, 255);
                imagecolortransparent($img, $blanco);
                imagecopyresampled($img, $im, 0, 0, 0, 0, $nx, $ny, $x, $y);
                imagegif($img, $uploadfile);
            } else if ($_FILES['img_articulo']['type'] == "image/png") {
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


if ($_FILES['doc_articulo']) {
    $uploadDirBase = "../documentos/";
    $uploadDir = $uploadDirBase . $idArticulo . "/";

    // Verifica si la carpeta base existe, si no, créala
    if (!is_dir($uploadDirBase)) {
        mkdir($uploadDirBase, 0777, true);
    }

    // Verifica si la carpeta específica para este archivo existe, si no, créala
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }

    // Define la ruta completa del archivo
    $uploadFile = $uploadDir . basename($_FILES['doc_articulo']['name']);

    // Mueve el archivo subido a su destino final
    if (is_uploaded_file($_FILES['doc_articulo']['tmp_name'])) {
        if (move_uploaded_file($_FILES['doc_articulo']['tmp_name'], $uploadFile)) {
            $documentoSubido = true;
        } else {
            $documentoSubido = false;
        }
    }
}

if ($resultEditar) {
    echo json_encode(array('success' => true, 'id_articulo' => $idArticulo));
}
?>