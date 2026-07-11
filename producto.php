<?php

include("conexion.php");

if(!isset($_GET["id"])){
    die("Producto no encontrado.");
}

$id = intval($_GET["id"]);

$sql = "SELECT * FROM productos WHERE id=$id";
$resultado = mysqli_query($conexion,$sql);

if(mysqli_num_rows($resultado)==0){
    die("Producto inexistente.");
}

$producto = mysqli_fetch_assoc($resultado);

?>

<!DOCTYPE html>
<html lang="es">
<head>

<meta charset="UTF-8">
<title><?php echo $producto["nombre"]; ?></title>

<link rel="stylesheet" href="styles.css">

</head>
<body>

<header>

<h1>HEY COCO</h1>

</header>

<div class="detalle">

    <div class="imagen">

        <img src="img/sinimagen.jpeg">

    </div>

    <div class="info">

        <h2><?php echo $producto["nombre"]; ?></h2>

        <h3>Código:
            <?php echo $producto["codigo"]; ?>
        </h3>

        <h1>
            $<?php echo number_format($producto["precio"],2);?>
        </h1>

        <p>

            <?php echo $producto["descripcion"]; ?>

        </p>

        <h4>Material:</h4>

        <?php echo $producto["material"]; ?>

        <br><br>

        <h4>Color:</h4>

        <?php echo $producto["color"]; ?>

        <br><br>

        <h4>Existencias:</h4>

        <?php echo $producto["stock"]; ?>

        <br><br>

        <button>Agregar al carrito</button>

    </div>

</div>

</body>
</html>