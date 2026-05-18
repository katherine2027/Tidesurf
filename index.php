<!-- index.php -->

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>TideSurf - Login</title>

    <!-- GOOGLE FONTS -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- FONT AWESOME -->
    <link rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <!-- TU CSS -->
    <link rel="stylesheet" href="login.css">
</head>

<body>

    <!-- NAVBAR -->
    <header class="navbar">

        <div class="logo-section">

            <img src="img/logo.png" alt="Logo" class="logo">

            <h1>Inicio de Sesión</h1>

        </div>

    </header>

    <!-- LOGIN -->
    <main class="container">

        <div class="login-box">

            <h2>Bienvenido a TideSurf</h2>

            <form action="login.php" method="POST">

                <!-- EMAIL -->
                <div class="input-box">

                    <i class="fa-solid fa-envelope"></i>

                    <input
                    type="email"
                    name="correo"
                    placeholder="Correo Electrónico"
                    required>

                </div>

                <!-- PASSWORD -->
                <div class="input-box">

                    <i class="fa-solid fa-lock"></i>

                    <input
                    type="password"
                    name="password"
                    id="password"
                    placeholder="Contraseña"
                    required>

                    <i class="fa-solid fa-eye-slash toggle-password"
                    id="togglePassword"></i>

                </div>

                <!-- FORGOT -->
                <div class="forgot">

                    <a href="forgot-password.php">
                        ¿Olvidé mi contraseña?
                    </a>

                </div>

                <!-- BUTTON -->
                <button type="submit" class="login-btn">
                    Iniciar Sesión
                </button>

                <!-- REGISTER -->
                <p class="register-text">

                    No tienes cuenta?
                    <a href="registro.php">Regístrate</a>

                </p>

            </form>

        </div>

    </main>

    <!-- TU JS -->
    <script src="scrip.js"></script>

</body>
</html>