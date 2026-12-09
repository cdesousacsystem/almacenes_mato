<?php
include '../../includes/conex.php';

// Ruta del archivo CSV
$csvFile = '../../csv/mgn_segmentacion_productos.csv';

// Abrir el archivo CSV
if (($handle = fopen($csvFile, "r")) !== false) {
    // Leer la primera línea (cabecera)
    $header = fgetcsv($handle, 1000, ';');

    // Recorrer las filas del archivo
    while (($data = fgetcsv($handle, 1000, ';')) !== false) {
        $nombreGama = $conex->real_escape_string($data[0]);
        $nombre = $conex->real_escape_string($data[1]);

        $sqlBuscar = "SELECT * FROM familias WHERE nombre='$nombre'";
        $resultado = $conex->query($sqlBuscar);

        if (!($resultado->num_rows > 0)) {
            $sqlBuscarGama = "SELECT id_gama FROM gamas WHERE nombre='$nombreGama'";
            $resultado = $conex->query($sqlBuscarGama);
            $fila = $resultado->fetch_assoc();
            $id_gama = $fila['id_gama'];

            $sql = "INSERT INTO familias (id_gama, nombre) VALUES ('$id_gama', '$nombre')";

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
