<?php
session_start();
require_once "../../includes/conex.php";
require_once "../../includes/funciones.php";

mysqli_set_charset($conex, "utf8");

$tabla = $_POST["tabla"];
$columna = $_POST["columna"];
$columna2 = $_POST["columna2"];
$id = $_POST["id"];
$html_content = "";
$contador = 0;
$estado = isset($_POST["estado"]) ? $_POST["estado"] : '';
if ($estado == 'cerrado') {
    $bloqueado = 'disabled';
} else {
    $bloqueado = '';
}

$sqlDetalles = "SELECT * FROM $tabla WHERE $columna = '$id' ORDER BY $columna2 DESC";
$resultadoDetalles = mysqli_query($conex, $sqlDetalles);
$contador = 0;
while ($filaDetalles = mysqli_fetch_array($resultadoDetalles)) {
    if ($tabla == "pedidos_det" || $tabla == "albaranes_pedidos_det") {
        if ($contador % 2 == 0) {
            $color_det = '#ffffffce; padding-top: 0px; padding-bottom: 0px;';
        } else {
            $color_det = '#f5f5f5ce; padding-top: 0px; padding-bottom: 0px;';
        }
        $id_detalle = $filaDetalles[$columna2];
        $id_articulo = $filaDetalles['id_articulo'];
        $html_content .= "<tr id='detalle-$contador'>";
        $html_content .= "<td style='background-color:$color_det'><input $bloqueado style='background-color:$color_det;border:none;min-width:400px;' type='text' class='form-control form-control-sm' value='" . $filaDetalles['descripcion'] . "' onchange='asignarEventosCalculo($contador, false)' title='" . $filaDetalles['descripcion'] . "'></td>";
        $html_content .= "<td style='background-color:$color_det'><input $bloqueado style='background-color:$color_det;border:none' type='number' class='form-control form-control-sm' value='" . round($filaDetalles['cantidad'], 2) . "' onchange='asignarEventosCalculo($contador, false)'></td>";
        $html_content .= "<td style='background-color:$color_det'><input $bloqueado style='background-color:$color_det;border:none;text-align:right' type='number' class='form-control form-control-sm' value='" . round($filaDetalles['coste'], 4) . "' onchange='asignarEventosCalculo($contador, false)'></td>";
        $html_content .= "<td style='background-color:$color_det'><input $bloqueado style='background-color:$color_det;border:none;text-align:right' type='number' class='form-control form-control-sm' value='" . round($filaDetalles['dto'], 4) . "' onchange='asignarEventosCalculo($contador, false)'></td>";
        $html_content .= "<td style='background-color:$color_det'><input $bloqueado style='background-color:$color_det;border:none;text-align:right' type='number' class='form-control form-control-sm' value='" . round($filaDetalles['importe'], 4) . "' onchange='asignarEventosCalculo($contador, false)' readonly></td>";
        $html_content .= "<td style='background-color:$color_det'>
                            <div class='btn-group' style='margin-top: 2px; margin-bottom: 2px;'>
                                <button type='button' $bloqueado class='btn btn-sm btn-success' onclick='saveDetalleEdicion(event, $contador, $id_detalle)'><i class='fa fa-save'></i></button>
                                <button type='button' $bloqueado class='btn btn-sm btn-danger' onclick='deleteDetalle(event, $id_detalle, $contador, $id)'><i class='fa fa-trash'></i></button>
                                <button type='button' $bloqueado class='btn btn-sm btn-info' onclick='verArticulo(event, $id_articulo)'><i class='fa fa-eye'></i></button>
                            </div>
                          </td>";
        $html_content .= "</tr>";
        $contador++;
    } else {
        if ($contador % 2 == 0) {
            $color_det = '#ffffffce; padding-top: 0px; padding-bottom: 0px;';
        } else {
            $color_det = '#f5f5f5ce; padding-top: 0px; padding-bottom: 0px;';
        }
        $id_detalle = $filaDetalles[$columna2];
        $id_articulo = $filaDetalles['id_articulo'];
        $html_content .= "<tr id='detalle-$contador'>";
        $html_content .= "<td style='background-color:$color_det'><input $bloqueado style='background-color:$color_det;border:none;min-width:400px;' type='text' class='form-control form-control-sm' value='" . $filaDetalles['descripcion'] . "' onchange='asignarEventosCalculo($contador, false)' title='" . $filaDetalles['descripcion'] . "'></td>";
        $html_content .= "<td style='background-color:$color_det'><input $bloqueado style='background-color:$color_det;border:none' type='number' class='form-control form-control-sm' value='" . round($filaDetalles['cantidad'], 2) . "' onchange='asignarEventosCalculo($contador, false)'></td>";
        $html_content .= "<td style='background-color:$color_det'><input $bloqueado style='background-color:$color_det;border:none;text-align:right' type='number' class='form-control form-control-sm' value='" . round($filaDetalles['coste'], 4) . "' onchange='asignarEventosCalculo($contador, false)'></td>";
        $html_content .= "<td style='background-color:$color_det'><input $bloqueado style='background-color:$color_det;border:none;text-align:right' type='number' class='form-control form-control-sm' value='" . round($filaDetalles['precio_uni'], 4) . "' onchange='asignarEventosCalculo($contador, false)'></td>";
        $html_content .= "<td style='background-color:$color_det'><input $bloqueado style='background-color:$color_det;border:none;text-align:right' type='number' class='form-control form-control-sm' value='" . round($filaDetalles['dto'], 4) . "' onchange='asignarEventosCalculo($contador, false)'></td>";
        $html_content .= "<td style='background-color:$color_det'><input $bloqueado style='background-color:$color_det;border:none;text-align:right' type='number' class='form-control form-control-sm' value='" . round($filaDetalles['importe'], 4) . "' onchange='asignarEventosCalculo($contador, false)' readonly></td>";
        $html_content .= "<td style='background-color:$color_det'>
                            <div class='btn-group' style='margin-top: 2px; margin-bottom: 2px;'>
                                <button type='button' $bloqueado class='btn btn-sm btn-success' onclick='saveDetalleEdicion(event, $contador, $id_detalle)'><i class='fa fa-save'></i></button>
                                <button type='button' $bloqueado class='btn btn-sm btn-danger' onclick='deleteDetalle(event, $id_detalle, $contador, $id)'><i class='fa fa-trash'></i></button>
                                <button type='button' $bloqueado class='btn btn-sm btn-info' onclick='verArticulo(event, $id_articulo)'><i class='fa fa-eye'></i></button>
                            </div>
                          </td>";
        $html_content .= "</tr>";
        $contador++;
    }
}

if ($resultadoDetalles) {
    echo json_encode(["success" => true, "detalles" => $html_content]);
}
