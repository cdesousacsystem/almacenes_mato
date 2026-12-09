<?php
include '../../includes/conex.php';

// Ruta del archivo CSV
$csvFile = '../../csv/tipos_clientes.csv';

// Abrir el archivo CSV
if (($handle = fopen($csvFile, "r")) !== false) {
    // Leer la primera línea (cabecera)
    $header = fgetcsv($handle, 1000, ';');

    // Recorrer las filas del archivo
    while (($data = fgetcsv($handle, 1000, ';')) !== false) {
        $nombre = $conex->real_escape_string($data[1]);

        $sqlBuscar = "SELECT * FROM tipos_cliente WHERE nombre='$nombre'";
        $resultado = $conex->query($sqlBuscar);

        if (!($resultado->num_rows > 0)) {
            $sql = "INSERT INTO tipos_cliente (nombre) VALUES ('$nombre')";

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
