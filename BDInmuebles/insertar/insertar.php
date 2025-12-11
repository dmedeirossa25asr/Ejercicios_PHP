<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

require "../conexion.php";
$con = connexion();

// Recoger datos del formulario
$titulo = $_POST['titulo'];
$categoria = $_POST['categoria'];
$texto = $_POST['texto'];

// Evitar acceso directo
if (!isset($_POST['btn'])) {
    die("Acceso incorrecto");
}

$imagen = "";
if (isset($_FILES['imagen']) && $_FILES['imagen']['name'] != "") {
    $imagen = $_FILES['imagen']['name'];
    $ruta = "../img/" . $imagen;
    move_uploaded_file($_FILES['imagen']['tmp_name'], $ruta);
}

$fecha = date("d-m-y");

$sql = "INSERT INTO inmuebles (titulo, categoria, texto, imagen, fecha) 
        VALUES ('$titulo', '$categoria', '$texto', '$imagen', '$fecha')";
    
$res=mysqli_query($con, $sql);

echo "<h1>Gestión de Viviendas</h1>";
echo "<h2>Resultado de la inserción de nueva VIVIENDA</h2><br><br>";
echo "La vivienda ha sido recibida correctamente:<br><br>";
echo "Titulo: $titulo<br>";
echo "Texto: $texto<br>";
echo "Categoria: $categoria<br>";
echo "Fecha: $fecha<br>";
if ($imagen != "") {
    echo "Imagen: $imagen<br><br>";
} else {
    echo "Imagen: (no hay)<br><br>";
}

echo "<a href='insertar_inmuebles.php'>Insertar otra vivienda</a><br><br>";
echo "<a href='../inmuebles.html'>Pagina Principal</a>";
?>