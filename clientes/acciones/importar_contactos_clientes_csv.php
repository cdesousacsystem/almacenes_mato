<?php
include '../../includes/conex.php';

// Ruta del archivo CSV
$csvFile = '../../csv/clientescontactos.csv';

// Abrir el archivo CSV
if (($handle = fopen($csvFile, "r")) !== false) {
    while (($data = fgetcsv($handle, 1000, ';')) !== false) {
        $idCliente = $conex->real_escape_string(number_format($data[0]));
        $nombre = $conex->real_escape_string($data[1]);
        $telefono = $conex->real_escape_string($data[3]);
        $email = $conex->real_escape_string($data[4]);

        if ($idCliente != "\\\N") {
            if ($email != '' || $telefono != '') {
                $sql = "INSERT INTO contactos_cli (codigo_cliente, nombre_contacto, telefono_contacto, correo_contacto) VALUES ('$idCliente', '$nombre', '$telefono', '$email')";

                if ($conex->query($sql) === false) {
                    echo "Error al insertar el registro: " . $conex->error . "\n";
                }
            }
        }
    }

    fclose($handle);
    echo "Importación completada con éxito.";
} else {
    echo "No se pudo abrir el archivo CSV.";
}

$conex->close();