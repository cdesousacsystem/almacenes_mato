<?php
session_start();
require_once('../includes/conex.php');
require_once('../includes/funciones.php');

$id_albaran = $_REQUEST['id_albaran'] ?? ($id_albaran ?? 0);
if ($id_albaran == "") {
    $id_albaran = 2;
}

$sql = "SELECT * FROM albaranes WHERE id_albaran = $id_albaran";
$result = mysqli_query($conex, $sql);
$albaran = mysqli_fetch_assoc($result);
$codigo_cliente = $albaran['codigo_cliente'];
$valorar = $albaran['valorar'];
// Albarán "IVA incluido": precios con IVA en las líneas y solo el total (lo guardado en BD no cambia)
$ivaIncluido = ($albaran['iva_incluido'] ?? 0) == 1;
$porcentajeIva = (float)$albaran['iva'];
$factorIva = 1 + $porcentajeIva / 100;

$sql = "SELECT * FROM albaranes_det WHERE id_albaran = $id_albaran ORDER BY id_albaran_det ASC";
$result = mysqli_query($conex, $sql);
$detalles = [];
if (mysqli_num_rows($result) != 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        $detalles[] = $row;
    }
}

$items_per_page = 15;
$total_items = count($detalles);
$num_pages = $total_items > 0 ? ceil($total_items / $items_per_page) : 1;
$paginated_details = array_chunk($detalles, $items_per_page);

if (!empty($albaran['forma_pago'])) {
    $sqlFormaPagos = "SELECT nombre FROM formas_pago WHERE forma_pago = " . $albaran['forma_pago'];
    $resultFormaPagos = $conex->query($sqlFormaPagos);
    $rowFormaPagos = $resultFormaPagos->fetch_array();
    $resultFormaPagos = $rowFormaPagos['nombre'];
} else {
    $resultFormaPagos = 'Sin Asignar';
}

if (!empty($albaran['id_ruta'])) {
    $sqlRuta = "SELECT nombre FROM rutas WHERE id = " . $albaran['id_ruta'];
    $resultRuta = $conex->query($sqlRuta);
    $rowRuta = $resultRuta->fetch_array();
    $resultRuta = $rowRuta['nombre'];
} else {
    $resultRuta = 'Sin Asignar';
}

if (!empty($albaran['id_repartidor'])) {
    $sqlRepartidor = "SELECT nombre FROM repartidores WHERE id = " . $albaran['id_repartidor'];
    $resultRepartidor = $conex->query($sqlRepartidor);
    $rowRepartidor = $resultRepartidor->fetch_array();
    $resultRepartidor = $rowRepartidor['nombre'];
} else {
    $resultRepartidor = 'Sin Asignar';
}

if ($albaran['n_bultos'] != '' && $albaran['n_bultos'] != 0) {
    $n_bultos = $albaran['n_bultos'];
} else {
    $n_bultos = 'Sin Asignar';
}

if ($albaran['peso'] != '' && $albaran['peso'] != 0) {
    $peso_bultos = $albaran['peso'];
} else {
    $peso_bultos = 'Sin Asignar';
}

$sqlcli = "select * from clientes where codigo_cliente='" . $codigo_cliente . "' limit 1";
$rescli = mysqli_query($conex, $sqlcli);
$filacli = mysqli_fetch_array($rescli);

$id_serie = $albaran['id_serie'];
$logo_src = realpath(__DIR__ . '/../img/logo_empresa.png');
$logo_serie_path = __DIR__ . '/../series_venta/logos/' . $id_serie . '.jpg';
if (!empty($id_serie) && file_exists($logo_serie_path)) {
    $logo_src = realpath($logo_serie_path);
}

$sql_serie = "SELECT id_delegacion, serie_albaran FROM series_venta WHERE id = '$id_serie'";
$resultado_serie = $conex->query($sql_serie);
$row_serie = $resultado_serie->fetch_assoc();
$id_delegacion = $row_serie['id_delegacion'];
$numero_albaran = $row_serie['serie_albaran'] . '-' . $albaran['numero_albaran'];

$sql_empresa = "SELECT id_empresa, iban FROM delegaciones WHERE id = '$id_delegacion'";
$resultado_empresa = $conex->query($sql_empresa);
$row_empresa = $resultado_empresa->fetch_assoc();
$id_empresa = $row_empresa['id_empresa'];

$sqle = "SELECT * FROM empresas WHERE id='$id_empresa' limit 1";
$rese = mysqli_query($conex, $sqle);
$filae = mysqli_fetch_array($rese);
$nombre = $filae['razon_social'];
$cifg = $filae['cif'];
$telg = $filae['telefono'];
$cpg = $filae['cp'];
$direcciong = $filae['direccion'];
$provinciag = $filae['provincia'];
$poblaciong = $filae['poblacion'];
$iban = $row_empresa['iban'];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Albarán</title>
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
            width: 300px;
        }

        .company-info {
            width: 42%;
            padding: 6px 10px 0 18px;
        }

        .company-name {
            font-size: 23px;
            font-weight: bold;
            line-height: 1.15;
            margin-bottom: 6px;
        }

        .company-details {
            font-size: 15px;
            line-height: 1.35;
        }

        .separator {
            height: 2px;
            background: #000;
            margin: 8px 0;
        }

        .client-table, .invoice-table, .transport-table, .items-table, .totals-table, .payment-table {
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

        .transport-table th, .transport-table td {
            font-size: 11px;
            padding: 3px 4px;
            border: 1px solid #ddd;
            border-left: 0;
            border-right: 0;
            text-align: center;
        }

        .transport-table th {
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
            width: 60px;
        }

        .firma-header {
            background: #000;
            color: #fff;
            font-size: 11px;
            font-weight: bold;
            padding: 2px 4px;
        }

        .page {
            page-break-inside: avoid;
        }

        .page-break {
            page-break-after: always;
        }

        .page-layout {
            height: 250mm;
            width: 100%;
            border-collapse: collapse;
            margin: 0;
            padding: 0;
        }

        .page-content {
            height: 100%;
            vertical-align: top;
            padding: 0;
        }

        .page-footer {
            vertical-align: bottom !important;
            padding-top: 18mm !important;
        }

        .footer {
            margin-top: 0;
        }
    </style>
</head>
<body>
<?php
for ($page_num = 0; $page_num < $num_pages; $page_num++):
    $current_page_details = isset($paginated_details[$page_num]) ? $paginated_details[$page_num] : [];
    $is_last_page = ($page_num == $num_pages - 1);
    ?>
    <div class="page<?php echo !$is_last_page ? ' page-break' : ''; ?>">
        <table class="page-layout">
            <tr>
                <td class="page-content">
                    <div class="content-wrapper">
                        <table class="header-table">
                            <tr>
                                <td style="width:70px;">
                                    <img src="<?php echo htmlspecialchars($logo_src, ENT_QUOTES, 'UTF-8'); ?>"
                                         class="logo" alt="C-System Logo">
                                </td>
                                <td class="company-info">
                                    <div class="company-name"><?php echo $nombre; ?></div>
                                    <div class="company-details">
                                        <?php echo $cifg; ?><br>
                                        <?php echo $direcciong; ?><br>
                                        <?php echo $cpg . ' ' . $poblaciong . ' - ' . strtoupper($provinciag); ?><br>
                                        Teléfonos. <?php echo $telg; ?><br>
                                    </div>
                                </td>
                                <td style="width:70px; text-align:center;"></td>
                            </tr>
                        </table>
                        <div class="separator"></div>

                        <table class="client-table">
                            <tr>
                                <td><b>NOMBRE FISCAL:</b> <?php echo $filacli['nombre_fiscal']; ?></td>
                                <td><b>POBLACIÓN:</b> <?php echo $filacli['poblacion']; ?></td>
                            </tr>
                            <tr>
                                <td><b>DIRECCIÓN:</b> <?php echo $filacli['direccion']; ?></td>
                                <td><b>CP:</b> <?php echo $filacli['cp']; ?></td>
                            </tr>
                        </table>

                        <table class="invoice-table">
                            <tr>
                                <th>FECHA</th>
                                <th>Nº ALBARÁN</th>
                                <th>CLIENTE</th>
                                <th>NIF/CIF</th>
                                <th>TELÉFONO</th>
                                <th>PÁGINA</th>
                            </tr>
                            <tr>
                                <td><?php echo formatearFechaDmy($albaran['fecha']); ?></td>
                                <td><?php echo $numero_albaran; ?></td>
                                <td><?php echo $filacli['codigo_cliente']; ?></td>
                                <td><?php echo $filacli['cif']; ?></td>
                                <td><?php echo $filacli['telefono'] . (empty($filacli['movil']) ? '' : ' / ' . $filacli['movil']); ?></td>
                                <td><?php echo ($page_num + 1) . '/' . $num_pages; ?></td>
                            </tr>
                        </table>

                        <table class="transport-table">
                            <tr>
                                <th>RUTA</th>
                                <th>REPARTIDOR</th>
                                <th>Nº BULTOS</th>
                                <th>PESO (Kg)</th>
                            </tr>
                            <tr>
                                <td><?php echo $resultRuta; ?></td>
                                <td><?php echo $resultRepartidor; ?></td>
                                <td><?php echo $n_bultos; ?></td>
                                <td><?php echo $peso_bultos; ?></td>
                            </tr>
                        </table>

                        <table class="items-table">
                            <?php if ($ivaIncluido): ?>
                            <tr>
                                <th style="width:40%;">ARTÍCULO</th>
                                <th style="width:18%;">P.UNIDAD (IVA INCL.)</th>
                                <th style="width:13%;">CANT</th>
                                <th style="width:13%;">DTO%</th>
                                <th style="width:16%;">IMPORTE</th>
                            </tr>
                            <?php
                                foreach ($current_page_details as $detalle) {
                                    ?>
                                    <tr>
                                        <td><?php echo $detalle['descripcion']; ?></td>
                                        <?php if ($valorar != "no"): ?>
                                        <td style="text-align:center;"><?php echo number_format($detalle['precio_uni'] * $factorIva, 2, ",", "."); ?></td>
                                        <td style="text-align:center;"><?php echo $detalle['cantidad']; ?></td>
                                        <td style="text-align:center;"><?php echo number_format($detalle['dto'], 2, ",", "."); ?></td>
                                        <td style="text-align:right;"><?php echo number_format($detalle['importe'] * $factorIva, 2, ",", "."); ?></td>
                                        <?php else: ?>
                                        <td style="text-align:center;">-</td>
                                        <td style="text-align:center;"><?php echo $detalle['cantidad']; ?></td>
                                        <td style="text-align:center;">-</td>
                                        <td style="text-align:right;">-</td>
                                        <?php endif; ?>
                                    </tr>
                                    <?php
                                }
                            else: ?>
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
                                        <td style="text-align:center;"><?php echo number_format($albaran['iva'], 2, ",", "."); ?></td>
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
                            endif;
                            ?>
                        </table>
                        <?php if (!$is_last_page): ?>
                            <h3>Continua en la página <?php echo $page_num + 2; ?></h3>
                        <?php endif; ?>
                    </div>
                </td>
            </tr>
            <?php if ($is_last_page): ?>
                <tr>
                    <td class="page-footer">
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
                                                <td><?php echo !empty($albaran['notas']) ? $albaran['notas'] : "-"; ?></td>
                                            </tr>
                                            <tr>
                                                <td colspan="2" class="firma-header">FIRMA CLIENTE:</td>
                                            </tr>
                                        </table>
                                    </td>
                                    <td style="width:50%; vertical-align:top;">
                                        <table style="width:100%;">
                                            <?php if ($ivaIncluido): ?>
                                            <?php if ((float)$albaran['vdto'] > 0): ?>
                                            <tr>
                                                <td class="label">DESCUENTOS</td>
                                                <td class="value"><?php echo $albaran['valorar'] !== 'no' ? number_format($albaran['vdto'] * $factorIva, 2, ",", ".") : '--'; ?>
                                                    €
                                                </td>
                                            </tr>
                                            <?php endif; ?>
                                            <tr>
                                                <td class="label total-final">TOTAL (IVA <?php echo number_format($porcentajeIva, 0, ",", "."); ?>% INCLUIDO)</td>
                                                <td class="value total-final"><?php echo $albaran['valorar'] !== 'no' ? number_format($albaran['total'], 2, ",", ".") : '--'; ?>
                                                    €
                                                </td>
                                            </tr>
                                            <?php else: ?>
                                            <tr>
                                                <td class="label">SUBTOTAL</td>
                                                <td class="value"><?php echo $albaran['valorar'] !== 'no' ? number_format($albaran['vmat'], 2, ",", ".") : '--'; ?>
                                                    €
                                                </td>
                                            </tr>
                                            <tr>
                                                <td class="label">DESCUENTOS</td>
                                                <td class="value"><?php echo $albaran['valorar'] !== 'no' ? number_format($albaran['vdto'], 2, ",", ".") : '--'; ?>
                                                    €
                                                </td>
                                            </tr>
                                            <tr>
                                                <td class="label">BASE IMPONIBLE</td>
                                                <td class="value"><?php echo $albaran['valorar'] !== 'no' ? number_format($albaran['vbase'], 2, ",", ".") : '--'; ?>
                                                    €
                                                </td>
                                            </tr>
                                            <tr>
                                                <td class="label">IVA</td>
                                                <td class="value"><?php echo $albaran['valorar'] !== 'no' ? number_format($albaran['viva'], 2, ",", ".") : '--'; ?>
                                                    €
                                                </td>
                                            </tr>
                                            <tr>
                                                <td class="label total-final">TOTAL</td>
                                                <td class="value total-final"><?php echo $albaran['valorar'] !== 'no' ? number_format($albaran['total'], 2, ",", ".") : '--'; ?>
                                                    €
                                                </td>
                                            </tr>
                                            <?php endif; ?>
                                        </table>
                                    </td>
                                </tr>
                            </table>
                            <div class="legal-text"></div>
                        </div>
                    </td>
                </tr>
            <?php endif; ?>
        </table>
    </div>
<?php endfor; ?>
</body>
</html>
