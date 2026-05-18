<?php

$host = "localhost";
$usuario = "root";
$contrasena = "";
$base_datos = "tidesurf";

$conn = mysqli_connect($host, $usuario, $contrasena, $base_datos);

if (!$conn) {
    die("Error de conexión");
}

// DATOS
$nombre = $_POST['nombre_completo'];
$correo = $_POST['correo'];
$nacionalidad = $_POST['nacionalidad'];
$nivel = $_POST['nivel_surf'];
$password = $_POST['contrasena'];
$confirmar = $_POST['confirmar_contrasena'];

// VALIDAR PASSWORD
if ($password != $confirmar) {

    echo "
    <script>
        alert('Las contraseñas no coinciden');
        window.location='registro.php';
    </script>
    ";

    exit();
}

// INSERTAR
$sql = "INSERT INTO registro
(nombre_completo, correo, nacionalidad, nivel_surf, contrasena)
VALUES
('$nombre', '$correo', '$nacionalidad', '$nivel', '$password')";

$resultado = mysqli_query($conn, $sql);

// VALIDAR
if ($resultado) {

    echo "
    <script>
        alert('Registro exitoso');
        window.location='login.html';
    </script>
    ";

} else {

    echo "
    <script>
        alert('Error al registrarse');
        window.location='registro.php';
    </script>
    ";
}

?>