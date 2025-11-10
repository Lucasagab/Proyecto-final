<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Habitaciones</title>
  <link rel="stylesheet" href="hub.css">
  <link rel="stylesheet" href="habitaciones.css">
</head>

  <!-- Encabezado principal del sitio -->
    <header>
        <!-- Barra de navegación -->
        <nav>
            <a href="../Inicio/index.php">Inicio</a>
            <div class="separador">|</div>
            <a href="hub.php">Habitaciones</a>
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


<body>
  <form action="enviardatos.php" method="POST">

    <h1>Habitaciones</h1>

    <div class="contenedor">
      <!-- Habitación 1 -->
      <div class="habitacion habitacion1">
        <div class="imagen">
          <div class="dropdown-container">
            <img src="https://www.hotelmedici.com/images/stories/camere/singola_1200/singola_1_1200.jpg"
                 class="dropdown-button"
                 onclick="toggleDropdown(this)">
            
            <div class="dropdown-content">
              <!-- Cada opción es un botón que envía un valor -->
              <button type="submit" name="reshab1">Reservar habitación individual</button>
            </div>
          </div>
        </div>
        <div class="infohab1">
          <h1>Habitación Individual</h1>
          <p>Lorem ipsum dolor, sit amet consectetur adipisicing elit. Illum eum molestiae eos vero pariatur odio esse hic velit accusamus. Harum atque inventore quas aperiam iste quaerat molestiae dolorem, veniam quo?</p>
        </div>
      </div>

      <!-- Habitación 2 -->
      <div class="habitacion habitacion2">
        <div class="imagen">
          <div class="dropdown-container">
            <img src="https://www.cataloniahotels.com/es/blog/wp-content/uploads/2024/01/tipos-habitaciones-hotel.jpg"
                 class="dropdown-button"
                 onclick="toggleDropdown(this)">
            
            <div class="dropdown-content">
              <button type="submit" name="reshab2">Reservar habitación doble</button>
            </div>
          </div>
        </div>
        <div class="infohab2">
          <h1>Habitación Doble</h1>
          <p>Lorem ipsum dolor sit, amet consectetur adipisicing elit. A vitae quis possimus pariatur assumenda praesentium, natus vel facilis velit sint rerum nisi in tempora ad voluptate? Enim alias officia similique.</p>
        </div>
      </div>
    </div>
  </form>

  <script src="x.js"></script>
</body>
</html>