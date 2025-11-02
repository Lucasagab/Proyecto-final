<?php
/*
// Define la dirección IP o nombre del servidor donde se encuentra la base de datos
$server = "192.168.1.101";

// Define el nombre de usuario utilizado para acceder a la base de datos
$user = "NERV";

// Define la contraseña correspondiente al usuario de la base de datos
$pass = "yakipaki";

// Define el nombre de la base de datos a la que se desea conectar
$db = "recursos";

// Establece la conexión con la base de datos utilizando los datos anteriores
$conexion = mysqli_connect($server, $user, $pass, $db);

// Verifica si la conexión falló
if (!$conexion) {
    // Si ocurre un error, muestra un mensaje y detiene la ejecución del script
    die("Error de conexión: " . mysqli_connect_error());
}


*/
$server = "localhost";
$user = "root";
$pass = "";
$db = "probartablas";

$conexion = mysqli_connect($server, $user, $pass, $db);

if (!$conexion) {
    die("Error de conexión: " . mysqli_connect_error());
}
?>