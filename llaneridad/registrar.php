<?php
// registrar.php
// Procesa el formulario de contacto/registro y guarda en la tabla `usuarios`
// Asegúrate de que la base de datos 'llaneridad' y la tabla 'usuarios' existan.

$servername = "localhost";
$dbuser = "root";
$dbpass = "";
$dbname = "llaneridad";

// Resultado para mostrar en la página
$successMsg = "";
$errorMsg = "";

// Valores previos para rellenar el formulario si hay error
$old_nombre = "";
$old_email = "";
$old_mensaje = "";

// Solo procesar en POST
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // Recoger y limpiar datos
    $old_nombre  = isset($_POST['nombre']) ? trim($_POST['nombre']) : "";
    $old_email   = isset($_POST['email'])  ? trim($_POST['email'])  : "";
    $old_mensaje = isset($_POST['mensaje'])? trim($_POST['mensaje']): "";

    // Validaciones básicas
    if ($old_nombre === "" || $old_email === "" || $old_mensaje === "") {
        $errorMsg = "Por favor completa todos los campos.";
    } elseif (!filter_var($old_email, FILTER_VALIDATE_EMAIL)) {
        $errorMsg = "El correo electrónico no tiene un formato válido.";
    } else {
        // Conectar a la base de datos
        $conn = new mysqli($servername, $dbuser, $dbpass, $dbname);
        if ($conn->connect_error) {
            $errorMsg = "Error de conexión con la base de datos: " . $conn->connect_error;
        } else {
            // Asegurar charset
            $conn->set_charset("utf8mb4");

            // Preparar la inserción con prepared statement
            $stmt = $conn->prepare("INSERT INTO usuarios (nombre, email, mensaje) VALUES (?, ?, ?)");
            if ($stmt) {
                $stmt->bind_param("sss", $old_nombre, $old_email, $old_mensaje);
                if ($stmt->execute()) {
                    $successMsg = "✅ Gracias, " . htmlspecialchars($old_nombre) . ". Tus datos han sido guardados correctamente.";
                    // Limpiar valores previos para que el formulario quede vacío
                    $old_nombre = $old_email = $old_mensaje = "";
                } else {
                    // Manejar error de clave única (email duplicado)
                    if ($stmt->errno == 1062) {
                        $errorMsg = "El correo especificado ya está registrado.";
                    } else {
                        $errorMsg = "Error al guardar: " . htmlspecialchars($stmt->error);
                    }
                }
                $stmt->close();
            } else {
                $errorMsg = "Error al preparar la consulta: " . htmlspecialchars($conn->error);
            }
            $conn->close();
        }
    }
}

// A continuación se muestra la página (header + mensaje + formulario)
?><!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="description" content="Contacto - Llaneridad" />
  <title>Llaneridad - Registro</title>
  <link rel="stylesheet" href="styles.css" />
  <style>
    /* pequeños estilos adicionales para el mensaje en esta página */
    .message { max-width: 800px; margin: 20px auto; padding: 12px 18px; border-radius: 8px; }
    .success { background: #e6f6ea; border: 1px solid #b7e0bd; color: #0b7b2a; }
    .error { background: #fdecea; border: 1px solid #f4b2af; color: #a22; }
    .back-link { display:inline-block; margin-top:10px; color:#fff; background:#28a745; padding:8px 12px; border-radius:6px; text-decoration:none;}
    .back-link:hover { background:#218838; }
  </style>
</head>
<body>

  <header>
    <div class="logo-container">
      <!-- Ajusta la ruta si tu logo está en img/logo.png -->
      <img src="logo.png" alt="Logo Llaneridad" />
      <h1>Llaneridad</h1>
    </div>
    <nav>
      <ul>
        <li><a href="index.html">Inicio</a></li>
        <li><a href="cultura.html">Cultura</a></li>
        <li><a href="musica.html">Música</a></li>
        <li><a href="tradiciones.html">Tradiciones</a></li>
        <li><a href="contacto.html">Contacto</a></li>
      </ul>
    </nav>
  </header>

  <div class="card">
    <h2>Registro / Contacto</h2>

    <?php if ($successMsg): ?>
      <div class="message success"><?php echo $successMsg; ?></div>
    <?php endif; ?>

    <?php if ($errorMsg): ?>
      <div class="message error"><?php echo $errorMsg; ?></div>
    <?php endif; ?>

    <p>Si quieres, completa el formulario nuevamente o vuelve a la página de contacto.</p>

    <!-- Mostrar formulario (vacío si fue exitoso) -->
    <form action="registrar.php" method="POST" class="contact-form" style="margin-top:18px;">
      <div class="form-grid">
        <input type="text" name="nombre" placeholder="Tu nombre" required value="<?php echo htmlspecialchars($old_nombre); ?>" />
        <input type="email" name="email" placeholder="Tu correo" required value="<?php echo htmlspecialchars($old_email); ?>" />
      </div>

      <textarea name="mensaje" rows="5" placeholder="Escribe tu mensaje..." required><?php echo htmlspecialchars($old_mensaje); ?></textarea>

      <button type="submit" class="btn-submit">Enviar</button>
    </form>

  </div>

  <footer>
    <p>© 2025 Llaneridad</p>
  </footer>

</body>
</html>
