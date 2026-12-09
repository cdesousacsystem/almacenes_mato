<?php
require_once "../includes/conex.php";
require_once "../includes/funciones.php";

session_start();

if ($conex->connect_error) {
    die("Error de conexión: " . $conex->connect_error);
}
mysqli_set_charset($conex, "utf8");

$codigoCliente = $_GET['cliente'] ?? '';
$fecha = $_GET['fecha'] ?? date('Y-m-d');

$nombreCliente = "Cliente desconocido";

if (!empty($codigoCliente)) {
    $stmt = $conex->prepare("SELECT nombre_fiscal, nombre_comercial FROM clientes WHERE codigo_cliente = ?");
    $stmt->bind_param("s", $codigoCliente);
    $stmt->execute();
    $stmt->bind_result($nombreFiscal, $nombreComercial);
    if ($stmt->fetch()) {
        $nombreCliente = !empty($nombreFiscal) ? $nombreFiscal : $nombreComercial;
    }
    $stmt->close();
}
$conex->close();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Etiqueta</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 24px;
            margin: 0;
            padding: 0;
            width: 76mm; /* restamos márgenes */
            height: 46mm;
            display: flex;
            flex-direction: column;
            justify-content: center;
            text-align: center;
        }

        h3 {
            margin: 0 0 5px 0;
            font-size: 26px;
        }

        .cliente {
            font-weight: bold;
            font-size: 24px;
        }

        .fecha {
            font-size: 23px;
            margin: 5px 0;
        }

        .firma {
            margin-top: auto;
            border-top: 1px solid #000;
            font-size: 22px;
            padding-top: 5px;
        }
    </style>
</head>
<body onload="window.print()">
<h3>Etiqueta</h3>
<div class="cliente"><?= htmlspecialchars($nombreCliente) ?></div>
<div class="fecha">Fecha: <?= formatearFechaDmy($fecha) ?></div>
<div class="firma">Firma</div>
</body>
</html>
