<?php
include '../../includes/conex.php';

// Ruta del archivo CSV
$csvFile = '../../csv/proveedores.csv';

// Abrir el archivo CSV
if (($handle = fopen($csvFile, "r")) !== false) {
    while (($data = fgetcsv($handle, 1000, ';')) !== false) {
        $fecha = $conex->real_escape_string(explode(' ', $data[0])[0]);
        $cif = $conex->real_escape_string($data[1]);
        $codigo = $conex->real_escape_string($data[2]);
        $nombre = $conex->real_escape_string($data[3]);
        $direccion = $conex->real_escape_string($data[4]);
        $cp = $conex->real_escape_string($data[5]);
        $provincia = "";
        $poblacion = $conex->real_escape_string($data[6]);
        $telefono = $conex->real_escape_string($data[7]);
        $fax = $conex->real_escape_string($data[8]);
        $email = $conex->real_escape_string($data[9]);
        $obs = $conex->real_escape_string($data[10]);

        $sqlBuscar = "SELECT * FROM proveedores WHERE cif='$cif'";
        $resultado = $conex->query($sqlBuscar);

        if (!($resultado->num_rows > 0)) {
            // Buscar el CodProv en la tabla t_municipios
            $sqlMunicipios = "SELECT CodProv FROM t_municipios WHERE CodPostal = '$cp'";
            $resultMunicipios = $conex->query($sqlMunicipios);

            if ($resultMunicipios && $resultMunicipios->num_rows > 0) {
                $rowMunicipios = $resultMunicipios->fetch_assoc();
                $codProv = $rowMunicipios['CodProv'];

                // Buscar la Provincia en la tabla t_provincias usando el CodProv
                $sqlProvincias = "SELECT Provincia FROM t_provincias WHERE CodProv = '$codProv'";
                $resultProvincias = $conex->query($sqlProvincias);

                if ($resultProvincias && $resultProvincias->num_rows > 0) {
                    $rowProvincias = $resultProvincias->fetch_assoc();
                    $provincia = $rowProvincias['Provincia'];

                }
            }

            $sql = "
            INSERT INTO proveedores
                (
                 id,
                 codigo_proveedor,
                 nombre_fiscal,
                 cif,
                 direccion,
                 cp,
                 poblacion,
                 provincia,
                 telefono,
                 fax,
                 email_deleg,
                 obs,
                 fecha
                ) VALUES (
                          '$codigo',
                          '$codigo',
                          '$nombre',
                          '$cif',
                          '$direccion',
                          '$cp',
                          '$poblacion',
                          '$provincia',
                          '$telefono',
                          '$fax',
                          '$email',
                          '$obs',
                          '$fecha'
                )";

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