<?php
// --- PROCESAR EL FORMULARIO ANTES DEL HTML ---
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    try {
        $conn = new PDO('mysql:host=localhost;dbname=discografia;charset=utf8mb4', 'root', '');
        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    } catch (PDOException $e) {
        die('Falló la conexión: ' . $e->getMessage());
    }

    $usuario = $_POST["usuario"] ?? null;
    $pass = $_POST["password"] ?? null;

    if ($usuario && $pass && isset($_FILES['archivo'])) {

        // --- Validar subida ---
        switch ($_FILES['archivo']['error']) {
            case UPLOAD_ERR_OK:
                break;
            case UPLOAD_ERR_NO_FILE:
                die("No se ha enviado ningún archivo.");
            case UPLOAD_ERR_INI_SIZE:
            case UPLOAD_ERR_FORM_SIZE:
                die("El archivo supera el tamaño máximo permitido.");
            default:
                die("Error desconocido al subir el archivo.");
        }

        // --- Variables del archivo ---
        $tmp_name = $_FILES['archivo']['tmp_name'];
        $nombreOriginal = basename($_FILES['archivo']['name']);

        // Detectar tipo real de imagen
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $tipo = finfo_file($finfo, $tmp_name);
        finfo_close($finfo);

        if ($tipo !== "image/png" && $tipo !== "image/jpeg") {
            die("Error: Solo se permiten imágenes PNG o JPG.");
        }

        // --- Validar dimensiones mínimas ---
        $size = getimagesize($tmp_name);
        $ancho = $size[0];
        $alto = $size[1];

        if ($ancho < 360 || $alto < 480) {
            die("Error: La imagen debe tener al menos 360x480 píxeles.");
        }

        // --- Crear carpetas destino ---
        $carpetaBase = __DIR__ . "/img/users/$usuario";
        $carpetaGrande = "$carpetaBase/grande";
        $carpetaMini = "$carpetaBase/mini";

        if (!file_exists($carpetaGrande)) mkdir($carpetaGrande, 0777, true);
        if (!file_exists($carpetaMini)) mkdir($carpetaMini, 0777, true);

        // --- Generar nombre único ---
        $ext = ($tipo === "image/png") ? ".png" : ".jpg";
        $nombreArchivo = uniqid("img_") . $ext;

        // --- Rutas físicas y web ---
        $rutaFisicaGrande = "$carpetaGrande/$nombreArchivo";
        $rutaFisicaMini = "$carpetaMini/$nombreArchivo";
        $rutaWebGrande = "img/users/$usuario/grande/$nombreArchivo";
        $rutaWebMini = "img/users/$usuario/mini/$nombreArchivo";

        // --- Guardar imagen grande ---
        if (!move_uploaded_file($tmp_name, $rutaFisicaGrande)) {
            die("Error: No se pudo guardar la imagen en el servidor.");
        }

        // --- Revision y reescalado de imagen ---
        if ($tipo === "image/png") {
            $imagen = imagecreatefrompng($rutaFisicaGrande);
        } else {
            $imagen = imagecreatefromjpeg($rutaFisicaGrande);
        }

        $imagenReducida = imagescale($imagen, 150, 200);

        if ($tipo === "image/png") {
            imagepng($imagenReducida, $rutaFisicaMini);
        } else {
            imagejpeg($imagenReducida, $rutaFisicaMini, 90);
        }

        imagedestroy($imagen);
        imagedestroy($imagenReducida);

        // --- Guardamos en la base de datos ---
        $hash = password_hash($pass, PASSWORD_DEFAULT);

        try {
            $consulta = $conn->prepare('INSERT INTO tabla_usuarios (usuario, password, rutaImg, rutaImgGrande) VALUES (?, ?, ?, ?)');
            $consulta->execute([$usuario, $hash, $rutaWebMini, $rutaWebGrande]);

            header("Location: login.php");
            exit;
        } catch (PDOException $e) {
            echo "Error al insertar: " . $e->getMessage();
        }
    } else {
        echo "Por favor, rellena todos los campos.";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro de usuario</title>
</head>
<body>
    <form action="registro.php" method="post" enctype="multipart/form-data">
        <label for="nombre">Nombre:</label>
        <input type="text" id="nombre" name="nombre"><br><br>

        <label for="apellido">Apellido:</label>
        <input type="text" id="apellido" name="apellido"><br><br>

        <label for="nacimiento">Fecha de Nacimiento:</label>
        <input type="date" id="nacimiento" name="nacimiento"><br><br>

        <label for="usuario">Usuario:</label>
        <input type="text" id="usuario" name="usuario" required><br><br>

        <label for="password">Contraseña:</label>
        <input type="password" id="password" name="password" required><br><br>

        <label for="archivo">Selecciona una imagen:</label>
        <input type="file" name="archivo" id="archivo" accept="image/png,image/jpeg" required><br><br>

        <input type="submit" value="Registrarse">
        <br><br>
        <a href="login.php">Login</a>
    </form>
</body>
</html>
