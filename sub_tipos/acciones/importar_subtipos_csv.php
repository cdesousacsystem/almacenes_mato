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
        $nombreTipo = $conex->real_escape_string($data[1]);
        $nombre = $conex->real_escape_string($data[3]);
        $descripcion = $conex->real_escape_string($data[4]);

        $sqlBuscar = "SELECT * FROM sub_tipo WHERE nombre='$nombre'";
        $resultado = $conex->query($sqlBuscar);

        if (!($resultado->num_rows > 0)) {
            $sqlBuscarTipo = "SELECT id_tipo_cliente FROM tipos_cliente WHERE nombre='$nombreTipo'";
            $resultado = $conex->query($sqlBuscarTipo);
            $fila = $resultado->fetch_assoc();
            $id_tipo_cliente = $fila['id_tipo_cliente'];

            $sql = "INSERT INTO sub_tipo (id_tipo, nombre, descripcion) VALUES ('$id_tipo_cliente', '$nombre', '$descripcion')";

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
