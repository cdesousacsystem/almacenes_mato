<?php
require_once "../../includes/conex.php";
require_once "../../includes/funciones.php";

mysqli_set_charset($conex, "utf8");

$id_almacen = "1";
$id_sub_almacen = "1";

$articulos_realizados = 0;
$articulos_no_encontrados = 0;

$sql = "SELECT * FROM lecturas";
$resultado = mysqli_query($conex, $sql);

if ($resultado->num_rows > 0) {
    while($row = $resultado->fetch_assoc()) {
        $codigo_barras = $row["codigo_barras"];
        $cantidad = $row["cantidad"];

        $sql_articulo = "SELECT id_articulo FROM articulos WHERE cod_barra = '$codigo_barras'";
        $resultado_articulo = mysqli_query($conex, $sql_articulo);
        if ($resultado_articulo->num_rows > 0) {
            $articulo = $resultado_articulo->fetch_assoc();
            $id_articulo = $articulo['id_articulo'];

            $sqlCheckStock = "SELECT COUNT(*) as count FROM stock 
                                    WHERE id_articulo = '$id_articulo' 
                                    AND id_almacen = '$id_almacen' 
                                    AND id_sub_almacen = '$id_sub_almacen'";
            $resultCheckStock = $conex->query($sqlCheckStock);
            $rowCheckStock = $resultCheckStock->fetch_assoc();

            if ($rowCheckStock['count'] > 0) {
                // Si el registro existe, actualiza la cantidad
                $sqlStock = "UPDATE stock SET
                            cantidad = '$cantidad'
                            WHERE id_articulo = '$id_articulo'
                            AND id_almacen = '$id_almacen'
                            AND id_sub_almacen = '$id_sub_almacen'";
                $resultStock = $conex->query($sqlStock);

                $articulos_realizados++;
            } else {
                // Si el registro no existe, inserta un nuevo registro con cantidad inicial 0
                $sqlInsertStock = "INSERT INTO stock (
                            id_articulo, 
                            id_almacen, 
                            id_sub_almacen, 
                            cantidad
                        ) VALUES (
                            '$id_articulo', 
                            '$id_almacen', 
                            '$id_sub_almacen', 
                            0
                        )";
                $resultInsertStock = $conex->query($sqlInsertStock);

                // Luego actualiza la cantidad
                $sqlStock = "UPDATE stock SET
                            cantidad = '$cantidad'
                            WHERE id_articulo = '$id_articulo'
                            AND id_almacen = '$id_almacen'
                            AND id_sub_almacen = '$id_sub_almacen'";
                $resultStock = $conex->query($sqlStock);

                $articulos_realizados++;
            }
        } else {
            $articulos_no_encontrados++;
        }
    }
}

$sql_vaciar = $conex->query("TRUNCATE lecturas");

echo json_encode(["articulos_realizados" => $articulos_realizados, 'articulos_no_encontrados' => $articulos_no_encontrados]);