<?
require('../includes/conex.php');
require('../includes/funciones.php');


$filtro = $_REQUEST['filtro'];
$fecha = $_REQUEST['fecha'];

$fecha2 = $_REQUEST['fecha2'];
$codigo_cliente = $_REQUEST['codigo_cliente'];

if ($_REQUEST['oper'] == "cobrar") {

    $idcobro = $_REQUEST['idcobro'];
    $obs = $_REQUEST['obs'];
    $obs = array_diff($obs, array(""));
    $obs = array_values($obs);
    $fecha3 = $_REQUEST['fecha3'];

    $i = 0;
    foreach ($idcobro as $id) {

        //echo "ppp $id <br>";
        $tmp = explode("-", $id);
        //ver recibido
        $numr = str_replace("recibido", "", $tmp[1]);
        $sqlu = "update  cobros_facturas
          set
          " . $tmp[1] . "='$fecha3',
          obs" . $numr . "='$obs[$i]'
          where
          id='" . $tmp[0] . "'";
        echo $sqlu."<br>";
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
<body>
<div class="container-detalles">
    <form name="form_recibir" method="POST">
        <!-- Header Section -->
        <div class="header-section">
            <h1 class="header-title">Detalles de Cobros</h1>
            <p class="header-subtitle">Fecha(s): <?php echo $de . $ha; ?></p>
        </div>

        <!-- Filter Section -->
        <div class="filter-section">
            <div class="filter-options">
                <div class="filter-option">
                    <input type="radio" name="filtro" value="" id="todos"
                           onclick="window.location.href='?fecha=<?php echo $fecha; ?>&fecha2=<?php echo $fecha2; ?>&codigo_cliente=<?php echo $codigo_cliente; ?>&filtro='+this.value;" <?php if ($filtro == "") echo "checked"; ?>>
                    <label for="todos">Todos</label>
                </div>
                <div class="filter-option">
                    <input type="radio" name="filtro" value="p" id="pendientes"
                           onclick="window.location.href='?fecha=<?php echo $fecha; ?>&fecha2=<?php echo $fecha2; ?>&codigo_cliente=<?php echo $codigo_cliente; ?>&filtro='+this.value;" <?php if ($filtro == "p") echo "checked"; ?>>
                    <label for="pendientes">Pendientes</label>
                </div>
                <div class="filter-option">
                    <input type="radio" name="filtro" value="c" id="cobrados"
                           onclick="window.location.href='?fecha=<?php echo $fecha; ?>&fecha2=<?php echo $fecha2; ?>&codigo_cliente=<?php echo $codigo_cliente; ?>&filtro='+this.value;" <?php if ($filtro == "c") echo "checked"; ?>>
                    <label for="cobrados">Cobrados</label>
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
                    <th>Cliente</th>
                    <th>Teléfono</th>
                    <th>Nr Cobro</th>
                    <th>Importe</th>
                    <th>Fecha cobro</th>
                    <th>Cobrar<br><input type="date" name="fecha3" class="date-input" value="<?php $hoy = date("Y-m-d");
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

                if ($codigo_cliente != "")
                    $criterio = " and clientes.codigo_cliente='$codigo_cliente' ";

                $sql10 = "select
                      distinct clientes.codigo_cliente
                      from cobros_facturas,clientes
                      where
                      clientes.codigo_cliente=cobros_facturas.codigo_cliente
                      $criterio
                      and
                      (
                      fecha_cobro_1 between'$fecha' and '$fecha2'
                         or fecha_cobro_2  between'$fecha' and '$fecha2'
                         or fecha_cobro_3  between'$fecha' and '$fecha2'
                         or fecha_cobro_4  between'$fecha' and '$fecha2'
                         or fecha_cobro_5  between'$fecha' and '$fecha2'
                         or fecha_cobro_6  between'$fecha' and '$fecha2'
                      )
                      order by clientes.nombre_fiscal";
                //echo $sql10;
                $result10 = mysqli_query($conex, $sql10);

                while ($fila10 = mysqli_fetch_array($result10)) {

                    foreach ($fechas as $fecha4) {
                        $num3++;
                        $sql1 = "select cobros_facturas.*,
                              clientes.nombre_fiscal
                              from cobros_facturas,clientes
                              where
                              clientes.codigo_cliente=cobros_facturas.codigo_cliente
                              and clientes.codigo_cliente='" . $fila10['codigo_cliente'] . "'
                              and
                              (
                              fecha_cobro_1 = '$fecha4'
                                 or fecha_cobro_2 = '$fecha4'
                                 or fecha_cobro_3 = '$fecha4'
                                 or fecha_cobro_4 = '$fecha4'
                                 or fecha_cobro_5 = '$fecha4'
                                 or fecha_cobro_6 = '$fecha4'
                              )
                              order by clientes.nombre_fiscal,cobros_facturas.numero_factura";

                        $result1 = mysqli_query($conex, $sql1);
                        $hoy = date("Y-m-d");
                        $numc = 0;
                        $id_cobro = 0;
                        $recib = "";

                        while ($filas1 = mysqli_fetch_array($result1)) {
                            $num3++;
                            //ver cantidad cobros
                            $cantc = 0;
                            for ($i = 1; $i < 7; $i++) {

                                if ($filas1['valor_cobro_' . $i] != 0)
                                    $cantc++;
                            }
                            //fin
                            $id_cobro = 0;
                            $recib = "";
                            for ($i = 1; $i < 7; $i++) {
                                $num3++;
                                //var cantidad cobros
                                if ($filas1['valor_cobro_' . $i] != 0)

                                    //fin

                                    $obs = "obs" . $i;

                                if ($filas1['valor_cobro_' . $i] != 0 and $filas1['fecha_cobro_' . $i] == $fecha4) {
                                    $numc = $i;

                                    if ($filas1['recibido' . $i] != "" and $filas1['recibido' . $i] != "0000-00-00") {
                                        $estado = formatearFechaDmy($filas1['recibido' . $i]);
                                    } else {
                                        if ($filas1['fecha_cobro_' . $i] >= $hoy) {
                                            $estado = '<span class="a-cobrar-badge">A cobrar</span>';
                                        } else {
                                            $estado = '<span class="retraso-badge">Retraso</span>';
                                        }
                                        $id_cobro = $filas1['id'];
                                        $recib = "recibido" . $i;
                                    }

                                    $sqlc = "select nombre_fiscal,telefono from clientes,facturas where
                                         clientes.codigo_cliente=facturas.codigo_cliente
                                         and id_factura='" . $filas1['id_factura'] . "'";
                                    $resultc = mysqli_query($conex, $sqlc);
                                    $filac = mysqli_fetch_array($resultc);
                                    if ($filtro == "") {
                                        echo "
                                            <tr>
                                                <td data-label='Factura' class='factura-cell'>
                                                    <span class='factura-link' onclick=\"verFactura(event,'" . $filas1['id_factura'] . "');\">" . $filas1['numero_factura'] . "</span>
                                                </td>
                                                <td data-label='Fecha' class='fecha-cell'>
                                                    " . formatearFechaDmy($filas1['fecha_cobro_' . $i]) . "
                                                </td>
                                                <td data-label='Cliente' class='cliente-cell'>
                                                    " . $filac['nombre_fiscal'] . "
                                                </td>
                                                <td data-label='Teléfono' class='telefono-cell'>
                                                    " . $filac['telefono'] . "
                                                </td>
                                                <td data-label='Nr Cobro' class='cobro-cell'>
                                                    $numc/$cantc
                                                </td>
                                                <td data-label='Importe' class='importe-cell' style='text-align: right !important;'>
                                                    " . number_format($filas1['valor_cobro_' . $i], 4, ",", ".") . "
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
                                    } else if ($filtro == "p" and $id_cobro > 0) {
                                        echo "
                                            <tr>
                                                <td data-label='Factura' class='factura-cell'>
                                                    <span class='factura-link' onclick=\"verFactura(event,'" . $filas1['id_factura'] . "');\">" . $filas1['numero_factura'] . "</span>
                                                </td>
                                                <td data-label='Fecha' class='fecha-cell'>
                                                    " . formatearFechaDmy($filas1['fecha_cobro_' . $i]) . "
                                                </td>
                                                <td data-label='Cliente' class='cliente-cell'>
                                                    " . $filac['nombre_fiscal'] . "
                                                </td>
                                                <td data-label='Teléfono' class='telefono-cell'>
                                                    " . $filac['telefono'] . "
                                                </td>
                                                <td data-label='Nr Cobro' class='cobro-cell'>
                                                    $numc/$cantc
                                                </td>
                                                <td data-label='Importe' class='importe-cell' style='text-align: right !important;'>
                                                    " . number_format($filas1['valor_cobro_' . $i], 4, ",", ".") . "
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
                                        echo " </tr>";
                                    } else if ($filtro == "c" and $id_cobro <= 0) {
                                        echo "
                                            <tr>
                                                <td data-label='Factura' class='factura-cell'>
                                                    <span class='factura-link' onclick=\"verFactura(event,'" . $filas1['id_factura'] . "');\">" . $filas1['numero_factura'] . "</span>
                                                </td>
                                                <td data-label='Fecha' class='fecha-cell'>
                                                    " . formatearFechaDmy($filas1['fecha_cobro_' . $i]) . "
                                                </td>
                                                <td data-label='Cliente' class='cliente-cell'>
                                                    " . $filac['nombre_fiscal'] . "
                                                </td>
                                                <td data-label='Teléfono' class='telefono-cell'>
                                                    " . $filac['telefono'] . "
                                                </td>
                                                <td data-label='Nr Cobro' class='cobro-cell'>
                                                    $numc/$cantc
                                                </td>
                                                <td data-label='Importe' class='importe-cell' style='text-align: right !important;'>
                                                    " . number_format($filas1['valor_cobro_' . $i], 4, ",", ".") . "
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
                                    }
                                }
                            }
                        }
                    }
                }
                ?>
                </tbody>
            </table>
        </div>
        <!-- Action Section -->
        <div class="action-section">
            <input type="hidden" name="oper" value="cobrar">
            <button type="submit" name="submit" class="submit-btn">Cobrar marcados</button>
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
<script>
    function verFactura(e, id) {
        e.preventDefault();
        // Guardar el código cliente en sessionStorage
        sessionStorage.setItem('id_factura', id);
        // Redirigir a la página
        window.open('../inicio.php?page=facturas/listado', '', 'toolbar=no,location=no,status=no,menubar=no,scrollbars=yes,resizable=yes,width=1200,height=800');
        //borramos el item de sessionStorage
        sessionStorage.removeItem('id_factura');
    }
</script>
</body>
</HTML>
