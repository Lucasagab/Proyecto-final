<?php
session_start();
?>

<!DOCTYPE html>
<!-- Declara el tipo de documento HTML5 -->
<html lang="en">
<head>
    <!-- Define la codificación de caracteres para admitir acentos y símbolos -->
    <meta charset="UTF-8">
    <!-- Permite que la página se adapte a diferentes tamaños de pantalla (responsive) -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Título que aparece en la pestaña del navegador -->
    <title>Document</title>
    <!-- Vincula una hoja de estilos externa llamada "reglas.css" -->
    <link rel="stylesheet" href="reglas.css">
</head>

<body>
    <!-- Encabezado principal de la página -->
    <header>
        <!-- Menú de navegación principal -->
        <nav>
            <!-- Enlaces a distintas secciones del sitio -->
            <a href="../Inicio/index.php">Inicio</a>
            <div class="separador">|</div>
            <a href="../Habitaciones/habitaciones.php">Habitaciones</a>
            <div class="separador">|</div>
            <a href="../Conversor/dist/index.php">Conversor de tokens</a>
            <div class="separador">|</div>
            <a href="reglas.php">Reglas</a>
            <div class="separador">|</div>
        </nav>

        <!-- Sección con opciones de usuario: registro e inicio de sesión -->
        <section>
            <a href="../Register/register.php"><p>Registrarse</p></a>
            <div class="separador">|</div>
            <a href="../Login/index.php"><p>Iniciar Sesion</p></a>
        </section>
    </header>

    <!-- Título principal del contenido -->
    <h2>Normas del Hotel Casino</h2>

    <!-- Tabla que contiene la lista de reglas (aunque semánticamente sería mejor usar <div> o <section>) -->
    <table>
        <!-- Lista ordenada de normas -->
        <ol>
            <li>Cuidar las posesiones del local</li>
            <li>No ingresar animales al local</li>
            <li>No ingresar con ropa discriminatoria al local</li>
            <li>Mantener el ambiente limpio</li>
            <li>No molestar por ruido alto</li>
            <li>Respetar a todos</li>
            <br>
        </ol>

        <!-- Párrafo que explica las consecuencias de incumplir las reglas -->
        <p class="koko">
            En caso de <span class="advertencia">incumplir alguna de estas reglas</span> 
            se le dara una advertencia hasta un maximo de 3,
            a la cuarta ya se le expulsara del local sin rembolso
        </p>
    </table>
</body>
</html>