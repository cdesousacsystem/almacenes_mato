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