<?php
include '../../includes/conex.php';

// Ruta del archivo CSV
$csvFile = '../../csv/clientes_amalio.csv';

// -----------------------------------------------
// VALIDACIÓN DE NIF / CIF / NIE
// -----------------------------------------------
function validarNIF($nif) {
    $nif = strtoupper($nif);
    if (!preg_match('/^[0-9]{8}[A-Z]$/', $nif)) {
        return false;
    }
    $letras = "TRWAGMYFPDXBNJZSQVHLCKE";
    $numero = substr($nif, 0, 8);
    $letra = substr($nif, -1);
    return $letra === $letras[$numero % 23];
}

function validarNIE($nie) {
    $nie = strtoupper($nie);
    if (!preg_match('/^[XYZ][0-9]{7}[A-Z]$/', $nie)) {
        return false;
    }
    $nie_nums = strtr(substr($nie, 0, 1), "XYZ", "012") . substr($nie, 1, 7);
    return validarNIF($nie_nums . substr($nie, -1));
}

function validarCIF($cif) {
    $cif = strtoupper($cif);
    if (!preg_match('/^[ABCDEFGHJKNPQRSUVW][0-9]{7}[0-9A-J]$/', $cif)) {
        return false;
    }

    $letra = $cif[0];
    $digitos = substr($cif, 1, 7);
    $control = substr($cif, -1);

    $suma_par = 0;
    $suma_impar = 0;

    for ($i = 0; $i < 7; $i++) {
        $num = (int)$digitos[$i];
        if ($i % 2 == 0) {
            $doble = $num * 2;
            $suma_impar += array_sum(str_split($doble));
        } else {
            $suma_par += $num;
        }
    }

    $suma_total = $suma_par + $suma_impar;
    $digito_control = (10 - ($suma_total % 10)) % 10;

    $control_letras = "JABCDEFGHI";

    if (ctype_digit($control)) {
        return $control == $digito_control;
    } else {
        return $control === $control_letras[$digito_control];
    }
}

function cif_nif_nie_valido($valor) {
    $valor = strtoupper(trim($valor));

    return validarNIF($valor) ||
        validarNIE($valor) ||
        validarCIF($valor);
}

// Abrir el archivo CSV
if (($handle = fopen($csvFile, "r")) !== false) {

    $isFirstRow = true; // bandera para saltar las cabeceras

    while (($data = fgetcsv($handle, 1000, ';')) !== false) {

        // Saltar la primera fila (cabeceras)
        if ($isFirstRow) {
            $isFirstRow = false;
            continue;
        }

        // Capturar y limpiar datos
        $fecha = date('Y-m-d');
        $cif = trim($conex->real_escape_string($data[1]));
        $nombre = trim($conex->real_escape_string($data[3]));
        $direccion = trim($conex->real_escape_string($data[4]));
        $cp = trim($conex->real_escape_string($data[5]));
        $provincia = "";
        $poblacion = trim($conex->real_escape_string($data[6]));
        $telefono = trim($conex->real_escape_string($data[7]));
        $email = trim($conex->real_escape_string($data[9]));
        $tarifa = trim($conex->real_escape_string($data[14]));
        $fpago = '4'; // EFECTIVO

        // ❌ No procesar si el nombre viene vacío
        if ($nombre === "" || is_null($nombre)) {
            continue;
        }

        // ❌ No procesar si el CIF/NIF/NIE no es válido
        if (!cif_nif_nie_valido($cif)) {
            continue;
        }

        // Buscar si ya existe el cliente
        $sqlBuscar = "SELECT * FROM clientes WHERE cif='$cif'";
        $resultado = $conex->query($sqlBuscar);

        // Buscar el CodProv usando el CP (si viene)
        if ($cp !== "") {
            $sqlMunicipios = "SELECT CodProv FROM t_municipios WHERE CodPostal = '$cp'";
            $resultMunicipios = $conex->query($sqlMunicipios);

            if ($resultMunicipios && $resultMunicipios->num_rows > 0) {
                $rowMunicipios = $resultMunicipios->fetch_assoc();
                $codProv = $rowMunicipios['CodProv'];

                // Buscar la Provincia usando el CodProv
                $sqlProvincias = "SELECT Provincia FROM t_provincias WHERE CodProv = '$codProv'";
                $resultProvincias = $conex->query($sqlProvincias);

                if ($resultProvincias && $resultProvincias->num_rows > 0) {
                    $rowProvincias = $resultProvincias->fetch_assoc();
                    $provincia = $rowProvincias['Provincia'];
                }
            }
        }

        // ---------------------------------------------------------------------
        // INSERTAR O ACTUALIZAR
        // ---------------------------------------------------------------------
        if (!$resultado->num_rows > 0) {

            // INSERT
            $sql = "
            INSERT INTO clientes
                (
                 nombre_fiscal,
                 cif,
                 direccion,
                 cp,
                 poblacion,
                 provincia,
                 telefono,
                 email,
                 tarifa,
                 fecha,
                 forma_pago
                ) VALUES (
                    '$nombre',
                    '$cif',
                    '$direccion',
                    '$cp',
                    '$poblacion',
                    '$provincia',
                    '$telefono',
                    '$email',
                    '$tarifa',
                    '$fecha',
                    '$fpago'
                )";

            if ($conex->query($sql) === false) {
                echo "❌ Error al insertar '$cif': " . $conex->error . "<br>";
            } else {
                echo "✔ Registro con CIF '$cif' insertado correctamente.<br>";
            }

        } else {

            // UPDATE
            $sql = "
            UPDATE clientes SET 
                nombre_fiscal = '$nombre',
                direccion = '$direccion',
                cp = '$cp',
                poblacion = '$poblacion',
                provincia = '$provincia',
                telefono = '$telefono',
                email = '$email',
                tarifa = '$tarifa',
                fecha = '$fecha'
            WHERE cif = '$cif'";

            if ($conex->query($sql) === false) {
                echo "❌ Error al actualizar '$cif': " . $conex->error . "<br>";
            } else {
                echo "✔ Registro con CIF '$cif' actualizado correctamente.<br>";
            }
        }
    }

    fclose($handle);
    echo "<br><strong>Importación completada con éxito.</strong>";

} else {
    echo "❌ No se pudo abrir el archivo CSV.";
}

$conex->close();