<?php
// Solo mostrar errores para depuración
ini_set('display_errors', 1);
error_reporting(E_ALL);
?>

<h1>Insertar Nuevo Inmueble</h1>

<form action="insertar.php" method="POST" enctype="multipart/form-data">
    Título: <input type="text" name="titulo" required><br><br>
    
    Categoría: 
    <select name="categoria">
        <option value="promociones">Promociones</option>
        <option value="ofertas">Ofertas</option>
        <option value="costas">Costas</option>
    </select><br><br>
    
    Imagen: <input type="file" name="imagen"><br><br>
    
    Texto: <textarea name="texto" rows="10" cols="50" required></textarea><br><br>
    
    <input type="submit" value="Insertar Inmueble" name="btn">
</form>

<br>
<a href="../inmuebles.html">Página Principal</a>