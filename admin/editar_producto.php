<?php
session_start();

if(!isset($_SESSION["admin"])){
    header("Location: login.php");
    exit();
}

include("../conexion.php");

$id = intval($_GET["id"]);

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

    if($_FILES["imagen"]["name"]!=""){

        $nombreImagen=time()."_".$_FILES["imagen"]["name"];

        move_uploaded_file(
            $_FILES["imagen"]["tmp_name"],
            "../uploads/productos/".$nombreImagen
        );

        mysqli_query($conexion,"
            UPDATE productos
            SET imagen='$nombreImagen'
            WHERE id=$id
        ");
    }

    mysqli_query($conexion,"
        UPDATE productos SET

        codigo='$codigo',
        nombre='$nombre',
        categoria_id='$categoria',
        descripcion='$descripcion',
        precio='$precio',
        stock='$stock',
        material='$material',
        color='$color',
        estado='$estado'

        WHERE id=$id
    ");

    header("Location: productos.php");
    exit();
}

$producto=mysqli_fetch_assoc(
mysqli_query($conexion,"SELECT * FROM productos WHERE id=$id")
);

$categorias=mysqli_query($conexion,"SELECT * FROM categorias");
?>

<!DOCTYPE html>
<html lang="es">

<head>

<meta charset="UTF-8">

<title>Editar Producto</title>

<link rel="stylesheet" href="../css/admin.css">

</head>

<body>

<div class="contenedor-admin">

<h1>Editar Producto</h1>

<form method="POST" enctype="multipart/form-data">

<input
type="text"
name="codigo"
value="<?php echo $producto["codigo"]; ?>">

<input
type="text"
name="nombre"
value="<?php echo $producto["nombre"]; ?>">

<select name="categoria">

<?php

while($cat=mysqli_fetch_assoc($categorias))
{

?>

<option
value="<?php echo $cat["id"]; ?>"
<?php if($cat["id"]==$producto["categoria_id"]) echo "selected"; ?>>

<?php echo $cat["nombre"]; ?>

</option>

<?php

}

?>

</select>

<textarea name="descripcion"><?php echo $producto["descripcion"]; ?></textarea>

<input
type="number"
step="0.01"
name="precio"
value="<?php echo $producto["precio"]; ?>">

<input
type="number"
name="stock"
value="<?php echo $producto["stock"]; ?>">

<input
type="text"
name="material"
value="<?php echo $producto["material"]; ?>">

<input
type="text"
name="color"
value="<?php echo $producto["color"]; ?>">

<select name="estado">

<option
<?php if($producto["estado"]=="Disponible") echo "selected"; ?>>
Disponible
</option>

<option
<?php if($producto["estado"]=="Agotado") echo "selected"; ?>>
Agotado
</option>

</select>

<input type="file" name="imagen">

<button
type="submit"
name="guardar">

Actualizar Producto

</button>

</form>

</div>

</body>

</html>