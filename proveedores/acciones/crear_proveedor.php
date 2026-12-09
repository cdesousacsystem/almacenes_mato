<?php
require_once "../../includes/conex.php";
require_once "../../includes/funciones.php";

$conexion = new mysqli(BD_HOST, BD_USER, BD_PSW, BD_NAME);
if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}
mysqli_set_charset($conexion, "utf8");

if(!isset($_REQUEST['bloquear_compras'])) {
    $_REQUEST['bloquear_compras'] = 'o';
}

$numero_proveedor = trim($_REQUEST['numero_proveedor'] ?? '');
$nombreFiscal = $_REQUEST['nombre_fiscal'];
$subtitular = $_REQUEST['subtitular'];
$cif = trim($_REQUEST['cif'] ?? '');
$activo = $_REQUEST['activo'];
$cp = $_REQUEST['cp'];
$poblacion = $_REQUEST['poblacion'];
$provincia = $_REQUEST['provincia'];
$direccion = $_REQUEST['direccion'];
$telefono1 = $_REQUEST['telefono1'];
$telefono2 = $_REQUEST['telefono2'];
$email = $_REQUEST['email'];
$fax = $_REQUEST['fax'];
$web = $_REQUEST['web'];
$cp_almacen = $_REQUEST['cp_almacen'];
$poblacion_almacen = $_REQUEST['poblacion'];
$provincia_almacen = $_REQUEST['provincia_almacen'];
$direccion_almacen = $_REQUEST['direccion_almacen'];
$telefono1_almacen = $_REQUEST['telefono1_almacen'];
$telefono2_almacen = $_REQUEST['telefono2_almacen'];
$email_almacen = $_REQUEST['email_almacen'];
$fax_almacen = $_REQUEST['fax_almacen'];
$web_almacen = $_REQUEST['web_almacen'];
$formaPago = $_REQUEST['forma_pago'];
$cc = $_REQUEST['cc'];
$cc_gasto = $_REQUEST['cc_gasto'];
$ret_irpf = $_REQUEST['ret_irpf'];
$banco = $_REQUEST['banco'];
$bic = $_REQUEST['bic'];
$cuenta_pago1 = isset($_REQUEST['cuenta_pago1']) ? trim($_REQUEST['cuenta_pago1']) : '';
$cuenta_pago2 = isset($_REQUEST['cuenta_pago2']) ? trim($_REQUEST['cuenta_pago2']) : '';
$cuenta_pago3 = isset($_REQUEST['cuenta_pago3']) ? trim($_REQUEST['cuenta_pago3']) : '';
$cuenta_pago4 = isset($_REQUEST['cuenta_pago4']) ? trim($_REQUEST['cuenta_pago4']) : '';
$cuenta_pago5 = isset($_REQUEST['cuenta_pago5']) ? trim($_REQUEST['cuenta_pago5']) : '';
$cuenta_pago = $cuenta_pago1 . $cuenta_pago2 . $cuenta_pago3 . $cuenta_pago4 . $cuenta_pago5;
$obs = $_REQUEST['obs'];

$contactos = json_decode($_REQUEST['contactos']);
if ($contactos == null) {
    $contactos = [];
}

$stmtBuscarCif = $conexion->prepare(
    "SELECT 1 FROM proveedores WHERE UPPER(TRIM(cif)) = UPPER(?) AND borrado = 0 LIMIT 1"
);
$stmtBuscarCif->bind_param("s", $cif);
$stmtBuscarCif->execute();
$stmtBuscarCif->store_result();
$cifDuplicado = $stmtBuscarCif->num_rows > 0;
$stmtBuscarCif->close();

$numeroProveedorDuplicado = false;
if ($numero_proveedor !== '') {
    $stmtBuscarNumero = $conexion->prepare(
        "SELECT 1 FROM proveedores WHERE TRIM(numero_proveedor) = ? AND borrado = 0 LIMIT 1"
    );
    $stmtBuscarNumero->bind_param("s", $numero_proveedor);
    $stmtBuscarNumero->execute();
    $stmtBuscarNumero->store_result();
    $numeroProveedorDuplicado = $stmtBuscarNumero->num_rows > 0;
    $stmtBuscarNumero->close();
}

if ($cifDuplicado) {
    echo json_encode(['success' => false, 'mensaje' => "Ya hay un proveedor registrado con este CIF"]);
} elseif ($numeroProveedorDuplicado) {
    echo json_encode(['success' => false, 'mensaje' => "Ya hay un proveedor registrado con este número de proveedor"]);
} else {
    $sqlInsertar = "INSERT INTO proveedores (
                        nombre_fiscal,
                        subtitular,
                        numero_proveedor,
                        cif,
                        direccion,
                        cp,
                        poblacion,
                        provincia,
                        telefono1,
                        telefono2,
                        fax,
                        email,
                        web,
                        direccion_almacen,
                        cp_almacen,
                        poblacion_almacen,
                        provincia_almacen,
                        telefono1_almacen,
                        telefono2_almacen,
                        fax_almacen,
                        email_almacen,
                        web_almacen,
                        forma_pago,
                        cc,
                        cc_gasto,
                        ret_irpf,
                        banco,
                        bic,
                        cuenta_pago,
                        obs,
                        activo
                        ) VALUES (
                                  '$nombreFiscal',
                                  '$subtitular',
                                  '$numero_proveedor',
                                  '$cif',
                                  '$direccion',
                                  '$cp',
                                  '$poblacion',
                                  '$provincia',
                                  '$telefono1',
                                  '$telefono2',
                                  '$fax',
                                  '$email',
                                  '$web',
                                  '$direccion_almacen',
                                  '$cp_almacen',
                                  '$poblacion_almacen',
                                  '$provincia_almacen',
                                  '$telefono1_almacen',
                                  '$telefono2_almacen',
                                  '$fax_almacen',
                                  '$email_almacen',
                                  '$web_almacen',
                                  '$formaPago',
                                  '$cc',
                                  '$cc_gasto',
                                  '$ret_irpf',
                                  '$banco',
                                  '$bic',
                                  '$cuenta_pago',
                                  '$obs',
                                  '$activo'
                        )";

    $resultInsertar = $conexion->query($sqlInsertar);

    if ($resultInsertar) {
        // Obtener el ID del último registro insertado
        $ultimoId = strval(mysqli_insert_id($conexion));

        if (sizeof($contactos) > 0) {
            foreach ($contactos as $contacto) {
                $nombre = $contacto->nombre;
                $telefonoContacto = $contacto->telefono;
                $email = $contacto->email;

                $sqlInsertarContacto = "INSERT INTO contactos_prov (codigo_proveedor, nombre_contacto, telefono_contacto, correo_contacto) VALUES ('$ultimoId', '$nombre', '$telefonoContacto', '$email')";
                $resultInsertarContacto = $conexion->query($sqlInsertarContacto);
            }
        }

        $conexion->close();
    } else {
        echo json_encode(['success' => true, 'mensaje' => "Error al crear el acreeedor"]);
    }
}

?>
