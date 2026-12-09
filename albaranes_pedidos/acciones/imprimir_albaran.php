<?php
session_start();
require_once('../../includes/conex.php');
require_once('../../includes/funciones.php');
$id_albaran = $_REQUEST['id_albaran'];

$sql = "SELECT * FROM albaranes_pedidos WHERE id = $id_albaran";
$result = mysqli_query($conex, $sql);
$albaran = mysqli_fetch_assoc($result);
$codigo_proveedor = $albaran['codigo_proveedor'];

$sql = "SELECT * FROM albaranes_pedidos_det WHERE id_albaran_pedido = $id_albaran ORDER BY id_albaranp_det ASC";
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

$sqlprov = "select * from proveedores where id = '" . $codigo_proveedor . "' limit 1";
$resprov = mysqli_query($conex, $sqlprov);
$filaprov = mysqli_fetch_array($resprov);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Albarán de proveedor</title>
    <style>
        body {
            font-family: 'Oswald', Arial, sans-serif;
            background: #fff;
            font-size: 12px;
            margin: 0;
            padding: 0;
        }
        table { border-collapse: collapse; width: 100%; }
        .header-table td { vertical-align: top; }
        .logo { width: 300px; }
        .company-info { width: 42%; padding: 6px 10px 0 18px; }
        .company-name { font-size: 23px; font-weight: bold; line-height: 1.15; margin-bottom: 6px; }
        .company-details { font-size: 15px; line-height: 1.35; }
        .separator { height: 2px; background: #000; margin: 8px 0; }
        .client-table, .invoice-table, .transport-table, .items-table, .totals-table, .payment-table { margin-bottom: 8px; }
        .client-table td { font-size: 12px; padding: 2px 4px; }
        .invoice-table th, .invoice-table td { font-size: 11px; padding: 2px 4px; border: 1px solid #ddd;border-left: 0; border-right: 0; text-align: center; }
        .invoice-table th { background: #000; color: #fff; }
        .transport-table th, .transport-table td { font-size: 11px; padding: 3px 4px; border: 1px solid #ddd; border-left: 0; border-right: 0; text-align: center; }
        .transport-table th { background: #000; color: #fff; }
        .items-table th, .items-table td { font-size: 11px; padding:3px 4px; border: 0; border-left: 0; border-right: 0; }
        .items-table th { background: #000; color: #fff; }
        .items-table { border-bottom: 1px solid #000; }
        .totals-table td { font-size: 12px; padding: 2px 4px; }
        .totals-table .label { text-align: left; }
        .totals-table .value { text-align: right; }
        .totals-table .total-final { background: #000; color: #fff; font-weight: bold; }
        .payment-table th, .payment-table td { font-size: 11px; padding: 2px 4px; border: 1px solid #ddd; border-left: 0; border-right: 0; }
        .payment-table th { background: #000; color: #fff; }
        .legal-text { font-size: 9px; color: #000; margin-top: 8px; text-align: justify; }
        .qr-img { width: 60px; }
        .firma-header { background: #000; color: #fff; font-size: 11px; font-weight: bold; padding: 2px 4px; }
        .page-break { page-break-after: always; }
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
                <img src="../../img/logo_empresa.png" class="logo" alt="C-System Logo">
            </td>
            <td class="company-info">
                <div class="company-name">PINTURAS MAYO S.L.</div>
                <div class="company-details">
                    B10200459<br>
                    C/OCEANO ATLANTICO,Nº6<br>
                    1005 - Cáceres - Cáceres<br>
                    Teléfonos. 636723006<br>
                </div>
            </td>
            <td style="width:70px; text-align:center;">
                <!-- Sin QR ni id_Verifactu en pedidos -->
            </td>
        </tr>
    </table>
    <div class="separator"></div>
    <!-- CLIENTE -->
    <table class="client-table">
        <tr>
            <td><b>NOMBRE FISCAL:</b> <?php echo $filaprov['nombre_fiscal']; ?></td>
            <td><b>POBLACIÓN:</b> <?php echo $filaprov['poblacion']; ?></td>
        </tr>
        <tr>
            <td><b>DIRECCIÓN:</b> <?php echo $filaprov['direccion']; ?></td>
            <td><b>CP:</b> <?php echo $filaprov['cp']; ?></td>
        </tr>
    </table>
    <!-- DATOS PEDIDO -->
    <table class="invoice-table">
        <tr>
            <th>FECHA</th>
            <th>Nº ALBARÁN</th>
            <th>PROVEEDOR</th>
            <th>NIF/CIF</th>
            <th>TELÉFONO</th>
            <th>PÁGINA</th>
        </tr>
        <tr>
            <td><?php echo formatearFechaDmy($albaran['fecha']); ?></td>
            <td><?php echo $albaran['numero_albaran']; ?></td>
            <td><?php echo $filaprov['numero_proveedor']; ?></td>
            <td><?php echo $filaprov['cif']; ?></td>
            <td><?php echo $filaprov['telefono1'] . (empty($filaprov['telefono2']) ? '' : ' / ' . $filaprov['telefono2']); ?></td>
            <td><?php echo ($page_num + 1) . '/' . $num_pages; ?></td>
        </tr>
    </table>
    <!-- ITEMS -->
    <table class="items-table">
        <tr>
            <th style="width:50%;">DESCRIPCIÓN</th>
            <th style="width:10%;">P.UNIDAD</th>
            <th style="width:10%;">CANT</th>
            <th style="width:10%;">IVA%</th>
            <th style="width:10%;">DTO%</th>
            <th style="width:10%;">IMPORTE S/IVA</th>
        </tr>
        <?php
        foreach ($current_page_details as $detalle) {
            ?>
            <tr>
                <td style="text-align:center;"><?php echo $detalle['descripcion']; ?></td>
                <td style="text-align:center;"><?php echo number_format($detalle['precio_uni'], 2, ",", "."); ?></td>
                <td style="text-align:center;"><?php echo $detalle['cantidad']; ?></td>
                <td style="text-align:center;">21%</td>
                <td style="text-align:center;"><?php echo number_format($detalle['dto'], 2, ",", "."); ?></td>
                <td style="text-align:right;"><?php echo number_format($detalle['importe'], 2, ",", "."); ?></td>
            </tr>
            <?php
        }
        ?>
    </table>
    <?php if (!$is_last_page): ?>
        <h3>Continua en la página <?php echo $current_page + 2; ?></h3>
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
                                <td colspan="2" class="firma-header">FIRMA PROVEEDOR:</td>
                            </tr>
                        </table>
                    </td>
                    <td style="width:50%; vertical-align:top;">
                        <table style="width:100%;">
                            <?php
                            $base_imponible = $albaran['total_albaran'] / 1.21;
                            $iva = $albaran['total_albaran'] - $base_imponible;
                            ?>
                            <tr>
                                <td class="label">BASE IMPONIBLE</td>
                                <td class="value"><?php echo number_format($base_imponible, 2, ",", "."); ?> €</td>
                            </tr>
                            <tr>
                                <td class="label">IVA</td>
                                <td class="value"><?php echo number_format($iva, 2, ",", "."); ?> €</td>
                            </tr>
                            <tr>
                                <td class="label total-final">TOTAL</td>
                                <td class="value total-final"><?php echo number_format($albaran['total_albaran'], 2, ",", "."); ?> €</td>
                            </tr>
                        </table>
                    </td>
                </tr>
            </table>
            <!-- LEGAL -->
            <div class="legal-text">
            </div>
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
