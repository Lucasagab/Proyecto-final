<?php
session_start();
?>

<!DOCTYPE html>
<!-- Indica que el documento está escrito en HTML5 -->
<html lang="en">
<head>
    <!-- Define la codificación de caracteres (UTF-8) para admitir acentos y símbolos especiales -->
    <meta charset="UTF-8">
    <!-- Permite que la página sea adaptable a distintos tamaños de pantalla (responsive design) -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Título que aparecerá en la pestaña del navegador -->
    <title>Document</title>
    <!-- Enlace a la hoja de estilos local -->
    <link rel="stylesheet" href="index.css">
    <!-- Enlace a la librería de íconos Font Awesome desde un CDN -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.1/css/all.min.css">

    <link rel="required" href="../session.php">
</head>

<body>
    <!-- Encabezado de la página -->
    <header>
        <!-- Menú de navegación principal -->
        <nav>
            <a href="index.php">Inicio</a>
            <div class="separador">|</div>
            <a href="../Habitaciones/habitaciones.php">Habitaciones</a>
            <div class="separador">|</div>
            <a href="../Conversor/dist/index.php">Conversor de tokens</a>
            <div class="separador">|</div>
            <a href="../Reglas/reglas.php">Reglas</a>
            <div class="separador">|</div>
        </nav>

        <!-- Sección del encabezado con enlaces a registro e inicio de sesión -->
        <section>
            <a href="../Register/register.php"><p>Registrarse</p></a>
            <div class="separador">|</div>
            <a href="../Login/index.php"><p>Iniciar Sesion</p></a>
        </section>
    </header>

    <!-- Sección principal con información e imagen del hotel -->
    <div class="info">
        <!-- Imagen principal del hotel -->
        <img class="img1" src="https://media-cdn.tripadvisor.com/media/photo-s/14/7a/ce/b7/hotel-casino-san-eugenio.jpg" alt="HotelCasino">

        <!-- Contenedor de texto e información general -->
        <div class="textoinicio">
            <!-- Nombre principal del hotel -->
            <h1 class="hotelname">Hotel Casino</h1>
            <!-- Subtítulo o nombre secundario -->
            <h2 class="hotelname2">San Eugenio del Cuareim</h2>
            <!-- Dirección del hotel -->
            <p class="infohotel">Ubicación: Dr. Luis Alberto de Herrera 298, 55000 Artigas, Departamento de Artigas</p>

            <!-- Mapa de Google Maps incrustado con la ubicación exacta del hotel -->
            <iframe class="mapa"
                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3441.192199634876!2d-56.470137925383305!3d-30.402288347961417!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x95ab09596bdd0177%3A0x3ab60ae3896f920e!2sHotel%20Casino%20San%20Eugenio%20del%20Cuareim!5e0!3m2!1ses-419!2suy!4v1757539942668!5m2!1ses-419!2suy"
                width="600"
                height="450"
                style="border:0;"
                allowfullscreen=""
                loading="lazy"
                referrerpolicy="no-referrer-when-downgrade">
            </iframe>
        </div>
    </div>

    <!-- Separador visual -->
    <br>
    <hr>

    <!-- Sección de información adicional del hotel -->
    <h2>Información extra</h2>

    <!-- Información sobre eventos y servicios -->
    <h3>Carnaval</h3>
    <p class="textoinfoex">
        Ubicado encima del palco de jurados, el Hotel es el mejor punto para disfrutar el desfile oficial del Carnaval de Artigas.
        El Hotel ofrece a sus huéspedes y al público en general asientos VIP dentro de su balcón de Av. Cnel. Carlos Lecueder.
        Luego de finalizado el desfile, la diversión continúa con música en vivo en la multitudinaria Gran Fiesta de Carnaval del Hotel.
    </p>

    <h3>Restaurante</h3>
    <p class="textoinfoex">
        El restaurante Boi Brasino-Artigas le ofrece para su cena o almuerzo una apetitosa y suculenta propuesta gastronómica,
        donde podrá disfrutar de una exquisita variedad de platos para su deleite, en un ambiente ameno y con la característica amabilidad norteña.
    </p>

    <h3>Desayuno Buffet</h3>
    <p class="textoinfoex">
        Incluido en la tarifa, nuestro desayuno buffet, le sorprenderá y lo nutrirá para comenzar la jornada a pleno.
        El desayuno está compuesto por una variada cantidad de productos seleccionados de primera calidad y se sirve
        de 6:00 a 9:00 horas de lunes a viernes y de 7:00 a 10:00 horas sábados y domingos.
    </p>

    <h3>Salón de Eventos</h3>
    <p class="textoinfoex">
        Un salón interior cerrado de 300 m2 comunicado con una bellísima terraza abierta de 600m2,
        configuran una combinación ideal para la organización de los más diversos eventos. <br>
        Consulte a <strong>recepcion@hotelartigas.com</strong> la disponibilidad, los precios y las diferentes configuraciones de nuestros espacios,
        que harán de su evento una experiencia inolvidable.

    <h3>Accesibilidad</h3>
    <p class="textoinfoex">
        Haciendo que el hotel sea para todos, entre las facilidades contamos con elevador de acceso,
        ascensor y habitación acondicionada especialmente.
    </p>

    <!-- Pie de página -->
    <footer class="footer">
        <div class="container">
            <div class="footer-row">
                <div class="footer-links">
                    <!-- Título de la sección de contacto -->
                    <h3>Contactos</h3>
                    <!-- Lista de datos de contacto -->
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
