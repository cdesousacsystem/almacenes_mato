<?php
require_once "../../includes/conex.php";
require_once "../../includes/funciones.php";

$conexion = new mysqli(BD_HOST, BD_USER, BD_PSW, BD_NAME);
if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}
mysqli_set_charset($conexion, "utf8");

$cliente_credito = $_REQUEST['cliente_credito'];
$nombreFiscal = isset($_REQUEST['nombre_fiscal']) ? $_REQUEST['nombre_fiscal'] : '';
$nombreComercial = isset($_REQUEST['nombre_comercial']) ? $_REQUEST['nombre_comercial'] : '';
$cif = isset($_REQUEST['cif']) ? $_REQUEST['cif'] : '';
$tipoCliente = isset($_REQUEST['tipo_cliente']) ? $_REQUEST['tipo_cliente'] : '';
$subTipoCliente = isset($_REQUEST['subtipo_cliente']) ? $_REQUEST['subtipo_cliente'] : '';
$cp = isset($_REQUEST['cp']) ? $_REQUEST['cp'] : '';
$direccion = isset($_REQUEST['direccion']) ? $_REQUEST['direccion'] : '';
$poblacion = isset($_REQUEST['poblacion']) ? $_REQUEST['poblacion'] : '';
$provincia = isset($_REQUEST['provincia']) ? $_REQUEST['provincia'] : '';
$telefono = isset($_REQUEST['telefono']) ? $_REQUEST['telefono'] : '';
$movil = isset($_REQUEST['movil']) ? $_REQUEST['movil'] : '';
$email = isset($_REQUEST['email']) ? $_REQUEST['email'] : '';
$fecha = isset($_REQUEST['fecha_alta']) ? formatearFechaYmd($_REQUEST['fecha_alta']) : '';
$fax = isset($_REQUEST['fax']) ? $_REQUEST['fax'] : '';
$tarifa = isset($_REQUEST['tarifa']) ? $_REQUEST['tarifa'] : '';
$formaPago = isset($_REQUEST['forma_pago']) ? $_REQUEST['forma_pago'] : '';
$banco = isset($_REQUEST['banco1']) && isset($_REQUEST['banco2']) && isset($_REQUEST['banco3']) && isset($_REQUEST['banco4']) ? $_REQUEST['banco1'] . $_REQUEST['banco2'] . $_REQUEST['banco3'] . $_REQUEST['banco4'] : '';
$nomBanco = isset($_REQUEST['nom_banco']) ? $_REQUEST['nom_banco'] : '';
$exentoIva = isset($_REQUEST['exento_iva']) ? $_REQUEST['exento_iva'] : '';
$bloquearVentas = isset($_REQUEST['bloquear_ventas']) ? $_REQUEST['bloquear_ventas'] : '';
$recargo = isset($_REQUEST['recargo']) ? $_REQUEST['recargo'] : '';
$ivaIncluido = (isset($_REQUEST['iva_inc_factura']) && $_REQUEST['iva_inc_factura'] === 's') ? 's' : '';
$piso = isset($_REQUEST['piso']) ? $_REQUEST['piso'] : '';
$activo = isset($_REQUEST['activo']) ? $_REQUEST['activo'] : '';
$iva = isset($_REQUEST['iva']) ? $_REQUEST['iva'] : '';
$dto_cli = isset($_POST['dto_cli']) ? $_POST['dto_cli'] : '';
$tipo = isset($_REQUEST['tipo']) ? $_REQUEST['tipo'] : '';
$credito = isset($_REQUEST['credito']) ? $_REQUEST['credito'] : '';
$avisos = isset($_REQUEST['avisos']) ? $_REQUEST['avisos'] : '';
$obs = isset($_REQUEST['obs']) ? $_REQUEST['obs'] : '';

$contactos = json_decode($_REQUEST['contactos']);
if (empty($contactos)) {
    $contactos = [];
}

$sqlBuscarCif = "SELECT * FROM clientes WHERE cif != '' AND cif = '$cif'";
$resultadoBuscarCif = $conexion->query($sqlBuscarCif);

if ($recargo === 'si' && $ivaIncluido === 's') {
    echo json_encode(['success' => false, 'mensaje' => "Un cliente no puede tener Recargo y Precios IVA incluido a la vez"]);
} elseif ($resultadoBuscarCif->num_rows > 0) {
    echo json_encode(['success' => false, 'mensaje' => "Ya hay un cliente registrado con este cif"]);
} else {
    $sql = "INSERT INTO clientes (
                      cliente_credito,
                      nombre_comercial,
                      nombre_fiscal,
                      cif,
                      direccion,
                      cp,
                      poblacion,
                      provincia,
                      telefono,
                      movil,
                      fax,
                      email,
                      exento_iva,
                      iva_inc_factura,
                      bloquear_ventas,
                      forma_pago,
                      cc,
                      banco,
                      dto_cli,
                      avisos,
                      obs,
                      fecha,
                      recargo,
                      tarifa,
                      activo,
                      tipo,
                      piso,
                      iva,
                      tipo_cliente,
                      sub_tipo,
                      credito)
                  VALUES (
                      '$cliente_credito',
                      '$nombreComercial',
                      '$nombreFiscal',
                      '$cif',
                      '$direccion',
                      '$cp',
                      '$poblacion',
                      '$provincia',
                      '$telefono',
                      '$movil',
                      '$fax',
                      '$email',
                      '$exentoIva',
                      '$ivaIncluido',
                      '$bloquearVentas',
                      '$formaPago',
                      '$banco',
                      '$nomBanco',
                      '$dto_cli',
                      '$avisos',
                      '$obs',
                      '$fecha',
                      '$recargo',
                      '$tarifa',
                      '$activo',
                      '$tipo',
                      '$piso',
                      '$iva',
                      '$tipoCliente',
                      '$subTipoCliente',
                      '$credito'
                  )";

    $resultado = $conexion->query($sql);

    if ($resultado) {
        // Obtener el ID del último registro insertado
        $ultimoId = strval(mysqli_insert_id($conexion));
    }

    if (sizeof($contactos) > 0) {
        foreach ($contactos as $contacto) {
            $nombre = $contacto->nombre;
            $telefonoContacto = $contacto->telefono;
            $emailContacto = $contacto->email;

            $sqlInsertarContacto = "INSERT INTO contactos_cli (codigo_cliente, nombre_contacto, telefono_contacto, correo_contacto) VALUES ('$ultimoId', '$nombre', '$telefonoContacto', '$emailContacto')";
            $resultInsertarContacto = $conexion->query($sqlInsertarContacto);
        }
    }

    $conexion->close();


    echo json_encode(['success' => true, 'ultimoId' => $ultimoId]);
}
?>