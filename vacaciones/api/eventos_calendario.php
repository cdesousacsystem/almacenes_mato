<?php
$eventos = [];

require_once "../../includes/conex.php";

$conexion = new mysqli(BD_HOST, BD_USER, BD_PSW, BD_NAME);
if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}
mysqli_set_charset($conexion, "utf8");

$festivos = [];
$resFestivos = mysqli_query($conexion, "SELECT fecha FROM festivos");
while ($rowFestivo = mysqli_fetch_assoc($resFestivos)) {
    $festivos[] = $rowFestivo['fecha'];
}

$sql = "SELECT nombre, id_horario, tipo_vacaciones, fecha_inicio, fecha_fin 
        FROM vacaciones 
        INNER JOIN usuarios ON vacaciones.id_usuario = usuarios.id_usuario 
        WHERE estado = 'confirmada'";

$result = mysqli_query($conexion, $sql);

while ($fila = mysqli_fetch_assoc($result)) {
    $tipo = $fila['tipo_vacaciones'];
    $fecha_inicio = new DateTime($fila['fecha_inicio']);
    $fecha_fin = new DateTime($fila['fecha_fin']);
    $fecha_fin->modify('+1 day'); // para incluir el último día en el bucle
    $nombre = $fila['nombre'];

    if ($tipo != 'l') {
        $eventos[] = [
            'title' => $nombre,
            'start' => $fila['fecha_inicio'],
            'end' => date('Y-m-d', strtotime($fila['fecha_fin'])),
            'color' => '#ffd166'
        ];
    } else {
        // Si es laborables, obtener su horario
        $id_horario = $fila['id_horario'];
        $sql_horario = "SELECT horas_lunes, horas_martes, horas_miercoles, horas_jueves, horas_viernes, horas_sabado, horas_domingo
                        FROM horarios WHERE id = '$id_horario' LIMIT 1";
        $res_horario = mysqli_query($conexion, $sql_horario);
        $horario = mysqli_fetch_assoc($res_horario);

        // Recorrer cada día del rango
        $periodo = new DatePeriod($fecha_inicio, new DateInterval('P1D'), $fecha_fin);
        foreach ($periodo as $fecha) {
            $fecha_str = $fecha->format('Y-m-d');

            // Verificar si es festivo
            if (in_array($fecha_str, $festivos)) {
                continue;
            }

            // Verificar si ese día trabaja
            $dia_semana = $fecha->format('N'); // 1=lunes ... 7=domingo
            $campo = [
                1 => 'horas_lunes',
                2 => 'horas_martes',
                3 => 'horas_miercoles',
                4 => 'horas_jueves',
                5 => 'horas_viernes',
                6 => 'horas_sabado',
                7 => 'horas_domingo'
            ][$dia_semana];

            if ($horario[$campo] > 0) {
                $eventos[] = [
                    'title' => $nombre,
                    'start' => $fecha_str,
                    'end' => $fecha_str,
                    'color' => '#ffd166'
                ];
            }
        }
    }
}

echo json_encode($eventos);
?>
