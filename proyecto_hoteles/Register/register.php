<?php
session_start();
?>

<!DOCTYPE html>
<!-- Declara que el documento está escrito en HTML5 -->
<html lang="en">
<head>
    <!-- Define la codificación de caracteres (UTF-8) para soportar acentos y caracteres especiales -->
    <meta charset="UTF-8">
    <!-- Configura la vista para que sea adaptable en dispositivos móviles -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Título que aparecerá en la pestaña del navegador -->
    <title>Registro</title>
    <!-- Vincula la hoja de estilos externa "register.css" -->
    <link rel="stylesheet" href="register.css">
</head>

<body>
    <!-- Formulario de registro que enviará los datos a "idk.php" usando el método POST -->
    <form action="idk.php" method="POST">

        <!-- Sección principal del formulario con clase "registrarsepe" (para estilos CSS) -->
        <section class="registrarsepe">
            <!-- Título del formulario -->
            <h4>Formulario de Registro</h4>

            <!-- Campo para ingresar el nombre del usuario -->
            <input class="inseticida" type="text" name="nombre" placeholder="Ingrese su nombre" required>

            <!-- Campo para ingresar el apellido -->
            <input class="inseticida" type="text" name="apellido" placeholder="Ingrese su apellido" required>

            <!-- Campo para ingresar la cédula de identidad -->
            <input class="inseticida" type="text" name="ceduladeidentidad" placeholder="Ingrese su C.I" required>

            <!-- Campo para ingresar el correo electrónico -->
            <input class="inseticida" type="email" name="email" placeholder="Ingrese su correo electronico" required>

            <!-- Campo para ingresar el número telefónico -->
            <input class="inseticida" type="text" name="telnum" placeholder="Ingrese su numero de telefono" required>

            <!-- Campo para ingresar la contraseña -->
            <input class="inseticida" type="password" name="contraseña" placeholder="Ingrese su contraseña" required>

            <!-- Botón para enviar el formulario -->
            <input class="quintanaboton" type="submit" name="register" value="Registrarse">

            <!-- Enlace para usuarios que ya poseen una cuenta -->
            <p class="nocuenta">
                <a href="../Login/index.html">¿Ya posee una cuenta?</a>
            </p>
        </section>

    </form>
</body>
</html>
