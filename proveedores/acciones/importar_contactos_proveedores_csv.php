<?php
include '../../includes/conex.php';

// Ruta del archivo CSV
$csvFile = '../../csv/proveedorescontactos.csv';

// Abrir el archivo CSV
if (($handle = fopen($csvFile, "r")) !== false) {
    while (($data = fgetcsv($handle, 1000, ';')) !== false) {
        $idProveedor = $conex->real_escape_string(number_format($data[0]));
        $nombre = $conex->real_escape_string($data[1]);
        $telefono = $conex->real_escape_string($data[3]);
        $email = $conex->real_escape_string($data[4]);

        if ($idProveedor != "\\\N") {
            $sql = "INSERT INTO contactos_prov (codigo_proveedor, nombre_contacto, telefono_contacto, correo_contacto) VALUES ('$idProveedor', '$nombre', '$telefono', '$email')";

            if ($conex->query($sql) === false) {
                echo "Error al insertar el registro: " . $conex->error . "\n";
            }
        }
    }

    fclose($handle);
    echo "Importación completada con éxito.";
} else {
    echo "No se pudo abrir el archivo CSV.";
}

$conex->close();