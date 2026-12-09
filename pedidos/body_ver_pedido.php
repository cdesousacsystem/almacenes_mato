<?php
require_once "../includes/conex.php";

if ($conex->connect_error) {
    die("Error de conexión: " . $conex->connect_error);
}
mysqli_set_charset($conex, "utf8");

$idPedido = $_REQUEST['id_pedido'];
$cont = 0;

$sql = "select * from pedidos_det where id_pedido='$idPedido' order by id_pedido_det";
$result = $conex->query($sql);
?>
<div class="card p-3">
    <div class="row">
        <div class="col-md-12 mt-3">
            <table class="table table-striped">
                <thead>
                <tr>
                    <th scope="col">Artículo</th>
                    <th scope="col">Coste</th>
                    <th scope="col">Descuento</th>
                    <th scope="col">Pedidos</th>
                    <th scope="col">Recibidos</th>
                </tr>
                </thead>
                <tbody>
                <?php
                while ($row = $result->fetch_array()) {
                    $sql13 = "select * from articulos where id_articulo = '" . $row['id_articulo'] . "'";
                    $result13 = mysqli_query($conex, $sql13);
                    $filasd = mysqli_fetch_array($result13);

                    $descripcion = $filasd['descripcion'];
                    $precio = number_format($row['precio_uni'], 2, ',', '.');

                    echo "
                    <tr>
                        <td align='left'>
                            $descripcion
                        </td>
                        <td align='center'>
                            $precio
                        </td>
                        <td align='center'>
                            " . $row['dto'] . "
                        </td>
                        <td align='center'>
                            " . round($row['cantidad'], 2) . "
                        </td>
                        <td align='center'>
                            " . round($row['cantidad_recibido'], 2) . "
                        </td>
                    </tr>";
                }
                ?>
                </tbody>
            </table>
        </div>
    </div>
</div>