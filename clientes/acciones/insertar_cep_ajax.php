<?php
//alerta de errores
session_start();
header('Content-Type: text/html; charset=ISO-8859-1');
require("../../includes/conex.php");
require("../../includes/funciones.php");
if (isset($_REQUEST['query']) && $_REQUEST['query'] != "") {
    $q = mysqli_real_escape_string($conex, $_REQUEST['query']);

    if (isset($_REQUEST['identifier'])) {
        $sqlbb = "SELECT *,t_municipios.CodPostal as cp FROM t_provincias,t_municipios
              where
              t_provincias.CodProv=t_municipios.CodProv
              and " . $_REQUEST['identifier'] . " like'$q%'
              order by " . $_REQUEST['identifier'] . "
              limit 100";
        $rbb = mysqli_query($conex, $sqlbb); //(mysqli_error());
        $numr = mysqli_num_rows($rbb);
        if ($numr > 0) {
            echo '<div style=\'position:relative;height:300px;oferflow:auto;font-size:8pt;font-weight:normal;background-color:#ffffff;top:0px;Z-index:10000;\'><ul>' . "\n";
            while ($l = mysqli_fetch_array($rbb)) {
                $tipo = "m";
                $p = "<table style='font_family:times;font-size:7pt;' border='1' width='600'>
            <tr>
              <td width='10%' align='right'>
              " . $l['cp'] . "
              </td>
              <td td width='45%' >
              " . $l['Provincia'] . "
              </td>
              <td td width='45%' >
              <b>" . $l['Municipio'] . "</b>
              </td>
            </tr>
            </table>
  ";

                //$p = preg_replace('/(' . $q . ')/i', '<span style="font-weight:bold;">$1</span>', $p);
                echo "\t" . '<li id="autocomplete_' . $l['cp'] . '" rel="' . $l['cp'] . '_' . $l['Provincia'] . '_' . $l['Municipio'] . '">' . utf8_encode($p) . '</li>' . "\n";
            }
            echo '</ul></div>';
        }
    }
}
