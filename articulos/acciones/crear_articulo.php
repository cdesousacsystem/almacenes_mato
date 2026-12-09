<?php
require_once "../../includes/conex.php";

$conexion = new mysqli(BD_HOST, BD_USER, BD_PSW, BD_NAME);
if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}
if(!isset($_REQUEST['vcaja'])){
    $_REQUEST['vcaja'] = "0";
}
if(!isset($_REQUEST['vpalet'])){
    $_REQUEST['vpalet'] = "0";
}
if(!isset($_REQUEST['unidad_envase'])){
    $_REQUEST['unidad_envase'] = "0";
}
if(!isset($_REQUEST['vunidad'])){
    $_REQUEST['vunidad'] = "0";
}
if(!isset($_REQUEST['gama'])){
    $_REQUEST['gama'] = "";
}
if(!isset($_REQUEST['familia'])){
    $_REQUEST['familia'] = "";
}
if(!isset($_REQUEST['sub_familia'])){
    $_REQUEST['sub_familia'] = "";
}
if(!isset($_REQUEST['ubicacion'])){
    $_REQUEST['ubicacion'] = "";
}

mysqli_set_charset($conexion, "utf8");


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
$unidadEnvase= $_REQUEST["unidad_envase"];

$proveedores = json_decode($_REQUEST['proveedores']);
if($proveedores == null){
    $proveedores = [];
}


$sqlInsertar = "insert into articulos
                          (
                          descripcion1,
                          tipo_iva,
                          ubicacion,
                          peso,
                          unidad_compra,
                          unidad_venta,
                          gama,
                          familia,
                          maximo,
                          minimo,
                          precio_compra,
                          precio_compra2,
                          pvp1,
                          pvp2,
                          pvp3,
                          pvp4,
                          pvp5,
                          porcent1,
                          porcent2,
                          porcent3,
                          porcent4,
                          porcent5,
                          cod_barra,
                          obs,
                          activo,
                          fabricante,
                          ref_fabricante,
                          sub_familia,
                          tipo_medida,
                          uni_caja,
                          caja_palet,
                          tono,
                          color,
                          calibre,
                          metros,
                          vunidad,
                          vcaja,
                          vpalet
                          )
                        VALUES
                        (
                          '$descripcion',
                          '$iva',
                          '$ubicacion',
                          '$peso',
                          '1',
                          '1',
                          '$gama',
                          '$familia',
                          '$stockMax',
                          '$stockMin',
                          '$coste',
                          '$coste2',
                          '$pvp1',
                          '$pvp2',
                          '$pvp3',
                          '$pvp4',
                          '$pvp5',
                          '$margen1',
                          '$margen2',
                          '$margen3',
                          '$margen4',
                          '$margen5',
                          '$codBarra',
                          '$obs',
                          'si',
                          '$fabricante',
                          '$refFabricante',
                          '$subFamilia',
                          '$tipoMedida',
                          '$uniCaja',
                          '$cajaPalet',
                          '$tono',
                          '$color',
                          '$calibre',
                          '$metros',
                          '$vUnidad',
                          '$vCaja',
                          '$vPalet'
                        )";

$resultInsertar = mysqli_query($conexion, $sqlInsertar);

if ($resultInsertar) {
    // Obtener el ID del último registro insertado
    $ultimoId = strval(mysqli_insert_id($conexion));


    if (sizeof($proveedores) > 0) {
        foreach ($proveedores as $proveedor) {
            $idProveedor = $proveedor->id;
            $costeProveedor = $proveedor->coste;
            $defectoProveedor = $proveedor->defecto;

            $sqlInsertarProveedor = "insert into articulos_proveedores (id_articulo, codigo_proveedor, coste, defecto) values ('$ultimoId', '$idProveedor', '$costeProveedor', '$defectoProveedor')";
            $resultInsertarProveedor = mysqli_query($conexion, $sqlInsertarProveedor);
        }
    }

    if ($_FILES['img_articulo']) {
        $uploaddir = "../img_art/";
        $uploadfile = $uploaddir . $ultimoId . ".jpg";

        // Verifica si la carpeta existe, si no, créala
        if (!is_dir($uploaddir)) {
            mkdir($uploaddir, 0777, true);
        }

        if (is_uploaded_file($_FILES['img_articulo']['tmp_name'])) {
            //revisamos que sea jpg, gif, o png
            if ($_FILES['img_articulo']['type'] == "image/jpeg" ||
                $_FILES['img_articulo']['type'] == "image/pjpeg" ||
                $_FILES['img_articulo']['type'] == "image/gif" ||
                $_FILES['img_articulo']['type'] == "image/png") {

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
        $uploadDir = $uploadDirBase . $ultimoId . "/";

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

    echo json_encode(['success' => true, 'ultimoId' => $ultimoId]);
} else {
    echo json_encode(['success' => false]);
}
?>