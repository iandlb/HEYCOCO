<?php
session_start();

if(!isset($_SESSION["admin"])){
    header("Location: login.php");
    exit();
}

include("../conexion.php");

if(!isset($_GET["id"])){
    header("Location: productos.php");
    exit();
}

$id = intval($_GET["id"]);

$consulta = mysqli_query($conexion,"SELECT imagen FROM productos WHERE id=$id");
$producto = mysqli_fetch_assoc($consulta);

if($producto){

    if($producto["imagen"] != "sinimagen.jpg"){

        $ruta = "../uploads/productos/".$producto["imagen"];

        if(file_exists($ruta)){
            unlink($ruta);
        }

    }

    mysqli_query($conexion,"DELETE FROM productos WHERE id=$id");

}

header("Location: productos.php");
exit();
?>