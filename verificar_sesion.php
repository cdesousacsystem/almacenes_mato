<?php

if (!isset($_SESSION['username'])) {
    header("Location: index.php?mensaje=Debes iniciar sesión primero");
    exit();
}
?>
