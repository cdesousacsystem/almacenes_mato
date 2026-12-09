<?php
require_once "../../includes/conex.php";

if ($conex->connect_error) {
    die("Error de conexión: " . $conex->connect_error);
}
mysqli_set_charset($conex, "utf8");

// Obtener el ID del proveedor mediante POST
$id = $_POST['idProveedor'];

// Consulta para obtener la familia por ID
$sql = "SELECT * FROM proveedores WHERE codigo_proveedor = ?";
$stmt = $conex->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

$proveedor = array();
//metemos todos los datos de la tabla en un array
if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    $proveedor = array(
        "iva" => $row["iva"]
    );
    //valor del iva
    $proveedor["valor_iva"] = $proveedor["iva"];
} else {
    $proveedor = array("error" => "No se ha encontrado el proveedor");
}
$stmt->close();
$conex->close();

// Devolver los datos en formato JSON
echo json_encode($proveedor);
?>