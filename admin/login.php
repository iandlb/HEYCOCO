<?php
session_start();

if(isset($_SESSION["admin"])){
    header("Location: dashboard.php");
    exit();
}

include("../conexion.php");

$error = "";

if($_SERVER["REQUEST_METHOD"] == "POST"){

    $usuario = $_POST["usuario"];
    $password = $_POST["password"];

    $sql = "SELECT * FROM usuarios WHERE usuario='$usuario' LIMIT 1";

    $resultado = mysqli_query($conexion,$sql);

    if(mysqli_num_rows($resultado)==1){

        $fila = mysqli_fetch_assoc($resultado);

      if(hash('sha256',$password) == $fila["password"]){

    $_SESSION["admin"] = $fila["id"];

    header("Location: dashboard.php");
    exit();

}

    }

    $error="Usuario o contraseña incorrectos.";

}
?>

<!DOCTYPE html>
<html lang="es">
<head>

<meta charset="UTF-8">

<title>Administrador</title>

<link rel="stylesheet" href="../css/admin.css">

</head>

<body>

<div class="login">

<h1>HEY COCO</h1>

<form method="POST">

<input
type="text"
name="usuario"
placeholder="Usuario"
required>

<input
type="password"
name="password"
placeholder="Contraseña"
required>

<button>

Ingresar

</button>

</form>

<p style="color:red;">
<?php echo $error; ?>
</p>

</div>

</body>
</html>