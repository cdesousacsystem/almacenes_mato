<?php
//alerta de errores
// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
// error_reporting(E_ALL);

// Obtenemos los permisos del rol
$sqlPermisos = "SELECT * FROM roles_permisos WHERE rol_id = $id";
$resultPermisos = mysqli_query($conex, $sqlPermisos);
$permisosRol = mysqli_fetch_all($resultPermisos, MYSQLI_ASSOC);
$permisosRol = array_column($permisosRol, 'permiso_id');



function organizarPermisos($tipo_permiso, $conex) {
    //area para sentencias sql

// Obtenemos los permisos de la tabla permisos
$sql = "SELECT * FROM permisos WHERE nombre LIKE '$tipo_permiso%' ORDER BY id";
$result = mysqli_query($conex, $sql);
$permisos = mysqli_fetch_all($result, MYSQLI_ASSOC);



    //fin area para sentencias sql
    //creamos un array para guardar los permisos
    $arbol = [];
    
    //recorremos los permisos
    foreach ($permisos as $permiso) {
        //separamos el nombre del permiso por _
        $niveles = explode('_', $permiso['nombre']);
        //contamos los niveles
        $nivel = count($niveles);
        if ($nivel == 1){
            $arbol[$permiso['id']] = ['nombre' => $permiso['nombre'], 'descripcion' => $permiso['descripcion'],];
        }
        //si el nivel es 2 es un permiso ver_algo
        if ($nivel == 2) {
            //guardamos el permiso en el array
            $arbol[$permiso['id']] = ['nombre' => $permiso['nombre'], 'descripcion' => $permiso['descripcion'], 'subpermisos' => []];
            //si el nivel es 4 es un permiso ver_submenu_algo_submenu
        } elseif ($nivel == 4) {
            //cogemos el primer nivel del array
            $parentKey = key($arbol);
            //guardamos el permiso en el array con el parentKey
            foreach ($arbol as $key => $value) {

                if (strpos($value['nombre'], $niveles[2]) !== false) {
                    $arbol[$key]['subpermisos'][$permiso['id']] = ['nombre' => $permiso['nombre'], 'descripcion' => $permiso['descripcion']];
                    break;
                }
            }
            //si el nivel es 5 es un permiso ver_subsubmenu_algo_algo_submenu
        } elseif ($nivel == 5) {
            foreach ($arbol as $key => $value) {
                foreach ($value['subpermisos'] as $subKey => $subValue) {
                    if (strpos($subValue['nombre'], $niveles[3]) !== false) {
                        $arbol[$key]['subpermisos'][$subKey]['subsubpermisos'][$permiso['id']] = ['nombre' => $permiso['nombre'], 'descripcion' => $permiso['descripcion']];
                        break;
                    }
                }
            }
        }
    }
    return $arbol;
}
// Función mostrar árbol de directorio con permisos y sus checkbox
function mostrarArbol($arbol, $permisosRol) {
    // Recorremos el árbol de permisos
    foreach ($arbol as $key => $value) {
        // Mostramos el permiso principal
        echo '<div class="permiso">';
        echo '<label class="permiso-label">';
        echo '<input type="checkbox" class="permiso-checkbox" name="permisos[]" value="' . $key . '" ' . (in_array($key, $permisosRol) ? 'checked' : '') . '>';
        echo '<strong class="permiso-nombre">' . $value['nombre'] . '</strong> - <span class="permiso-descripcion">' . $value['descripcion'] . '</span>';
        echo '</label>';
        
        // Si tiene algun subpermisos, los mostramos
        if (isset($value['subpermisos']) && count($value['subpermisos']) > 0) {
            // Agregamos un botón para expandir o contraer
            echo '<p class="expandir" onclick="toggleSubpermisos(\'' . $key . '\')">+</p>';

            // Contenedor para subpermisos
            echo '<div class="subpermisos" id="subpermisos-' . $key . '" style="display:none;">';
            
            // Recorremos los subpermisos
            foreach ($value['subpermisos'] as $subKey => $subValue) {
                mostrarSubpermisos($subKey, $subValue, $permisosRol);
            }

            echo '</div>'; // Fin del div subpermisos
        }

        echo '</div>'; // Fin del div permiso
    }
}

// Función recursiva para mostrar subpermisos y subsubpermisos
function mostrarSubpermisos($subKey, $subValue, $permisosRol) {
    echo '<div class="subpermiso">';
    echo '<label class="subpermiso-label">';
    echo '<input type="checkbox" class="subpermiso-checkbox" name="permisos[]" value="' . $subKey . '" ' . (in_array($subKey, $permisosRol) ? 'checked' : '') . '>';
    echo '<strong class="subpermiso-nombre">' . $subValue['nombre'] . '</strong> - <span class="subpermiso-descripcion">' . $subValue['descripcion'] . '</span>';
    echo '</label>';

    // Si tiene subsubpermisos, los mostramos
    if (isset($subValue['subsubpermisos'])) {
        echo '<p class="expandir" onclick="toggleSubpermisos(\'' . $subKey . '\')">+</p>';
        echo '<div class="subsubpermisos" id="subsubpermisos-' . $subKey . '" style="display:none;">';
        foreach ($subValue['subsubpermisos'] as $subSubKey => $subSubValue) {
            mostrarSubsubpermisos($subSubKey, $subSubValue, $permisosRol);
        }
        echo '</div>'; // Fin del div subsubpermisos
    }

    echo '</div>'; // Fin del div subpermiso
}

// Función recursiva para mostrar subsubpermisos
function mostrarSubsubpermisos($subSubKey, $subSubValue, $permisosRol) {
    echo '<div class="subsubpermiso">';
    echo '<label class="subsubpermiso-label">';
    echo '<input type="checkbox" class="subsubpermiso-checkbox" name="permisos[]" value="' . $subSubKey . '" ' . (in_array($subSubKey, $permisosRol) ? 'checked' : '') . '>';
    echo '<strong class="subsubpermiso-nombre">' . $subSubValue['nombre'] . '</strong> - <span class="subsubpermiso-descripcion">' . $subSubValue['descripcion'] . '</span>';
    echo '</label>';
    echo '</div> <br>'; // Fin del div subsubpermiso
}



?>
<style>
    .permisos-lista {
        font-family: Arial, sans-serif;
        margin: 0;
        padding: 0;
        list-style: none;
    }

    .permiso, .subpermiso, .subsubpermiso {
        margin: 5px 0;
        padding-left: 20px;
        position: relative;
    }

    .permiso-label, .subpermiso-label, .subsubpermiso-label {
        display: flex;
        align-items: center;
        padding: 5px;
        border: 1px solid #ddd;
        border-radius: 3px;
        background-color: #f9f9f9;
        transition: background-color 0.3s;
    }

    .permiso-label:hover, .subpermiso-label:hover, .subsubpermiso-label:hover {
        background-color: #f1f1f1;
    }

    .permiso-checkbox, .subpermiso-checkbox, .subsubpermiso-checkbox {
        margin-right: 10px;
    }

    .permiso-nombre, .subpermiso-nombre, .subsubpermiso-nombre {
        font-weight: bold;
        margin-right: 5px;
    }

    .permiso-descripcion, .subpermiso-descripcion, .subsubpermiso-descripcion {
        color: #666;
    }

    .permiso label::before, .subpermiso label::before, .subsubpermiso label::before {
        content: '';
        position: absolute;
        left: 0;
        width: 10px;
        height: 10px;
        border-left: 1px solid #ccc;
        border-bottom: 1px solid #ccc;
        bottom: 50%;
    }

    .permiso label::before {
        border-left: 2px solid #000;
    }

    .subpermiso label::before {
        border-left: 1px solid #000;
    }

    .subsubpermiso label::before {
        border-left: 1px solid #666;
    }

    .expandir {
        margin-left: 10px;
        padding: 3px 6px;
        font-size: 14px;
        cursor: pointer;
        border: 1px solid #ccc;
        background-color: #f1f1f1;
        border-radius: 3px;
        transition: background-color 0.3s;
    }

    .expandir:hover {
        background-color: #e1e1e1;
    }

    .subpermisos, .subsubpermisos {
        margin-left: 20px;
        border-left: 1px dashed #ccc;
        padding-left: 10px;
    }

    .subpermiso, .subsubpermiso {
        margin-bottom: 5px;
    }

    .subpermiso label, .subsubpermiso label {
        padding-left: 10px;
    }

    .subpermiso label::before, .subsubpermiso label::before {
        border-left: 1px dashed #ccc;
    }
    .contenedor-desplegable {
            margin-bottom: 15px;
        }

        .titulo-desplegable {
            font-size: 1.2em;
            font-weight: bold;
            cursor: pointer;
            padding: 10px;
            background-color: #f2f2f2;
            border: 1px solid #ccc;
            border-radius: 5px;
        }

        .contenido-desplegable {
            display: none;
            padding: 10px;
            border: 1px solid #ccc;
            border-top: none;
            border-radius: 0 0 5px 5px;
            background-color: #fafafa;
        }
</style>
    <h1>Asignar Permisos</h1>
    <form enctype="multipart/form-data" id="form_editar_rol_permisos">
        <h3>Lista de Permisos Disponibles</h3>
        <!-- permiso administrador primero -->
        <?php
        // Llamamos a la función organizarPermisos
        $arbol = organizarPermisos('administracion', $conex);
        // Llamamos a la función mostrarArbol
        mostrarArbol($arbol, $permisosRol);
        ?>
        <!-- fin permiso administrador -->
        <!-- permisos ver menú -->
        <div class="contenedor-desplegable">
            <div class="titulo-desplegable" onclick="toggleContenido('menu')">
                Permisos Visualizar Menú
            </div>
            <div id="contenido-permisos-menu" class="contenido-desplegable">
                    <div class="permisos-lista">
                        <?php
                        // Llamamos a la función organizarPermisos
                        $arbol = organizarPermisos('ver_', $conex);
                        // Llamamos a la función mostrarArbol
                        mostrarArbol($arbol, $permisosRol);
                        ?>
                    </div>
                    <br>
            </div>
        </div>
        <!-- fin permisos ver  menu -->
            <!-- permisos crear menú -->
        <div class="contenedor-desplegable">
            <div class="titulo-desplegable" onclick="toggleContenido('crear')">
                Permisos Creación
            </div>
            <div id="contenido-permisos-crear" class="contenido-desplegable">
                    <div class="permisos-lista">
                        <?php
                        // Llamamos a la función organizarPermisos
                        $arbol = organizarPermisos('crear_', $conex);
                        // Llamamos a la función mostrarArbol
                        mostrarArbol($arbol, $permisosRol);
                        ?>
                    </div>
                    <br>
            </div>
        </div>
        <!-- fin permisos crear  menu -->
         <!-- permisos listar mantenimientos -->
         <div class="contenedor-desplegable">
            <div class="titulo-desplegable" onclick="toggleContenido('listar')">
                Permisos Listados
            </div>
            <div id="contenido-permisos-listar" class="contenido-desplegable">
                    <div class="permisos-lista">
                        <?php
                        // Llamamos a la función organizarPermisos
                        $arbol = organizarPermisos('listar_', $conex);
                        // Llamamos a la función mostrarArbol
                        mostrarArbol($arbol, $permisosRol);
                        ?>
                    </div>
                    <br>
            </div>
        </div>
        <!-- fin permisos listar mantenimientos -->
         <!-- permisos borrado -->
         <div class="contenedor-desplegable">
            <div class="titulo-desplegable" onclick="toggleContenido('borrar')">
                Permisos Borrado
            </div>
            <div id="contenido-permisos-borrar" class="contenido-desplegable">
                    <div class="permisos-lista">
                        <?php
                        // Llamamos a la función organizarPermisos
                        $arbol = organizarPermisos('borrar_', $conex);
                        // Llamamos a la función mostrarArbol
                        mostrarArbol($arbol, $permisosRol);
                        ?>
                    </div>
                    <br>
            </div>
        </div>
        <!-- fin permisos borrado -->
          <!-- permisos editar -->
          <div class="contenedor-desplegable">
            <div class="titulo-desplegable" onclick="toggleContenido('editar')">
                Permisos Editado
            </div>
            <div id="contenido-permisos-editar" class="contenido-desplegable">
                    <div class="permisos-lista">
                        <?php
                        // Llamamos a la función organizarPermisos
                        $arbol = organizarPermisos('editar_', $conex);
                        // Llamamos a la función mostrarArbol
                        mostrarArbol($arbol, $permisosRol);
                        ?>
                    </div>
                    <br>
            </div>
        </div>
        <!-- fin permisos editar -->
          <!-- permisos conversión de documentos -->
          <div class="contenedor-desplegable">
            <div class="titulo-desplegable" onclick="toggleContenido('convertir')">
                Permisos Conversión
            </div>
            <div id="contenido-permisos-convertir" class="contenido-desplegable">
                    <div class="permisos-lista">
                        <?php
                        // Llamamos a la función organizarPermisos
                        $arbol = organizarPermisos('convertir_', $conex);
                        // Llamamos a la función mostrarArbol
                        mostrarArbol($arbol, $permisosRol);
                        ?>
                    </div>
                    <br>
            </div>
        </div>
        <!-- fin permisos conversión de documentos -->
          <!-- permisos envío por email -->
          <div class="contenedor-desplegable">
            <div class="titulo-desplegable" onclick="toggleContenido('enviar')">
                Permisos Envío
            </div>
            <div id="contenido-permisos-enviar" class="contenido-desplegable">
                    <div class="permisos-lista">
                        <?php
                        // Llamamos a la función organizarPermisos
                        $arbol = organizarPermisos('enviar_', $conex);
                        // Llamamos a la función mostrarArbol
                        mostrarArbol($arbol, $permisosRol);
                        ?>
                    </div>
                    <br>
            </div>
        </div>
        <!-- fin permisos envío por email -->
        <br>
    </form>
    <script>
    // Función para alternar el despliegue de subpermisos
    function toggleSubpermisos(id) {
        var subpermisosDiv = document.getElementById("subpermisos-" + id) || document.getElementById("subsubpermisos-" + id) || document.getElementById("subsubsubpermisos-" + id);
        var botonExpandir = subpermisosDiv.previousElementSibling.getElementsByClassName("expandir")[0];

        // Verificamos si el contenedor está visible o no
        if (subpermisosDiv.style.display === "none") {
            subpermisosDiv.style.display = "block";  // Mostrar subpermisos
            botonExpandir.innerHTML = "-";  // Cambiar el botón a "-"
        } else {
            subpermisosDiv.style.display = "none";  // Ocultar subpermisos
            botonExpandir.innerHTML = "+";  // Cambiar el botón a "+"
        }
    }
     //funcion para alternar el contenido de las opciones principales
    function toggleContenido(id) {
            const contenido = document.getElementById('contenido-permisos-'+id);
            contenido.style.display = contenido.style.display === 'none' || contenido.style.display === '' ? 'block' : 'none';
    }

    // Función para marcar los checkboxes superiores
    function marcarSuperiores(checkbox) {
        if (checkbox.checked) {
            let parent = checkbox.closest('.subpermiso, .subsubpermiso').parentElement.closest('.permiso, .subpermiso, .subsubpermiso');
            if (parent) {
                let parentCheckbox = parent.querySelector('input[type="checkbox"]');
                if (parentCheckbox) {
                    parentCheckbox.checked = true;
                    marcarSuperiores(parentCheckbox);
                }
            }
        } else {
            marcarInferiores(checkbox);
        }
    }
//funcion para marcar los inferiores
    function marcarInferiores(checkbox) {
        let subpermisosDiv = checkbox.closest('.permiso, .subpermiso, .subsubpermiso').querySelector('.subpermisos, .subsubpermisos, .subsubsubpermisos');
        if (subpermisosDiv) {
            let subCheckboxes = subpermisosDiv.querySelectorAll('input[type="checkbox"]');
            subCheckboxes.forEach(function(subCheckbox) {
                subCheckbox.checked = false;
                marcarInferiores(subCheckbox);
            });
        }
    }

    // Añadir evento a todos los checkboxes
    document.querySelectorAll('input[type="checkbox"]').forEach(function(checkbox) {
        checkbox.addEventListener('change', function() {
            marcarSuperiores(this);
        });
    });
   
</script>