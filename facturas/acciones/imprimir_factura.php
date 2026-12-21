<?php
session_start();
require_once('../../includes/conex.php');
require_once('../../includes/funciones.php');
$id_factura = $_REQUEST['id_factura'];
$sql = "SELECT * FROM facturas WHERE id_factura = $id_factura";
$result = mysqli_query($conex, $sql);
$factura = mysqli_fetch_assoc($result);
$codigo_cliente = $factura['codigo_cliente'];
$estado_factura = $factura['estado'];
if ($estado_factura == 'abierto') {
    $numero_factura = $factura['numero_borrador'];
} else {
    $numero_factura = $factura['numero_factura'];
}
$valorar = $factura['valorar'] ?? 'si';
$id_verifactu = $factura['id_verifactu'];
$sql = "SELECT * FROM facturas_det WHERE id_factura = $id_factura ORDER BY id_factura_det ASC";
$result = mysqli_query($conex, $sql);
$detalles = [];
if ($result && mysqli_num_rows($result) != 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        $detalles[] = $row;
    }
}
$items_per_page = 15;
$total_items = count($detalles);
$num_pages = $total_items > 0 ? ceil($total_items / $items_per_page) : 1;
$paginated_details = array_chunk($detalles, $items_per_page);

if (!empty($factura['forma_pago'])) {
    $sqlFormaPagos = "SELECT nombre FROM formas_pago WHERE forma_pago = " . $factura['forma_pago'];
    $resultFormaPagos = $conex->query($sqlFormaPagos);
    $rowFormaPagos = $resultFormaPagos->fetch_array();
    $resultFormaPagos = $rowFormaPagos['nombre'];
} else {
    $resultFormaPagos = 'Sin Asignar';
}
$sqlcli = "select * from clientes where codigo_cliente='" . $codigo_cliente . "' limit 1";
$rescli = mysqli_query($conex, $sqlcli);
$filacli = mysqli_fetch_array($rescli);
$sqle = "select * from generales  where id_general='1' limit 1";
$rese = mysqli_query($conex, $sqle);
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
$email_empresa = $filae['email'];
$web = $filae['web'];
$contacto = implode(' - ', array_filter([$web, $email_empresa]));
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Factura</title>
    <style>
        body {
            font-family: 'Oswald', Arial, sans-serif;
            background: #fff;
            font-size: 12px;
            margin: 0;
            padding: 0;
        }

        table {
            border-collapse: collapse;
            width: 100%;
        }

        .header-table td {
            vertical-align: top;
        }

        .logo {
            width: 190px;
        }

        .company-name {
            font-size: 14px;
            font-weight: bold;
        }

        .company-details {
            font-size: 12px;
        }

        .separator {
            height: 2px;
            background: #000;
            margin: 8px 0;
        }

        .client-table, .invoice-table, .items-table, .totals-table, .payment-table {
            margin-bottom: 8px;
        }

        .client-table td {
            font-size: 12px;
            padding: 2px 4px;
        }

        .invoice-table th, .invoice-table td {
            font-size: 11px;
            padding: 2px 4px;
            border: 1px solid #ddd;
            border-left: 0;
            border-right: 0;
            text-align: center;
        }

        .invoice-table th {
            background: #000;
            color: #fff;
        }

        .items-table th, .items-table td {
            font-size: 11px;
            padding: 3px 4px;
            border: 0;
            border-left: 0;
            border-right: 0;
        }

        .items-table th {
            background: #000;
            color: #fff;
        }

        .items-table {
            border-bottom: 1px solid #000;
        }

        .totals-table td {
            font-size: 12px;
            padding: 2px 4px;
        }

        .totals-table .label {
            text-align: left;
        }

        .totals-table .value {
            text-align: right;
        }

        .totals-table .total-final {
            background: #000;
            color: #fff;
            font-weight: bold;
        }

        .payment-table th, .payment-table td {
            font-size: 11px;
            padding: 2px 4px;
            border: 1px solid #ddd;
            border-left: 0;
            border-right: 0;
        }

        .payment-table th {
            background: #000;
            color: #fff;
        }

        .legal-text {
            font-size: 9px;
            color: #000;
            margin-top: 8px;
            text-align: justify;
        }

        .qr-img {
            width: 30mm;
        }

        .firma-header {
            background: #000;
            color: #fff;
            font-size: 11px;
            font-weight: bold;
            padding: 2px 4px;
        }

        .page-break {
            page-break-after: always;
        }

        /* === ESTILOS CORREGIDOS CON FLEXBOX === */
        .page {
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            min-height: 100vh;
            page-break-after: always;
        }

        .page:last-child {
            page-break-after: auto;
        }

        .content-wrapper {
            flex-grow: 1; /* Hace que el contenido crezca y empuje el footer hacia abajo */
        }

        .footer {
            flex-shrink: 0; /* Evita que el footer se encoja */
        }

        @media print {
            html, body {
                height: 100%;
            }

            .page {
                height: 100%;
                min-height: 0;
            }
        }
    </style>
</head>
<body>
<?php
for ($page_num = 0; $page_num < $num_pages; $page_num++):
    $current_page_details = isset($paginated_details[$page_num]) ? $paginated_details[$page_num] : [];
    $is_last_page = ($page_num == $num_pages - 1);
    ?>
    <div class="page">
        <div class="content-wrapper">
            <!-- CABECERA -->
            <table class="header-table">
                <tr>
                    <td style="width:70px;">
                        <img src="../../img/logo_empresa.png" class="logo" alt="Logo">
                    </td>
                    <td style="padding-left: 20px;">
                        <div class="company-name"><?php echo $nombre; ?></div>
                        <div class="company-details">
                            <?php echo $cifg; ?><br>
                            <?php echo $direcciong; ?><br>
                            <?php echo $cpg . ' ' . $poblaciong . ' - ' . strtoupper($provinciag); ?><br>
                            <?php if (!empty($telg)): ?>Teléfono: <?php echo $telg; ?><br><?php endif; ?>
                            <?php echo $contacto; ?>
                        </div>
                    </td>
                    <td style="width:70px; text-align:center;">
                        <?php if (file_exists(__DIR__ . "/imgQR/$id_verifactu.png")): ?>
                            <img src="imgQR/<?php echo $id_verifactu; ?>.png" class="qr-img"
                                 alt="Código QR de la factura">
                            <a style="font-size:9px; ">VERI*FACTU – Factura verificable en la Sede Electrónica de la
                                AEAT</a>
                        <?php endif; ?>
                    </td>
                </tr>
            </table>
            <div class="separator"></div>
            <!-- CLIENTE -->
            <table class="client-table">
                <tr>
                    <td><b>NOMBRE
                            FISCAL:</b> <?php echo $filacli['nom_factura'] != '' ? $filacli['nom_factura'] : $filacli['nombre_fiscal']; ?>
                    </td>
                    <td>
                        <b>POBLACIÓN:</b> <?php echo $filacli['pob_factura'] != '' ? $filacli['pob_factura'] : $filacli['poblacion']; ?>
                    </td>
                </tr>
                <tr>
                    <td>
                        <b>DIRECCIÓN:</b> <?php echo $filacli['dir_factura'] != '' ? $filacli['dir_factura'] : $filacli['direccion']; ?>
                    </td>
                    <td><b>CP:</b> <?php echo $filacli['cp_factura'] != '' ? $filacli['cp_factura'] : $filacli['cp']; ?>
                    </td>
                </tr>
            </table>
            <!-- DATOS DE FACTURA -->
            <table class="invoice-table">
                <tr>
                    <th>FECHA</th>
                    <?php
                    if ($estado_factura == 'abierto') {
                        echo '<th>Nº FACTURA BORRADOR</th>';
                    } else {
                        echo '<th>Nº FACTURA</th>';
                    }
                    ?>
                    <th>CLIENTE</th>
                    <th>NIF/CIF</th>
                    <th>TELÉFONO</th>
                    <th>PÁGINA</th>
                </tr>
                <tr>
                    <td><?php echo formatearFechaDmy($factura['fecha']); ?></td>
                    <td><?php echo $numero_factura; ?></td>
                    <td><?php echo $filacli['codigo_cliente']; ?></td>
                    <td><?php echo $filacli['cif_factura'] != "" ? $filacli['cif_factura'] : $filacli['cif']; ?></td>
                    <td><?php echo $filacli['tel_factura'] != "" ? $filacli['tel_factura'] : $filacli['telefono'] . (empty($filacli['movil']) ? '' : ' / ' . $filacli['movil']); ?></td>
                    <td><?php echo ($page_num + 1) . '/' . $num_pages; ?></td>
                </tr>
            </table>
            <!-- ITEMS -->
            <table class="items-table">
                <tr>
                    <th style="width:35%;">ARTÍCULO</th>
                    <th style="width:13%;">P.UNIDAD</th>
                    <th style="width:13%;">CANT</th>
                    <th style="width:13%;">IVA%</th>
                    <th style="width:13%;">DTO%</th>
                    <th style="width:13%;">IMPORTE S/IVA</th>
                </tr>
                <?php
                if ($valorar != "no") {
                    foreach ($current_page_details as $detalle) {
                        ?>
                        <tr>
                            <td><?php echo $detalle['descripcion']; ?></td>
                            <td style="text-align:center;"><?php echo number_format($detalle['precio_uni'], 2, ",", "."); ?></td>
                            <td style="text-align:center;"><?php echo $detalle['cantidad']; ?></td>
                            <td style="text-align:center;"><?php echo number_format($factura['iva'], 2, ",", "."); ?></td>
                            <td style="text-align:center;"><?php echo number_format($detalle['dto'], 2, ",", "."); ?></td>
                            <td style="text-align:right;"><?php echo number_format($detalle['importe'], 2, ",", "."); ?></td>
                        </tr>
                        <?php
                    }
                } else {
                    foreach ($current_page_details as $detalle) {
                        ?>
                        <tr>
                            <td><?php echo $detalle['descripcion']; ?></td>
                            <td style="text-align:center;">-</td>
                            <td style="text-align:center;"><?php echo $detalle['cantidad']; ?></td>
                            <td style="text-align:center;">-</td>
                            <td style="text-align:center;">-</td>
                            <td style="text-align:right;">-</td>
                        </tr>
                        <?php
                    }
                }
                ?>
            </table>
            <?php if (!$is_last_page): ?>
                <h3>Continúa en la página <?php echo $page_num + 2; ?></h3>
            <?php endif; ?>
        </div>
        <?php if ($is_last_page): ?>
            <!-- TOTALES Y PAGO -->
            <div class="footer">
                <table class="totals-table">
                    <tr>
                        <td style="width:50%; vertical-align:top;">
                            <table class="payment-table">
                                <tr>
                                    <th colspan="2">DETALLES PAGO:</th>
                                </tr>
                                <tr>
                                    <td>Forma de Pago</td>
                                    <td><?php echo $resultFormaPagos; ?></td>
                                </tr>
                                <?php if (stripos($resultFormaPagos, 'transfer') !== false): ?>
                                    <tr>
                                        <td>N.º de cuenta:</td>
                                        <td><?php echo $iban; ?></td>
                                    </tr>
                                <?php endif; ?>
                                <tr>
                                    <td>Notas:</td>
                                    <td><?php echo !empty($factura['notas']) ? $factura['notas'] : "-"; ?></td>
                                </tr>
                                <tr>
                                    <td colspan="2" class="firma-header">FIRMA CLIENTE:</td>
                                </tr>
                            </table>
                        </td>
                        <td style="width:50%; vertical-align:top;">
                            <table style="width:100%;">
                                <tr>
                                    <td class="label">TOTAL MATERIAL</td>
                                    <td class="value"><?php echo $valorar !== 'no' ? number_format($factura['vmat'], 2, ",", ".") : '--'; ?>
                                        €
                                    </td>
                                </tr>
                                <tr>
                                    <td class="label">MANO DE OBRA</td>
                                    <td class="value"><?php echo $valorar !== 'no' ? number_format($factura['vmano'], 2, ",", ".") : '--'; ?>
                                        €
                                    </td>
                                </tr>
                                <tr>
                                    <td class="label">RECARGOS</td>
                                    <td class="value"><?php echo $valorar !== 'no' ? number_format($factura['vrecargos'], 2, ",", ".") : '--'; ?>
                                        €
                                    </td>
                                </tr>
                                <tr>
                                    <td class="label">DTO</td>
                                    <td class="value"><?php echo $valorar !== 'no' ? number_format($factura['vdto'], 2, ",", ".") : '--'; ?>
                                        €
                                    </td>
                                </tr>
                                <tr>
                                    <td class="label">BASE IMPONIBLE</td>
                                    <td class="value"><?php echo $valorar !== 'no' ? number_format($factura['vbase'], 2, ",", ".") : '--'; ?>
                                        €
                                    </td>
                                </tr>
                                <tr>
                                    <td class="label">IVA</td>
                                    <td class="value"><?php echo $valorar !== 'no' ? number_format($factura['viva'], 2, ",", ".") : '--'; ?>
                                        €
                                    </td>
                                </tr>
                                <tr>
                                    <td class="label total-final">TOTAL</td>
                                    <td class="value total-final"><?php echo $valorar !== 'no' ? number_format($factura['total'], 2, ",", ".") : '--'; ?>
                                        €
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                </table>
                <!-- LEGAL -->
                <div class="legal-text"></div>
            </div>
        <?php endif; ?>
    </div>
<?php endfor; ?>
</body>
</html>
<script type="text/javascript">
    window.onload = function () {
        window.print();
    };
</script>