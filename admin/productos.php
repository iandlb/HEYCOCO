<?php
session_start();

if(!isset($_SESSION["admin"])){
    header("Location: login.php");
    exit();
}

include("../conexion.php");

$sql = "SELECT productos.*, categorias.nombre AS categoria
        FROM productos
        INNER JOIN categorias
        ON productos.categoria_id = categorias.id
        ORDER BY productos.id DESC";

$resultado = mysqli_query($conexion,$sql);
?>

<!DOCTYPE html>
<html lang="es">

<head>

<meta charset="UTF-8">

<title>Productos</title>

<link rel="stylesheet" href="../css/admin.css">

</head>

<body>

<div class="contenedor-admin">

<h1>Productos</h1>

<a class="btn" href="agregar_producto.php">
+ Nuevo producto
</a>

<table>

<tr>

<th>Código</th>

<th>Imagen</th>

<th>Nombre</th>

<th>Categoría</th>

<th>Precio</th>

<th>Stock</th>

<th>Estado</th>

<th>Acciones</th>

</tr>

<?php while($fila=mysqli_fetch_assoc($resultado)){ ?>

<tr>

<td><?php echo $fila["codigo"]; ?></td>

<td>

<img
src="../uploads/productos/<?php echo $fila["imagen"]; ?>"
width="60">

</td>

<td><?php echo $fila["nombre"]; ?></td>

<td><?php echo $fila["categoria"]; ?></td>

<td>$<?php echo number_format($fila["precio"],2); ?></td>

<td><?php echo $fila["stock"]; ?></td>

<td><?php echo $fila["estado"]; ?></td>

<td>

<a href="editar_producto.php?id=<?php echo $fila["id"]; ?>">✏️</a>

<a
href="eliminar_producto.php?id=<?php echo $fila["id"]; ?>"
onclick="return confirm('¿Seguro que deseas eliminar este producto?');">

🗑️

</a>

</td>

</tr>

<?php } ?>

</table>

</div>

</body>

</html>