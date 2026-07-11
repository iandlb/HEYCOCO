<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HEY COCO</title>

    <link rel="stylesheet" href="styles.css">
</head>
<body>

    <header>
        <img src="img/logoheycoco.jpg" alt="Logo HEY COCO" class="logo">
        <p>Brillando contigo en cada momento</p>
    </header>

    <nav>

    <div class="menu">

        <a href="index.php">Inicio</a>

        <a href="catalogo.php">Catálogo</a>

        <a href="nosotros.php">Nosotros</a>

        <a href="contacto.php">Contacto</a>

    </div>

    <div class="busqueda">

        <form action="buscar.php" method="GET">

            <input
                type="text"
                name="buscar"
                placeholder="Buscar por nombre o código..."
                required>

            <button>🔍</button>

        </form>

    </div>

</nav>

    <section class="hero">
        <h1>HEY COCO</h1>
    </section>

    <section class="productos">

    <h2>Nuestros Productos</h2>

    <div class="contenedor">

        <?php

        include("conexion.php");

        $consulta = "SELECT * FROM productos ORDER BY id DESC";
        $resultado = mysqli_query($conexion, $consulta);

        while($producto = mysqli_fetch_assoc($resultado))
        {
        ?>



        <a href="producto.php?id=<?php echo $producto['id']; ?>" class="card-link">

<div class="card">

    <?php
$imagen = (!empty($producto['imagen']) && file_exists("uploads/productos/".$producto['imagen']))
    ? "uploads/productos/".$producto['imagen']
    : "img/sinimagen.jpeg";
?>

<img src="<?php echo $imagen; ?>" alt="<?php echo $producto['nombre']; ?>">

    <h3><?php echo $producto["nombre"]; ?></h3>

    <p>$<?php echo number_format($producto["precio"],2); ?></p>

</div>

</a>

        <?php
        }

        ?>

    </div>

</section>

    <footer>
        <p>&copy; 2026 HEY COCO - Todos los derechos reservados</p>
    </footer>

    <style>

        .buscador{
    display:flex;
    justify-content:center;
    align-items:center;
    gap:10px;
    padding:20px;
    background:#fff;
}

.buscador input{
    width:450px;
    padding:12px;
    border:1px solid #ccc;
    border-radius:8px;
    font-size:16px;
}

.buscador button{
    background:#d4af37;
    border:none;
    padding:12px 25px;
    cursor:pointer;
    border-radius:8px;
    font-weight:bold;
}
    </style>

</body>
</html>