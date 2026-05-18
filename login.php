<?php

// DATOS DE CONEXIÓN
$host = "localhost";
$usuario = "root";
$contrasena = "";
$base_datos = "tidesurf";

// CONEXIÓN
$conn = mysqli_connect($host, $usuario, $contrasena, $base_datos);

// VERIFICAR CONEXIÓN
if (!$conn) {
    die("Error de conexión: " . mysqli_connect_error());
}

// OBTENER DATOS DEL FORMULARIO
$correo = $_POST['correo'];
$password = $_POST['password'];

// CONSULTA
$sql = "SELECT * FROM usuarios 
        WHERE correo='$correo' 
        AND password='$password'";

$resultado = mysqli_query($conn, $sql);

// VALIDAR LOGIN
if (mysqli_num_rows($resultado) > 0) {

    // LOGIN CORRECTO
    echo "
    <script>
      alert('Inicio de sesión exitoso');
      window.location='inicio.php';
    </script>
    ";

} else {

    // LOGIN INCORRECTO
    echo "
    <script>
      alert('Correo o contraseña incorrectos');
      window.location='login.html';
    </script>
    ";
}

mysqli_close($conn);

?>