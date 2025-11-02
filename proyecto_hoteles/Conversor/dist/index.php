<?php
session_start();
?>

<!DOCTYPE html>
<!-- Define que este documento usa la versión HTML5 -->
<html lang="en">
<!-- Indica que el idioma principal del contenido es inglés -->

<head>
  <!-- Define el conjunto de caracteres para el documento -->
  <meta charset="UTF-8">
  
  <!-- Título que se mostrará en la pestaña del navegador -->
  <title>Conversor de divisas - Html +Css + Js</title>
  
  <!-- Vincula la hoja de estilos externa -->
  <link rel="stylesheet" href="./style.css">
</head>

<body>

  <!-- Encabezado del sitio con el menú de navegación -->
  <header>
    <nav>
      <!-- Enlaces a otras secciones del sitio -->
      <a href="../../Inicio/index.php">Inicio</a>
      <div class="separador">|</div>
      <a href="../../Habitaciones/habitaciones.php">Habitaciones</a>
      <div class="separador">|</div>
      <a href="index.php">Conversor de divisas</a>
      <div class="separador">|</div>
      <a href="../../Reglas/reglas.php">Reglas</a>
      <div class="separador">|</div>
    </nav>

    <!-- Sección de registro e inicio de sesión -->
    <section>
      <a href="../../Register/register.php"><p>Registrarse</p></a>
      <div class="separador">|</div>
      <a href="../../Login/index.php"><p>Iniciar Sesion</p></a>
    </section>
  </header>
  
  <!-- Encabezado visual del contenido principal -->
  <div class="contenedorcabecera">
    <h2>Conversor de divisas</h2>
    <p>Escoge los tipos de moneda y la cantidad para la conversión</p>
  </div>

  <!-- Contenedor principal del conversor -->
  <div class="contenedor">

    <!-- Primer bloque: moneda origen y cantidad -->
    <div class="cantidades">
      <!-- Selector de moneda 1 -->
      <select id="selector_uno">
        <!-- Lista de opciones con códigos ISO de monedas -->
        <option value="AED">AED</option>
        <option value="ARS">ARS</option>
        <option value="AUD">AUD</option>
        <option value="BGN">BGN</option>
        <option value="BRL">BRL</option>
        <option value="BSD">BSD</option>
        <option value="CAD">CAD</option>
        <option value="CHF">CHF</option>
        <option value="CLP">CLP</option>
        <option value="CNY">CNY</option>
        <option value="COP">COP</option>
        <option value="CZK">CZK</option>
        <option value="DKK">DKK</option>
        <option value="DOP">DOP</option>
        <option value="EGP">EGP</option>
        <!-- Por defecto se selecciona el euro -->
        <option value="EUR" selected>EUR</option>
        <option value="FJD">FJD</option>
        <option value="GBP">GBP</option>
        <option value="GTQ">GTQ</option>
        <option value="HKD">HKD</option>
        <option value="HRK">HRK</option>
        <option value="HUF">HUF</option>
        <option value="IDR">IDR</option>
        <option value="ILS">ILS</option>
        <option value="INR">INR</option>
        <option value="ISK">ISK</option>
        <option value="JPY">JPY</option>
        <option value="KRW">KRW</option>
        <option value="KZT">KZT</option>
        <option value="MXN">MXN</option>
        <option value="MYR">MYR</option>
        <option value="NOK">NOK</option>
        <option value="NZD">NZD</option>
        <option value="PAB">PAB</option>
        <option value="PEN">PEN</option>
        <option value="PHP">PHP</option>
        <option value="PKR">PKR</option>
        <option value="PLN">PLN</option>
        <option value="PYG">PYG</option>
        <option value="RON">RON</option>
        <option value="RUB">RUB</option>
        <option value="SAR">SAR</option>
        <option value="SEK">SEK</option>
        <option value="SGD">SGD</option>
        <option value="THB">THB</option>
        <option value="TRY">TRY</option>
        <option value="TWD">TWD</option>
        <option value="UAH">UAH</option>
        <option value="USD">USD</option>
        <option value="UYU">UYU</option>
        <option value="VND">VND</option>
        <option value="ZAR">ZAR</option>
      </select>

      <!-- Campo para ingresar la cantidad -->
      <input type="number" id="cantidad_uno" placeholder="0" value="1" />
    </div>

    <!-- Botón para invertir las monedas y contenedor de la tasa -->
    <div class="contenedor_invertir">
      <button class="boton" id="botoninvertir">Invertir</button>
      <div class="rate" id="rate"></div>
      <!-- Aquí se mostrará el resultado del tipo de cambio -->
    </div>
  </div>

  <!-- Segundo bloque: moneda destino y resultado -->
  <div class="cantidades">
    <!-- Selector de moneda 2 -->
    <select id="selector_dos">
      <!-- Lista de monedas idéntica al primer selector -->
      <option value="AED">AED</option>
      <option value="ARS">ARS</option>
      <option value="AUD">AUD</option>
      <option value="BGN">BGN</option>
      <option value="BRL">BRL</option>
      <option value="BSD">BSD</option>
      <option value="CAD">CAD</option>
      <option value="CHF">CHF</option>
      <option value="CLP">CLP</option>
      <option value="CNY">CNY</option>
      <option value="COP">COP</option>
      <option value="CZK">CZK</option>
      <option value="DKK">DKK</option>
      <option value="DOP">DOP</option>
      <option value="EGP">EGP</option>
      <option value="EUR" selected>EUR</option>
      <option value="FJD">FJD</option>
      <option value="GBP">GBP</option>
      <option value="GTQ">GTQ</option>
      <option value="HKD">HKD</option>
      <option value="HRK">HRK</option>
      <option value="HUF">HUF</option>
      <option value="IDR">IDR</option>
      <option value="ILS">ILS</option>
      <option value="INR">INR</option>
      <option value="ISK">ISK</option>
      <option value="JPY">JPY</option>
      <option value="KRW">KRW</option>
      <option value="KZT">KZT</option>
      <option value="MXN">MXN</option>
      <option value="MYR">MYR</option>
      <option value="NOK">NOK</option>
      <option value="NZD">NZD</option>
      <option value="PAB">PAB</option>
      <option value="PEN">PEN</option>
      <option value="PHP">PHP</option>
      <option value="PKR">PKR</option>
      <option value="PLN">PLN</option>
      <option value="PYG">PYG</option>
      <option value="RON">RON</option>
      <option value="RUB">RUB</option>
      <option value="SAR">SAR</option>
      <option value="SEK">SEK</option>
      <option value="SGD">SGD</option>
      <option value="THB">THB</option>
      <option value="TRY">TRY</option>
      <option value="TWD">TWD</option>
      <option value="UAH">UAH</option>
      <option value="USD">USD</option>
      <option value="UYU">UYU</option>
      <option value="VND">VND</option>
      <option value="ZAR">ZAR</option>
    </select>

    <!-- Campo donde se muestra la cantidad convertida -->
    <input type="number" id="cantidad_dos" placeholder="0" />
  </div>

</body>

<!-- Script externo que contiene la lógica del conversor -->
<script src="./script.js"></script>

<!-- Pie de página con información de contacto -->
<footer class="footer">
  <div class="container">
    <div class="footer-row">
      <div class="footer-links">
        <h3>Contactos</h3>
        <ul>
          <p>Telefono: (+598)092249504 </p>
          <p>Email: recepcion@hotelartigas.com</p>
        </ul>
      </div>
    </div>
  </div>
</footer>

</html>