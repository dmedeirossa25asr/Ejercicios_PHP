<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

require "conexion.php";
$con = connexion();

// Recoger datos del formulario
$titulo = $_POST['titulo'];
$categoria = $_POST['categoria'];
$texto = $_POST['texto'];

$imagen = "";
if (isset($_FILES['imagen']) && $_FILES['imagen']['name'] != "") {
    $imagen = $_FILES['imagen']['name'];
    $ruta = "./img-ikasleak/" . $imagen;
    move_uploaded_file($_FILES['imagen']['tmp_name'], $ruta);
}

$sql = "INSERT INTO inmuebles (titulo, categoria, texto, imagen) 
        VALUES ('$titulo', '$categoria', '$texto', '$imagen')";
    
$res=mysqli_query($con, $sql);

echo "<h1>Gestión de Viviendas</h1><br><br>";
echo "<h2>Resultado de la inserción de nueva VIVIENDA</h2><br><br>";

echo "<a href='insertar_inmuebles.php'>Insertar otra vivienda</a><br><br>";
echo "<a href='inmuebles.html'>Pagina Principal</a>";
?>