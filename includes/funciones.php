<?php
function formatearFechaYmd($fecha){
    $fecha = explode("-", $fecha);
    return $fecha[0] . "/" . $fecha[1] . "/" . $fecha[2];
}

function formatearFechaDmy($fecha){
    $fecha = explode("-", $fecha);
    return $fecha[2] . "/" . $fecha[1] . "/" . $fecha[0];
}

function hash_password($password) {
    return password_hash($password, PASSWORD_DEFAULT);
}

function dates_inbetween ( $date1 , $date2 ){

    $day = 60 * 60 * 24 ;

    $date1 = strtotime ( $date1 );
    $date2 = strtotime ( $date2 );

    $days_diff = round (( $date2 - $date1 )/ $day ); // Unix time difference devided by 1 day to get total days in between

    $dates_array = array();

    $dates_array [] = date ( 'Y-m-d' , $date1 );

    for( $x = 1 ; $x < $days_diff ; $x ++){
        $dates_array [] = date ( 'Y-m-d' ,( $date1 +( $day * $x )));
    }

    $dates_array [] = date ( 'Y-m-d' , $date2 );

    return $dates_array ;
}
function comprobarPermiso($permiso){
   
    //creamos  variable de conexion
    include 'conex.php';
    //si no no esta session start lo ponemos
    if(session_status() == PHP_SESSION_NONE){
        session_start();
    }
    //obtenemos la id del usuario
    $id_usuario=$_SESSION['login_id'];
    //obtenemos el rol del usuario
    $sql="SELECT id_rol FROM usuarios WHERE id_usuario='$id_usuario'";
    $result=mysqli_query($conex,$sql);
    $row=mysqli_fetch_array($result);
    $id_rol=$row['id_rol'];
    //obtenemos los permisos del rol
    $sql="SELECT p.nombre FROM permisos p
          JOIN roles_permisos rp ON p.id = rp.permiso_id
          WHERE rp.rol_id='$id_rol'";
    $result=mysqli_query($conex,$sql);
    $permisos = [];
    while ($row = mysqli_fetch_array($result)) {
        $permisos[] = $row['nombre'];
    }
    //verificamos si el permiso esta en la lista de permisos o tiene permiso de administracion
    if(in_array($permiso, $permisos) || in_array('administracion', $permisos)){
        return true;
    }else{
        return false;
    }
}

function nombre_mes($me)
{
    switch($me)
    {
        case '01':
            $nomes="ENERO";
            return $nomes;
            break;
        case '02':
            $nomes="FEBRERO";
            return $nomes;
            break;
        case '03':
            $nomes="MARZO";
            return $nomes;
            break;
        case '04':
            $nomes="ABRIL";
            return $nomes;
            break;
        case '05':
            $nomes="MAYO";
            return $nomes;
            break;
        case '06':
            $nomes="JUNIO";
            return $nomes;
            break;
        case '07':
            $nomes="JULIO";
            return $nomes;
            break;
        case '08':
            $nomes="AGOSTO";
            return $nomes;
            break;
        case '09':
            $nomes="SEPTIEMBRE";
            return $nomes;
            break;
        case '10':
            $nomes="OCTUBRE";
            return $nomes;
            break;
        case '11':
            $nomes="NOVIEMBRE";
            return $nomes;
            break;
        case '12':
            $nomes="DICIEMBRE";
            return $nomes;
            break;


    }
}
?>