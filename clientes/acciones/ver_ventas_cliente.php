<?php
require_once "../../includes/conex.php";
// Función para formatear fechas si no existe
if (!function_exists('formatearFechaDmy')) {
    function formatearFechaDmy($fecha) {
        if (empty($fecha) || $fecha == '0000-00-00' || $fecha == '0000-00-00 00:00:00') {
            return '';
        }
        $fechaObj = DateTime::createFromFormat('Y-m-d', $fecha);
        if (!$fechaObj) {
            $fechaObj = DateTime::createFromFormat('Y-m-d H:i:s', $fecha);
        }
        return $fechaObj ? $fechaObj->format('d/m/Y') : $fecha;
    }
}

$idCliente = $_POST['codigo_cliente'];

if ($conex->connect_error) {
    die("Error de conexión: " . $conex->connect_error);
}
mysqli_set_charset($conex, "utf8");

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
    WHERE a.codigo_cliente = '$idCliente'
      AND a.numero_albaran != 0
    and a.estado = 'cerrado'
    GROUP BY a.id_albaran, a.numero_albaran, a.fecha, a.codigo_cliente, a.iva
    ORDER BY a.fecha DESC, a.numero_albaran DESC LIMIT 100
";
$resultadoAlbaranes = mysqli_query($conex, $sqlAlbaranes);

if (!$resultadoAlbaranes) {
    die("Error en consulta de facturas simplificadas: " . mysqli_error($conex));
}


$sqlFacturas = "SELECT facturas.*, facturas.iva AS ivaa, 
       SUM(facturas_det.cantidad) AS cant, 
       SUM(facturas_det.importe) AS imp
FROM facturas
JOIN facturas_det ON facturas.id_factura = facturas_det.id_factura
WHERE facturas.codigo_cliente = '$idCliente' 
  AND facturas.numero_factura != 0
GROUP BY facturas.id_factura
ORDER BY facturas.fecha DESC, facturas.numero_factura DESC LIMIT 100;
";
$resultadoFacturas = mysqli_query($conex, $sqlFacturas);

if (!$resultadoFacturas) {
    die("Error en consulta de facturas: " . mysqli_error($conex));
}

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

if (!$resultadoPptos) {
    die("Error en consulta de presupuestos: " . mysqli_error($conex));
}

// Inicializar variable de contador
$cont = 0;
?>

<div class="card p-3">
    <div class="accordion" id="accordionDocumentos">
        <!-- ALBARANES -->
        <div class="accordion-item">
            <h2 class="accordion-header">
                <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseAlbaranes" aria-expanded="true" aria-controls="collapseAlbaranes">
                    ALBARANES
                </button>
            </h2>
            <div id="collapseAlbaranes" class="accordion-collapse collapse show" data-bs-parent="#accordionDocumentos">
                <div class="accordion-body">
                    <!-- Tabla Albaranes -->
                    <div class="container_contactos p-3">
                        <table class="table">
                            <thead>
                            <tr>
                                <th scope="col">Número</th>
                                <th scope="col">Fecha</th>
                                <th scope="col">Artículos</th>
                                <th scope="col">Importe s/IVA</th>
                                <th scope="col">Acciones</th>
                            </tr>
                            </thead>
                            <tbody>
                            <?php
                            while ($filaAlb = mysqli_fetch_array($resultadoAlbaranes)) {
                                if ($cont == 0) {
                                    $color = "#cecece";
                                    $cont = 1;
                                } else {
                                    $color = "#bcbcbc";
                                    $cont = 0;
                                }
                                echo "
                                <tr tabindex='0' bgcolor='$color'>
                                    <td>" . $filaAlb['numero_albaran'] . "</td>
                                    <td>" . formatearFechaDmy($filaAlb['fecha']) . "</td>
                                    <td>" . $filaAlb['cant'] . "</td>
                                    <td>" . number_format(($filaAlb['total'] / (1 + ($filaAlb['ivaa'] / 100))), 4, ',', '.') . "</td>
                                    <td>
                                        <button class='btn btn-info' onClick=\"imprimirFacturasSimplificadas(event, '" . $filaAlb['id_albaran'] . "')\"><i class='fa-solid fa-print'></i> Imprimir</button>
                                        <button class='btn btn-info' onClick=\"verFacturaSimplificada(event, '" . $filaAlb['id_albaran'] . "')\"><i class='fa fa-search'></i></button>
                                    </td>
                                </tr>";
                            }
                            ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- FACTURAS -->
        <div class="accordion-item">
            <h2 class="accordion-header">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFacturas" aria-expanded="false" aria-controls="collapseFacturas">
                    FACTURAS
                </button>
            </h2>
            <div id="collapseFacturas" class="accordion-collapse collapse" data-bs-parent="#accordionDocumentos">
                <div class="accordion-body">
                    <!-- Tabla Facturas -->
                    <div class="container_contactos p-3">
                        <table class="table">
                            <thead>
                            <tr>
                                <th scope="col">Factura</th>
                                <th scope="col">Fecha</th>
                                <th scope="col">Artículos</th>
                                <th scope="col">Importe s/IVA</th>
                                <th scope="col">Pagada</th>
                                <th scope="col">Acciones</th>
                            </tr>
                            </thead>
                            <tbody>
                            <?php
                            while ($filaFacturas = mysqli_fetch_array($resultadoFacturas)) {
                                $idf = $filaFacturas['numero_factura'];
                                $sqlc = "select * from cobros_facturas where numero_factura='$idf'";
                                $resc = mysqli_query($conex, $sqlc);
                                $filac = mysqli_fetch_array($resc);

                                for ($a = 1; $a < 7; $a++) {
                                    if ($filac['fecha_cobro_' . $a] != '0000-00-00' && $filac['fecha_cobro_' . $a] != '')
                                        if ($filac['recibido' . $a] != '0000-00-00' && $filac['recibido' . $a] != '')
                                            $switch1 = "<font color='blue'>SI</font>";
                                        else
                                            $switch1 = "<font color='red'>NO</font>";
                                }
                                if ($filac['fecha_cobro_1'] == '0000-00-00' || $filac['fecha_cobro_1'] == '')
                                    $switch1 = "<font color='red'>NO</font>";

                                echo "
                                <tr>
                                    <td>" . $filaFacturas['numero_factura'] . "</td>
                                    <td>" . formatearFechaDmy($filaFacturas['fecha']) . "</td>
                                    <td>" . $filaFacturas['cant'] . "</td>
                                    <td>" . number_format(($filaFacturas['total'] / (1 + ($filaFacturas['ivaa'] / 100))), 4, ',', '.') . "</td>
                                    <td>$switch1</td>
                                    <td>
                                        <button class='btn btn-info' onClick=\"imprimirFacturas(event, '" . $filaFacturas['id_factura'] . "')\"><i class='fa-solid fa-print'></i> Imprimir</button>
                                        <button class='btn btn-info' onClick=\"verFactura(event, '" . $filaFacturas['id_factura'] . "')\"><i class='fa fa-search'></i></button>
                                    </td>
                                </tr>";
                            }
                            ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- PRESUPUESTOS -->
        <div class="accordion-item">
            <h2 class="accordion-header">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapsePptos" aria-expanded="false" aria-controls="collapsePptos">
                    PRESUPUESTOS
                </button>
            </h2>
            <div id="collapsePptos" class="accordion-collapse collapse" data-bs-parent="#accordionDocumentos">
                <div class="accordion-body">
                    <!-- Tabla Presupuestos -->
                    <div class="container_contactos p-3">
                        <table class="table">
                            <thead>
                            <tr>
                                <th scope="col">Presupuesto</th>
                                <th scope="col">Fecha</th>
                                <th scope="col">Artículos</th>
                                <th scope="col">Importe s/IVA</th>
                                <th scope="col">Acciones</th>
                            </tr>
                            </thead>
                            <tbody>
                            <?php
                            while ($filaPptos = mysqli_fetch_array($resultadoPptos)) {
                                echo "
                                <tr>
                                    <td>" . $filaPptos['numero_presupuesto'] . "</td>
                                    <td>" . formatearFechaDmy($filaPptos['fecha']) . "</td>
                                    <td>" . $filaPptos['cant'] . "</td>
                                    <td>" . number_format(($filaPptos['total'] / (1 + ($filaPptos['ivaa'] / 100))), 4, ',', '.') . "</td>
                                    <td>
                                        <button class='btn btn-info' onClick=\"imprimirPptos(event, '" . $filaPptos['id_presupuesto'] . "')\"><i class='fa-solid fa-print'></i> Imprimir</button>
                                        <button class='btn btn-info' onClick=\"verPpto(event, '" . $filaPptos['id_presupuesto'] . "')\"><i class='fa fa-search'></i></button>
                                    </td>
                                </tr>";
                            }
                            ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>
    

    
