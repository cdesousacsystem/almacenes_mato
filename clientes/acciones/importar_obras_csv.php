<?php
include '../../includes/conex.php';
// Ruta del archivo CSV
$csvFile = '../../csv/obras_amalio.csv';

// Abrir el archivo CSV
if (($handle = fopen($csvFile, "r")) !== false) {
    while (($data = fgetcsv($handle, 1000, ';')) !== false) {
        $cliente = trim($conex->real_escape_string($data[1]));
        $nombre_obra = trim($conex->real_escape_string($data[2]));
        $telefono_contacto = trim($conex->real_escape_string($data[3]));
        $email_contacto = trim($conex->real_escape_string($data[4]));

        // ❌ No procesar si el nombre viene vacío
        if ($nombre_obra === "." || $nombre_obra === "") {
            continue;
        }

        // Buscar si ya existe el cliente
        $sqlBuscar = "SELECT * FROM clientes WHERE nombre_fiscal='$cliente' LIMIT 1";
        $resultado = $conex->query($sqlBuscar);

        if ($resultado->num_rows > 0) {
            $row = $resultado->fetch_assoc();
            $codigo_cliente = $row['codigo_cliente'];
            $cif_cliente = $row['cif'];
            $direccion_cliente = $row['direccion'];
            $cp_cliente = $row['cp'];
            $poblacion_cliente = $row['poblacion'];
            $provincia_cliente = $row['provincia'];

            $sql = "INSERT INTO obras (nombre, codigo_cliente, nombre_fiscal, cif, direccion_cliente, cp_cliente, poblacion_cliente, provincia_cliente)
                    VALUES ('$nombre_obra', '$codigo_cliente', '$cliente', '$cif_cliente', '$direccion_cliente', '$cp_cliente', '$poblacion_cliente', '$provincia_cliente')";


            if ($conex->query($sql) === false) {
                echo "❌ Error al insertar '$nombre_obra': " . $conex->error . "<br>";
            } else {
                echo "✔ Registro '$nombre_obra' insertado correctamente.<br>";
            }
        }
    }

    fclose($handle);
    echo "<br><strong>Importación completada con éxito.</strong>";

} else {
    echo "❌ No se pudo abrir el archivo CSV.";
}