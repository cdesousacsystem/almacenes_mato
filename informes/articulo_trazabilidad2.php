<?php
session_start();
require("../includes/conex.php");
require("../includes/funciones.php");
$ttt = rand(); ?>
<HTML>
<HEAD>
    <LINK REL=StyleSheet HREF="../css/sitio.css?<? echo $ttt; ?>" TYPE="text/css" MEDIA=screen>
    <link rel="STYLESHEET" type="text/css" href="../css/sitio.css" media="print">
    <meta charset="UTF-8">
    <STYLE>
        H1.SaltoDePagina {
            PAGE-BREAK-AFTER: always;
        }
    </STYLE>
</HEAD>
<BODY>
<?php
$anio = $_SESSION['ejercicio_contable'];


$limite = 8;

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

$filtro = "";
$codigo = $_REQUEST['codigo'];
$descrip = $_REQUEST['nombre'];
$ubicacion = $_REQUEST['ubicacion'];
$familia = $_REQUEST['familia'];

if ($codigo != "") {
    $criterios = "  id_articulo='$codigo' and";
    $filtro .= " Id: " . $codigo . "";
} else if ($familia != "") {
    $criterios = "  familia='$familia' and ";
    $filtro .= " Familia: " . $familia . "";
}

$pag = 1;
?>
<br><br>
<div class="report-page">
    <!-- Report Header -->
    <div class="main-title">
        <h1>INFORME TRAZABILIDAD DE ARTICULOS</h1>
    </div>

    <!-- Page Number -->
    <div class="page-info">
        <span>Pagina: <?php echo $pag; ?></span>
    </div>

    <!-- Filter Information -->
    <div class="filter-info">
        <p>Filtrado por: <?php echo $filtro; ?></p>
        <p>Trazabilidad entre fechas:
            Desde <?php echo formatearFechaDmy($desde) . " hasta " . formatearFechaDmy($hasta); ?></p>
    </div>
    <table class="article-trace-table">
        <tbody>
        <?php
        $num = 0;
        $sqlcli = "select * from articulos where 1=1 $criterios order by descripcion1, id_articulo ";

        $qrycli = mysqli_query($conex, $sqlcli);//(mysqli_error());
        $cant = mysqli_num_rows($qrycli);
        $pag = 1;
        $totart = 0;
        $articulo_vacio = true;
        while ($filacli = mysqli_fetch_array($qrycli)) {
            $stock = 0;
            $stock = $filacli['stock'];

            $sqlsuma = "select sum(cantidad)as totc from stock where id_almacen='1' 
                                         and id_articulo='" . $filacli['id_articulo'] . "'";
            $ressum = mysqli_query($conex, $sqlsuma);//(mysqli_error());
            $filasum = mysqli_fetch_array($ressum);
            $totart = $filasum['totc'];

            //ALBARANES
            $sqltotalb = "SELECT *,sum(albaranes_det.cantidad)as cant,sum(albaranes_det.importe) as imp
            FROM albaranes_det,albaranes
            where
            albaranes.id_albaran=albaranes_det.id_albaran
            and albaranes_det.id_articulo='" . $filacli['id_articulo'] . "'
            and albaranes.fecha between '" . $desde . "' and '" . $hasta . "'
            group by albaranes.id_albaran,albaranes_det.id_articulo
            order by fecha";

            $qrytotalb = mysqli_query($conex, $sqltotalb);//(mysqli_error());
            if (mysqli_num_rows($qrytotalb) > 0) {
                echo '<tr class="article-title-row"><td colspan="5">Articulo: ' . $filacli['descripcion1'] . '</td></tr>
                <tr class="sub-header-row"><th>Documento</th><th>Numero</th><th>Fecha</th><th>Cliente/Proveedor</th><th>Unidades</th></tr>';
                $articulo_vacio = false;

                while ($filatotalb = mysqli_fetch_array($qrytotalb)) {
                    $num++;
                    $sqln = "select nombre_fiscal,nombre_comercial from clientes 
                                      where codigo_cliente='" . $filatotalb['codigo_cliente'] . "'";
                    $resn = mysqli_query($conex, $sqln);
                    $filan = mysqli_fetch_array($resn);
                    $nombre = trim($filan['nombre_fiscal']);
                    if ($nombre == "")
                        $nombre = trim($filan['nombre_comercial']);
                    $coniva = $filatotalb['imp'] + ($filatotalb['imp'] * $filatotalb['iva'] / 100);

                    echo '<tr class="data-row">
                    <td data-label="Documento">Albaran</td>
                    <td data-label="Numero">' . $filatotalb['numero_albaran'] . '</td>
                    <td data-label="Fecha">' . formatearFechaDmy($filatotalb['fecha']) . '</td>
                    <td data-label="Cliente/Proveedor">' . $nombre . '</td>
                    <td data-label="Unidades">' . $filatotalb['cant'] . '</td>
                </tr>';

                    if ($num >= $limite) {
                        $pag++;
                        $num = 0;
                        echo '</tbody></table></div><H1 class=SaltoDePagina> </H1>
                    <div class="report-page">
                    <!-- Report Header -->
                    <div class="main-title">
                        <h1>INFORME TRAZABILIDAD DE ARTICULOS</h1>
                    </div>
                
                    <!-- Page Number -->
                    <div class="page-info">
                        <span>Pagina: ' . $pag . '</span>
                    </div>
                
                    <!-- Filter Information -->
                    <div class="filter-info">
                        <p>Filtrado por: ' . $filtro . '</p>
                        <p>Trazabilidad entre fechas: Desde ' . formatearFechaDmy($desde) . ' hasta ' . formatearFechaDmy($hasta) . '</p>
                    </div>
                    <table class="article-trace-table">
                        <tbody>';
                    }

                }
            }

            //Facturas
            $sqltot = "SELECT *,sum(facturas_det.importe) as imp,sum(facturas_det.cantidad) as cant
            FROM facturas_det,facturas
            where facturas.id_factura=facturas_det.id_factura
            and facturas_det.id_articulo='" . $filacli['id_articulo'] . "'
            and facturas.fecha between '" . $desde . "' and '" . $hasta . "'
            and facturas.estado='cerrado'
            group by   facturas.id_factura,facturas_det.id_factura order by facturas.fecha";

            $qrytot = mysqli_query($conex, $sqltot);//(mysqli_error());
            if (mysqli_num_rows($qrytot) > 0) {
                if ($articulo_vacio) {
                    echo '<tr class="article-title-row"><td colspan="5">Articulo: ' . $filacli['descripcion1'] . '</td></tr>
                    <tr class="sub-header-row"><th>Documento</th><th>Numero</th><th>Fecha</th><th>Cliente/Proveedor</th><th>Unidades</th></tr>';
                    $articulo_vacio = false;
                }

                while ($filatot = mysqli_fetch_array($qrytot)) {
                    $num++;
                    $sqln = "select nombre_fiscal,nombre_comercial from clientes 
                                      where codigo_cliente='" . $filatot['codigo_cliente'] . "'";
                    $resn = mysqli_query($conex, $sqln);
                    $filan = mysqli_fetch_array($resn);
                    $nombre = trim($filan['nombre_fiscal']);
                    if ($nombre == "")
                        $nombre = trim($filan['nombre_comercial']);

                    $coniva = $filatot['imp'] + ($filatot['imp'] * $filatot['iva'] / 100);

                    echo '<tr class="data-row">
                    <td data-label="Documento">Factura</td>
                    <td data-label="Numero">' . $filatot['numero_factura'] . '</td>
                    <td data-label="Fecha">' . formatearFechaDmy($filatot['fecha']) . '</td>
                    <td data-label="Cliente/Proveedor">' . $nombre . '</td>
                    <td data-label="Unidades">' . $filatot['cant'] . '</td>
                </tr>';

                    if ($num >= $limite) {
                        $pag++;
                        $num = 0;
                        echo '</tbody></table></div><H1 class=SaltoDePagina> </H1>
                    <div class="report-page">
                    <!-- Report Header -->
                    <div class="main-title">
                        <h1>INFORME TRAZABILIDAD DE ARTICULOS</h1>
                    </div>
                
                    <!-- Page Number -->
                    <div class="page-info">
                        <span>Pagina: ' . $pag . '</span>
                    </div>
                
                    <!-- Filter Information -->
                    <div class="filter-info">
                        <p>Filtrado por: ' . $filtro . '</p>
                        <p>Trazabilidad entre fechas: Desde ' . formatearFechaDmy($desde) . ' hasta ' . formatearFechaDmy($hasta) . '</p>
                    </div>
                    <table class="article-trace-table">
                        <tbody>';
                    }

                }
            }

            //FACTURAS RECT
            $sqltotrect = "SELECT *,sum(facturas_rect_det.cantidad)as cant,sum(facturas_rect_det.importe) as imp
            FROM facturas_rect_det,facturas_rect
            where
            facturas_rect.id_factura=facturas_rect_det.id_factura
            and facturas_rect_det.id_articulo='" . $filacli['id_articulo'] . "'
            and facturas_rect.fecha between '" . $desde . "' and '" . $hasta . "'
            and facturas_rect.estado='cerrado'
            group by  facturas_rect.id_factura,facturas_rect_det.id_articulo
            order by fecha";

            $qrytotrect = mysqli_query($conex, $sqltotrect);//(mysqli_error());
            if (mysqli_num_rows($qrytotrect) > 0) {
                if ($articulo_vacio) {
                    echo '<tr class="article-title-row"><td colspan="5">Articulo: ' . $filacli['descripcion1'] . '</td></tr>
                    <tr class="sub-header-row"><th>Documento</th><th>Numero</th><th>Fecha</th><th>Cliente/Proveedor</th><th>Unidades</th></tr>';
                    $articulo_vacio = false;
                }

                while ($filatotrect = mysqli_fetch_array($qrytotrect)) {
                    $num++;
                    $sqln = "select nombre_fiscal,nombre_comercial from clientes 
                                      where codigo_cliente='" . $filatotrect['codigo_cliente'] . "'";
                    $resn = mysqli_query($conex, $sqln);
                    $filan = mysqli_fetch_array($resn);
                    $nombre = trim($filan['nombre_fiscal']);
                    if ($nombre == "")
                        $nombre = trim($filan['nombre_comercial']);

                    $coniva = $filatotrect['imp'] + ($filatotrect['imp'] * $filatotrect['iva'] / 100);

                    echo '<tr class="data-row">
                    <td data-label="Documento">Factura Rect.</td>
                    <td data-label="Numero">' . $filatotrect['numero_factura'] . '</td>
                    <td data-label="Fecha">' . formatearFechaDmy($filatotrect['fecha']) . '</td>
                    <td data-label="Cliente/Proveedor">' . $nombre . '</td>
                    <td data-label="Unidades">' . $filatotrect['cant'] . '</td>
                </tr>';

                    if ($num >= $limite) {
                        $pag++;
                        $num = 0;
                        echo '</tbody></table></div><H1 class=SaltoDePagina> </H1>
                    <div class="report-page">
                    <!-- Report Header -->
                    <div class="main-title">
                        <h1>INFORME TRAZABILIDAD DE ARTICULOS</h1>
                    </div>
                
                    <!-- Page Number -->
                    <div class="page-info">
                        <span>Pagina: ' . $pag . '</span>
                    </div>
                
                    <!-- Filter Information -->
                    <div class="filter-info">
                        <p>Filtrado por: ' . $filtro . '</p>
                        <p>Trazabilidad entre fechas: Desde ' . formatearFechaDmy($desde) . ' hasta ' . formatearFechaDmy($hasta) . '</p>
                    </div>
                    <table class="article-trace-table">
                        <tbody>';
                    }

                }
            }

            //MOVIMIENTOS DE ALMACEN
            $sqlm = "SELECT *,sum(movimientos_det.cantidad_traspasada)as cant
            FROM movimientos_det,movimientos
            where
            movimientos.id_movimiento=movimientos_det.id_movimiento
            and movimientos_det.id_articulo='" . $filacli['id_articulo'] . "'
            and movimientos.fecha between '" . $desde . "' and '" . $hasta . "'
            and movimientos.cerrado='si'
            group by  movimientos.id_movimiento,movimientos_det.id_articulo
            order by fecha";    //echo $sqlm;

            $qrym = mysqli_query($conex, $sqlm);//(mysqli_error());
            if (mysqli_num_rows($qrym) > 0) {
                if ($articulo_vacio) {
                    echo '<tr class="article-title-row"><td colspan="5">Articulo: ' . $filacli['descripcion1'] . '</td></tr>
                    <tr class="sub-header-row"><th>Documento</th><th>Numero</th><th>Fecha</th><th>Cliente/Proveedor</th><th>Unidades</th></tr>';
                    $articulo_vacio = false;
                }

                while ($filam = mysqli_fetch_array($qrym)) {
                    $num++;
                    $sqln = "select nombre_fiscal,nombre_comercial from clientes where codigo_cliente='" . $filam['codigo_cliente'] . "'";
                    $resn = mysqli_query($conex, $sqln);
                    $filan = mysqli_fetch_array($resn);
                    $nombre = trim($filan['nombre_fiscal']);
                    if ($nombre == "")
                        $nombre = trim($filan['nombre_comercial']);

                    $coniva = $filam['imp'] + ($filam['imp'] * $filam['iva'] / 100);

                    echo '<tr class="data-row">
                    <td data-label="Documento">Movimientos.</td>
                    <td data-label="Numero">' . $filam['id_movimiento'] . '</td>
                    <td data-label="Fecha">' . formatearFechaDmy($filam['fecha']) . '</td>
                    <td data-label="Cliente/Proveedor">' . $filam['nota'] . '</td>
                    <td data-label="Unidades">' . $filam['cant'] . '</td>
                </tr>';

                    if ($num >= $limite) {
                        $pag++;
                        $num = 0;
                        echo '</tbody></table></div><H1 class=SaltoDePagina> </H1>
                    <div class="report-page">
                    <!-- Report Header -->
                    <div class="main-title">
                        <h1>INFORME TRAZABILIDAD DE ARTICULOS</h1>
                    </div>
                
                    <!-- Page Number -->
                    <div class="page-info">
                        <span>Pagina: ' . $pag . '</span>
                    </div>
                
                    <!-- Filter Information -->
                    <div class="filter-info">
                        <p>Filtrado por: ' . $filtro . '</p>
                        <p>Trazabilidad entre fechas: Desde ' . formatearFechaDmy($desde) . ' hasta ' . formatearFechaDmy($hasta) . '</p>
                    </div>
                    <table class="article-trace-table">
                        <tbody>';
                    }

                }
            }

            //PEDIDOS
            $sqltot2 = "SELECT *,pedidos_det.fecha_recepcion as ferec,sum(pedidos_det.importe) as imp,sum(pedidos_det.cantidad_recibido) as cant
            FROM pedidos_det,pedidos
            where pedidos_det.id_articulo='" . $filacli['id_articulo'] . "'
            and pedidos.id_pedido=pedidos_det.id_pedido
            and pedidos_det.fecha_recepcion between '" . $desde . "' and '" . $hasta . "'
            and pedidos_det.estado='r'
            group by pedidos_det.id_pedido,pedidos_det.id_pedido order by pedidos.fecha";

            $qrytot2 = mysqli_query($conex, $sqltot2);//(mysqli_error());
            if (mysqli_num_rows($qrytot2) > 0) {
                if ($articulo_vacio) {
                    echo '<tr class="article-title-row"><td colspan="5">Articulo: ' . $filacli['descripcion1'] . '</td></tr>
                    <tr class="sub-header-row"><th>Documento</th><th>Numero</th><th>Fecha</th><th>Cliente/Proveedor</th><th>Unidades</th></tr>';
                    $articulo_vacio = false;
                }
                
                while ($filatot2 = mysqli_fetch_array($qrytot2)) {
                    $num++;
                    $sqln = "select nombre_fiscal,nombre_comercial from proveedores where codigo_proveedor='" . $filatot2['codigo_proveedor'] . "'";
                    $resn = mysqli_query($conex, $sqln);
                    $filan = mysqli_fetch_array($resn);
                    $nombre = trim($filan['nombre_fiscal']);
                    if ($nombre == "")
                        $nombre = trim($filan['nombre_comercial']);
                    $coniva2 = $filatot2['imp'] + ($filatot2['imp'] * $filatot2['iva'] / 100);

                    echo '<tr class="data-row">
                    <td data-label="Documento">Pedido</td>
                    <td data-label="Numero">' . $filatot2['id_pedido'] . '</td>
                    <td data-label="Fecha">' . formatearFechaDmy($filatot2['ferec']) . '</td>
                    <td data-label="Cliente/Proveedor">' . $nombre . '</td>
                    <td data-label="Unidades">' . $filatot2['cant'] . '</td>
                </tr>';

                    if ($num >= $limite) {
                        $pag++;
                        $num = 0;
                        echo '</tbody></table></div><H1 class=SaltoDePagina> </H1>
                    <div class="report-page">
                    <!-- Report Header -->
                    <div class="main-title">
                        <h1>INFORME TRAZABILIDAD DE ARTICULOS</h1>
                    </div>
                
                    <!-- Page Number -->
                    <div class="page-info">
                        <span>Pagina: ' . $pag . '</span>
                    </div>
                
                    <!-- Filter Information -->
                    <div class="filter-info">
                        <p>Filtrado por: ' . $filtro . '</p>
                        <p>Trazabilidad entre fechas: Desde ' . formatearFechaDmy($desde) . ' hasta ' . formatearFechaDmy($hasta) . '</p>
                    </div>
                    <table class="article-trace-table">
                        <tbody>';
                    }

                }
            }

            if ($num >= $limite) {
                $pag++;
                $num = 0;
                echo '</tbody></table></div><H1 class=SaltoDePagina> </H1>
                    <div class="report-page">
                    <!-- Report Header -->
                    <div class="main-title">
                        <h1>INFORME TRAZABILIDAD DE ARTICULOS</h1>
                    </div>
                
                    <!-- Page Number -->
                    <div class="page-info">
                        <span>Pagina: ' . $pag . '</span>
                    </div>
                
                    <!-- Filter Information -->
                    <div class="filter-info">
                        <p>Filtrado por: ' . $filtro . '</p>
                        <p>Trazabilidad entre fechas: Desde ' . formatearFechaDmy($desde) . ' hasta ' . formatearFechaDmy($hasta) . '</p>
                    </div>
                    <table class="article-trace-table">
                        <tbody>';
            }


        }
        echo '<tr class="summary-row"><td colspan="5"><b>Stock Actual: ' . $totart . '</b></td></tr>';
        echo "</tbody></table>";
        ?>
        <!--<tr><td colspan=5 >&nbsp;</td></tr>-->
        </tbody>
        <img src="../img/0.png" onLoad="javascript:window.print();">
    </table>
</div>
</BODY>
</HTML>
