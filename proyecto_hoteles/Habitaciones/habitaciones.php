<?php
session_start();
?>

<html lang="en">
<!-- Indica que el idioma principal del documento es inglés -->
<head>
    <!-- Define la codificación de caracteres para admitir acentos y caracteres especiales -->
    <meta charset="UTF-8">
    <!-- Permite que el contenido se adapte a distintos tamaños de pantalla (diseño responsive) -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Título que aparecerá en la pestaña del navegador -->
    <title>Document</title>
    <!-- Vincula la hoja de estilos externa llamada "habitaciones.css" -->
    <link rel="stylesheet" href="habitaciones.css">

    <link rel="required" href="../session.php">
</head>

<body>
    <!-- Encabezado principal del sitio -->
    <header>
        <!-- Barra de navegación -->
        <nav>
            <a href="../Inicio/index.php">Inicio</a>
            <div class="separador">|</div>
            <a href="habitaciones.php">Habitaciones</a>
            <div class="separador">|</div>
            <a href="../Conversor/dist/index.php">Conversor de tokens</a>
            <div class="separador">|</div>
            <a href="../Reglas/reglas.php">Reglas</a>
            <div class="separador">|</div>
        </nav>

        <!-- Sección con enlaces para registro e inicio de sesión -->
        <section>
            <a href="../Register/register.php"><p>Registrarse</p></a>
            <div class="separador">|</div>
            <a href="../Login/index.php"><p>Iniciar Sesion</p></a>
        </section>
    </header>

    <!-- Título principal de la página -->
    <h2>Habitaciones</h2>

    <!-- Descripción introductoria sobre las habitaciones -->
    <p class="texthab">
        Diseñadas para brindarle un descanso reparador, nuestras habitaciones poseen todas las comodidades necesarias 
        para hacerle disfrutar del colorido ambiente norteño.
    </p>
    <p class="texthab">
        Entre ellas destacamos: Aire acondicionado, Teléfono, Televisión por cable, Televisores Plasma HD, Frigobar, 
        Secador de cabello, Cofre de seguridad, Conexión a Internet wireless, Terrazas individuales, etc.
    </p>

    <!-- Tabla con información e imágenes de las habitaciones -->
    <table>
        <!-- Fila de encabezado -->
        <tr>
            <th class="producto">Producto</th>
            <th class="descripcion">Descripción</th>
            <th>
                <img class="imghabitacion" src="https://www.radissonvictoriaplaza.com.uy/imgnoticias/201901/W970_H559/312.jpg">
            </th>
            <th class="price">Miles de dolares</th>
        </tr>

        <!-- Fila 1 -->
        <tr>
            <th class="producto">Producto</th>
            <th class="descripcion">Descripción</th>
            <th>
                <img class="imghabitacion" src="https://image-tc.galaxy.tf/wijpeg-8l5lyyrd03o9e5ri84dh95iyh/doubledeluxe1_wide.jpg?crop=0%2C58%2C1800%2C1013">
            </th>
            <th class="price">Precio</th>
        </tr>

        <!-- Fila 2 -->
        <tr>
            <th class="producto">Producto</th>
            <th class="descripcion">Descripción</th>
            <th>
                <img class="imghabitacion" src="https://dazzlermiraflores.com/wp-content/uploads/2024/01/hab-triple-1.jpg">
            </th>
            <th class="price">Precio</th>
        </tr>

        <!-- Fila 3 -->
        <tr>
            <th class="producto">Producto</th>
            <th class="descripcion">Descripción</th>
            <th>
                <img class="imghabitacion" src="https://www.hostalcervelo.com/wp-content/uploads/2023/09/2-Hostal-Cervelo-Cuadruple-Cama.jpg">
            </th>
            <th class="price">Precio</th>
        </tr>
    </table>

    <!-- Pie de página con información de contacto -->
    <footer class="footer">
        <div class="container">
          <div class="footer-row">
            <div class="footer-links">
               <!-- Sección de contacto -->
               <h3>Contactos</h3>
               <ul>
                   <p>Telefono: (+598)092249504 </p>
                   <p>Email: recepcion@hotelartigas.com</p>
               </ul>
            </div>
          </div>
        </div>
    </footer>
</body>
</html>