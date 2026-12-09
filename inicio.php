<?php
session_start();
include 'includes/head.html';
include 'includes/funciones.php';

$page = isset($_GET['page']) ? $_GET['page'] : '';
// Redirigir si no se ha especificado el parámetro 'page'
if (!$page) {
    header('Location: inicio.php?page=tareas/listado');
    exit();
}

// Incluir la verificación de sesión solo si no es 'modulo/fichajes'
if ($page != 'modulo/fichajes') {
    include 'verificar_sesion.php';
}

?>
<title>GESTIÓN INTEGRAL PARA EMPRESAS</title>
</head>
<body style="background-color: #efefef;">
<style>
    body, input, select, textarea, button,a,select, option,span,ul,li {
        font-size: 12px !important;
        font-family: Arial, sans-serif !important;
    }
</style>

<?php
if (!isset($_GET['menu'])) {
    $_GET['menu']='si';
}
if ($_GET['menu'] != 'no') {
    include 'includes/topbar.php';
} ?>
<main id="view-panel">
    <?php $page = isset($_GET['page']) ? $_GET['page'] : 'home'; ?>
    <?php
    if ($_GET['menu'] != 'no') {
        echo "<br>";
    }
    include $page . '.php' ?>
</main>
</body>
<script>
    function esCeroDetalle(value) {
        if (typeof value !== 'string' || value.trim() === '') {
            return false;
        }

        var valueNormalizado = value.trim().replace(',', '.');
        return !isNaN(valueNormalizado) && parseFloat(valueNormalizado) === 0;
    }

    function seleccionarCeroDetalle(input) {
        if (!esCeroDetalle(input.value)) {
            return;
        }

        // Se ejecuta tras el clic para que el navegador no deshaga la selección.
        setTimeout(function () {
            if (document.activeElement === input && esCeroDetalle(input.value)) {
                input.select();
            }
        }, 0);
    }

    function reemplazarCeroDetalle(event) {
        if (event.ctrlKey || event.altKey || event.metaKey || !/^[0-9]$/.test(event.key)) {
            return;
        }

        var input = event.currentTarget;
        if (esCeroDetalle(input.value)) {
            input.value = '';
        }
    }

    document.addEventListener('focusin', function (event) {
        if (event.target.matches('input[type="number"]')) {
            seleccionarCeroDetalle(event.target);
        }
    });

    document.addEventListener('keydown', function (event) {
        if (event.target.matches('input[type="number"]')) {
            reemplazarCeroDetalle(event);
        }
    });
</script>
<script>
    if ("serviceWorker" in navigator) {
        navigator.serviceWorker.register("service-worker.js");
    }
    //deshabilitamos el menu contextual del raton y el zoom con ctrl + rueda del raton y ctrl + + o ctrl + - para que no se pueda hacer zoom en la pagina
    document.addEventListener('contextmenu', function(e) {
        e.preventDefault();
    });
</script>
</html>
