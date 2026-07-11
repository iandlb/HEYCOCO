<?php
session_start();

if(!isset($_SESSION["admin"])){
    header("Location: login.php");
    exit();
}

include("../conexion.php");

if(isset($_POST["guardar"])){

    $codigo=$_POST["codigo"];
    $nombre=$_POST["nombre"];
    $categoria=$_POST["categoria"];
    $descripcion=$_POST["descripcion"];
    $precio=$_POST["precio"];
    $stock=$_POST["stock"];
    $material=$_POST["material"];
    $color=$_POST["color"];
    $estado=$_POST["estado"];

    $imagen="sinimagen.jpg";

    if($_FILES["imagen"]["name"]!=""){

        $nombreImagen=time()."_".$_FILES["imagen"]["name"];

        move_uploaded_file(
            $_FILES["imagen"]["tmp_name"],
            "../uploads/productos/".$nombreImagen
        );

        $imagen=$nombreImagen;
    }

    $sql="INSERT INTO productos
    (codigo,nombre,categoria_id,descripcion,precio,stock,material,color,estado,imagen)

    VALUES

    ('$codigo','$nombre','$categoria','$descripcion','$precio','$stock','$material','$color','$estado','$imagen')";

    mysqli_query($conexion,$sql);

    header("Location: productos.php");

    exit();

}

$categorias=mysqli_query($conexion,"SELECT * FROM categorias");
?>

<!DOCTYPE html>
<html lang="es">

<head>

<meta charset="UTF-8">

<title>Nuevo Producto</title>

<link rel="stylesheet" href="../css/admin.css">

</head>

<body>

<div class="contenedor-admin">

<h1>Nuevo Producto</h1>

<form method="POST" enctype="multipart/form-data">

<input type="text" name="codigo" placeholder="Código" required>

<input type="text" name="nombre" placeholder="Nombre" required>

<select name="categoria">

<?php

while($cat=mysqli_fetch_assoc($categorias)){

?>

<option value="<?php echo $cat["id"];?>">

<?php echo $cat["nombre"];?>

</option>

<?php

}

?>

</select>

<textarea
name="descripcion"
placeholder="Descripción"></textarea>

<input
type="number"
step="0.01"
name="precio"
placeholder="Precio">

<input
type="number"
name="stock"
placeholder="Stock">

<input
type="text"
name="material"
placeholder="Material">

<input
type="text"
name="color"
placeholder="Color">

<select name="estado">

<option>Disponible</option>

<option>Agotado</option>

</select>

<input
type="file"
name="imagen">

<button
type="submit"
name="guardar">

Guardar Producto

</button>

</form>

</div>

</body>

</html>