<?php
include "conexion.php";

$mensaje = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $correo = $_POST["correo"];
    $nueva = $_POST["nueva"];
    $confirmar = $_POST["confirmar"];

    if ($nueva != $confirmar) {
        $mensaje = "Las contraseñas no coinciden";
    } else {

        $sqlCheck = "SELECT * FROM usuarios WHERE correo='$correo'";
        $result = $conn->query($sqlCheck);

        if ($result->num_rows == 0) {
            $mensaje = "Ese correo no existe";
        } else {

            $hash = password_hash($nueva, PASSWORD_DEFAULT);

            $sql = "UPDATE usuarios SET password='$hash' WHERE correo='$correo'";

            if ($conn->query($sql) === TRUE) {
                $mensaje = "Contraseña actualizada correctamente";
            } else {
                $mensaje = "Error al actualizar";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Recuperar contraseña</title>
    <link rel="stylesheet" href="recuperar.css">
</head>

<body>

<div class="container">
    
    <div class="card">

    <h2>Recuperar contraseña</h2>

    <p class="info">
        Ingresa el correo asociado a tu cuenta y escribe tu nueva contraseña.
    </p>

    <p style="color:green;">
        <?php echo $mensaje; ?>
    </p>

    <form method="POST">

        <div class="input-group">
            <input type="email" name="correo" placeholder="Correo" required>
        </div>

        <div class="input-group">
            <input type="password" name="nueva" placeholder="Nueva contraseña" required>
        </div>

        <div class="input-group">
            <input type="password" name="confirmar" placeholder="Confirmar contraseña" required>
        </div>

        <button type="submit" class="btn">
            Actualizar contraseña
        </button>

    </form>

</div>


</div>

</body>

</html>