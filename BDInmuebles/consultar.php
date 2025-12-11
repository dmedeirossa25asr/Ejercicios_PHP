<?php
// Para mostrar el error
ini_set('display_errors', 1);
error_reporting(E_ALL);

require "conexion.php";
$con=connexion();

$sql="SELECT titulo, texto, categoria, fecha, imagen FROM inmuebles ORDER BY fecha asc";
$res=mysqli_query($con, $sql); // ejecuta la consulta en la bd
$nfilas = mysqli_num_rows($res); // devuelve las filas
echo "<h1>Consulta de INMUEBLES</h1>";
if ($nfilas>0){
    echo "<table border='1'>" . "<tr>
            <th>Título</th>
            <th>Texto</th>
            <th>Categoría</th>
            <th>Fecha</th>
            <th>Imagen</th>
          </tr>";
    for($i=0;$i<$nfilas;$i++){
        $fila=mysqli_fetch_array($res);
        echo "<tr>";
        echo "<td>" . $fila['titulo'] . "</td>";
        echo "<td>" . $fila['texto'] . "</td>";
        echo "<td>" . $fila['categoria'] . "</td>";
        echo "<td>" . $fila['fecha'] . "</td>";
        if ($fila['imagen'] != "") {
        echo "<td><a href='./img/" . $fila['imagen'] . "' target='_blank'>Imagen asociada</a></td>";
        } else {
            echo "<td></td>";
        }
        echo "</tr>";
    }
    echo "</table><br>";
}

echo "<a href='inmuebles.html'>Pagina Principal</a>";
?>