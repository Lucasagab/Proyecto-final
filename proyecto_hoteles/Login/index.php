<?php
include("../validar.php");
?>

<!DOCTYPE html>
<!-- Indica que el documento utiliza la versión HTML5 -->
<html lang="en">
<head>
    <!-- Define la codificación de caracteres en UTF-8 para admitir símbolos y acentos -->
    <meta charset="UTF-8">
    <!-- Permite que la página sea adaptable a distintos tamaños de pantalla (diseño responsive) -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Título que se muestra en la pestaña del navegador -->
    <title>Document</title>
    <!-- Enlace a la hoja de estilos externa llamada "style.css" -->
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <!-- Contenedor principal del formulario -->
    <div class="formulario">
        <!-- Título del formulario -->
        <h2>Iniciar Sesion</h2>

        <!-- Formulario que enviará los datos mediante el método POST al archivo "idk.php" -->
        <form action="" method="POST">
            
            <!-- Campo para ingresar el nombre de usuario -->
            <div class="usuario">
                <input type="text" name="nombre" required placeholder="Nombre de el usuario">
            </div>
          
            <!-- Campo para ingresar la contraseña -->
            <div class="usuario"> 
                <input type="password" name="contraseña" required placeholder="Contraseña">
            </div>

            <!-- Campo para ingresar el correo electrónico -->
            <div class="usuario"> 
                <input type="email" name="email" required placeholder="Ingrese su correo electrónico">
            </div>

            <!-- Botón para enviar el formulario -->
            <input type="submit" name="iniciar" value="Iniciar Sesion">
           
            <!-- Enlace para registrarse si el usuario no tiene una cuenta -->
            <div class="registrarse">
                ¿No tiene cuenta? <a href="../Register/register.html">Registrarse</a>
            </div>
            
            <!-- Texto informativo por si el usuario olvidó su contraseña -->
            <div class="recordo">¿No recuerda su contraseña?</div>
        </form>
    </div>
</body>
</html>
