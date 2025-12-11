<?php
// Mostrar los errores en pantalla
ini_set('display_errors', 1);
// Indica que se muestren todos los tipos de errores y advertencias
error_reporting(E_ALL);

require "../conexion.php";
$con = connexion();

$sql = "SELECT id, titulo, texto, categoria, fecha, imagen FROM inmuebles";
$res = mysqli_query($con, $sql);
$nfilas = mysqli_num_rows($res);

echo "<h1>Eliminación de inmueble</h1>";
if ($nfilas > 0){
echo "<table border='1'>" . "<tr>
    <th>Titulo</th>
    <th>Texto</th>
    <th>Categoria</th>
    <th>Fecha</th>
    <th>Imagen</th>
    <th>Eliminar</th>
</tr>";
    for ($i=0;$i<$nfilas;$i++){
        $fila = mysqli_fetch_array($res); // extrae una fila de resultados y la convierte en un array asociativo
        echo "<tr>";
        echo "<td>" . $fila['titulo'] . "</td>";
        echo "<td>" . $fila['texto'] . "</td>";
        echo "<td>" . $fila['categoria'] . "</td>";
        echo "<td>" . $fila['fecha'] . "</td>";

        if ($fila['imagen'] != ""){
            echo "<td><a href='../img/" . $fila['imagen'] . "' target='_blank'>Imagen asociada</a></td>";
        } else {
            echo "<td></td>";
        }

        echo "<td><a href='confirmar_eliminacion.php?id" . $fila['id'] . "'>Eliminar</a></td>";
    }
    echo "</tr>";
}
echo "</table><br>";
echo "<a href='../inmuebles.html'>Volver a la pagina principal</a>";
?>