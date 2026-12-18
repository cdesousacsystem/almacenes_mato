<?php
require_once "../../includes/conex.php";
require_once "../../includes/funciones.php";

$conexion = new mysqli(BD_HOST, BD_USER, BD_PSW, BD_NAME);
if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}
mysqli_set_charset($conexion, "utf8");

$idCliente = $_REQUEST["id_cliente"];
$cliente_credito = $_REQUEST['cliente_credito'];
$nombreFiscal = $_REQUEST['nombre_fiscal'];
$nombreComercial = $_REQUEST['nombre_comercial'];
$cif = $_REQUEST['cif'];
$tipoCliente = $_REQUEST['tipo_cliente'];
$subTipoCliente = $_REQUEST['subtipo_cliente'];
$cp = $_REQUEST['cp'];
$direccion = $_REQUEST['direccion'];
$poblacion = $_REQUEST['poblacion'];
$provincia = $_REQUEST['provincia'];
$telefono = $_REQUEST['telefono'];
$movil = $_REQUEST['movil'];
$email = $_REQUEST['email'];
$fecha = $_REQUEST['fecha_alta'];
$fax = $_REQUEST['fax'];
$tarifa = $_REQUEST['tarifa'];
$formaPago = $_REQUEST['forma_pago'];
$banco = $_REQUEST['banco1'] . $_REQUEST['banco2'] . $_REQUEST['banco3'] . $_REQUEST['banco4'];
$nomBanco = $_REQUEST['nom_banco'];
$exentoIva = $_REQUEST['exento_iva'];
$bloquearVentas = $_REQUEST['bloquear_ventas'];
$recargo = $_REQUEST['recargo'];
$ivaIncluido = (isset($_REQUEST['iva_inc_factura']) && $_REQUEST['iva_inc_factura'] === 's') ? 's' : '';
$piso = $_REQUEST['piso'];
$activo = $_REQUEST['activo'];
$iva = $_REQUEST['iva'];
$dto_cli = $_POST['dto_cli'];
$tipo = $_REQUEST['tipo'];
$credito = $_REQUEST['credito'];
$avisos = $_REQUEST['avisos'];
$obs = $_REQUEST['obs'];
$nomFactura = $_REQUEST['nom_factura'];
$cifFact = $_REQUEST['cif_factura'];
$telFact = $_REQUEST['tel_factura'];
$cpFact = $_REQUEST['cp_factura'];
$direccionFact = $_REQUEST['direccion_factura'];
$poblacionFact = $_REQUEST['poblacion_factura'];
$provinciaFact = $_REQUEST['provincia_factura'];
$caducidad = $_REQUEST['caducidad'];

$contactos = json_decode($_REQUEST['contactos']);
$descuentosFamilias = json_decode($_REQUEST['dto_familias']);
$descuentosArticulos = json_decode($_REQUEST['dto_articulos']);

$sqlBuscarCif = "SELECT * FROM clientes WHERE cif != '' AND cif = '$cif' and codigo_cliente != '$idCliente'";
$resultadoBuscarCif = $conexion->query($sqlBuscarCif);

if ($recargo === 'si' && $ivaIncluido === 's') {
    echo json_encode(['success' => false, 'mensaje' => "Un cliente no puede tener Recargo y Precios IVA incluido a la vez"]);
} elseif ($resultadoBuscarCif->num_rows > 0) {
    echo json_encode(['success' => false, 'mensaje' => "Ya hay un cliente registrado con este cif"]);
} else {
    $sql = "UPDATE clientes SET
                      cliente_credito = '$cliente_credito',
                      nombre_comercial = '$nombreComercial',
                      nombre_fiscal = '$nombreFiscal',
                      cif = '$cif',
                      direccion = '$direccion',
                      cp = '$cp',
                      poblacion = '$poblacion',
                      provincia = '$provincia',
                      telefono = '$telefono',
                      movil = '$movil',
                      fax = '$fax',
                      email = '$email',
                      exento_iva = '$exentoIva',
                      iva_inc_factura = '$ivaIncluido',
                      bloquear_ventas = '$bloquearVentas',
                      forma_pago = '$formaPago',
                      cc = '$banco',
                      banco = '$nomBanco',
                      dto_cli = '$dto_cli',
                      avisos = '$avisos',
                      obs = '$obs',
                      fecha = '$fecha',
                      recargo = '$recargo',
                      tarifa = '$tarifa',
                      activo = '$activo',
                      nom_factura = '$nomFactura',
                      cif_factura = '$cifFact',
                      tel_factura = '$telFact',
                      dir_factura = '$direccionFact',
                      cp_factura = '$cpFact',
                      prov_factura = '$provinciaFact',
                      pob_factura = '$poblacionFact',
                      tipo = '$tipo',
                      piso = '$piso',
                      iva = '$iva',
                      tipo_cliente = '$tipoCliente',
                      sub_tipo = '$subTipoCliente',
                      caducidad = '$caducidad',
                      credito = '$credito'
                  WHERE codigo_cliente = '$idCliente'";

    $result = $conexion->query($sql);

    if (sizeof($contactos) > 0) {
        foreach ($contactos as $contacto) {
            if (!(isset($contacto->id) && !empty($contacto->id))) {
                // El contacto no tiene ID, inserta un nuevo registro
                $nombre = $contacto->nombre;
                $telefonoContacto = $contacto->telefono;
                $emailContacto = $contacto->email;

                $sqlInsertarContacto = "INSERT INTO contactos_cli (codigo_cliente, nombre_contacto, telefono_contacto, correo_contacto) VALUES ('$idCliente', '$nombre', '$telefonoContacto', '$emailContacto')";
                $resultInsertarContacto = $conexion->query($sqlInsertarContacto);
            }
        }
    }

    if (sizeof($descuentosFamilias) > 0) {
        foreach ($descuentosFamilias as $descuentoFam) {
            if (!(isset($descuentoFam->id) && !empty($descuentoFam->id))) {
                $idFamilia = $descuentoFam->idFamilia;
                $dto = $descuentoFam->dto;

                $sqlInsertarDtoFam = "INSERT INTO clientes_familias (codigo_cliente, id_familia, dto) VALUES ('$idCliente', '$idFamilia', '$dto')";
                $resultadoInsertarDtoFam = mysqli_query($conexion, $sqlInsertarDtoFam);
            }
        }
    }

    if (sizeof($descuentosArticulos) > 0) {
        foreach ($descuentosArticulos as $descuentoArt) {
            if (!(isset($descuentoArt->id) && !empty($descuentoArt->id))) {
                $idArticulo = $descuentoArt->idArticulo;
                $dto = $descuentoArt->dto;
                $valor = $descuentoArt->valor;

                $sqlInsertarDtoArt = "INSERT INTO clientes_articulos (codigo_cliente, id_articulo, dto, dto_valor) VALUES ('$idCliente', '$idArticulo', '$dto', '$valor')";
                $resultadoInsertarDtoArt = $conexion->query($sqlInsertarDtoArt);
            }
        }
    }

    $conexion->close();

    echo json_encode(['success' => true]);
}
?>