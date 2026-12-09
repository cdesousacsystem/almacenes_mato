<?php
//alerta de errores
//ini_set('display_errors', 1);
//ini_set('display_startup_errors', 1);
//error_reporting(E_ALL);
require_once "../includes/conex.php";
require_once "../includes/funciones.php";

session_start();

if ($conex->connect_error) {
    die("Error de conexión: " . $conex->connect_error);
}
mysqli_set_charset($conex, "utf8");

$sqlFp = "SELECT * FROM formas_pago";
$resultadoFp = $conex->query($sqlFp);

$sqlIva = "SELECT * FROM tipos_iva";
$resultadoIva = $conex->query($sqlIva);

$idCliente = $_REQUEST["id_cliente"];
$sql = "SELECT * FROM clientes WHERE codigo_cliente = $idCliente";
$resultado = $conex->query($sql);
$row = $resultado->fetch_array();

$tipoCliente = $row["tipo_cliente"];
$subTipoCliente = $row["sub_tipo"];

$cc = $row["cc"];
$banco1 = substr($cc, 0, 4);
$banco2 = substr($cc, 4, 4);
$banco3 = substr($cc, 8, 2);
$banco4 = substr($cc, 10, 10);

//LISTAR LOS CONTACTOS DEL CLIENTE
$sqlContactos = "SELECT * FROM contactos_cli WHERE codigo_cliente = '$idCliente'";
$resultContactos = mysqli_query($conex, $sqlContactos);

$arrayContactos = array();

while ($contacto = mysqli_fetch_array($resultContactos)) {
    $itemContacto = [
        "id" => $contacto['id_contacto'],
        "nombre" => $contacto['nombre_contacto'],
        "telefono" => $contacto['telefono_contacto'],
        "email" => $contacto['correo_contacto'],
    ];

    $arrayContactos[] = $itemContacto;
}

//LISTAR LOS DESCUENTOS EN FAMILIAS DEL CLIENTE
$sqlDtoFamilias = "select * from clientes_familias where codigo_cliente='$idCliente'";
$resultadoDtoFamilias = mysqli_query($conex, $sqlDtoFamilias);

$arrayDtoFamilias = array();

while ($dtoFamilia = mysqli_fetch_array($resultadoDtoFamilias)) {
    $sqlNombre = "SELECT nombre FROM familias WHERE id_familia = '" . $dtoFamilia['id_familia'] . "'";
    $resultadoNombre = mysqli_query($conex, $sqlNombre);
    $rowNombre = mysqli_fetch_array($resultadoNombre);

    $itemDtoFamilia = [
        "id" => $dtoFamilia['id'],
        "id_familia" => $dtoFamilia['id_familia'],
        "nombre" => $rowNombre['nombre'],
        "dto" => $dtoFamilia['dto'],
    ];

    $arrayDtoFamilias[] = $itemDtoFamilia;
}

//LISTAR LOS DESCUENTOS EN ARTICULOS DEL CLIENTE
$sqlDtoArticulos = "select * from clientes_articulos where codigo_cliente='$idCliente'";
$resultadoDtoArticulos = mysqli_query($conex, $sqlDtoArticulos);

$arrayDtoArticulos = array();

while ($dtoArticulo = mysqli_fetch_array($resultadoDtoArticulos)) {
    $sqlNombre = "SELECT descripcion1 FROM articulos WHERE id_articulo = '" . $dtoArticulo['id_articulo'] . "'";
    $resultadoNombre = mysqli_query($conex, $sqlNombre);
    $rowNombre = mysqli_fetch_array($resultadoNombre);

    $itemDtoArticulo = [
        "id" => $dtoArticulo['id'],
        "id_articulo" => $dtoArticulo['id_articulo'],
        "nombre" => $rowNombre['descripcion1'],
        "dto" => $dtoArticulo['dto'],
        "valor" => $dtoArticulo['dto_valor'],
    ];

    $arrayDtoArticulos[] = $itemDtoArticulo;
}

//AÑADIMOS CONSULTA PARA OBTENER LOS ARTICULOS DEL CLIENTE DE LOS PRESUPUESTOS, ALBARANES Y FACTURAS

//ALBARANES
$sqlAlbaranes = "
    SELECT 
        a.id_albaran,
        a.numero_albaran,
        a.fecha,
        a.codigo_cliente,
        a.total,
        a.iva AS ivaa,
        SUM(ad.cantidad) AS cant,
        SUM(ad.importe) AS imp
    FROM albaranes a
    INNER JOIN albaranes_det ad ON a.id_albaran = ad.id_albaran
    WHERE a.codigo_cliente = ?
      AND a.numero_albaran != 0
    and a.estado = 'cerrado'
    GROUP BY a.id_albaran, a.numero_albaran, a.fecha, a.codigo_cliente, a.iva
    ORDER BY a.fecha DESC, a.numero_albaran DESC LIMIT 100
";
$stmtAlbaranes = $conex->prepare($sqlAlbaranes);
$stmtAlbaranes->bind_param("s", $idCliente);
$stmtAlbaranes->execute();
$resultadoAlbaranes = $stmtAlbaranes->get_result();

//FACTURAS
$sqlFacturas = "
    SELECT 
        f.id_factura,
        f.numero_factura,
        f.fecha,
        f.codigo_cliente,
        f.total,
        f.iva AS ivaa,
        SUM(fd.cantidad) AS cant,
        SUM(fd.importe) AS imp
    FROM facturas f
    INNER JOIN facturas_det fd ON f.id_factura = fd.id_factura
    WHERE f.codigo_cliente = ?
      AND f.numero_factura != 0
    GROUP BY f.id_factura, f.numero_factura, f.fecha, f.codigo_cliente, f.iva
    ORDER BY f.fecha DESC, f.numero_factura DESC LIMIT 100
";
$stmtFacturas = $conex->prepare($sqlFacturas);
$stmtFacturas->bind_param("s", $idCliente);
$stmtFacturas->execute();
$resultadoFacturas = $stmtFacturas->get_result();

//PRESUPUESTOS
$sqlPptos = "
    SELECT 
        p.id_presupuesto,
        p.numero_presupuesto,
        p.fecha,
        p.codigo_cliente,
        p.total,
        p.iva AS ivaa,
        SUM(pd.cantidad) AS cant,
        SUM(pd.importe) AS imp
    FROM presupuestos p
    INNER JOIN presupuestos_det pd ON p.id_presupuesto = pd.id_presupuesto
    WHERE p.codigo_cliente = ?
      AND p.numero_presupuesto != 0
    GROUP BY p.id_presupuesto, p.numero_presupuesto, p.fecha, p.codigo_cliente, p.iva
    ORDER BY p.fecha DESC, p.numero_presupuesto DESC LIMIT 100
";
$stmtPptos = $conex->prepare($sqlPptos);
$stmtPptos->bind_param("s", $idCliente);
$stmtPptos->execute();
$resultadoPptos = $stmtPptos->get_result();

// Obtener contenido de los tabs
ob_start();
include 'tabs_editar/tab_datos_generales.php';
$tab_datos_generales = ob_get_clean();

ob_start();
include 'tabs_editar/tab_datos_financieros.php';
$tab_datos_financieros = ob_get_clean();

ob_start();
include 'tabs_editar/tab_otros.php';
$tab_otros = ob_get_clean();

ob_start();
include 'tabs_editar/tab_datos_factura.php';
$tab_datos_factura = ob_get_clean();

ob_start();
include 'tabs_editar/tab_descuentos.php';
$tab_descuentos = ob_get_clean();

ob_start();
include 'tabs_editar/tab_ventas.php';
$tab_ventas = ob_get_clean();

ob_start();
include 'tabs_editar/tab_articulos.php';
$tab_articulos = ob_get_clean();


$htmlContent = '
<form enctype="multipart/form-data" id="form_editar_cliente">
    <input type="hidden" name="contactos">
    <input type="hidden" name="dto_familias">
    <input type="hidden" name="dto_articulos">
    <input type="hidden" id="id_cliente" name="id_cliente" value="' . $idCliente . '">
    <input type="hidden" id="tipo" value="' . $tipoCliente . '">
    <input type="hidden" id="sub_tipo" value="' . $subTipoCliente . '">
    <!-- Nav tabs -->
    <ul class="nav nav-tabs" id="myTab" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link active" id="datos-generales-tab-e" data-bs-toggle="tab"
                    data-bs-target="#datos-generales-e" type="button" role="tab" aria-controls="datos-generales-e"
                    aria-selected="true">GENERAL
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="datos-financieros-tab" data-bs-toggle="tab"
                    data-bs-target="#datos-financieros_e" type="button" role="tab" aria-controls="datos-financieros_e"
                    aria-selected="true">DATOS FINANCIEROS
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="otros-tab" data-bs-toggle="tab"
                    data-bs-target="#otros_e" type="button" role="tab" aria-controls="otros_e"
                    aria-selected="true">OTROS DATOS
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="datos-factura-tab" data-bs-toggle="tab"
                    data-bs-target="#datos-factura" type="button" role="tab" aria-controls="datos-factura"
                    aria-selected="true">DATOS DE FACTURA
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="descuentos-tab" data-bs-toggle="tab"
                    data-bs-target="#descuentos" type="button" role="tab" aria-controls="descuentos"
                    aria-selected="true">DESCUENTOS
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="ventas-tab" data-bs-toggle="tab"
                    data-bs-target="#ventas" type="button" role="tab" aria-controls="ventas"
                    aria-selected="true">VENTAS
            </button>
        </li>
         <li class="nav-item" role="presentation">
            <button class="nav-link" id="articulos-tab" data-bs-toggle="tab" data-bs-target="#articulos_e"
                type="button" role="tab" aria-controls="articulos_e" aria-selected="false">ARTICULOS
            </button>
        </li>
    </ul>
    <!-- Tab panes -->
    <div class="tab-content" id="myTabContent">
        <div class="tab-pane fade show active p-3" id="datos-generales-e" role="tabpanel"
             aria-labelledby="datos-generales-tab-e">
             ' . $tab_datos_generales . '
        </div>
        <div class="tab-pane fade p-3" id="datos-financieros_e" role="tabpanel" aria-labelledby="datos-financieros-tab">
            ' . $tab_datos_financieros . '
        </div>
        <div class="tab-pane fade p-3" id="otros_e" role="tabpanel" aria-labelledby="otros-tab">
            ' . $tab_otros . '
        </div>
        <div class="tab-pane fade p-3" id="datos-factura" role="tabpanel" aria-labelledby="datos-factura-tab">
            ' . $tab_datos_factura . '
        </div>
        <div class="tab-pane fade p-3" id="descuentos" role="tabpanel" aria-labelledby="descuentos-tab">
            ' . $tab_descuentos . '
        </div>
        <div class="tab-pane fade p-3" id="ventas" role="tabpanel" aria-labelledby="ventas-tab">
            ' . $tab_ventas . '
        </div>
        <div class="tab-pane fade p-3" id="articulos_e" role="tabpanel" aria-labelledby="articulos-tab">
            ' . $tab_articulos . '
        </div>
    </div>
</form>';

echo json_encode([
    'htmlContent' => $htmlContent,
    'contactos' => $arrayContactos,
    'dtoFamilias' => $arrayDtoFamilias,
    'dtoArticulos' => $arrayDtoArticulos
]);
?>