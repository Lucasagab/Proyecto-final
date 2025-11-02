<?php 
include("BaseDeDatos/conexion.php");

if (isset($_POST["iniciar"])) {
    $nombre = $_POST["nombre"];
    $email = $_POST["email"];
    $contraseña = $_POST["contraseña"];

    // Busca al usuario por nombre o email
    $consulta = "SELECT * FROM register WHERE nombre = '$nombre' AND email = '$email'";
    $resultado = $conexion->query($consulta);

    if ($resultado && $resultado->num_rows > 0) {
        $fila = $resultado->fetch_assoc();

        // Verifica la contraseña con password_verify()
        if (password_verify($contraseña, $fila['contraseña'])) {
            // Contraseña correcta
            session_start();
            $_SESSION["nombre"] = $fila["nombre"];
            header("Location: ../Inicio/index.php");
            exit();
        } else {
            // Contraseña incorrecta
            header("Location: ../Register/register.php?error=contraseña_incorrecta");
            exit();
        }
    } else {
        // Usuario no encontrado
        header("Location: ../Register/register.php?error=usuario_no_encontrado");
        exit();
    }
}
?>
