<?php
include '../../includes/conex.php';

// Ruta del archivo CSV
$csvFile = '../../csv/articulos_2026_2.csv';

// Abrir el archivo CSV
if (($handle = fopen($csvFile, "r")) !== false) {
    // Leer la primera línea (cabecera)
    $header = fgetcsv($handle, 1000, ';');

    // Recorrer las filas del archivo
    while (($data = fgetcsv($handle, 1000, ';')) !== false) {
        $nombre_articulo = $conex->real_escape_string($data[1]);
        $iva_articulo = $conex->real_escape_string($data[2]);
        $codigo_barras = $conex->real_escape_string($data[3]);
        $stock = $conex->real_escape_string($data[4]);
        $coste = $conex->real_escape_string(str_replace(',', '.', $data[5]));
        $proveedor = $conex->real_escape_string($data[8]);
        $familia = $conex->real_escape_string($data[9]);

        $sqlBuscarProv = "SELECT * FROM proveedores WHERE nombre_fiscal LIKE '%$proveedor%' OR nombre_comercial LIKE '%$proveedor%'";
        $resultado = $conex->query($sqlBuscarProv);

        if ($resultado->num_rows > 0) {
            $row = $resultado->fetch_assoc();
        } else {
            echo "Proveedor $proveedor no registrado<br>";
        }

        $criterio = $codigo_barras !== '' ? "cod_barra='$codigo_barras'" : "descripcion1='$nombre_articulo' AND cod_barra=''";
        $sqlBuscar = "SELECT id_articulo FROM articulos WHERE $criterio LIMIT 1";
        $resultado = $conex->query($sqlBuscar);

        if (!($resultado->num_rows > 0)) {
            $sqlBuscarProv = "SELECT * FROM proveedores WHERE nombre_fiscal LIKE '%$proveedor%' OR nombre_comercial LIKE '%$proveedor%'";
            $resultado = $conex->query($sqlBuscarProv);

            if ($resultado->num_rows > 0) {
                $row = $resultado->fetch_assoc();
                $id_proveedor = $row['id'];
            } else {
                echo "Proveedor $proveedor no registrado<br>";
                $id_proveedor = 0;
            }

            $sql = "INSERT INTO articulos (
                       descripcion1,
                       tipo_iva,
                       cod_barra,
                       precio_compra) VALUES (
                                              '$nombre_articulo',
                                              '$iva_articulo',
                                              '$codigo_barras',
                                              '$coste'
                       )";
            if ($conex->query($sql) === true) {
                $id_articulo = $conex->insert_id;
                $sqlProv = "INSERT INTO articulos_proveedores (id_articulo, codigo_proveedor, coste, defecto) VALUES ('$id_articulo', '$id_proveedor', '$coste', 's')";
                if (!$conex->query($sqlProv)) {
                    echo "Error al insertar proveedor al articulo" . $conex->error . "<br>";
                }
            } else {
                echo "Error al insertar articulo" . $conex->error . "<br>";
            }
        }
    }

    fclose($handle);
} else {
    echo "No se pudo abrir el archivo CSV.";
}

$conex->close();