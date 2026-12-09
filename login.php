<?php
session_start();

require_once "includes/conex.php";

$conexion = new mysqli(BD_HOST, BD_USER, BD_PSW, BD_NAME);
if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}
mysqli_set_charset($conexion, "utf8");

// Procesar el formulario de inicio de sesión
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST["username"];
    $password = $_POST["pass"];

    // Consulta preparada para buscar el usuario en la base de datos
    $sql = "SELECT * FROM usuarios WHERE user=?";
    $stmt = $conexion->prepare($sql);
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows == 1) {
        // Usuario encontrado, verificar la contraseña
        $row = $result->fetch_assoc();

        if (password_verify($password, $row["clave"])) {
            // Contraseña válida, iniciar sesión
            $_SESSION["username"] = $username;
            $_SESSION["login_id"] = $row['id_usuario'];
            $_SESSION['admin'] = $row['admin'];
            $_SESSION['id_general'] = '1';
            header("Location:inicio.php");
        } else {
            header("Location:index.php?mensaje=Nombre de usuario o contraseña incorrectos");
        }
    } else {
        header("Location:index.php?mensaje=Nombre de usuario o contraseña incorrectos");
    }

    $stmt->close();
}


$conexion->close();
?>
