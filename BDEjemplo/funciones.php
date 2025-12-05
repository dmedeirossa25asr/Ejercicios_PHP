<?php 
function connexion(){
    $host='localhost';
    $user='zubiri';
    $pass='zubiri';
    $bd='ejemplo';
    $con=mysqli_connect($host, $user, $pass, $bd)
    or die("No se pudo establecer conexion con el servidor");
    echo "<br> Ok conexion establecida";
    return $con;
}
?>