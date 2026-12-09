<div class="row">
    <div class="col-md-12">
        <table class="table table-striped">
            <thead>
            <tr>
                <th scope="col">Almacén</th>
                <th scope="col">Sub almacén</th>
                <th scope="col">Cantidad</th>
            </tr>
            </thead>
            <tbody>
            <?php
            while ($filas = $resStock->fetch_array()) {
                $almacen=$filas['id_almacen'];
                $subalmacen=$filas['id_almacen'];
                $cant=$filas['cantidad'];

                $sqla="select almacenes.nombre as anom from almacenes where id_almacen=$subalmacen";
                $resa=mysqli_query($conex,$sqla);
                $filaa=mysqli_fetch_array($resa);

                $anom=$filaa['anom'];
                $snom=$filas['snom'];

                echo "<tr>";
                echo "<td>$anom</td>";
                echo "<td>$snom</td>";
                echo "<td>$cant</td>";
                echo "</tr>";
            }
            ?>
            </tbody>
        </table>
    </div>
</div>