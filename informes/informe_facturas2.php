<?php
session_start();
require("../includes/conex.php");
require("../includes/funciones.php");
$ttt = rand(); ?>
<HTML>
<HEAD>
    <LINK REL=StyleSheet HREF="../css/sitio.css?<? echo $ttt; ?>" TYPE="text/css" MEDIA=screen>
    <link rel="STYLESHEET" type="text/css" href="../css/sitio.css" media="print">
    <STYLE>
        H1.SaltoDePagina {
            PAGE-BREAK-AFTER: always;
            display: block;
            margin: 0;
            padding: 0;
            height: 60px;
        }
    </STYLE>
</HEAD>
<BODY>
<?php
$anio = $_SESSION['ejercicio_contable'];

if ($_REQUEST['fecha1'] == "") {
    $desde = "" . $anio . "-01-01";
} else {
    $desde = $_REQUEST['fecha1'];
}

if ($_REQUEST['fecha2'] == "") {
    $hasta = "" . $anio . "-12-31";
} else {
    $hasta = $_REQUEST['fecha2'];
}

//$confactura=$_REQUEST['confactura'];
//if($confactura=='SI') $cri="where codigo_cliente in(select codigo_cliente from facturas where estado='cerrado' and fecha between '".$desde."' and '".$hasta."' )";
//else $cri="where codigo_cliente!=''";

$codigo = $_REQUEST['codigo'];
$numero_factura = $_REQUEST['numero_factura'];
$descripcion = $_REQUEST['descripcion'];
$num_agente = $_REQUEST['agente'];
$filtro = "";
if ($codigo != "") {
    $criterios .= " and codigo_cliente=" . $codigo . "";
    $filtro .= " Cod. cliente: " . $codigo . ";";
}
$filtro .= " Entre fechas: desde " . formatearFechaDmy($desde) . " hasta " . formatearFechaDmy($hasta) . "";


///facturas rect
$filtro2 = "";
if ($codigo != "") {
    $criterios2 .= " and facturas_rect.codigo_cliente=" . $codigo . "";
    $filtro .= " Cod. cliente: " . $codigo . ";";
}
$filtro2 .= " Entre fechas: desde " . formatearFechaDmy($desde) . " hasta " . formatearFechaDmy($hasta) . "";
////

//vemos los datos del cliente
$pag = 1;
?>
<br><br>
<div class="report-container">
    <!-- Report Header -->
    <div class="report-header">
        <h1>INFORME DE FACTURAS</h1>
    </div>

    <!-- Page Number -->
    <div class="page-info">
        <span>Pagina: <?php echo $pag; ?></span>
    </div>

    <!-- Filter Information -->
    <div class="filter-info">
        <p>Filtrado por: <?php echo $filtro; ?></p>
    </div>
    <?php
    $num = 0;

    $sqltot = "
            SELECT 
                facturas.id_factura,
                facturas.numero_factura,
                facturas.fecha,
                facturas.codigo_cliente,
                facturas.estado,
                facturas.iva AS ivaal,
                facturas.total,
                SUM(facturas_det.cantidad) AS cant,
                SUM(facturas_det.importe) AS imp
            FROM facturas
            JOIN facturas_det ON facturas.id_factura = facturas_det.id_factura
            WHERE facturas.estado = 'cerrado'
              AND facturas.fecha BETWEEN '$desde' AND '$hasta'
              " . $criterios . "
            GROUP BY facturas.id_factura
            ORDER BY fecha, numero_factura";

    $qrytot = mysqli_query($conex, $sqltot);

    ///fact rect
    $sqltot2 = "select *,sum(cantidad) as cant,sum(importe) as imp, facturas_rect.iva as ivaal
                from facturas_rect,facturas_rect_det
                where facturas_rect.id_factura=facturas_rect_det.id_factura
                and facturas_rect.estado='cerrado' and fecha between '$desde' and '$hasta' " . $criterios . "
                group by facturas_rect_det.id_factura order by facturas_rect.fecha,facturas_rect.numero_factura";

    $qrytot2 = mysqli_query($conex, $sqltot2);//(mysqli_error());

    echo '<div class="table-responsive">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Fecha</th>
                        <th>N&#176; Factura</th>
                        <th>Cod. cliente</th>
                        <th>Cliente</th>
                        <th align=right>Base imponible</th>
                        <th align=right>IVA</th>
                        <th align=right>Importe c/IVA</th>
                        <th>Pagada</th>
                    </tr>
                </thead>';
    $total = 0;
    $sipago = $_REQUEST['sipago'];
    $lineas = mysqli_num_rows($qrytot);
    $paginas = ceil($lineas / 20);

    while ($filatot = mysqli_fetch_array($qrytot)) {
        //ver nombre cliente
        $cli = $filatot['codigo_cliente'];
        $sqlcli = "select nombre_comercial, nombre_fiscal from clientes where codigo_cliente='$cli'";
        $rescli = mysqli_query($conex, $sqlcli);
        $filacli = mysqli_fetch_array($rescli);
        $nombre = trim($filacli['nombre_fiscal']);

        if ($nombre == "")
            $nombre = trim($filacli['nombre_comercial']);


///fin nobre cliente

//verificar si fra ya est� pagada

        $idf = $filatot['id_factura'];
        $numero_factura = $filatot['numero_factura'];
        $sqlc = "select * from cobros_facturas
  where
  numero_factura='$numero_factura'";
        $resc = mysqli_query($conex, $sqlc);
        $filac = mysqli_fetch_array($resc);
        for ($a = 1; $a < 7; $a++) {
            if ($filac['fecha_cobro_' . $a] != "0000-00-00" and $filac['fecha_cobro_' . $a] != "")
                if ($filac['recibido' . $a] != '0000-00-00' and $filac['recibido' . $a] != "")
                    $switch1 = "<font color='blue'>SI</font>";
                else {

                    $fcom = str_replace("-", "", $filac['fecha_cobro_' . $a]);

                    if ($fcom > date("Ymd"))
                        $switch1 = "<font color='orange'>NO</font>";
                    else
                        $switch1 = "<font color='red'>NO</font>";
                }
        }
        if ($filac['fecha_cobro_1'] == '0000-00-00' or $filac['fecha_cobro_1'] == "") {

            $switch1 = "<font color='red'>NO</font>";

        }

//fin verificar fra pagada


        if ($sipago == 'to')
            $muestra = 'si';
        else if ($sipago == 'pa' and $switch1 == "<font color='blue'>SI</font>")
            $muestra = 'si';
        else if ($sipago == 'av' and $switch1 == "<font color='orange'>NO</font>")
            $muestra = 'si';
        else if ($sipago == 've' and $switch1 == "<font color='red'>NO</font>")
            $muestra = 'si';
        else
            $muestra = "no";

        if ($muestra == "si") {
            $num++;
            $valiva = $filatot['imp'] * $filatot['ivaal'] / 100;
            $coniva = $filatot['imp'] + ($filatot['imp'] * $filatot['ivaal'] / 100);
            echo "<tbody><tr>
     <td height=10>" . formatearFechaDmy($filatot['fecha']) . "</td>
     <td align='center'>" . $filatot['numero_factura'] . "</td>
     <td align='center'>" . $filatot['codigo_cliente'] . "</td>
     <td align='left'>" . $nombre . "</td>
     <td align=right>" . number_format($filatot['imp'], 2, ',', '.') . "</td>
     <td align='center'>" . number_format(($filatot['total'] - $filatot['imp']), 2, ',', '.') . "</td>
     <td align=right>" . number_format($filatot['total'], 2, ',', '.') . "</td>
     <td align='center'>" . $switch1 . "</td>
     </tr></tbody>";
            //$total+=$filatot['imp'];

            $total += $filatot['total'];
            $total2 += $filatot['imp'];
            $iva2 += ($filatot['total'] - $filatot['imp']);
            $coniva2 += $filatot['total'];

            if ($num % 20 == 0 && $paginas > $pag) {
                $pag++;

                echo '</table></div></div><br><H1 class=SaltoDePagina> </H1>
                <div class="report-container">
                    <!-- Report Header -->
                    <div class="report-header">
                        <h1>INFORME DE FACTURAS</h1>
                    </div>
            
                    <!-- Page Number -->
                    <div class="page-info">
                        <span>Pagina: ' . $pag . '</span>
                    </div>
            
                    <!-- Filter Information -->
                    <div class="filter-info">
                        <p>Filtrado por: ' . $filtro . '</p>
                    </div>
                    <div class="table-responsive">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Fecha</th>
                                <th>N&#176; Factura</th>
                                <th>Cod. cliente</th>
                                <th>Cliente</th>
                                <th align=right>Base imponible</th>
                                <th align=right>IVA</th>
                                <th align=right>Importe c/IVA</th>
                                <th>Pagada</th>
                            </tr>
                        </thead>';
            }
        }
    }
    ///fact rect
    $totalr = 0;
    while ($filatot2 = mysqli_fetch_array($qrytot2)) {
///ver nombre cliente
        $cli = $filatot2['codigo_cliente'];
        $sqlcli = "select nombre_comercial,nombre_fiscal, exento_iva from clientes
  where
  codigo_cliente='$cli'";
        $rescli = mysqli_query($conex, $sqlcli);
        $filacli = mysqli_fetch_array($rescli);
        $nombre = $filacli['nombre_fiscal'];
        if ($nombre == "")
            $nombre = $filacli['nombre_comercial'];

        $exento = $filacli['exento_iva'];


///fin nobre cliente


        $num++;
        $valiva2 = $filatot2['imp'] * $filatot2['ivaal'] / 100;
        $coniva2 = $filatot2['imp'] + ($filatot2['imp'] * $filatot2['ivaal'] / 100);
        echo "<tr>
     <td height=10>" . formatearFechaDmy($filatot2['fecha']) . "</td>
     <td align='center'>" . $filatot2['numero_factura'] . "</td>
     <td align='center'>" . $filatot2['codigo_cliente'] . "</td>
     <td align='left'>" . $nombre . "</td>
     <td align=right>" . number_format($filatot2['imp'], 2, ',', '.') . "</td>
     <td align='center'>" . number_format(($filatot2['total'] - $filatot2['imp']), 2, ',', '.') . "</td>
     <td align=right>" . number_format($filatot2['total'], 2, ',', '.') . "</td>
     <td align='center'>" . $pagada . "</td>
     </tr>";
        //$total+=$filatot['imp'];

        // $totalr+=$coniva2; $total22+=$filatot2['imp']; $iva22+=$valiva2; $coniva22+=$coniva2;
        $totalr += $filatot2['total'];
        $total22 += $filatot2['imp'];
        $iva22 += ($filatot2['total'] - $filatot2['imp']);
        $coniva22 += $filatot2['total'];

        if ($num % 20 == 0) {
            $pag++;

            echo '</table></div></div><br><H1 class=SaltoDePagina> </H1>
                <div class="report-container">
                    <!-- Report Header -->
                    <div class="report-header">
                        <h1>INFORME DE FACTURAS</h1>
                    </div>
            
                    <!-- Page Number -->
                    <div class="page-info">
                        <span>Pagina: ' . $pag . '</span>
                    </div>
            
                    <!-- Filter Information -->
                    <div class="filter-info">
                        <p>Filtrado por: ' . $filtro . '</p>
                    </div>
                    <div class="table-responsive">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Fecha</th>
                                <th>N&#176; Factura</th>
                                <th>Cod. cliente</th>
                                <th>Cliente</th>
                                <th>Unidades</th>
                                <th align=right>Base imponible</th>
                                <th align=right>IVA</th>
                                <th align=right>Importe c/IVA</th>
                                <th>Pagada</th>
                            </tr>
                        </thead>';
        }
    }
    /////
    echo "</table>";
    $totalfact = $total + $totalr;
    $t = $total2 + $total22;
    $i = $iva2 + $iva22;
    $ci = $coniva2 + $coniva22;


    //}
    ?>
</div>
<div class="table-responsive">
    <table class="summary-table">
        <thead>
        <tr>
            <th>TOTAL BASE IMPONIBLE</th>
            <th>TOTAL VALOR IVA</th>
            <th>TOTAL IMPORTE FACTURAS</th>
        </tr>
        </thead>
        <tbody>
        <tr>
            <td><?php echo number_format($t, 2, ',', '.'); ?></td>
            <td><?php echo number_format($i, 2, ',', '.'); ?></td>
            <td><?php echo number_format($totalfact, 2, ',', '.'); ?></td>
        </tr>
        </tbody>
    </table>
</div>
<img src="../img/0.png" onLoad="javascript:window.print();">
</BODY>
</HTML>