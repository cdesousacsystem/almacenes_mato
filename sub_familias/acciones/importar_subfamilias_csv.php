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
        $nombreFamilia = $conex->real_escape_string($data[1]);
        $nombre = $conex->real_escape_string($data[2]);

        $sqlBuscar = "SELECT * FROM sub_familia WHERE nombre='$nombre'";
        $resultado = $conex->query($sqlBuscar);

        if (!($resultado->num_rows > 0)) {
            $sqlBuscarFamilia = "SELECT id_familia FROM familias WHERE nombre='$nombreFamilia'";
            $resultado = $conex->query($sqlBuscarFamilia);
            $fila = $resultado->fetch_assoc();
            $id_familia = $fila['id_familia'];

            $sql = "INSERT INTO sub_familia (id_familia, nombre) VALUES ('$id_familia', '$nombre')";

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
