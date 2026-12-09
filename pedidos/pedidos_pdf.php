<?php
session_start();
require_once('../includes/conex.php');
require_once('../includes/funciones.php');
if ($id_pedido == "") {
    $id_pedido = 2;
}
$sql = "SELECT * FROM pedidos WHERE id_pedido = $id_pedido";
$result = mysqli_query($conex, $sql);
$pedido = mysqli_fetch_assoc($result);
$codigo_proveedor = $pedido['codigo_proveedor'];
$numero_pedido = $pedido['numero_pedido'];
$valorar = $pedido['valorar'];
$sql = "SELECT * FROM pedidos_det WHERE id_pedido = $id_pedido";
$result = mysqli_query($conex, $sql);
//si no hay detalles ponemos todos los valores a 0 o vacios
if (mysqli_num_rows($result) != 0) {
    $detalles = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $detalles[] = $row;
    }
}

if (!empty($pedido['codigo_proveedor'])) {
    //cogemos el $forma_pago del codigo de proveedor
    $sqlFormaPago = "SELECT forma_pago FROM proveedores WHERE codigo_proveedor = '" . $codigo_proveedor . "'";
    $resultFormaPago = $conex->query($sqlFormaPago);
    if ($resultFormaPago && $rowFormaPago = $resultFormaPago->fetch_array()) {
        $forma_pago = $rowFormaPago['forma_pago'];
        $sqlFormaPagos = "SELECT nombre FROM formas_pago WHERE forma_pago = " . intval($forma_pago);
        $resultFormaPagosQuery = $conex->query($sqlFormaPagos);
        if ($resultFormaPagosQuery && $rowFormaPagos = $resultFormaPagosQuery->fetch_array()) {
            $resultFormaPagos = $rowFormaPagos['nombre'];
        } else {
            $resultFormaPagos = 'Sin Asignar';
        }
    } else {
        $resultFormaPagos = 'Sin Asignar';
    }
} else {
    $resultFormaPagos = 'Sin Asignar';
}

$sqlcli = "select * from proveedores where codigo_proveedor='" . $codigo_proveedor . "' limit 1";
$rescli = mysqli_query($conex, $sqlcli);//(mysqli_error());
$filacli = mysqli_fetch_array($rescli);

$sqle = "select * from generales  where id_general='" . $_SESSION['id_general'] . "' limit 1";
$rese = mysqli_query($conex, $sqle);//(mysqli_error());
$filae = mysqli_fetch_array($rese);
$imagen = $filae['imagen'];
$nombre = $filae['nombre_fiscal'];
$cifg = $filae['cif'];
$telg = $filae['telefono'];
$cpg = $filae['cp'];
$direcciong = $filae['direccion'];
$provinciag = $filae['provincia'];
$poblaciong = $filae['poblacion'];
$iban = $filae['iban'];

$sql = "select * from pedidos_det where id_pedido=$id_pedido and linea!=1  order by id_pedido_det asc";
$result = mysqli_query($conex, $sql);//(mysqli_error());
$rows = mysqli_num_rows($result);
$total_pedido = 0;
$porcentaje_iva = $pedido['iva'];

$totpag = ceil($rows / 5);
$pag = 1;
$suma = 0;
$sumiva = 0;
$sumrec = 0;
$sumdto = 0;
$num = 0;
ob_start(); // Pega tudo que for impresso para o Buffer.
salto:

$imagePath = realpath(__DIR__ . '/../img/Cabecera_factura_appsanroque.jpg');
?>
<!DOCTYPE html>
<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <meta http-equiv="Content-Style-Type" content="text/css"/>
    <title>Invoice - Amalio</title>
    <style type="text/css">
        body {
            font-family: Arial, sans-serif;
            font-size: 11pt;
            margin: 0;
            padding: 0;
            background-color: #f5f5f5;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        .header-logo {
            width: 150px;
            height: 150px;
        }

        .bold {
            font-weight: bold;
        }

        .underline {
            text-decoration: underline;
        }

        .border-table {
            border: 1px solid #999;
        }

        .border-table th, .border-table td {
            border: 1px solid #999;
            padding: 4px;
        }

        .border-table th {
            background-color: #f0f0f0;
        }

        .text-right {
            text-align: right;
        }

        .text-center {
            text-align: center;
        }

        .small-text {
            font-size: 10pt;
        }
    </style>
</head>
<body>
<table>
    <tr>
        <td>
            <!-- Header table with logo and company info -->
            <table style="margin-bottom: 15px;">
                <tr>
                    <td class="header-logo">
                        <img src="<?php echo $imagePath; ?>" alt="logo"
                             style="width: 300px; height: 150px; object-fit: contain;">
                    </td>
                    <td style="padding-left: 15px; vertical-align: top;">
                        <div class="bold" style="margin-bottom: 8px;"><?php echo $nombre; ?></div>
                        <table class="small-text">
                            <tr>
                                <td style="width: 50%; vertical-align: top;">
                                    <span class="bold">CIF:</span> <?php echo $cifg; ?><br>
                                    <span class="bold">Dirección:</span> <?php echo $direcciong; ?><br>
                                    <span class="bold">Código Postal:</span> <?php echo $cpg; ?>
                                </td>
                                <td style="width: 50%; vertical-align: top;">
                                    <span class="bold">Población:</span> <?php echo $poblaciong; ?><br>
                                    <span class="bold">Provincia:</span> <?php echo $provinciag; ?><br>
                                    <span class="bold">Teléfono:</span> <?php echo $telg; ?>
                                </td>
                            </tr>
                        </table>
                    </td>
                </tr>
            </table>

            <!-- Client information table -->
            <table style="margin-bottom: 15px;" class="small-text">
                <tr>
                    <td colspan="2">
                        <span class="bold underline">Datos del Proveedor:</span>
                    </td>
                </tr>
                <tr>
                    <td style="width: 50%; vertical-align: top;">
                        <span class="bold">Nombre Fiscal:</span> <?php echo $filacli['nombre_fiscal']; ?><br>
                        <span class="bold">Nombre Comercial:</span> <?php echo $filacli['nombre_comercial']; ?><br>
                        <span class="bold">Dirección:</span> <?php echo $filacli['direccion']; ?><br>
                        <span class="bold">Código Postal:</span> <?php echo $filacli['cp']; ?><br>
                        <span class="bold">Población:</span> <?php echo $filacli['poblacion']; ?>
                    </td>
                    <td style="width: 50%; vertical-align: top;">
                        <span class="bold">Provincia:</span> <?php echo $filacli['provincia']; ?><br>
                        <span class="bold">Nº Proveedor:</span> <?php echo $filacli['codigo_proveedor']; ?><br>
                        <span class="bold">CIF:</span> <?php echo $filacli['cif']; ?><br>
                        <span class="bold">Teléfonos:</span> <?php echo $filacli['telefono'] . " " . $filacli['movil']; ?>
                    </td>
                </tr>
            </table>

            <!-- Invoice details table -->
            <table class="border-table small-text" style="margin-bottom: 15px;">
                <tr>
                    <th class="text-center">FECHA</th>
                    <th class="text-center">Nº PEDIDO</th>
                    <th class="text-center">PROVEEDOR</th>
                    <th class="text-center">NIF/CIF</th>
                    <th class="text-center">TELÉFONO</th>
                    <th class="text-center">PÁGINA</th>
                </tr>
                <tr>
                    <td class="text-center"><?php echo formatearFechaDmy($pedido['fecha']); ?></td>
                    <td class="text-center"><?php echo $numero_pedido; ?></td>
                    <td class="text-center"><?php echo $filacli['codigo_proveedor']; ?></td>
                    <td class="text-center"><?php echo $filacli['cif']; ?></td>
                    <td class="text-center"><?php echo $filacli['telefono'] . " / " . $filacli['movil']; ?></td>
                    <td class="text-center"><?php echo $pag; ?></td>
                </tr>
            </table>

            <!-- Products table -->
            <table class="border-table small-text" style="margin-bottom: 15px;">
                <tr>
                    <th style="text-align: left;">ARTICULO</th>
                    <th class="text-center">P.UNI.</th>
                    <th class="text-center">CANT.</th>
                    <th class="text-center">UNI. VENTA</th>
                    <th class="text-center">IVA%</th>
                    <th class="text-center">DTO%</th>
                    <th class="text-center">IMPORTE S/IVA</th>
                </tr>
                <?php
                foreach ($detalles as $detalle) {
                    ?>
                    <tr>
                        <td><?= $detalle['descripcion']; ?></td>
                        <td class="text-right"><?= number_format($detalle['precio_uni'], 2, ',', '.'); ?></td>
                        <td class="text-center"><?= number_format($detalle['cantidad'], 2, ',', '.'); ?></td>
                        <td class="text-center"><?= ucfirst($detalle['univen']); ?></td>
                        <td class="text-center"><?= number_format($pedido['iva'], 2, ',', '.'); ?></td>
                        <td class="text-center"><?= number_format($detalle['dto'], 2, ',', '.'); ?></td>
                        <td class="text-right"><?= number_format($detalle['importe'], 2, ',', '.'); ?></td>
                    </tr>
                    <?php
                    $total_pedido += $detalle['importe'];
                }
                ?>
            </table>

            <!-- Footer with payment and totals -->
            <table class="border-table small-text">
                <tr>
                    <td style="width: 50%; vertical-align: top; padding: 8px;">
                        <span class="bold">Forma de Pago:</span> <?php echo isset($resultFormaPagos) ? $resultFormaPagos : ""; ?>
                        <?php if (stripos($resultFormaPagos, 'transfer') !== false): ?>
                            <br>
                            <span class="bold">IBAN: </span> <?php echo isset($iban) ? $iban : ""; ?>
                        <?php endif; ?>
                        <?php if ($pedido['tarifa_activa'] == 1): ?>
                            <br>
                            <span class="bold">Notas:</span><?php echo $pedido['obs']; ?>
                        <?php endif; ?>
                        <div style="margin-top: 60px;">
                            <span class="bold">Firma Proveedor</span>
                        </div>
                    </td>
                    <td style="width: 50%; vertical-align: top; padding: 0;">
                        <table style="width: 100%;">
                            <tr>
                                <td style="padding: 8px; border-bottom: 1px solid #999;">BASE IMPONIBLE</td>
                                <td style="padding: 8px; border-bottom: 1px solid #999;"
                                    class="text-right"><?php echo number_format($total_pedido, 2, ",", "."); ?>
                                </td>
                            </tr>
                            <tr>
                                <td style="padding: 8px; border-bottom: 1px solid #999;">IVA</td>
                                <td style="padding: 8px; border-bottom: 1px solid #999;" class="text-right">
                                    <?php
                                    $iva = $total_pedido * ($porcentaje_iva / 100);
                                    echo number_format($iva, 2, ",", ".");
                                    ?>
                                </td>
                            </tr>
                            <tr>
                                <td style="padding: 8px;" class="bold">TOTAL</td>
                                <td style="padding: 8px;" class="text-right bold">
                                    <?php echo number_format($total_pedido + $iva, 2, ",", "."); ?> €
                                </td>
                            </tr>
                        </table>
                    </td>
                </tr>
            </table>
        </td>
    </tr>
</table>
</body>
</html>