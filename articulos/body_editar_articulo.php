<?php
require_once "../includes/conex.php";

$conexion = new mysqli(BD_HOST, BD_USER, BD_PSW, BD_NAME);
if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}
mysqli_set_charset($conexion, "utf8");

$sqlIva = "SELECT * FROM tipos_iva";
$resultadoIva = $conexion->query($sqlIva);

$idArticulo = $_REQUEST["id_articulo"];
$imagePath = "img_art/" . $idArticulo . ".jpg";
$imageExists = file_exists($imagePath) ? true : false;


$sqlArticulo = "SELECT * FROM articulos WHERE id_articulo='$idArticulo'";
$resultadoArticulo = $conexion->query($sqlArticulo);
$row = $resultadoArticulo->fetch_array();

$sqlver = "select cantidad from stock where id_articulo='$idArticulo' and id_almacen='1' GROUP BY id_sub_almacen";
$resver = mysqli_query($conexion, $sqlver);
$cantidades = array();

while ($filaver = mysqli_fetch_array($resver)) {
    $cantidades[] = $filaver['cantidad'];
}

for ($i = 0; $i < count($cantidades); $i++) {
    $suma += $cantidades[$i];
}

$total = $suma;

$directorioDocumentos = "documentos/" . $idArticulo . "/";
$files = array();
if (is_dir($directorioDocumentos)) {
    $files = scandir($directorioDocumentos);
}

// Por orden de asignación: si ninguno es "por defecto", el fabricante del artículo es el primero
$sqlProveedores = "SELECT * FROM articulos_proveedores WHERE id_articulo='" . $row['id_articulo'] . "' ORDER BY id";
$resultadoProveedores = mysqli_query($conexion, $sqlProveedores);

//si viene vacio el resultado de la consulta de proveedores
if (mysqli_num_rows($resultadoProveedores) != 0) {

    $arrayProveedores = array();

    while ($proveedor = mysqli_fetch_array($resultadoProveedores)) {
        $sqlProveedor = "SELECT * FROM proveedores WHERE id='" . $proveedor['codigo_proveedor'] . "'";
        $resultadoProveedor = mysqli_query($conexion, $sqlProveedor);
        $rowProveedor = mysqli_fetch_array($resultadoProveedor);
        // También los proveedores borrados: el artículo sigue mostrando quién se lo servía
        $nombreProveedor = $rowProveedor ? ($rowProveedor['nombre_fiscal'] !== '' ? $rowProveedor['nombre_fiscal'] : $rowProveedor['subtitular']) : '';
        $numeroProveedor = $rowProveedor ? (int)$rowProveedor['numero_proveedor'] : 0;

        $itemProveedor = [
            // Debe ser el id del proveedor, no el id de la fila de articulos_proveedores:
            // editar_articulo.php lo guarda como codigo_proveedor.
            "id" => $proveedor['codigo_proveedor'],
            "nombre" => $nombreProveedor,
            "numero" => $numeroProveedor > 0 ? (string)$numeroProveedor : '',
            "coste" => $proveedor['coste'],
            "defecto" => $proveedor['defecto'],
        ];

        $arrayProveedores[] = $itemProveedor;
    }
} else {
    $arrayProveedores = [];
}

$sqlStock = "select stock.*,sub_almacenes.nombre as snom from stock,sub_almacenes
      where
      id_articulo='$idArticulo'
      and cantidad !=0
      and sub_almacenes.id_sub_almacen=stock.id_sub_almacen
      group by stock.id_sub_almacen
      order by sub_almacenes.nombre asc
      ";

$resStock = mysqli_query($conexion, $sqlStock);

// Obtener contenido de los tabs
ob_start();
include 'tabs_editar/tab_datos_generales.php';
$tab_datos_generales = ob_get_clean();

ob_start();
include 'tabs_editar/tab_caracteristicas.php';
$tab_caracteristicas = ob_get_clean();

ob_start();
include 'tabs_editar/tab_proveedores.php';
$tab_proveedores = ob_get_clean();

ob_start();
include 'tabs_editar/tab_stock.php';
$tab_stock = ob_get_clean();

$documentos_html = '';
foreach ($files as $file) {
    if ($file !== '.' && $file !== '..') {
        $documentos_html .= '<tr>
            <td><a href="articulos/' . $directorioDocumentos . $file . '" target="_blank">' . $file . '</a></td>
            <embed src="articulos/' . $directorioDocumentos . $file . '" type="application/pdf" width="100%" height="300px" />
            <td>
                <!-- Aquí puedes agregar botones de acción como eliminar, descargar, etc. -->
                <button class="btn btn-danger" onclick="deleteFile(event, \'' . $directorioDocumentos . $file . '\', \'' . $idArticulo . '\')"><i class="fa fa-trash"></i></button>
            </td>
        </tr>';
    }
}

$htmlContent = '
<form enctype="multipart/form-data" id="form_editar_articulo">
    <input type="hidden" name="id_articulo" value="' . $idArticulo . '">
    <input type="hidden" id="gama" value="' . $row['gama'] . '">
    <input type="hidden" id="familia" value="' . $row['familia'] . '">
    <input type="hidden" id="sub_familia" value="' . $row['sub_familia'] . '">
    <input type="hidden" id="ubicacion" value="' . $row['ubicacion'] . '">
    <!-- Nav tabs -->
    <ul class="nav nav-tabs" id="myTab" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link active" id="datos-generales-tab-e" data-bs-toggle="tab"
                    data-bs-target="#datos-generales-e" type="button" role="tab" aria-controls="datos-generales-e"
                    aria-selected="true">DATOS GENERALES
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="caracteristicas-tab-e" data-bs-toggle="tab" data-bs-target="#caracteristicas-e"
                    type="button" role="tab" aria-controls="caracteristicas-e" aria-selected="false">CARACTERISTICAS
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="proveedores-tab-e" data-bs-toggle="tab" data-bs-target="#proveedores-e"
                    type="button" role="tab" aria-controls="proveedores-e" aria-selected="false">PROVEEDORES
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="stock-tab" data-bs-toggle="tab" data-bs-target="#stock"
                    type="button" role="tab" aria-controls="stock" aria-selected="false">STOCK
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="documentos-tab-e" data-bs-toggle="tab" data-bs-target="#documentos-e" type="button"
                    role="tab" aria-controls="documentos-e" aria-selected="false">DOCUMENTOS
            </button>
        </li>
    </ul>
    <!-- Tab panes -->
    <div class="tab-content" id="myTabContent">
        <div class="tab-pane fade show active p-3" id="datos-generales-e" role="tabpanel"
             aria-labelledby="datos-generales-tab-e">
            <!-- Contenido de DATOS GENERALES -->
            ' . $tab_datos_generales . '
        </div>
        <div class="tab-pane fade p-3" id="caracteristicas-e" role="tabpanel" aria-labelledby="caracteristicas-tab-e">
            <!-- Contenido de CARACTERISTICAS -->
            ' . $tab_caracteristicas . '
        </div>
        <div class="tab-pane fade p-3" id="proveedores-e" role="tabpanel" aria-labelledby="proveedores-tab-e">
            <!-- Contenido de PROVEEDORES -->
            ' . $tab_proveedores . '
        </div>
        <div class="tab-pane fade p-3" id="stock" role="tabpanel" aria-labelledby="stock-tab">
            <!-- Contenido de PROVEEDORES -->
            ' . $tab_stock . '
        </div>
        <div class="tab-pane fade p-3" id="documentos-e" role="tabpanel" aria-labelledby="documentos-tab-e">
            <!-- Contenido de DOCUMENTOS -->
            <div class="row">
                <div class="col-md-12 mb-3">
                    <label for="doc_articulo" class="form-label">Subir documento:</label>
                    <input type="file" class="form-control" id="doc_articulo" name="doc_articulo">
                </div>
                <div class="col-md-12 mb-3">
                    <table class="table">
                        <thead>
                        <tr>
                            <th scope="col">Documento</th>
                            <th scope="col">Acciones</th>
                        </tr>
                        </thead>
                        <tbody>
                        ' . $documentos_html . '
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</form>';

echo json_encode(['htmlContent' => $htmlContent, 'proveedores' => $arrayProveedores]);
?>
