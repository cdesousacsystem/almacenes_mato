<?php
session_start();

// Función para verificar si la sesión está iniciada
function check_session() {
    // Si la variable de sesión "username" no está establecida, redirigir al usuario al inicio de sesión
    if (!isset($_SESSION["username"])) {
        header("Location: ../index.php"); // Cambia "login.php" por la ruta de tu página de inicio de sesión
        exit(); // Finaliza la ejecución del script después de redirigir
    }
}

// Ejemplo de uso: verifica la sesión en todas las páginas
check_session();
?>