<?php

session_start();

if(!isset($_SESSION["admin"])){

header("Location:login.php");

exit();

}

include("../conexion.php");

$totalProductos=mysqli_fetch_row(
mysqli_query($conexion,"SELECT COUNT(*) FROM productos")
)[0];

$totalCategorias=mysqli_fetch_row(
mysqli_query($conexion,"SELECT COUNT(*) FROM categorias")
)[0];

include("../includes/header.php");

include("../includes/sidebar.php");

?>

<div class="contenido">

<h1>Dashboard</h1>

<div class="cards">

<div class="card">

<h2><?php echo $totalProductos; ?></h2>

<p>Productos</p>

</div>

<div class="card">

<h2><?php echo $totalCategorias; ?></h2>

<p>Categorías</p>

</div>

</div>

<h2>Últimos Productos</h2>

<table>

<tr>

<th>Código</th>

<th>Nombre</th>

<th>Precio</th>

</tr>

<?php

$consulta=mysqli_query($conexion,"

SELECT *

FROM productos

ORDER BY id DESC

LIMIT 5

");

while($fila=mysqli_fetch_assoc($consulta))

{

?>

<tr>

<td><?php echo $fila["codigo"];?></td>

<td><?php echo $fila["nombre"];?></td>

<td>$<?php echo number_format($fila["precio"],2);?></td>

</tr>

<?php

}

?>

</table>

</div>

<?php

include("../includes/footer.php");

?>