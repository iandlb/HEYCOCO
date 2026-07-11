<?php

include("conexion.php");

$buscar = $_GET["buscar"];

$sql = "SELECT * FROM productos
WHERE nombre LIKE '%$buscar%'
OR codigo LIKE '%$buscar%'";

$resultado = mysqli_query($conexion,$sql);

?>

<!DOCTYPE html>

<html lang="es">

<head>

<meta charset="UTF-8">

<link rel="stylesheet" href="styles.css">

<title>Buscar</title>

</head>

<body>

<h1>Resultados de búsqueda</h1>

<div class="contenedor">

<?php

while($producto=mysqli_fetch_assoc($resultado))
{

?>

<a href="producto.php?id=<?php echo $producto["id"]; ?>" class="card-link">

<div class="card">

<img src="img/sinimagen.jpeg">

<h3><?php echo $producto["nombre"]; ?></h3>

<p>$<?php echo number_format($producto["precio"],2); ?></p>

</div>

</a>

<?php

}

?>

</div>

</body>

</html>