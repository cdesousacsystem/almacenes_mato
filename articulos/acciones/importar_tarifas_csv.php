<?php
include '../../includes/conex.php';

// Ruta del archivo CSV
$csvFile = '../../csv/tarifas.csv';

// Abrir el archivo CSV
if (($handle = fopen($csvFile, "r")) !== false) {
    while (($data = fgetcsv($handle, 1000, ';')) !== false) {
        $descripcion = $conex->real_escape_string($data[1]);
        $numero_tarifa = (int) $data[3];
        $precio_tarifa = $conex->real_escape_string(str_replace(',', '.', $data[4]));

        $sqlBuscar = "SELECT * FROM articulos WHERE descripcion1='$descripcion'";
        $resultado = $conex->query($sqlBuscar);

        if ($resultado->num_rows > 0) {
            // Verificar que el número de tarifa esté en el rango válido
            if ($numero_tarifa >= 1 && $numero_tarifa <= 4) {
                // Definir el campo a actualizar (pvp1, pvp2, pvp3, pvp4)
                $campo_pvp = "pvp" . $numero_tarifa;

                // Construir y ejecutar la consulta UPDATE
                $sqlUpdate = "UPDATE articulos SET $campo_pvp='$precio_tarifa' WHERE descripcion1='$descripcion'";
                echo $sqlUpdate . "<br>";
                $result = $conex->query($sqlUpdate);
                if (!$result) {
                    echo "Error al actualizar precio de tarifa: " . $conex->error . "<br>";
                }
            }
        } else {
            echo "Articulo $descripcion no encontrado<br>";
        }
    }

    fclose($handle);
    echo "Importación completada con éxito.";
} else {
    echo "No se pudo abrir el archivo CSV.";
}

$conex->close();