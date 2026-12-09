<?php
include "../../includes/conex.php";
$estado = $_POST['estado'] ?? $_GET['estado'] ?? 'abierto';


//SI el estado es "cerrado" y no está deshabilitado, proceder a insertar la factura en VeriFactu
if ($estado == "cerrado") {
    $envioExitoso = true; // Variable para controlar el éxito del envío

    //Funcion para insertar la factura en invoices
    function insertarFactura($backend_token, $empresa_id, $datosFactura, $factura_rectificada_id)
    {
//       $apiUrl = "http://localhost/csystem_nuevo/verifactu/verifactu.php/api/{$backend_token}/{$empresa_id}/invoices/{$factura_rectificada_id}/rect";
        $apiUrl = "https://csystem.c-systemonline.com/csystem_nuevo/verifactu/verifactu.php/api/{$backend_token}/{$empresa_id}/invoices/{$factura_rectificada_id}/rect";

        $ch = curl_init($apiUrl);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($datosFactura));
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false); // Desactivar verificación SSL si es necesario
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);// Desactivar verificación de host SSL si es necesario
        $response = curl_exec($ch);
        $httpcode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        return [
            'status' => $httpcode,
            'response' => json_decode($response, true)
        ];
    }

    //funcion para procesar el envio de las facturas
    function procesarEnvioFactura($backend_token, $verifactu_id)
    {
//       $processUrl = "http://localhost/csystem_nuevo/verifactu/verifactu.php/api/{$backend_token}/process/{$verifactu_id}";
        $processUrl = "https://csystem.c-systemonline.com/csystem_nuevo/verifactu/verifactu.php/api/{$backend_token}/process/{$verifactu_id}";

        $ch = curl_init($processUrl);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
        curl_setopt($ch, CURLOPT_HTTPGET, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false); // Desactivar verificación SSL si es necesario
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);// Desactivar verificación de host SSL si es necesario
        $response = curl_exec($ch);
        curl_close($ch);

        return json_decode($response, true);
    }

    function obtenerCodigoQR($backend_token, $empresa_id, $verifactu_id, $outputFile = null)
    {
        // Asegurarse de que el directorio imgQR existe
        $imgQRDir = __DIR__ . '/imgQR';
        if (!is_dir($imgQRDir)) {
            mkdir($imgQRDir, 0777, true);
        }

        if ($outputFile === null) {
            $outputFile = $imgQRDir . '/' . $verifactu_id . '.png';
        }

//       $url = "http://localhost/csystem_nuevo/verifactu/verifactu.php/api/{$backend_token}/{$empresa_id}/invoices/{$verifactu_id}/qr";
        $url = "https://csystem.c-systemonline.com/csystem_nuevo/verifactu/verifactu.php/api/{$backend_token}/{$empresa_id}/invoices/{$verifactu_id}/qr";
        $ch = curl_init($url);
        $fp = fopen($outputFile, 'wb');
        curl_setopt($ch, CURLOPT_FILE, $fp);
        curl_setopt($ch, CURLOPT_HEADER, 0);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false); // Desactivar verificación SSL si es necesario
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);// Desactivar verificación de host SSL si es necesario
        curl_exec($ch);
        curl_close($ch);
        fclose($fp);
        return file_exists($outputFile);
    }

    include "../../verifactu/includes/verifactu.token.php"; // Asegúrate de que este archivo contiene la variable $backend_token
    $empresa_id = 1; // ID de la empressa en verifactu en la tabla companies, si hubiera varias empresas, deberías obtenerlo dinámicamente
    $tipo_factura = 'R1'; // Tipo de factura, puede ser 'F1' para factura normal con persona física o jurídica,
    $id_factura = intval($_POST['id_factura'] ?? $_GET['id_factura'] ?? 0);
    //TRAEMOS LOS DATOS DE LA FACTURA PARA OBTENER LOS DATOS DEL CLIENTE
    $sqlDatosFactura = "SELECT * FROM facturas_rect WHERE id_factura = '$id_factura'";
    $resultDatosFactura = mysqli_query($conex, $sqlDatosFactura);


    if ($resultDatosFactura && mysqli_num_rows($resultDatosFactura) > 0) {

        $datosFacturaFila = mysqli_fetch_assoc($resultDatosFactura);
        $codigoClienteFactura = $datosFacturaFila['codigo_cliente'];
        //obtenemos el numero de la factura rectificada de la tabla facturas_rect
        $numeroFacturaRectificada = $datosFacturaFila['numero_factura_rectificada'];
        //buscamo el id de la factura rectificada en la tabla facturas
        $sqlFacturaRectificada = "SELECT id_verifactu FROM facturas WHERE numero_factura = '$numeroFacturaRectificada'";
        $resultFacturaRectificada = mysqli_query($conex, $sqlFacturaRectificada);
        if ($resultFacturaRectificada && mysqli_num_rows($resultFacturaRectificada) > 0) {
            $facturaRectificadaFila = mysqli_fetch_assoc($resultFacturaRectificada);
            $factura_rectificada_id = $facturaRectificadaFila['id_verifactu'];


            $sqlCliente = "SELECT * FROM clientes WHERE codigo_cliente = '$codigoClienteFactura'";
            $resultCliente = mysqli_query($conex, $sqlCliente);

            if ($resultCliente && mysqli_num_rows($resultCliente) > 0) {
                $clienteFila = mysqli_fetch_assoc($resultCliente);
                // Sanitizar y normalizar los datos del cliente para evitar inyección y errores de formato
                // var_dump($clienteFila);
                $nombreClienteFactura = isset($clienteFila['nombre_fiscal']) ? ucfirst(trim(htmlspecialchars(mb_strtolower($clienteFila['nombre_fiscal'], 'UTF-8')))) : NULL;
                $cifClienteFactura = isset($clienteFila['cif']) ? strtoupper(str_replace([' ', '-'], '', trim(htmlspecialchars($clienteFila['cif'])))) : NULL;
                $direccionClienteFactura = isset($clienteFila['direccion']) ? htmlspecialchars(trim($clienteFila['direccion'])) : NULL;
                $codigoPostalClienteFactura = isset($clienteFila['cp']) ? htmlspecialchars(trim($clienteFila['cp'])) : NULL;
                $poblaciónClienteFactura = isset($clienteFila['poblacion']) ? htmlspecialchars(trim($clienteFila['poblacion'])) : NULL;
                $provinciaClienteFactura = isset($clienteFila['provincia']) ? htmlspecialchars(trim($clienteFila['provincia'])) : NULL;
                $emailClienteFactura = isset($clienteFila['email']) ? htmlspecialchars(trim($clienteFila['email'])) : NULL;
                $paisClienteFactura = 'ES'; // Asignar país por defecto

                //Vemos si la factura ya esta insertada o no en VeriFactu
                $sqlVerifactu = "SELECT id_verifactu FROM facturas_rect WHERE id_factura = '$id_factura'";
                $resultVerifactu = mysqli_query($conex, $sqlVerifactu);
                $verifactuFila = mysqli_fetch_assoc($resultVerifactu);
                $verifactuId = $verifactuFila['id_verifactu'];

                //si no esta insertada, la insertamos
                if ($verifactuId == 0) {
                    // 🧾 Insertar la factura en VeriFactu
                    $datosFactura = [
                        "name" => $nombreClienteFactura,
                        "vat_id" => $cifClienteFactura,
                        "address" => $direccionClienteFactura,
                        "postal_code" => $codigoPostalClienteFactura,
                        "city" => $poblaciónClienteFactura,
                        "state" => $provinciaClienteFactura,
                        "email" => $emailClienteFactura,
                        "country" => $paisClienteFactura,
                        //obtenemos los detalles de la factura de la tabla facturas_det cuyo campo id_factura sea igual al id de la factura actual
                        "lines" => []
                    ];
                    $sqlDetallesFactura = "SELECT * FROM facturas_rect_det WHERE id_factura = '$id_factura' AND linea != 1";
                    $resultDetallesFactura = mysqli_query($conex, $sqlDetallesFactura);
                    if ($resultDetallesFactura && mysqli_num_rows($resultDetallesFactura) > 0) {
                        while ($detalleFila = mysqli_fetch_assoc($resultDetallesFactura)) {
                            //cogemos el importe del detalle y lo dividimos entre la cantidad para sacar el precio unitario
                            $importeDetalle = floatval($detalleFila['importe']);
                            $cantidadDetalle = floatval($detalleFila['cantidad']);
                            $precioUnitario = $importeDetalle / $cantidadDetalle;

                            echo "Detalle: " . htmlspecialchars(trim($detalleFila['descripcion'])) . "<br>";
                            echo "Cantidad: " . floatval($detalleFila['cantidad']) . "<br>";
                            echo "Precio Unitario: " . $precioUnitario . "<br>";
                            $datosFactura['lines'][] = [
                                "descr" => htmlspecialchars(trim($detalleFila['descripcion'])),
                                "units" => floatval($detalleFila['cantidad']),
                                "price" => $precioUnitario,
                                "vat" => floatval($datosFacturaFila['iva'])

                            ];
                        }
                        //solo insertamos si hay detalles de la factura
                        $insertResult = insertarFactura($backend_token, $empresa_id, $datosFactura, $factura_rectificada_id);
                        //insertamos el id_verifactu en la tabla facturas
                        if ($insertResult['status'] == 201) {
                            $verifactuId = $insertResult['response']['id'];
                            $sqlUpdateVerifactu = "UPDATE facturas_rect SET id_verifactu = '$verifactuId' WHERE id_factura = '$id_factura'";
                            mysqli_query($conex, $sqlUpdateVerifactu);
                            echo "✅ Factura insertada correctamente en VeriFactu con ID: $verifactuId.<br>";
                        } else {
                            echo "❌ Error al insertar la factura en VeriFactu. Código: " . $insertResult['status'] . "<br>";
                        }
                    } else {
                        echo "❌ No se encontraron detalles de la factura.";
                        $sqlVolverEstado = "UPDATE facturas_rect SET estado = 'abierto' WHERE id_factura = $id_factura";
                        mysqli_query($conex, $sqlVolverEstado);
                        $envioExitoso = false;
                    }
                } else {
                    echo "✅ La factura ya está insertada en VeriFactu con ID: $verifactuId.<br>";

                    // Actualizamos los detalles de la factura en VeriFactu
                    //obtenemos los detalles de la factura de la tabla facturas_det cuyo campo id_factura sea igual al id de la factura actual
                    $sqlDetallesFactura = "SELECT * FROM facturas_rect_det WHERE id_factura = '$id_factura' AND linea != 1";
                    $resultDetallesFactura = mysqli_query($conex, $sqlDetallesFactura);
                    if ($resultDetallesFactura && mysqli_num_rows($resultDetallesFactura) > 0) {
                        //solo actualizamos si hay detalles de la factura
                        //borramos tanto los detalles como la factura en VeriFactu
                        $sqlDeleteFactura = "DELETE FROM invoices WHERE id = '$verifactuId'";
                        $deleteResult = mysqli_query($conex, $sqlDeleteFactura);
                        //borramos los detalles de la factura
                        $sqlDeleteDetalles = "DELETE FROM invoice_lines WHERE invoice_id = '$verifactuId'";
                        mysqli_query($conex, $sqlDeleteDetalles);
                        // 🧾 Insertar la factura en VeriFactu
                        $datosFactura = [
                            // "id" => $verifactuId, // Usamos el ID de la factura anterior borrada
                            "name" => $nombreClienteFactura,
                            "vat_id" => $cifClienteFactura,
                            "address" => $direccionClienteFactura,
                            "postal_code" => $codigoPostalClienteFactura,
                            "city" => $poblaciónClienteFactura,
                            "state" => $provinciaClienteFactura,
                            "email" => $emailClienteFactura,
                            "country" => $paisClienteFactura,
                            //obtenemos los detalles de la factura de la tabla facturas_det cuyo campo id_factura sea igual al id de la factura actual
                            "lines" => []
                        ];
                        $sqlDetallesFactura = "SELECT * FROM facturas_rect_det WHERE id_factura = '$id_factura' AND linea != 1";
                        $resultDetallesFactura = mysqli_query($conex, $sqlDetallesFactura);
                        if ($resultDetallesFactura && mysqli_num_rows($resultDetallesFactura) > 0) {
                            while ($detalleFila = mysqli_fetch_assoc($resultDetallesFactura)) {
                                $datosFactura['lines'][] = [
                                    "descr" => htmlspecialchars(trim($detalleFila['descripcion'])),
                                    "units" => floatval($detalleFila['cantidad']),
                                    "price" => floatval($detalleFila['precio_uni']),
                                    "vat" => floatval($datosFacturaFila['iva'])
                                ];
                            }
                            //solo insertamos si hay detalles de la factura
                            $insertResult = insertarFactura($backend_token, $empresa_id, $datosFactura, $factura_rectificada_id);
                            // print_r($insertResult);
                            //insertamos el id_verifactu en la tabla facturas
                            if ($insertResult['status'] == 201) {
                                $verifactuId = $insertResult['response']['id'];
                                $sqlUpdateVerifactu = "UPDATE facturas_rect SET id_verifactu = '$verifactuId' WHERE id_factura = '$id_factura'";
                                mysqli_query($conex, $sqlUpdateVerifactu);
                                echo "✅ Factura insertada correctamente en VeriFactu con ID: $verifactuId.<br>";
                            } else {
                                echo "❌ Error al insertar la factura en VeriFactu. Código: " . $insertResult['status'] . "<br>";
                            }
                        } else {
                            echo "❌ No se encontraron detalles de la factura.";
                            $sqlVolverEstado = "UPDATE facturas_rect SET estado = 'abierto' WHERE id_factura = $id_factura";
                            mysqli_query($conex, $sqlVolverEstado);
                            $envioExitoso = false;
                        }


                    } else {
                        echo "❌ No se encontraron detalles de la factura para actualizar.";
                        $sqlVolverEstado = "UPDATE facturas_rect SET estado = 'abierto' WHERE id_factura = $id_factura";
                        mysqli_query($conex, $sqlVolverEstado);
                        $envioExitoso = false;
                    }
                }
                if ($envioExitoso) {
                    //Procesamos el envio de la factura
                    $processResult = procesarEnvioFactura($backend_token, $verifactuId);

                    //si da algun error mostramos el error
                    // Control de errores: solo mostrar "Factura enviada correctamente" si hay mensaje de OK

                    if (
                        isset($processResult['companies'][$empresa_id]['ok']) &&
                        count($processResult['companies'][$empresa_id]['ok']) > 0
                    ) {
                        echo "✅ Factura enviada correctamente a VeriFactu.<br>";
                        // echo "<script>window.location.reload();</script>";
                        // Generar el código QR
                        if (obtenerCodigoQR($backend_token, $empresa_id, $verifactuId)) {
                            echo "✅ Código QR generado correctamente.<br>";
                        } else {
                            echo "❌ Error al generar el código QR.<br>";
                        }
                    } else {
                        echo "❌ Error al enviar la factura a VeriFactu ";
                        // Volver a estado abierto si hay error
                        // Mostrar mensaje de error si existe
                        if (
                            isset($processResult['companies'][$empresa_id]['ko']) &&
                            count($processResult['companies'][$empresa_id]['ko']) > 0
                        ) {
                            foreach ($processResult['companies'][$empresa_id]['ko'] as $error) {
                                if (isset($error['codError'])) {
                                    echo "Código: " . htmlspecialchars($error['codError']) . ". ";
                                }
                                if (isset($error['descrError'])) {
                                    echo "Descripción: " . htmlspecialchars($error['descrError']);
                                }
                                echo "<br>";
                            }
                        }
                        print_r($processResult);
                        $sqlVolverEstado = "UPDATE facturas_rect SET estado = 'abierto' WHERE id_factura = $id_factura";
                        mysqli_query($conex, $sqlVolverEstado);
                        //ponemos el campo de invoice_ref_id a 0 para que se pueda reintentar el envio
                        $sqlResetVerifactuId = "UPDATE invoices SET invoice_ref_id = 0 WHERE id = $factura_rectificada_id";
                        mysqli_query($conex, $sqlResetVerifactuId);
                    }
                    // Si no hay ni OK ni KO ni mensaje, no mostrar nada
                }
            } else {
                echo "❌ Error al obtener los datos del cliente.";
                $sqlVolverEstado = "UPDATE facturas_rect SET estado = 'abierto' WHERE id_factura = $id_factura";
                mysqli_query($conex, $sqlVolverEstado);
            }

        } else {
            echo "❌ Numero factura rectificada no existe.";
            $sqlVolverEstado = "UPDATE facturas_rect SET estado = 'abierto' WHERE id_factura = $id_factura";
            mysqli_query($conex, $sqlVolverEstado);
        }
    } else {
        echo "❌ Error al obtener los datos de la factura.";
        $sqlVolverEstado = "UPDATE facturas_rect SET estado = 'abierto' WHERE id_factura = $id_factura";
        mysqli_query($conex, $sqlVolverEstado);
    }
}
?>