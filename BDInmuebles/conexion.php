<?php
function connexion(){
    $host='localhost';
    $user='zubiri';
    $pass='zubiri';
    $bd='BDinmuebles';
    $con=mysqli_connect($host, $user, $pass, $bd);
    //or die ("No se pudo hacer la conexion");
    //echo "Conexion establecida";
    return $con;
}
?>