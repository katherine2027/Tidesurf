<?php
session_start();

if(!isset($_SESSION['usuario'])){
    header("Location: index.php");
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Dashboard</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<div class="dashboard">

<h1>
Bienvenido de nuevo,
<?php echo $_SESSION['usuario']; ?> 🌊
</h1>

<a href="logout.php">
Cerrar Sesión
</a>

</div>

</body>
</html>