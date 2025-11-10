<?php
session_start();

error_reporting(E_ALL);
ini_set('display_errors', 1);

include("../BaseDeDatos/conexion.php");

// Recuperar usuario de la sesión
$nombre = $_SESSION['nombre'];

// Obtener el id del usuario
$consulta = "SELECT id FROM register WHERE nombre = '$nombre'";
$resultado = mysqli_query($conexion, $consulta);
$fila = mysqli_fetch_assoc($resultado);
$id_usuario = $fila['id'];

// Según el botón que se presione:
if (isset($_POST['reshab1'])) {
    $habitacion = '1';
    $tipo = 'Individual';
    $sql = "INSERT INTO hab (habitacion, tipo, id_usuario) VALUES ('$habitacion', '$tipo', '$id_usuario')";
    mysqli_query($conexion, $sql);
    echo "✅ Has reservado una habitación individual.";

} elseif (isset($_POST['reshab2'])) {
    $habitacion = '2';
    $tipo = 'Doble';
    $sql = "INSERT INTO hab (habitacion, tipo, id_usuario) VALUES ('$habitacion', '$tipo', '$id_usuario')";
    mysqli_query($conexion, $sql);
    echo "✅ Has reservado una habitación doble.";
}

mysqli_close($conexion);
?>