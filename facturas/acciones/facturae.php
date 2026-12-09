<?php
// imprimir  errores
// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
// error_reporting(E_ALL);

include("../../includes/conex.php");
$table = $_REQUEST['tipo'];
$id_factura=$_REQUEST['id_factura'];
$sql="select * from $table where id_factura='$id_factura'";
$res=mysqli_query($conex,$sql);
$filafa=mysqli_fetch_array($res);
$numero_factura=$filafa['numero_factura'];
$codigo_cliente=$filafa['codigo_cliente'];
$fecha=$filafa['fecha'];
// $irpf=$filafa['irpf'];
$ivafactura=$filafa['iva'];
$forma_pago=$filafa['forma_pago'];
$total=$filafa['total'];
$baseImponible=$filafa['vbase'];
$fecha_acuerdo=$filafa['fecha_acuerdo'];
$fecha_acuerdo2=$filafa['fecha_acuerdo2'];
if ($fecha_acuerdo !== '0000-00-00' && $fecha_acuerdo2 !== '0000-00-00') {
  $texto_legal = 'Financiado por el Programa KITDigital.PlandeRecuperación,Transformación y ResilienciadeEspaña"NextGenerationEU".IMPORTRE SUBVENCIONADO: ' . $baseImponible . ' €';
} else {
  $texto_legal = $filafa['texto_legal'];
}

if($table=="facturas_rect"){
  $serie='FR';
}else{
  $serie='F';
}

switch ($forma_pago) {
  case 1:
    $forma_pago2 = "01";// Efectivo
    break;
  case 2:
    $forma_pago2 = "02";// Tarjeta de credito
    break;
  case 3:
    $forma_pago2 = "03"; // Domiciliación bancaria
    break;
  case 4:
    $forma_pago2 = "04"; // Transferencia
    break;
  case 5:
    $forma_pago2 = "02"; // Letra aceptada
    break;
  case 6:
    $forma_pago2 = "02"; // tarjeta de credito
    break;
  default:
    $forma_pago2 = "01";//efectivo
    break;
}
$oficina_contable = $filafa['codigo_oficina_contable'];
$unidad_tramitadora = $filafa['codigo_unidad_tramitadora'];
$organo_gestor = $filafa['codigo_organo_gestor'];
$nombre_oficina_contable = $filafa['nombre_oficina_contable'];
$nombre_unidad_tramitadora = $filafa['nombre_unidad_tramitadora'];
$nombre_organo_gestor = $filafa['nombre_organo_gestor'];


//datos empresa
$sqle="select * from generales limit 1";
$rese=mysqli_query($conex,$sqle);
$filase=mysqli_fetch_array($rese);
$cife=$filase['cif'];
$nombree=$filase['nombre_fiscal'];
$dire=$filase['direccion'];
$cpe=$filase['cp'];
$pobe=$filase['poblacion'];
$proe=$filase['provincia'];
//datos cliente
$sqlc="select * from clientes where codigo_cliente='$codigo_cliente'";
$resc=mysqli_query($conex,$sqlc);
$filasc=mysqli_fetch_array($resc);
$nombrec=$filasc['nombre_fiscal'];
$dirc=$filasc['direccion'];
$cpc=$filasc['cp'];
$pobc=$filasc['poblacion'];
$proc=$filasc['provincia'];
$cifc = strtoupper(str_replace([' ', '-'], '', $filasc['cif']));

// Validaciones
$errores = [];

// Verifica que no falten datos críticos
if (empty($cife) || empty($nombree) || empty($dire) || empty($cpe) || empty($pobe) || empty($proe)) {
    $errores[] = "Faltan datos de la empresa.";
}
if (empty($cifc) || empty($nombrec) || empty($dirc) || empty($cpc) || empty($pobc) || empty($proc)) {
    $errores[] = "Faltan datos del cliente.";
}

// Validación de formato de CIF/NIF
if (!preg_match('/^[A-Z0-9]{1}[0-9]{7}[A-Z0-9]{1}$/', $cife)) {
    $errores[] = "El CIF de la empresa no es válido.";
}
if (!preg_match('/^[A-Z0-9]{1}[0-9]{7}[A-Z0-9]{1}$/', $cifc)) {
    $errores[] = "El CIF del cliente no es válido.";
}

// Validación de código postal
if (!preg_match('/^[0-9]{5}$/', $cpe)) {
    $errores[] = "El código postal de la empresa no es válido.";
}
if (!preg_match('/^[0-9]{5}$/', $cpc)) {
    $errores[] = "El código postal del cliente no es válido.";
}

// Mostrar errores si los hay
if (!empty($errores)) {
    echo "<script>alert('" . implode("\\n", $errores) . "'); window.close();</script>";
    exit;
}

//COMPROBAMOS SI CIF O NIF PARA PONER PERSONA FISICA O JURIDICA
if (preg_match('/^[0-9]{8}[A-Z]$/', $cife)) {
    $banderae = FALSE;
    $nombree = $filase['nombre_fiscal'];


}else{
    $banderae = TRUE;

}
if (preg_match('/^[0-9]{8}[A-Z]$/', $cifc)) {
    $banderac = FALSE;
    $nombrec = $filasc['nombre_fiscal'];
}else{
    $banderac = TRUE;

}
require_once '../../Facturae/autoload.php';

use josemmo\Facturae\CorrectiveDetails;
use josemmo\Facturae\Facturae;
use josemmo\Facturae\FacturaeFile;
use josemmo\Facturae\FacturaeItem;
use josemmo\Facturae\FacturaeParty;
use josemmo\Facturae\FacturaePayment;
use josemmo\Facturae\FacturaeCentre;
use josemmo\Facturae\ReimbursableExpense;


//vemos si vienen los centros
// reemplazamos la construcción por string de $centros por un arreglo real
if ($oficina_contable  != '' && $unidad_tramitadora != '' && $organo_gestor != '') {
    $centrosArray = [
        new FacturaeCentre([
            "role" => FacturaeCentre::ROLE_GESTOR, // Órgano gestor
            "code" => $organo_gestor,
            "name" => $nombre_organo_gestor // Nombre del órgano gestor (opcional)
        ]),
        new FacturaeCentre([
            "role" => FacturaeCentre::ROLE_TRAMITADOR, // Unidad tramitadora
            "code" => $unidad_tramitadora,
            "name" => $nombre_unidad_tramitadora // Nombre de la unidad tramitadora (opcional)
        ]),
        new FacturaeCentre([
            "role" => FacturaeCentre::ROLE_CONTABLE, // Oficina contable
            "code" => $oficina_contable,
            "name" => $nombre_oficina_contable // Nombre de la oficina contable (opcional)
        ])
    ];
} else {
    $centrosArray = []; // sin centros
}

// Creamos la factura
$fac = new Facturae();
$fac->setSchemaVersion(Facturae::SCHEMA_3_2_1); // Usar la versión 3.2 del esquema
// Asignamos el n�mero EMP2017120003 a la factura
// N�tese que Facturae debe recibir el lote y el
// n�mero separados
$fac->setNumber($serie, $numero_factura);
// Asignamos  fecha de la factura
$fac->setIssueDate($fecha);
// Solo establecer el periodo de facturación si la fecha de acuerdo es válida
if ($fecha_acuerdo !== '0000-00-00' && $fecha_acuerdo2 !== '0000-00-00') {
  $fac->setBillingPeriod($fecha_acuerdo, $fecha_acuerdo2);
}
// Incluimos los datos del vendedor y del comprador (ver ejemplo sencillo)
$fac->setSeller(new FacturaeParty([
  "isLegalEntity" => $banderae,       // Importante!
  "taxNumber" => "$cife",
  "name"      => "$nombree",
  "firstSurname"      => "$nombree",
  "secondSurname"      => "",
  "address"   => "$dire",
  "postCode"  => "$cpe",
  "town"      => "$pobe",
  "province"  => "$proe"]));
$fac->setBuyer(new FacturaeParty([
  "isLegalEntity" => $banderac,       // Importante!
  "taxNumber" => "$cifc",
  "name"      => "$nombrec",
  "firstSurname"      => "$nombrec",
  "secondSurname"      => "",
  "address"   => "$dirc",
  "postCode"  => "$cpc",
  "town"      => "$pobc",
  "province"  => "$proc",
  "centres"   => $centrosArray
]));
// lineas detalles
$sqldet="select * from `{$table}_det` where id_factura='$id_factura' and linea != 1";
$resdet=mysqli_query($conex,$sqldet);
while($filasdet=mysqli_fetch_array($resdet)) {
  $desc = $filasdet['descripcion'];
  $precioSinIva = $filasdet['precio_uni'];
  $cant = $filasdet['cantidad'];
  $descuento = $filasdet['dto'];

  $itemData = [
    "name" => $desc,
    "quantity" => $cant,
    "unitPriceWithoutTax" => $precioSinIva,
    "taxes" => [
      Facturae::TAX_IVA  => $ivafactura,
      // Facturae::TAX_IRPF => $irpf // Se añade el IRPF como impuesto retenido
    ]
  ];
  if ($descuento != 0) {
    $itemData["discounts"] = [
      [
        "reason" => "Descuento del " . $descuento . "%",
        "rate" => $descuento
      ]
    ];
  }
  $fac->addItem(new FacturaeItem($itemData));
}
//añadimos el metodo de pago
$fac->addPayment(new FacturaePayment([
  "method"    => $forma_pago2, //metodo de pago
  "amount"    => $total,       //cantidad
  "dueDate"   => "$fecha",     //fecha vencimiento
  "iban"      => "ES2100817850390001283936", //IBAN
    "bankCode"  => "0030",
  "branchCode"=> "8470",
  "address"   => "AVD. DE EUROPA Nº12",
  "postCode"  => "06001",
  "town"      => "BADAJOZ",
  "province"  => "BADAJOZ",
  "countryCode"=> "ESP"
]));
$fac->addLegalLiteral($texto_legal);

// --- NUEVO BLOQUE: diagnósticos y comprobación del .p12 antes de firmar ---
if (!extension_loaded('openssl')) {
    echo "<script>alert('La extensión OpenSSL no está habilitada en PHP. Habilítela en php.ini y reinicie el servidor.'); window.close();</script>";
    exit;
}

// Resolver ruta al certificado (.p12) probando rutas relativas
$certRelative = 'certificado/08845379Q_CARLOS_SANCHEZ__R__B06511877_.p12';
$possible = [
    __DIR__ . '/' . $certRelative,
    __DIR__ . '/../' . $certRelative,
    __DIR__ . '/../../' . $certRelative,
    __DIR__ . '/certificado/' . basename($certRelative)
];
$certPath = null;
foreach ($possible as $p) {
    if (file_exists($p) && is_readable($p)) {
        $certPath = realpath($p);
        break;
    }
}
if (!$certPath) {
    $list = implode(", ", $possible);
    echo "<script>alert('No se encontró el certificado .p12. Rutas buscadas: " . addslashes($list) . "'); window.close();</script>";
    exit;
}

// Mostrar versión OpenSSL para depuración (p.ej. OpenSSL 1.1.x vs 3.x)
$opensslInfo = defined('OPENSSL_VERSION_TEXT') ? OPENSSL_VERSION_TEXT : (function_exists('openssl_open') ? OPENSSL_VERSION_TEXT : 'desconocido');

// Intentar leer el .p12 con openssl_pkcs12_read para obtener errores concretos
$p12content = @file_get_contents($certPath);
$parsed = [];
$opensslErrors = [];
$okPkcs = false;
if ($p12content === false) {
    $opensslErrors[] = 'No se pudo leer el fichero .p12 (permisos/lectura).';
} else {
    if (function_exists('openssl_pkcs12_read')) {
        $res = @openssl_pkcs12_read($p12content, $parsed, "B06511877");
        if ($res) {
            $okPkcs = true;
        } else {
            while ($err = openssl_error_string()) {
                $opensslErrors[] = $err;
            }
            if (empty($opensslErrors)) {
                $opensslErrors[] = 'openssl_pkcs12_read devolvió false sin errores en la cola.';
            }
        }
    } else {
        $opensslErrors[] = 'openssl_pkcs12_read no está disponible en esta compilación de PHP.';
    }
}

if (!$okPkcs) {
    $msg = "OpenSSL: {$opensslInfo}\\nFallo al leer el .p12 con openssl_pkcs12_read. Errores: " . implode(' | ', $opensslErrors) . "\\nRecomendaciones: habilitar extensión OpenSSL, revisar permisos del .p12, o si usa OpenSSL 3 habilitar provider 'legacy' o regenerar el .p12 con algoritmos modernos (p.ej. macalg sha256).\\nRuta probada: {$certPath}";
    echo "<script>alert(" . json_encode($msg) . "); window.close();</script>";
    exit;
}

// Intentar firmar y exportar con manejo de excepciones para mostrar error claro
try {
    $fac->sign($certPath, null, "B06511877");
    // $fac->setTimestampServer("http://tss.accv.es:8318/tsa");//todavia no va
    $file = $table . "_" . $numero_factura . ".xml";
    $fac->export("facturasxml/" . $file);
} catch (\Exception $e) {
    $err = $e->getMessage();
    echo "<script>alert(" . json_encode("Error firmando/exportando: " . $err . "\\nOpenSSL: {$opensslInfo}") . "); window.close();</script>";
    exit;
}
// --- FIN BLOQUE NUEVO ---

header('Content-type: application/xml');
header('Content-Disposition: attachment; filename='.$file);

ob_clean();
flush();
readfile("facturasxml/".$file);
?>
