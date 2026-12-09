<?php
define("BD_HOST","localhost");
define("BD_USER","root");
define("BD_PSW","printer2010");
define("BD_NAME","almacenes_matos");

//define("BD_HOST","localhost");
//define("BD_USER","admin_am");
//define("BD_PSW","583m7J_yf");
//define("BD_NAME","almacenes_matos");

$conex = mysqli_connect(BD_HOST, BD_USER, BD_PSW, BD_NAME);

if (!$conex) {
    die("Error de conexión: " . mysqli_connect_error());
}
mysqli_set_charset($conex, "utf8");