<?php
require "funciones.php";

$con=connexion();
$sql="INSERT INTO empleados VALUES (200,'Marcos',25,null,20000,0,13,null)";
$result=mysqli_query($con, $sql) or die("no se ha podido insertar");
echo "insercción realizada";
mysqli_close($con);
?>