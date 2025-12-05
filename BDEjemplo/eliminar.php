<?php
require "funciones.php";
$con=connexion();
$sql="DELETE FROM empleados where numemp=200";
$result=mysqli_query($con, $sql) or die ("no se ha podido ELIMINAR");
echo " operacion de eliminacion realizada";
mysqli_close($con);
?>