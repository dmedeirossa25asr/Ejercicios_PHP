<?php
require "funciones.php";
$con=connexion();
$sql="UPDATE empleados SET edad=32 where numemp=200";
$result=mysqli_query($con, $sql) or die ("no se ha podido actualizar");
echo " operacion realizada";
mysqli_close($con);
?>