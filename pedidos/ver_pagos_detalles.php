<?php
require_once '../includes/conex.php';
require_once '../includes/funciones.php';

$filtro = $_REQUEST['filtro'];
$fecha = $_REQUEST['fecha'];
$codigo_proveedor = $_REQUEST['codigo_proveedor'];

if ($codigo_proveedor != "")
    $criterio = " and proveedores.id='$codigo_proveedor' ";


$sqlp = "select nombre_fiscal from proveedores where id='$codigo_proveedor'";
$resp = mysqli_query($conex, $sqlp);
$filap = mysqli_fetch_array($resp);
$nombrep = $filap['nombre_fiscal'];
if ($nombrep == "") $nombrep = " TODOS ";

$fecha2 = $_REQUEST['fecha2'];

if ($_REQUEST['oper'] == "pagar") {
    $idcobro = $_REQUEST['idcobro'];
    $obs = $_REQUEST['obs'];
    $obs = array_diff($obs, array(""));
    $obs = array_values($obs);
    $fecha3 = $_REQUEST['fecha3'];

    $i = 0;
    foreach ($idcobro as $id) {
        $tmp = explode("-", $id);
        //ver pago
        $numr = str_replace("pago", "", $tmp[1]);
        $sqlu = "update pagos_facturas_proveedor
          set
          " . $tmp[1] . "='$fecha3',
          obs" . $numr . "='$obs[$i]'
          where
          id='" . $tmp[0] . "'";
        $resu = mysqli_query($conex, $sqlu);
        $i++;
    }


}

if ($fecha2 != "") {
    $de = "desde " . formatearFechaDmy($fecha);
    $ha = " hasta " . formatearFechaDmy($fecha2);
    $fechas = dates_inbetween($fecha, $fecha2);

} else {
    $de = "de " . formatearFechaDmy($fecha);
    $ha = "";
    $fechas = array($fecha);
}

?>
<HTML>
<HEAD>
    <TITLE>New Document</TITLE>
    <link rel="STYLESHEET" type="text/css" href="../css/sitio.css">
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            padding: 20px;
            background-color: #f4f7f6;
            color: #333;
        }
    </style>
</HEAD>
<BODY>
<div class="container-detalles">
    <form name="form_recibir" method="POST">
        <!-- Header Section -->
        <div class="header-section">
            <h1 class="header-title">Detalles de Pagos</h1>
            <p class="header-subtitle">Fecha(s): <?php echo $de . $ha; ?><br>Acreedor: <?php echo $nombrep; ?></p>
        </div>

        <!-- Filter Section -->
        <div class="filter-section">
            <div class="filter-options">
                <div class="filter-option">
                    <input type="radio" name="filtro" value="" id="todos"
                           onclick="window.location.href='?fecha=<?php echo $fecha; ?>&fecha2=<?php echo $fecha2; ?>&codigo_proveedor=<?php echo $codigo_proveedor; ?>&filtro='+this.value;" <?php if ($filtro == "") echo "checked"; ?>>
                    <label for="todos">Todos</label>
                </div>
                <div class="filter-option">
                    <input type="radio" name="filtro" value="p" id="pendientes"
                           onclick="window.location.href='?fecha=<?php echo $fecha; ?>&fecha2=<?php echo $fecha2; ?>&codigo_proveedor=<?php echo $codigo_proveedor; ?>&filtro='+this.value;" <?php if ($filtro == "p") echo "checked"; ?>>
                    <label for="pendientes">Pendientes</label>
                </div>
                <div class="filter-option">
                    <input type="radio" name="filtro" value="c" id="cobrados"
                           onclick="window.location.href='?fecha=<?php echo $fecha; ?>&fecha2=<?php echo $fecha2; ?>&codigo_proveedor=<?php echo $codigo_proveedor; ?>&filtro='+this.value;" <?php if ($filtro == "c") echo "checked"; ?>>
                    <label for="cobrados">Pagados</label>
                </div>
            </div>
        </div>

        <!-- Table Section -->
        <div class="table-container">
            <table class="cobros-table">
                <thead>
                <tr>
                    <th>Factura</th>
                    <th>Fecha</th>
                    <th>Acreedor</th>
                    <th>Teléfono</th>
                    <th>Nr Pago</th>
                    <th>Importe</th>
                    <th>Fecha pago</th>
                    <th>Pagar<br><input type="date" name="fecha3" class="date-input" value="<?php $hoy = date("Y-m-d");
                        echo $hoy; ?>">
                    </th>
                    <th>Observaciones</th>
                </tr>
                </thead>
                <tbody>
                <?
                $num3 = 0;

                if ($fecha2 == "")
                    $fecha2 = $fecha;

                $sql10 = "
                select distinct proveedores.id
                from pagos_facturas_proveedor,proveedores
                where proveedores.id=pagos_facturas_proveedor.codigo_proveedor
                $criterio
                and
                (
                    fecha_pago_1 between'$fecha' and '$fecha2'
                    or fecha_pago_2  between'$fecha' and '$fecha2'
                    or fecha_pago_3  between'$fecha' and '$fecha2'
                    or fecha_pago_4  between'$fecha' and '$fecha2'
                    or fecha_pago_5  between'$fecha' and '$fecha2'
                    or fecha_pago_6  between'$fecha' and '$fecha2'
                )
                order by proveedores.nombre_fiscal";

                $result10 = mysqli_query($conex, $sql10);//(mysqli_error());

                while ($fila10 = mysqli_fetch_array($result10)) {
                    foreach ($fechas as $fecha4) {
                        $num3++;
                        $sql1 = "
                        select pagos_facturas_proveedor.*, proveedores.nombre_fiscal
                        from pagos_facturas_proveedor, proveedores
                        where proveedores.id=pagos_facturas_proveedor.codigo_proveedor
                        and proveedores.id='" . $fila10['id'] . "'
                        and
                        (
                            fecha_pago_1 = '$fecha4'
                            or fecha_pago_2 = '$fecha4'
                            or fecha_pago_3 = '$fecha4'
                            or fecha_pago_4 = '$fecha4'
                            or fecha_pago_5 = '$fecha4'
                            or fecha_pago_6 = '$fecha4'
                        )
                        order by proveedores.nombre_fiscal,pagos_facturas_proveedor.numero_factura";

                        $result1 = mysqli_query($conex, $sql1);//(mysqli_error());
                        $hoy = date("Y-m-d");
                        $numc = 0;
                        $id_cobro = 0;
                        $recib = "";

                        while ($filas1 = mysqli_fetch_array($result1)) {
                            $num3++;
                            //ver cantidad cobros
                            $cantc = 0;
                            for ($i = 1; $i < 7; $i++) {

                                if ($filas1['valor_pago_' . $i] != 0)
                                    $cantc++;
                            }
                            //fin
                            $id_cobro = 0;
                            $recib = "";
                            for ($i = 1; $i < 7; $i++) {
                                $num3++;
                                //var cantidad cobros
                                if ($filas1['valor_pago_' . $i] != 0)

                                    //fin

                                    $obs = "obs" . $i;

                                if ($filas1['valor_pago_' . $i] != 0 and $filas1['fecha_pago_' . $i] == $fecha4) {
                                    $numc = $i;

                                    if ($filas1['pago' . $i] != "" and $filas1['pago' . $i] != "0000-00-00") {
                                        $estado = formatearFechaDmy($filas1['pago' . $i]);
                                        $sipago = 1;
                                    } else {
                                        if ($filas1['fecha_pago_' . $i] >= $hoy) {
                                            $estado = '<span class="a-cobrar-badge">A pagar</span>';
                                            $sipago = 2;
                                        } else {
                                            $estado = '<span class="retraso-badge">Retraso</span>';
                                        }
                                        $id_cobro = $filas1['id'];
                                        $recib = "pago" . $i;
                                        $sipago = 3;
                                    }

                                    $sqlc = "select nombre_fiscal,telefono1
                                    from proveedores
                                    where proveedores.id='" . $fila10['id'] . "'";
                                    $resultc = mysqli_query($conex, $sqlc);//(mysqli_error());
                                    $filac = mysqli_fetch_array($resultc);
                                    if ($filtro == "") {
                                        echo "
                                        <tr>
                                            <td data-label='Factura' class='factura-cell'>
                                                " . $filas1['numero_factura'] . "
                                            </td>
                                            <td data-label='Fecha' class='fecha-cell'>
                                                " . formatearFechaDmy($filas1['fecha_pago_' . $i]) . "
                                            </td>
                                            <td data-label='Cliente' class='cliente-cell'>
                                                " . $filac['nombre_fiscal'] . "
                                            </td>
                                            <td data-label='Teléfono' class='telefono-cell'>
                                                " . $filac['telefono1'] . "
                                            </td>
                                            <td data-label='Nr Cobro' class='cobro-cell'>
                                                $numc/$cantc
                                            </td>
                                            <td data-label='Importe' class='importe-cell' style='text-align: right !important;'>
                                                " . number_format($filas1['valor_pago_' . $i], 4, ",", ".") . "
                                            </td>
                                            <td data-label='Fecha cobro' class='fecha-cell'>
                                                " . $estado . "
                                            </td>
                                            <td data-label='Cobrar' class='checkbox-cell'>";
                                        if ($id_cobro > 0)
                                            echo "<input type='checkbox' name='idcobro[]' id='id$num3' value='$id_cobro-$recib' onclick=\"if(document.getElementById('id$num3').checked==true){document.getElementById('obs$num3').style.visibility='visible'} else {document.getElementById('obs$num3').value='';document.getElementById('obs$num3').style.visibility='hidden'}; \">";
                                        echo "</td><td data-label='Observaciones'>";
                                        if ($id_cobro > 0)
                                            echo "<input type='text' class='observaciones-input' size='20' name='obs[]' id='obs$num3' style='visibility:hidden;'>";
                                        else
                                            echo $filas1['obs' . $i];
                                        echo "</tr>";
                                        $valor_total += $filas1['valor_pago_' . $i];
                                        if ($sipago == 1)
                                            $valor_pago += $filas1['valor_pago_' . $i];
                                        else if ($sipago == 2 || $sipago == 3)
                                            $valor_no_pago += $filas1['valor_pago_' . $i];
                                    } else if ($filtro == "p" and $id_cobro > 0) {
                                        echo "
                                        <tr>
                                            <td data-label='Factura' class='factura-cell'>
                                                " . $filas1['numero_factura'] . "
                                            </td>
                                            <td data-label='Fecha' class='fecha-cell'>
                                                " . formatearFechaDmy($filas1['fecha_pago_' . $i]) . "
                                            </td>
                                            <td data-label='Cliente' class='cliente-cell'>
                                                " . $filac['nombre_fiscal'] . "
                                            </td>
                                            <td data-label='Teléfono' class='telefono-cell'>
                                                " . $filac['telefono1'] . "
                                            </td>
                                            <td data-label='Nr Cobro' class='cobro-cell'>
                                                $numc/$cantc
                                            </td>
                                            <td data-label='Importe' class='importe-cell' style='text-align: right !important;'>
                                                " . number_format($filas1['valor_pago_' . $i], 4, ",", ".") . "
                                            </td>
                                            <td data-label='Fecha cobro' class='fecha-cell'>
                                                " . $estado . "
                                            </td>
                                            <td data-label='Cobrar' class='checkbox-cell'>";
                                        if ($id_cobro > 0)
                                            echo "<input type='checkbox' name='idcobro[]' id='id$num3' value='$id_cobro-$recib' onclick=\"if(document.getElementById('id$num3').checked==true){document.getElementById('obs$num3').style.visibility='visible'} else {document.getElementById('obs$num3').value='';document.getElementById('obs$num3').style.visibility='hidden'}; \">";
                                        echo "</td><td data-label='Observaciones'>";
                                        if ($id_cobro > 0)
                                            echo "<input type='text' class='observaciones-input' size='20' name='obs[]' id='obs$num3' style='visibility:hidden;'>";
                                        else
                                            echo $filas1['obs' . $i];
                                        echo "</tr>";
                                        $valor_total += $filas1['valor_pago_' . $i];
                                        if ($sipago == 1)
                                            $valor_pago += $filas1['valor_pago_' . $i];
                                        else if ($sipago == 2 || $sipago == 3)
                                            $valor_no_pago += $filas1['valor_pago_' . $i];
                                    } else if ($filtro == "c" and $id_cobro <= 0) {
                                        echo "
                                        <tr>
                                            <td data-label='Factura' class='factura-cell'>
                                                " . $filas1['numero_factura'] . "
                                            </td>
                                            <td data-label='Fecha' class='fecha-cell'>
                                                " . formatearFechaDmy($filas1['fecha_pago_' . $i]) . "
                                            </td>
                                            <td data-label='Cliente' class='cliente-cell'>
                                                " . $filac['nombre_fiscal'] . "
                                            </td>
                                            <td data-label='Teléfono' class='telefono-cell'>
                                                " . $filac['telefono1'] . "
                                            </td>
                                            <td data-label='Nr Cobro' class='cobro-cell'>
                                                $numc/$cantc
                                            </td>
                                            <td data-label='Importe' class='importe-cell' style='text-align: right !important;'>
                                                " . number_format($filas1['valor_pago_' . $i], 4, ",", ".") . "
                                            </td>
                                            <td data-label='Fecha cobro' class='fecha-cell'>
                                                " . $estado . "
                                            </td>
                                            <td data-label='Cobrar' class='checkbox-cell'>";
                                        if ($id_cobro > 0)
                                            echo "<input type='checkbox' name='idcobro[]' id='id$num3' value='$id_cobro-$recib' onclick=\"if(document.getElementById('id$num3').checked==true){document.getElementById('obs$num3').style.visibility='visible'} else {document.getElementById('obs$num3').value='';document.getElementById('obs$num3').style.visibility='hidden'}; \">";
                                        echo "</td><td data-label='Observaciones'>";
                                        echo $filas1['obs' . $i];
                                        echo "</td></tr>";
                                        $valor_total += $filas1['valor_pago_' . $i];
                                        if ($sipago == 1)
                                            $valor_pago += $filas1['valor_pago_' . $i];
                                        else if ($sipago == 2 || $sipago == 3)
                                            $valor_no_pago += $filas1['valor_pago_' . $i];

                                    }
                                }
                            }
                        }
                    }
                }
                ?>
                <tr>
                    <td colspan='9' align='center'>
                        <font size='2'>
                            <?php echo "VALOR TOTAL: " . number_format($valor_total, 2, ',', '.') . " - PAGADOS: " . number_format($valor_pago, 2, ',', '.') . " - NO PAGADOS: " . number_format($valor_no_pago, 2, ',', '.') . " "; ?>
                        </font>
                    </td>
                </tr>
                </tbody>
            </table>
        </div>
        <!-- Action Section -->
        <div class="action-section">
            <input type="hidden" name="oper" value="pagar">
            <button type="submit" name="submit" class="submit-btn">Pagar marcados</button>
        </div>
    </form>
    <!-- Print Section -->
    <div class="print-section">
        <button class="print-btn" onclick="window.print();" title="Imprimir">
            <svg class="print-icon" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd"
                      d="M5 4v3H4a2 2 0 00-2 2v3a2 2 0 002 2h1v2a2 2 0 002 2h6a2 2 0 002-2v-2h1a2 2 0 002-2V9a2 2 0 00-2-2h-1V4a2 2 0 00-2-2H7a2 2 0 00-2 2zm8 0H7v3h6V4zM5 14H4v-2h1v2zm1 0v2h6v-2H6zm9-2h1v2h-1v-2z"
                      clip-rule="evenodd"></path>
            </svg>
        </button>
    </div>
</div>
</BODY>
</HTML>
