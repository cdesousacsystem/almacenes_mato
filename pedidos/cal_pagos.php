<?php
require('../includes/conex.php');
require('../includes/funciones.php');

// Get request parameters
$fecha1 = $_REQUEST['fecha1'];
$fecha2 = $_REQUEST['fecha2'];
$fefin2 = $fecha2;
$codigo_proveedor = $_REQUEST['codigo_proveedor'];

// Set filtering criteria
if ($codigo_proveedor != "") {
    $criterio = " and codigo_proveedor='$codigo_proveedor' ";
} else {
    $criterio = "";
}

// Handle single date case
if ($fecha1 == $fecha2) {
    $fecha2 = "";
}

$feini = $fecha1;
$fefin = $fecha2;

// Convert dates to numbers for calculations
$inicio = str_replace("-", "", formatearFechaDmy($fecha1));
$fin = str_replace("-", "", formatearFechaDmy($fecha2));
?>

<!-- Main Calendar Table -->
<table align='center' class="tabledet">
    <tr>
        <td></td>
        <?php
        // Generate day headers
        for ($i = 1; $i < 32; $i++) {
            echo "<td align='center' bgcolor='grey'>" . str_pad($i, 2, "0", STR_PAD_LEFT) . "</td>";
        }
        ?>
    </tr>
    <tr>
        <?php
        $fechas = dates_inbetween($feini, $fefin);
        $dia = 1;
        $ftemp = explode("-", $feini);

        echo "</tr><tr>";
        echo "<td bgcolor='white'>" . nombre_mes($ftemp[1]) . "</td>";

        // Add empty cells for days before the start date
        for ($i = 0; $i < $ftemp[2] - 1; $i++) {
            echo "<td>
                <label style='background-color:#cecece;'>&nbsp;&nbsp;</label>
                <br><label style='background-color:#cecece;'>&nbsp;&nbsp;</label>
                <br><label style='background-color:#cecece;'>&nbsp;&nbsp;</label>
            </td>";
        }

        $hoy = date("Y-m-d");
        $valr = 0;
        $valnr = 0;
        $valre = 0;
        $tvalr = 0;
        $tvalnr = 0;
        $tvalre = 0;
        $tnumr = 0;
        $tnumnr = 0;
        $tnumre = 0;

        foreach ($fechas as $fechas2) {
            // Payment query 1
            $sql1 = "SELECT * FROM pagos_facturas_proveedor WHERE fecha_pago_1 = '$fechas2' $criterio";
            $result1 = mysqli_query($conex, $sql1);

            $numr1 = 0;
            $numnr1 = 0;
            $numre1 = 0;
            $valr1 = 0;
            $valnr1 = 0;
            $valre1 = 0;
            $textor1 = "";
            $textonr1 = "";
            $textore1 = "";

            while ($filas1 = mysqli_fetch_array($result1)) {
                if ($filas1['pago1'] != "" && $filas1['pago1'] != "0000-00-00") {
                    $textor1 .= "<table border='1'>
                        <tr>
                            <td>Factura " . $filas1['numero_factura'] . "</td>
                            <td>Valor " . $filas1['valor_pago_1'] . "</td>
                            <td align='right'>Pago 01</td>
                        </tr>
                    </table>";
                    $valr1 = $valr1 + $filas1['valor_pago_1'];
                    $numr1++;
                } else {
                    if ($filas1['fecha_pago_1'] >= $hoy) {
                        $textonr1 .= "<table border='1'>
                            <tr>
                                <td>Factura " . $filas1['numero_factura'] . "</td>
                                <td>Valor " . $filas1['valor_pago_1'] . "</td>
                                <td align='right'>Pago 01</td>
                            </tr>
                        </table>";
                        $valnr1 = $valnr1 + $filas1['valor_pago_1'];
                        $numnr1++;
                    } else {
                        $textore1 .= "<table border='1'>
                            <tr>
                                <td>Factura " . $filas1['numero_factura'] . "</td>
                                <td>Valor " . $filas1['valor_pago_1'] . "</td>
                                <td align='right'>Pago 01</td>
                            </tr>
                        </table>";
                        $valre1 = $valre1 + $filas1['valor_pago_1'];
                        $numre1++;
                    }
                }
            }

            // Payment query 2
            $sql2 = "SELECT * FROM pagos_facturas_proveedor WHERE fecha_pago_2 = '$fechas2' $criterio";
            $result2 = mysqli_query($conex, $sql2);

            $numr2 = 0;
            $numnr2 = 0;
            $numre2 = 0;
            $valr2 = 0;
            $valnr2 = 0;
            $valre2 = 0;
            $textor2 = "";
            $textonr2 = "";
            $textore2 = "";

            while ($filas2 = mysqli_fetch_array($result2)) {
                if ($filas2['pago2'] != "" && $filas2['pago2'] != "0000-00-00") {
                    $textor2 .= "<table border='1'>
                        <tr>
                            <td>Factura " . $filas2['numero_factura'] . "</td>
                            <td>Valor " . $filas2['valor_pago_2'] . "</td>
                            <td align='right'>Pago 02</td>
                        </tr>
                    </table>";
                    $valr2 = $valr2 + $filas2['valor_pago_2'];
                    $numr2++;
                } else {
                    if ($filas2['fecha_pago_2'] >= $hoy) {
                        $textonr2 .= "<table border='1'>
                            <tr>
                                <td>Factura " . $filas2['numero_factura'] . "</td>
                                <td>Valor " . $filas2['valor_pago_2'] . "</td>
                                <td align='right'>Pago 02</td>
                            </tr>
                        </table>";
                        $valnr2 = $valnr2 + $filas2['valor_pago_2'];
                        $numnr2++;
                    } else {
                        $textore2 .= "<table border='1'>
                            <tr>
                                <td>Factura " . $filas2['numero_factura'] . "</td>
                                <td>Valor " . $filas2['valor_pago_2'] . "</td>
                                <td align='right'>Pago 02</td>
                            </tr>
                        </table>";
                        $valre2 = $valre2 + $filas2['valor_pago_2'];
                        $numre2++;
                    }
                }
            }

            // Payment query 3
            $sql3 = "SELECT * FROM pagos_facturas_proveedor WHERE fecha_pago_3 = '$fechas2' $criterio";
            $result3 = mysqli_query($conex, $sql3);

            $numr3 = 0;
            $numnr3 = 0;
            $numre3 = 0;
            $valr3 = 0;
            $valnr3 = 0;
            $valre3 = 0;
            $textor3 = "";
            $textonr3 = "";
            $textore3 = "";

            while ($filas3 = mysqli_fetch_array($result3)) {
                if ($filas3['pago3'] != "" && $filas3['pago3'] != "0000-00-00") {
                    $textor3 .= "<table border='1'>
                        <tr>
                            <td>Factura " . $filas3['numero_factura'] . "</td>
                            <td>Valor " . $filas3['valor_pago_3'] . "</td>
                            <td align='right'>Pago 03</td>
                        </tr>
                    </table>";
                    $valr3 = $valr3 + $filas3['valor_pago_3'];
                    $numr3++;
                } else {
                    if ($filas3['fecha_pago_3'] >= $hoy) {
                        $textonr3 .= "<table border='1'>
                            <tr>
                                <td>Factura " . $filas3['numero_factura'] . "</td>
                                <td>Valor " . $filas3['valor_pago_3'] . "</td>
                                <td align='right'>Pago 03</td>
                            </tr>
                        </table>";
                        $valnr3 = $valnr3 + $filas3['valor_pago_3'];
                        $numnr3++;
                    } else {
                        $textore3 .= "<table border='1'>
                            <tr>
                                <td>Factura " . $filas3['numero_factura'] . "</td>
                                <td>Valor " . $filas3['valor_pago_3'] . "</td>
                                <td align='right'>Pago 03</td>
                            </tr>
                        </table>";
                        $valre3 = $valre3 + $filas3['valor_pago_3'];
                        $numre3++;
                    }
                }
            }

            // Payment query 4
            $sql4 = "SELECT * FROM pagos_facturas_proveedor WHERE fecha_pago_4 = '$fechas2' $criterio";
            $result4 = mysqli_query($conex, $sql4);

            $numr4 = 0;
            $numnr4 = 0;
            $numre4 = 0;
            $valr4 = 0;
            $valnr4 = 0;
            $valre4 = 0;
            $textor4 = "";
            $textonr4 = "";
            $textore4 = "";

            while ($filas4 = mysqli_fetch_array($result4)) {
                if ($filas4['pago4'] != "" && $filas4['pago4'] != "0000-00-00") {
                    $textor4 .= "<table border='1'>
                        <tr>
                            <td>Factura " . $filas4['numero_factura'] . "</td>
                            <td>Valor " . $filas4['valor_pago_4'] . "</td>
                            <td align='right'>Pago 04</td>
                        </tr>
                    </table>";
                    $valr4 = $valr4 + $filas4['valor_pago_4'];
                    $numr4++;
                } else {
                    if ($filas4['fecha_pago_4'] >= $hoy) {
                        $textonr4 .= "<table border='1'>
                            <tr>
                                <td>Factura " . $filas4['numero_factura'] . "</td>
                                <td>Valor " . $filas4['valor_pago_4'] . "</td>
                                <td align='right'>Pago 04</td>
                            </tr>
                        </table>";
                        $valnr4 = $valnr4 + $filas4['valor_pago_4'];
                        $numnr4++;
                    } else {
                        $textore4 .= "<table border='1'>
                            <tr>
                                <td>Factura " . $filas4['numero_factura'] . "</td>
                                <td>Valor " . $filas4['valor_pago_4'] . "</td>
                                <td align='right'>Pago 04</td>
                            </tr>
                        </table>";
                        $valre4 = $valre4 + $filas4['valor_pago_4'];
                        $numre4++;
                    }
                }
            }

            // Payment query 5
            $sql5 = "SELECT * FROM pagos_facturas_proveedor WHERE fecha_pago_5 = '$fechas2' $criterio";
            $result5 = mysqli_query($conex, $sql5);

            $numr5 = 0;
            $numnr5 = 0;
            $numre5 = 0;
            $valr5 = 0;
            $valnr5 = 0;
            $valre5 = 0;
            $textor5 = "";
            $textonr5 = "";
            $textore5 = "";

            while ($filas5 = mysqli_fetch_array($result5)) {
                if ($filas5['pago5'] != "" && $filas5['pago5'] != "0000-00-00") {
                    $textor5 .= "<table border='1'>
                        <tr>
                            <td>Factura " . $filas5['numero_factura'] . "</td>
                            <td>Valor " . $filas5['valor_pago_5'] . "</td>
                            <td align='right'>Pago 05</td>
                        </tr>
                    </table>";
                    $valr5 = $valr5 + $filas5['valor_pago_5'];
                    $numr5++;
                } else {
                    if ($filas5['fecha_pago_5'] >= $hoy) {
                        $textonr5 .= "<table border='1'>
                            <tr>
                                <td>Factura " . $filas5['numero_factura'] . "</td>
                                <td>Valor " . $filas5['valor_pago_5'] . "</td>
                                <td align='right'>Pago 05</td>
                            </tr>
                        </table>";
                        $valnr5 = $valnr5 + $filas5['valor_pago_5'];
                        $numnr5++;
                    } else {
                        $textore5 .= "<table border='1'>
                            <tr>
                                <td>Factura " . $filas5['numero_factura'] . "</td>
                                <td>Valor " . $filas5['valor_pago_5'] . "</td>
                                <td align='right'>Pago 05</td>
                            </tr>
                        </table>";
                        $valre5 = $valre5 + $filas5['valor_pago_5'];
                        $numre5++;
                    }
                }
            }

            // Payment query 6
            $sql6 = "SELECT * FROM pagos_facturas_proveedor WHERE fecha_pago_6 = '$fechas2' $criterio";
            $result6 = mysqli_query($conex, $sql6);

            $numr6 = 0;
            $numnr6 = 0;
            $numre6 = 0;
            $valr6 = 0;
            $valnr6 = 0;
            $valre6 = 0;
            $textor6 = "";
            $textonr6 = "";
            $textore6 = "";

            while ($filas6 = mysqli_fetch_array($result6)) {
                if ($filas6['pago6'] != "" && $filas6['pago6'] != "0000-00-00") {
                    $textor6 .= "<table border='1'>
                        <tr>
                            <td>Factura " . $filas6['numero_factura'] . "</td>
                            <td>Valor " . $filas6['valor_pago_6'] . "</td>
                            <td align='right'>Pago 06</td>
                        </tr>
                    </table>";
                    $valr6 = $valr6 + $filas6['valor_pago_6'];
                    $numr6++;
                } else {
                    if ($filas6['fecha_pago_6'] >= $hoy) {
                        $textonr6 .= "<table border='1'>
                            <tr>
                                <td>Factura " . $filas6['numero_factura'] . "</td>
                                <td>Valor " . $filas6['valor_pago_6'] . "</td>
                                <td align='right'>Pago 06</td>
                            </tr>
                        </table>";
                        $valnr6 = $valnr6 + $filas6['valor_pago_6'];
                        $numnr6++;
                    } else {
                        $textore6 .= "<table border='1'>
                            <tr>
                                <td>Factura " . $filas6['numero_factura'] . "</td>
                                <td>Valor " . $filas6['valor_pago_6'] . "</td>
                                <td align='right'>Pago 06</td>
                            </tr>
                        </table>";
                        $valre6 = $valre6 + $filas6['valor_pago_6'];
                        $numre6++;
                    }
                }
            }

            // Combine all payment data
            $textor = $textor1 . $textor2 . $textor3 . $textor4 . $textor5 . $textor6;
            $textonr = $textonr1 . $textonr2 . $textonr3 . $textonr4 . $textonr5 . $textonr6;
            $textore = $textore1 . $textore2 . $textore3 . $textore4 . $textore5 . $textore6;

            $valr = $valr1 + $valr2 + $valr3 + $valr4 + $valr5 + $valr6;
            $valnr = $valnr1 + $valnr2 + $valnr3 + $valnr4 + $valnr5 + $valnr6;
            $valre = $valre1 + $valre2 + $valre3 + $valre4 + $valre5 + $valre6;

            $numr = $numr1 + $numr2 + $numr3 + $numr4 + $numr5 + $numr6;
            $numnr = $numnr1 + $numnr2 + $numnr3 + $numnr4 + $numnr5 + $numnr6;
            $numre = $numre1 + $numre2 + $numre3 + $numre4 + $numre5 + $numre6;

            // Update totals
            $tvalr += $valr;
            $tvalnr += $valnr;
            $tvalre += $valre;
            $tnumr += $numr;
            $tnumnr += $numnr;
            $tnumre += $numre;

            // Format values for display
            $valr_display = number_format($valr, 2, ",", ".");
            $valnr_display = number_format($valnr, 2, ",", ".");
            $valre_display = number_format($valre, 2, ",", ".");

            $mes = $ftemp[0] . $ftemp[1];
            $ftemp = explode("-", $fechas2);
            $mes2 = $ftemp[0] . $ftemp[1];
            $iini = $ftemp[1] . "01";
            $ifin = $ftemp[1] . "32";

            // Set display properties based on payment status
            if ($numr == 0) {
                $bg1 = "#cecece";
                $nonr = "**";
                $numr_display = "&nbsp;&nbsp;";
                $valr_display = "&nbsp;";
            } else {
                $bg1 = "#198754";
                $nonr = "";
                $numr_display = $numr;
            }

            if ($numnr == 0) {
                $bg2 = "#cecece";
                $nonnr = "**";
                $numnr_display = "&nbsp;&nbsp;";
                $valnr_display = "&nbsp;";
            } else {
                $bg2 = "#ffc107";
                $nonnr = "";
                $numnr_display = $numnr;
            }

            if ($numre == 0) {
                $bg3 = "#cecece";
                $nonre = "**";
                $numre_display = "&nbsp;&nbsp;";
                $valre_display = "&nbsp;";
            } else {
                $bg3 = "#dc3545";
                $nonre = "";
                $numre_display = $numre;
            }

            // Display calendar cell
            if ($mes == $mes2) {
                for ($i = $iini; $i < $ifin; $i++) {
                    if (($ftemp[1] . $ftemp[2]) == $i) {
                        echo "<td align='center'>
                            <a class=$nonr'info' style='background-color:$bg1; display:block; padding:2px; margin-bottom:2px;' 
                               onclick=\"$nonr popcentro('pedidos/ver_pagos_detalles.php?fecha=$fechas2&codigo_proveedor=$codigo_proveedor','mimi','1150','950','scrollbars=yes');\">
                                $valr_display<span>$textor</span>
                            </a>
                            <a class=$nonnr'info' style='background-color:$bg2; display:block; padding:2px; margin-bottom:2px;' 
                               onclick=\"$nonnr popcentro('pedidos/ver_pagos_detalles.php?fecha=$fechas2&codigo_proveedor=$codigo_proveedor','mimi','1150','950','scrollbars=yes');\">
                                $valnr_display<span>$textonr</span>
                            </a>
                            <a class=$nonre'info' style='background-color:$bg3; display:block; padding:2px;' 
                               onclick=\"$nonre popcentro('pedidos/ver_pagos_detalles.php?fecha=$fechas2&codigo_proveedor=$codigo_proveedor','mimi','1150','950','scrollbars=yes');\">
                                $valre_display<span>$textore</span>
                            </a>
                        </td>";
                    }
                }
            } else {
                $dia = 1;
                echo "</tr><tr>
                    <td bgcolor='white'>" . nombre_mes($ftemp[1]) . "</td>
                    <td align='center'>
                        <a class=$nonr'info' style='background-color:$bg1; display:block; padding:2px; margin-bottom:2px;' 
                           onclick=\"$nonr popcentro('pedidos/ver_pagos_detalles.php?fecha=$fechas2&codigo_proveedor=$codigo_proveedor','mimi','1150','950','scrollbars=yes');\">
                            $valr_display<span>$textor</span>
                        </a>
                        <a class=$nonnr'info' style='background-color:$bg2; display:block; padding:2px; margin-bottom:2px;' 
                           onclick=\"$nonnr popcentro('pedidos/ver_pagos_detalles.php?fecha=$fechas2&codigo_proveedor=$codigo_proveedor','mimi','1150','950','scrollbars=yes');\">
                            $valnr_display<span>$textonr</span>
                        </a>
                        <a class=$nonre'info' style='background-color:$bg3; display:block; padding:2px;' 
                           onclick=\"$nonre popcentro('pedidos/ver_pagos_detalles.php?fecha=$fechas2&codigo_proveedor=$codigo_proveedor','mimi','1150','950','scrollbars=yes');\">
                            $valre_display<span>$textore</span>
                        </a>
                    </td>";
            }
        }
        ?>
    </tr>
</table>

<!-- Summary Section -->
<div class="col-md-4 offset-4 mt-1">
    <div class="bg-success p-2" style="border-radius: 5px 5px 0 0; color: white; font-weight: bold;">
        Pagados: <?php echo $tnumr; ?> total: <?php echo number_format($tvalr, 2, ",", "."); ?>
    </div>
    <div class="bg-warning p-2" style="color: #212529; font-weight: bold;">
        A pagar: <?php echo $tnumnr; ?> total: <?php echo number_format($tvalnr, 2, ",", "."); ?>
    </div>
    <div class="bg-danger p-2" style="color: white; font-weight: bold;">
        Con retraso: <?php echo $tnumre; ?> total: <?php echo number_format($tvalre, 2, ",", "."); ?>
    </div>
    <div class="bg-light p-2" style="border-radius: 0 0 5px 5px; display: flex; justify-content: center;">
        <button type="button" class="btn btn-primary"
                onclick="popcentro('pedidos/ver_pagos_detalles.php?fecha=<?php echo $feini; ?>&fecha2=<?php echo $fefin2; ?>&codigo_proveedor=<?php echo $codigo_proveedor; ?>','mimi','1150','950','scrollbars=yes');">
            Imprimir listado
        </button>
    </div>
</div>

<!-- Popup Function -->
<script>
    function popcentro(url, nome, wi, he, settings) {
        var w, h, left, top;
        w = screen.width;
        h = screen.height;
        left = (w - wi) / 2;
        top = (h - he) / 2;
        settings += ",width=" + wi + ",height=" + he + ", left=" + left + ", top=" + top;
        window.open(url, nome, settings);
    }
</script>

<!-- Additional CSS for better appearance -->
<style>
    .tabledet {
        border-collapse: collapse;
        width: 100%;
        margin-bottom: 20px;
        table-layout: fixed;
    }

    .tabledet td {
        border: 1px solid #dee2e6;
        padding: 4px;
        vertical-align: top;
    }

    .tabledet tr:first-child td {
        background-color: #f8f9fa;
        font-weight: bold;
        text-align: center;
    }

    a.info {
        position: relative;
        text-decoration: none;
        color: #212529;
        display: block;
        text-align: center;
        border-radius: 3px;
    }

    a.info span {
        display: none;
        position: absolute;
        top: 20px;
        left: 0;
        z-index: 100;
        background-color: #fff;
        padding: 5px;
        border: 1px solid #ccc;
        border-radius: 5px;
        box-shadow: 0 0 10px rgba(0,0,0,0.1);
        min-width: 200px;
        text-align: left;
    }

    a.info:hover span {
        display: block;
    }

    .btn-primary {
        background-color: #0d6efd;
        border-color: #0d6efd;
        color: white;
        padding: 6px 12px;
        border-radius: 4px;
        cursor: pointer;
        font-weight: 400;
        text-align: center;
        border: 1px solid transparent;
        font-size: 1rem;
        line-height: 1.5;
    }

    .btn-primary:hover {
        background-color: #0b5ed7;
        border-color: #0a58ca;
    }
</style>