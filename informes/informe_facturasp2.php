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
$codigo_proveedor = $_REQUEST['codigo'];
$descripcion = $_REQUEST['descripcion'];
$num_agente = $_REQUEST['agente'];
$exentos = $_REQUEST['exentos'];
$obra = $_REQUEST['obra'];
$fp = $_REQUEST['fp'];
$bienes = $_REQUEST['bienes'];

$tipoi = $_REQUEST['tipoi'];

$filtro = "";
if ($codigo != "") {
    if ($codigo == 0) {
        $criterios .= "";
    } else {
        $criterios .= " and pagos_facturas_proveedor.codigo_proveedor=" . $codigo_proveedor . "";
        $filtro .= " Cod. proveedor: " . $codigo_proveedor . ";";
    }
}
if ($numero_factura != "") {
    $criterios .= " and numero_factura ='" . $numero_factura . "'";
    $filtro .= " Numero factura: " . $numero_factura . ";";
}
if ($num_agente != "") {
    $sqlag = "select nombre from usuarios where id_usuario='" . $_REQUEST['agente'] . "'";
    $resag = mysqli_query($conex, $sqlag);
    $filaag = mysqli_fetch_array($resag);
    $nagente = $filaag['nombre'];
    $criterios .= " and id_vendedor ='" . $num_agente . "'";
    $filtro .= " Vendedor : " . $nagente . ";";
}
if ($codigo_proveedor != "") {
    $criterios .= " and proveedores.id like '%" . $codigo_proveedor . "%'";
    $filtro .= " Cod. Prov.: " . $codigo_proveedor . ";";
}
if ($descripcion != "") {
    $criterios .= " and descripcion like '%" . $descripcion . "%'";
    $filtro .= " Descripcion: " . $descripcion . ";";
}
if ($exentos == "si") {
    $criterios .= " and clientes.exento_iva='s' ";
    $filtro .= " Solo exentos IVA";
}

if ($bienes != "") {
    $criterios .= " and bienes ='s'";
    $filtro .= " BIENES ";
}


if ($fp != "") {
    $criterios .= " and pagos_facturas_proveedor.fp1='$fp' ";
    $sqlfp = "select nombre from formas_pago where forma_pago='$fp'";
    $resfp = mysqli_query($conex, $sqlfp);
    $filafp = mysqli_fetch_array($resfp);
    $nombrefp = $filafp['nombre'];


    $filtro .= " Forma Pago: $nombrefp ";
}


if ($obra != "") {
    $sqlag = "select * from obras where id=$obra";
    $resag = mysqli_query($conex, $sqlag);
    $filao = mysqli_fetch_array($resag);
    $nobra = $filao['nombre'];

    $criterios .= " and num_agente = '$obra' ";
    $filtro .= " Obra: " . $nobra . ";";
}

if ($tipoi == "venc") {
    $filtro .= "VCTO. ";
    $criterios .= " and
            (
              fecha_pago_1 between '$desde' and '$hasta'
              or
              fecha_pago_2 between '$desde' and '$hasta'
              or
              fecha_pago_3 between '$desde' and '$hasta'
              or
              fecha_pago_4 between '$desde' and '$hasta'
              or
              fecha_pago_5 between '$desde' and '$hasta'
              or
              fecha_pago_6 between '$desde' and '$hasta'

              )
            ";
} else {
    $criterios .= "and pagos_facturas_proveedor.fecha_factura between '$desde' and '$hasta' ";
}

$filtro .= " Entre fechas: desde " . formatearFechaDmy($desde) . " hasta " . formatearFechaDmy($hasta) . "";


//vemos los datos del pro
$pag = 1;
?>
<br><br>
<div class="report-container">
    <!-- Report Header -->
    <div class="report-header">
        <h1>INFORME DE FACTURAS COMPRA</h1>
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


$sqltot = "select *,pagos_facturas_proveedor.id as idpf
          from pagos_facturas_proveedor,proveedores
          where pagos_facturas_proveedor.codigo_proveedor=proveedores.id
          $conal
          " . $criterios . "
         order by pagos_facturas_proveedor.fecha_factura,pagos_facturas_proveedor.numero_factura";
//echo $sqltot;
$qrytot = mysqli_query($conex, $sqltot); //or die(mysqli_error($conex));

    echo '<div class="table-responsive">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Fecha</th>
                        <th>N&#176; Factura</th>
                        <th>Nombre</th>
                        <th>CIF</th>
                        <th align=right>Base</th>
                        <th align=right>IVA</th>
                        <th align=right>Val.IVA</th>
                        <th align=right>Rec.</th>
                        <th align=right>Total c/IVA</th>
                        <th>VCTO</th>
                    </tr>
                </thead>';
$total = 0;
$sipago = $_REQUEST['sipago'];
while ($filatot = mysqli_fetch_array($qrytot)) {
    ///ver nombre cliente
    $cli = $filatot['id'];
    $sqlcli = "select nombre_fiscal,cif from proveedores where id='$cli'";
    $rescli = mysqli_query($conex, $sqlcli);
    $filacli = mysqli_fetch_array($rescli);
    $nombre = trim($filacli['nombre_fiscal']);
    $cif = $filacli['cif'];

    $exento = $filacli['exento_iva'];


    ///fin nobre

    $muestra = "si";


    if ($muestra == "si") {


        $num++;
        $valiva = $filatot['imp'] * $filatot['ivaal'] / 100;
        $coniva = $filatot['imp'] + ($filatot['imp'] * $filatot['ivaal'] / 100);
        $tot1 = $filatot['total'] - $filatot['despla'];

        $sqlpe = "select iva from pedidos where id_pedido='" . $filatot['id_pedido'] . "'";
        $respe = mysqli_query($conex, $sqlpe);
        $filape = mysqli_fetch_array($respe);
        $ivap = $filape['iva'];
        if ($filatot['id'] != 41)
            $ivap = 21;

        $base = ($tot1 / (1 + ($ivap / 100))); //$filatot['base1']+$filatot['base2']+$filatot['base3']+$filatot['base4']+$filatot['base5']+$filatot['base6'];
        $iva = $base * $ivap / 100; //($filatot['base1']*($filatot['iva1']/100))+($filatot['base2']*($filatot['iva2']/100))+($filatot['base3']*($filatot['iva3']/100))+($filatot['base4']*($filatot['iva4']/100))+($filatot['base5']*($filatot['iva5']/100))+($filatot['base6']*($filatot['iva6']/100));
        $recargos = $filatot['rec1'] + $filatot['rec2'] + $filatot['rec3'] + $filatot['rec4'] + $filatot['rec5'] + $filatot['rec6'];
        $trec += $recargos;


        if ($ivap > 0)
            $tbase1 += $base;
        else
            $tbase10 += $base;
        //   $tbase2+=$filatot['base2'];
        //   $tbase3+=$filatot['base3'];
        //   $tbase4+=$filatot['base4'];
        //   $tbase5+=$filatot['base5'];
        //   $tbase6+=$filatot['base6'];

        $tiva1 += ($iva);
        //   $tiva2+=($filatot['base2']*($filatot['iva2']/100));
        //   $tiva3+=($filatot['base3']*($filatot['iva3']/100));
        //   $tiva4+=($filatot['base4']*($filatot['iva4']/100));
        //   $tiva5+=($filatot['base5']*($filatot['iva5']/100));
        //   $tiva6+=($filatot['base6']*($filatot['iva6']/100));

        ///   $tret+=$filatot['retenciones'];

        $timp1 += $tot1;
        //   $timp2+=$filatot['base2']+($filatot['base2']*($filatot['iva2']/100));
        //   $timp3+=$filatot['base3']+($filatot['base3']*($filatot['iva3']/100));
        //   $timp4+=$filatot['base4']+($filatot['base4']*($filatot['iva4']/100));
        //   $timp5+=$filatot['base5']+($filatot['base5']*($filatot['iva5']/100));
        //   $timp6+=$filatot['base6']+($filatot['base6']*($filatot['iva6']/100));


        $switch1 = "";
        ///Fechas vcto
        $sqlr = "select * from pagos_facturas_proveedor where id='" . $filatot['idpf'] . "'"; //echo $sqlr;
        $resr = mysqli_query($conex, $sqlr);
        while ($filasr = mysqli_fetch_array($resr)) {
            if ($filasr['fecha_pago_1'] != "0000-00-00")
                $switch1 .= "1<br>" . formatearFechaDmy($filasr['fecha_pago_1']);
            if ($filasr['fecha_pago_2'] != "0000-00-00")
                $switch1 .= "<br>2<br>" . formatearFechaDmy($filasr['fecha_pago_2']);
            if ($filasr['fecha_pago_3'] != "0000-00-00")
                $switch1 .= "<br>3<br>" . formatearFechaDmy($filasr['fecha_pago_3']);
            if ($filasr['fecha_pago_4'] != "0000-00-00")
                $switch1 .= "<br>4<br>" . formatearFechaDmy($filasr['fecha_pago_4']);
            if ($filasr['fecha_pago_5'] != "0000-00-00")
                $switch1 .= "<br>5<br>" . formatearFechaDmy($filasr['fecha_pago_5']);
            if ($filasr['fecha_pago_6'] != "0000-00-00")
                $switch1 .= "<br>6<br>" . formatearFechaDmy($filasr['fecha_pago_6']);
        }


        echo "<tr>
      <td height=10>" . formatearFechaDmy($filatot['fecha_factura']) . "</td>
      <td align='center'>" . $filatot['numero_factura'] . "</td>
      <td align='left'>" . $nombre . "</td>
      <td align='left'>" . $cif . "</td>
      <td align=right>" . number_format($base, 2, ',', '.') . "</td>
      <td align='center'>" . ceil($ivap) . "</td>

      <td align='center'>" . number_format(($iva), 2, ',', '.') . "</td>
      <td align='center'>" . number_format(($recargos), 2, ',', '.') . "</td>
      <td align=right>" . number_format(($tot1), 2, ',', '.') . "</td>
      <td align='center'>" . $switch1 . "</td>
      </tr>";


        if ($num % 20 == 0) {
            $pag++;

            echo '
                </table></div></div><br><H1 class=SaltoDePagina> </H1>
                <div class="report-container">
                    <!-- Report Header -->
                    <div class="report-header">
                        <h1>INFORME DE FACTURAS COMPRA</h1>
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
                                <th>Nombre</th>
                                <th>CIF</th>
                                <th align=right>Base</th>
                                <th align=right>IVA</th>
                                <th align=right>Val.IVA</th>
                                <th align=right>Rec.</th>
                                <th align=right>Total c/IVA</th>
                                <th>VCTO</th>
                            </tr>
                        </thead>';
        }
    }
}

echo "</table>";
// $totalfact=$total+$totalr; $t=$total2+$total22; $i=$iva2+$iva22; $ci=$coniva2+$coniva22;
$ttbase = $tbase6 + $tbase5 + $tbase4 + $tbase3 + $tbase2 + $tbase1;
$ttbase0 = $tbase10;
$ttiva = $tiva6 + $tiva5 + $tiva4 + $tiva3 + $tiva2 + $tiva1;
// $total=$ttbase+$ttiva;
$tbase44 = $tbase4 + $tbase5;
$tiva44 = $tiva4 + $tiva5;
$trec44 = $trec4 + $trec5;
$timp44 = $timp4 + $timp5;
$total = $ttbase + $ttiva + $trec;

//}
?>
</div>
<div class="table-responsive">
    <table class="summary-table">
        <thead>
        <tr>
            <th></th>
            <th colspan="2">TOTAL BASE</th>
            <th>TOTAL IVA</th>
            <th>TOTAL Recargos</th>
            <th>TOTAL IMPORTE</th>
        </tr>
        </thead>
        <tbody>
        <tr>
            <td>SUMA TOTALES</td>
            <td align='left'><?php echo "IVA 0<br>IVA 21</td><td align='right'>" . number_format($ttbase0, 2, ',', '.') . "<br>" . number_format($ttbase, 2, ',', '.'); ?></td>

            <td align='right'><?php echo " 0 <br>" . number_format($ttiva, 2, ',', '.'); ?></td>
            <td align='right'><?php echo " 0 <br>" . number_format($totrec, 2, ',', '.'); ?></td>
            <td align='right'><?php echo number_format($ttbase0, 2, ',', '.') . "<br>" . number_format($total - $tret, 2, ',', '.'); ?></td>
        </tr>
        </tbody>
    </table>
</div>
<img src="../img/0.png" onLoad="javascript:window.print();">
</BODY>
</HTML>