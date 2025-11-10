<?php 
include("BaseDeDatos/conexion.php");

if (isset($_POST["iniciar"])) {
    $nombre = $_POST["nombre"];
    $email = $_POST["email"];
    $contraseña = $_POST["contraseña"];

    session_start();

// Supongamos que ya verificaste el usuario en la base de datos...
$_SESSION['id_usuario'] = $row['id'];      // ID del usuario logueado
$_SESSION['nombre'] = $row['nombre'];      // Nombre del usuario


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
        }
}
}
?>
