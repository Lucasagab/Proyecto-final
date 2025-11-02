<?php
// Incluye el archivo de conexión a la base de datos
include("../BaseDeDatos/conexion.php");
?>

<?php
// Verifica si el formulario fue enviado mediante el método POST
if($_SERVER["REQUEST_METHOD"] == "POST"){

    // Filtra y sanitiza el nombre de usuario recibido del formulario
    $username = filter_input(INPUT_POST, "nombre", FILTER_SANITIZE_SPECIAL_CHARS);
    // Filtra y sanitiza la contraseña recibida del formulario
    $password = filter_input(INPUT_POST, "contraseña", FILTER_SANITIZE_SPECIAL_CHARS);

    // Verifica si el campo nombre está vacío
    if(empty($username)){
        echo "Ingrese su nombre de usuario";
    }
    // Verifica si el campo contraseña está vacío
    elseif(empty($password)){
        echo "Ingrese su contraseña";
    }
    else
    {
        // Asigna los valores enviados desde el formulario a variables locales
        $nombre = $_POST['nombre'];
        $apellido = $_POST['apellido'];
        $cedula = $_POST['ceduladeidentidad'];
        $email = $_POST['email'];
        $telnum = $_POST['telnum'];
        $password = $_POST['contraseña'];

        // Genera un hash seguro de la contraseña antes de guardarla
        $hash = password_hash($password, PASSWORD_DEFAULT);

        // Sentencia SQL para insertar los datos del usuario en la tabla "register"
        $sql = "INSERT INTO register (nombre, apellido, ceduladeidentidad, email, telnum, contraseña)
                VALUES ('$nombre', '$apellido', '$cedula', '$email', '$telnum', '$hash')";

        // Ejecuta la consulta SQL utilizando la conexión establecida
        mysqli_query($conexion, $sql);

        // Verifica si el botón "register" fue presionado
        if(isset($_POST["register"])){

            // Comprueba que los campos "nombre" y "contraseña" no estén vacíos
            if(!empty($_POST["nombre"]) &&
               !empty($_POST["nombre"])){

                // Inicia la sesión del usuario (debería haberse llamado session_start() antes)
                $_SESSION["nombre"] = $_POST["nombre"];
                $_SESSION["contraseña"] = $_POST["contraseña"];

                // Redirige al usuario a la página de inicio
                header('Location: ../Inicio/index.php');
            }
        }
    }
}

// Cierra la conexión con la base de datos para liberar recursos del servidor
mysqli_close($conexion);

?>

<?php
//Codigo para el mensaje por correo
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['nombre'];
    $email = $_POST['email'];

    // Cargar la plantilla HTML
    $htmlTemplate = file_get_contents("MensajeEmail.html");
    $htmlContent = str_replace("{{name}}", htmlspecialchars($name), $htmlTemplate);

    $mail = new PHPMailer(true);

    try {
        // Configuración del servidor SMTP
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com'; // o el servidor SMTP de tu hosting
        $mail->SMTPAuth = true;
        $mail->Username = 'ranchobinario@gmail.com'; // Correo electrónico
        $mail->Password = 'jwgv qhqp hsxi ozas'; // Contraseña otorgada
        $mail->SMTPSecure = 'tls';
        $mail->Port = 587;

        // Contenido del correo
        $mail->setFrom('ranchobinario@gmail.com', 'Hotel Casino');
        $mail->addAddress($email, $name);
        $mail->isHTML(true);
        $mail->Subject ='¡Bienvenido!';
        $mail->Body    = $htmlContent;

        $mail->send();
        echo "Correo enviado correctamente a $email.";
    } catch (Exception $e) {
        echo "Error al enviar el correo: {$mail->ErrorInfo}";
    }
}
?>