<?php
// Conexión a la base de datos
$servername = "localhost";
$username = "root";  // usuario por defecto en XAMPP
$password = "";      // en XAMPP por defecto está vacío
$dbname = "llaneridad";

// Crear conexión
$conn = new mysqli($servername, $username, $password, $dbname);

// Revisar conexión
if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}

// Verificar que el formulario fue enviado
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = $conn->real_escape_string($_POST['nombre']);
    $email = $conn->real_escape_string($_POST['email']);
    $mensaje = $conn->real_escape_string($_POST['mensaje']);

    // Guardar en la base de datos
    $sql = "INSERT INTO usuarios (nombre, email, mensaje) VALUES ('$nombre', '$email', '$mensaje')";

    if ($conn->query($sql) === TRUE) {
        // Enviar correo al propietario
        $destinatario = "tu-correo@ejemplo.com";  // <- cambia esto por el tuyo
        $asunto = "Nuevo mensaje de contacto desde Llaneridad";
        $cuerpo = "Has recibido un nuevo mensaje:\n\n";
        $cuerpo .= "Nombre: $nombre\n";
        $cuerpo .= "Correo: $email\n";
        $cuerpo .= "Mensaje:\n$mensaje\n";
        $headers = "From: $email";

        if (mail($destinatario, $asunto, $cuerpo, $headers)) {
            echo "Mensaje enviado y guardado correctamente.";
        } else {
            echo "El mensaje se guardó, pero no se pudo enviar el correo.";
        }
    } else {
        echo "Error al guardar en la base de datos: " . $conn->error;
    }
}

$conn->close();
?>
