<?php
require "funciones.php";
$con=connexion();
$sql="SELECT nombre,edad,oficina FROM empleados WHERE edad<35";
$resultado=mysqli_query($con, $sql);
// obtener numero de filas
$nfilas=mysqli_num_rows($resultado);
if ($nfilas>0){ //Comprobamos si nos ha devuelto una fila
    for ($i=0;$i<$nfilas;$i++){
        $fila=mysqli_fetch_array($resultado);
        echo "Nombre: " . $fila['nombre'] . "<br>";
        echo "Edad: " . $fila['edad'] . "<br>";
        echo "Oficina: " . $fila['oficina'] . "<br>";
        echo "--------------------------------------";
        echo "<br>";
    }
} else {
    echo "no hay ninguna edad menor que 35";
}
?>