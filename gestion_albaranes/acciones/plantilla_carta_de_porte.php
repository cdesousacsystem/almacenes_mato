<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Carta de Porte de Mercancías Peligrosas</title>
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: Arial, Helvetica, sans-serif;
            color: #000;
            font-size: 10px;
        }

        .document {
            background: #fff;
            max-width: 800px;
            margin: 0 auto;
            padding: 24px;
        }

        .doc-title {
            text-align: center;
            font-size: 13px;
            font-weight: bold;
            margin-bottom: 16px;
        }

        table {
            border-collapse: collapse;
            width: 100%;
        }

        .bordered,
        .bordered td,
        .bordered th {
            border: 1px solid #000;
        }

        .bordered td,
        .bordered th {
            padding: 4px 6px;
            vertical-align: top;
        }

        .section-label {
            font-weight: bold;
        }

        .field-row {
            height: 22px;
        }

        /* Header boxes (Expedidor / Cargador / Destinatario) */
        .header-grid {
            display: flex;
            gap: 12px;
            margin-bottom: 12px;
        }

        .header-grid .box {
            flex: 1;
            border: 1px solid #000;
        }

        .header-grid .box .title {
            font-weight: bold;
            padding: 4px 6px;
            border-bottom: 1px solid #000;
        }

        .header-grid .box .line {
            padding: 4px 6px;
            border-bottom: 1px solid #000;
            min-height: 22px;
        }

        .header-grid .box .line:last-child {
            border-bottom: none;
        }

        .split-line {
            display: flex;
        }

        .split-line > div {
            flex: 1;
        }

        .split-line > div + div {
            border-left: 1px solid #000;
        }

        /* Transportista */
        .transportista {
            margin-bottom: 16px;
        }

        /* Goods table */
        .goods-table {
            margin-bottom: 16px;
        }

        .goods-table th {
            text-align: center;
            font-weight: bold;
            vertical-align: middle;
        }

        .goods-note {
            font-style: italic;
            font-size: 9px;
            padding: 4px 6px;
        }

        .category-header {
            font-weight: bold;
            font-size: 9px;
            background: #e5e7eb;
        }

        .cell-center {
            text-align: center;
            vertical-align: middle;
            font-size: 13px;
            line-height: 1.2;
            font-weight: bold;
        }

        .designation-cell {
            min-height: 60px;
            height: 60px;
            font-size: 13px;
            line-height: 1.2;
        }

        .total-row td {
            text-align: right;
            font-size: 11px;
        }

        .total-label {
            text-align: right;
            font-weight: normal;
        }

        /* 1.1.3.6 limits section - toggleable */
        #limites-1136 {
            display: flex;
            align-items: center;
            justify-content: space-between;
            border: 1px solid #000;
            margin-bottom: 16px;
            padding: 0;
        }

        #limites-1136 .limit-text {
            flex: 1;
            text-align: center;
            font-weight: bold;
            font-size: 12px;
            padding: 12px;
        }

        #limites-1136 .limit-value {
            width: 90px;
            border-left: 1px solid #000;
            min-height: 50px;
            align-self: stretch;
        }

        /* Declarations */
        .declaration {
            margin-bottom: 16px;
            font-size: 9px;
            line-height: 1.4;
        }

        .declaration-next-page {
            break-before: page;
            page-break-before: always;
        }

        .goods-table tr {
            break-inside: avoid;
            page-break-inside: avoid;
        }

        .declaration .label {
            font-weight: bold;
            margin-bottom: 4px;
        }

        .declaration p {
            margin-bottom: 8px;
        }

        .declaration ol {
            padding-left: 24px;
        }

        .declaration ol li {
            margin-bottom: 6px;
        }

        /* Footer / signatures */
        .footer-dates td {
            height: 24px;
        }

        .signature-cell {
            text-align: center;
            font-weight: bold;
            height: 90px;
            vertical-align: top;
            padding-top: 6px;
        }

        /* Multiplier column (X / 50, X / 3, X / 1) - small and centered */
        .multiplier-cell {
            text-align: center;
            vertical-align: middle;
            font-size: 18px;
            line-height: 1.2;
            font-weight: bold;
        }

        /* CANTIDAD 1.1.3.6.3 column - big bold numbers like in the picture */
        .cantidad-1136-cell {
            text-align: center;
            vertical-align: middle;
            font-size: 20px;
            font-weight: bold;
        }
    </style>
</head>
<body>

<?php
function normalizarNumero($valor): float
{
    if (is_int($valor) || is_float($valor)) {
        return (float) $valor;
    }

    $valor = trim((string) $valor);

    if ($valor === '') {
        return 0.0;
    }

    $valor = preg_replace('/[^0-9,.-]/', '', $valor);

    if (strpos($valor, ',') !== false && strpos($valor, '.') !== false) {
        if (strrpos($valor, ',') > strrpos($valor, '.')) {
            $valor = str_replace('.', '', $valor);
            $valor = str_replace(',', '.', $valor);
        } else {
            $valor = str_replace(',', '', $valor);
        }
    } else {
        $valor = str_replace(',', '.', $valor);
    }

    return is_numeric($valor) ? (float) $valor : 0.0;
}

$total_registros_carta_porte = count($articulos_categoria_1) + count($articulos_categoria_2) + count($articulos_categoria_3);
$clase_salto_declaration = $total_registros_carta_porte > 3 ? ' declaration-next-page' : '';
?>

<div class="document">
    <h1 class="doc-title">CARTA DE PORTE DE MERCANCÍAS PELIGROSAS</h1>

    <!-- EXPEDIDOR / CARGADOR / DESTINATARIO -->
    <div class="header-grid">
        <div class="box">
            <div class="title">EXPEDIDOR: <?= $expedidor_nombre ?? ''; ?></div>
            <div class="line">N.I.F.: <?= $expedidor_nif ?? ''; ?></div>
            <div class="line">Dirección: <?= $expedidor_direccion ?? ''; ?></div>
            <div class="line split-line">
                <div style="padding:0 6px;">C.P. <?= $expedidor_cp ?? ''; ?></div>
                <div style="padding:0 6px;">Ciudad: <?= $expedidor_ciudad ?? ''; ?></div>
            </div>
            <div class="line split-line">
                <div style="padding:0 6px;">Provincia: <?= $expedidor_provincia ?? ''; ?></div>
                <div style="padding:0 6px;">Tlf: <?= $expedidor_telefono ?? ''; ?></div>
            </div>
        </div>

        <div class="box">
            <div class="title">CARGADOR: <?= $expedidor_nombre ?? ''; ?></div>
            <div class="line">N.I.F.: <?= $expedidor_nif ?? ''; ?></div>
            <div class="line">Dirección: <?= $expedidor_direccion ?? ''; ?></div>
            <div class="line split-line">
                <div style="padding:0 6px;">C.P. <?= $expedidor_cp ?? ''; ?></div>
                <div style="padding:0 6px;">Ciudad: <?= $expedidor_ciudad ?? ''; ?></div>
            </div>
            <div class="line split-line">
                <div style="padding:0 6px;">Provincia: <?= $expedidor_provincia ?? ''; ?></div>
                <div style="padding:0 6px;">Tlf: <?= $expedidor_telefono ?? ''; ?></div>
            </div>
        </div>

        <div class="box">
            <div class="title">DESTINATARIO: <?= $cliente_nombre ?? ''; ?></div>
            <div class="line">N.I.F.: <?= $cliente_nif ?? ''; ?></div>
            <div class="line">Dirección: <?= $cliente_direccion ?? ''; ?></div>
            <div class="line split-line">
                <div style="padding:0 6px;">C.P <?= $cliente_cp ?? ''; ?></div>
                <div style="padding:0 6px;">Ciudad: <?= $cliente_ciudad ?? ''; ?></div>
            </div>
            <div class="line split-line">
                <div style="padding:0 6px;">Provincia: <?= $cliente_provincia ?? ''; ?></div>
                <div style="padding:0 6px;">Tlf: <?= $cliente_telefono ?? ''; ?></div>
            </div>
        </div>
    </div>

    <!-- TRANSPORTISTA -->
    <table class="bordered transportista">
        <tr>
            <td colspan="2" class="section-label" style="width:50%;">TRANSPORTISTA: <?= htmlspecialchars($transportista_nombre ?? ''); ?></td>
            <td colspan="3" class="section-label">MATRÍCULA/S: <?= htmlspecialchars($transportista_matricula ?? ''); ?></td>
        </tr>
        <tr class="field-row">
            <td style="width:15%;">Dirección</td>
            <td style="width:35%;"></td>
            <td style="width:15%;">C.P.</td>
            <td style="width:20%;"></td>
            <td style="width:15%;" rowspan="2"><span>NIF</span></td>
        </tr>
        <tr class="field-row">
            <td>Ciudad</td>
            <td></td>
            <td colspan="2"></td>
        </tr>
    </table>

    <!-- GOODS TABLE -->
    <table class="bordered goods-table">
        <tr>
            <td colspan="6" class="goods-note">
                (Sólo se transportan aquellas materias en las que se indica número de bultos y cantidad)
            </td>
        </tr>
        <tr>
            <th style="width:37%;">DESIGNACIÓN ADR</th>
            <th style="width:10%;">Nº BULTOS</th>
            <th style="width:20%;">TIPO BULTOS</th>
            <th style="width:16%;">CANTIDAD kilos/ litros</th>
            <th style="width:5%;"></th>
            <th style="width:12%;">CANTIDAD 1.1.3.6.3</th>
        </tr>

        <!-- Categoría de transporte 1 -->
        <tr>
            <td colspan="6" class="category-header">Categoría de transporte 1</td>
        </tr>
        <?php
        $total_peso_categoria_1 = 0;
        $total_peso_calculado_categoria_1 = 0;
        foreach ($articulos_categoria_1 as $articulo) {
            echo '<tr>';
            echo '<td class="designation-cell">' . $articulo['descripcion'] . '</td>';
            echo '<td class="cell-center">' . $articulo['n_bultos'] . '</td>';
            echo '<td class="cell-center">' . $articulo['tipo_bultos'] . '</td>';
            echo '<td class="cell-center">' . $articulo['peso'] . '</td>';
            echo '<td class="multiplier-cell">X<br>50</td>';
            echo '<td class="cantidad-1136-cell">' . $articulo['peso_calculado'] . '</td>';
            echo '</tr>';

            $peso = normalizarNumero($articulo['peso'] ?? 0);
            $peso_calculado = normalizarNumero($articulo['peso_calculado'] ?? 0);

            $total_peso_categoria_1 += $peso;
            $total_peso_calculado_categoria_1 += $peso_calculado;
        }
        ?>
        <tr class="total-row">
            <td colspan="3" class="total-label">Total categoría de transporte 1</td>
            <td><b><?= $total_peso_categoria_1; ?></b></td>
            <td></td>
            <td><b><?= $total_peso_calculado_categoria_1; ?></b></td>
        </tr>

        <!-- Categoría de transporte 2 -->
        <tr>
            <td colspan="6" class="category-header">Categoría de transporte 2</td>
        </tr>
        <?php
        $total_peso_categoria_2 = 0;
        $total_peso_calculado_categoria_2 = 0;
        foreach ($articulos_categoria_2 as $articulo) {
            echo '<tr>';
            echo '<td class="designation-cell">' . $articulo['descripcion'] . '</td>';
            echo '<td class="cell-center">' . $articulo['n_bultos'] . '</td>';
            echo '<td class="cell-center">' . $articulo['tipo_bultos'] . '</td>';
            echo '<td class="cell-center">' . $articulo['peso'] . '</td>';
            echo '<td class="multiplier-cell">X<br>3</td>';
            echo '<td class="cantidad-1136-cell">' . $articulo['peso_calculado'] . '</td>';
            echo '</tr>';

            $peso = normalizarNumero($articulo['peso'] ?? 0);
            $peso_calculado = normalizarNumero($articulo['peso_calculado'] ?? 0);

            $total_peso_categoria_2 += $peso;
            $total_peso_calculado_categoria_2 += $peso_calculado;
        }
        ?>
        <tr class="total-row">
            <td colspan="3" class="total-label">Total categoría de transporte 2</td>
            <td><b><?= $total_peso_categoria_2; ?></b></td>
            <td></td>
            <td><b><?= $total_peso_calculado_categoria_2; ?></b></td>
        </tr>

        <!-- Categoría de transporte 3 -->
        <tr>
            <td colspan="6" class="category-header">Categoría de transporte 3</td>
        </tr>
        <?php
        $total_peso_categoria_3 = 0;
        $total_peso_calculado_categoria_3 = 0;
        foreach ($articulos_categoria_3 as $articulo) {
            echo '<tr>';
            echo '<td class="designation-cell">' . $articulo['descripcion'] . '</td>';
            echo '<td class="cell-center">' . $articulo['n_bultos'] . '</td>';
            echo '<td class="cell-center">' . $articulo['tipo_bultos'] . '</td>';
            echo '<td class="cell-center">' . $articulo['peso'] . '</td>';
            echo '<td class="multiplier-cell">X<br>1</td>';
            echo '<td class="cantidad-1136-cell">' . $articulo['peso_calculado'] . '</td>';
            echo '</tr>';

            $peso = normalizarNumero($articulo['peso'] ?? 0);
            $peso_calculado = normalizarNumero($articulo['peso_calculado'] ?? 0);

            $total_peso_categoria_3 += $peso;
            $total_peso_calculado_categoria_3 += $peso_calculado;
        }
        ?>
        <tr class="total-row">
            <td colspan="3" class="total-label">Total categoría de transporte 3</td>
            <td><b><?= $total_peso_categoria_3; ?></b></td>
            <td></td>
            <td><b><?= $total_peso_calculado_categoria_3; ?></b></td>
        </tr>
        <?php
        $total_peso = $total_peso_categoria_1 + $total_peso_categoria_2 + $total_peso_categoria_3;
        $total_peso_calculado = $total_peso_calculado_categoria_1 + $total_peso_calculado_categoria_2 + $total_peso_calculado_categoria_3;
        ?>
        <tr class="total-row">
            <td colspan="3" class="total-label"><strong>TOTAL</strong></td>
            <td><strong><?= $total_peso; ?></strong></td>
            <td></td>
            <td class="cantidad-1136-cell"><?= $total_peso_calculado; ?></td>
        </tr>
    </table>
    <?php if ($total_peso_calculado <= 1000) { ?>
        <!-- 1.1.3.6 LIMITS SECTION (toggleable) -->
        <div id="limites-1136">
            <div class="limit-text">
                TRANSPORTE QUE NO EXCEDE DE LOS TRÁMITES PRESCRITOS EN EL 1.1.3.6
            </div>
        </div>
    <?php } ?>

    <!-- DECLARATIONS -->
    <div class="declaration<?= $clase_salto_declaration; ?>">
        <div class="label">Como Expedidor:</div>
        <p>
            Certifica que esta/s materia/s se admite/n al transporte por carretera y que su estado, acondicionamiento,
            envase/embalaje, y etiquetado están de acuerdo con las disposiciones del ADR, especialmente las establecidas
            en el Real Decreto 97/2014 de 14 de Febrero, y no existe prohibición de embalaje en común.
        </p>

        <div class="label">Como cargador de la mercancía declara:</div>
        <ol>
            <li>
                El vehículo cargado cumple con las condiciones que establece la reglamentación vigente sobre transporte de
                Mercancías Peligrosas por Carretera en vigor y en base a la misma está documentada. Este vehículo no está
                sometido a las exigencias de la sección 9.1.2 del ADR y no tiene que disponer del correspondiente Certificado
                de Aprobación.
            </li>
            <li>
                Haberse efectuado correctamente la carga y estiba de la mercancía de acuerdo con dicha reglamentación.
            </li>
        </ol>
    </div>

    <!-- FOOTER / SIGNATURES -->
    <table class="bordered">
        <tr class="footer-dates">
            <td style="width:25%;"><strong>Fecha de la carga</strong></td>
            <td style="width:25%;"><?= $fecha_carga ?? ''; ?></td>
            <td style="width:25%;"><strong>Localidad de carga</strong></td>
            <td style="width:25%;"><?= $localidad_carga ?? ''; ?></td>
        </tr>
        <tr>
            <td colspan="2"></td>
            <td><strong>Localidad de descarga</strong></td>
            <td><?= $localidad_descarga ?? ''; ?></td>
        </tr>
        <tr>
            <td colspan="2" class="signature-cell">Firma del cargador</td>
            <td colspan="2" class="signature-cell">Firma del conductor</td>
        </tr>
        <tr>
            <td colspan="2" class="field-row"><strong>Nombre</strong></td>
            <td colspan="2" class="field-row"><strong>Nombre</strong></td>
        </tr>
        <tr>
            <td colspan="2" class="field-row"><strong>DNI</strong></td>
            <td colspan="2" class="field-row"><strong>DNI</strong></td>
        </tr>
    </table>
</div>
</body>
</html>
