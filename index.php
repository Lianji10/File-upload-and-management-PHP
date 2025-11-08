<?php
try {
    $conn = new PDO('mysql:host=localhost;dbname=discografia;charset=utf8mb4', 'root', '');
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die('Error de conexión: ' . $e->getMessage());
}

if (!isset($_COOKIE["user"])) {
    header("Location: login.php");
    exit;
}

$usuario = $_COOKIE["user"];

$consulta = $conn->prepare("SELECT rutaImg, rutaImgGrande FROM tabla_usuarios WHERE usuario = ?");
$consulta->execute([$usuario]);
$fila = $consulta->fetch(PDO::FETCH_ASSOC);

// --- Comprobar si hay rutas registradas ---
if ($fila && !empty($fila["rutaImg"]) && !empty($fila["rutaImgGrande"])) {
    $rutaMini = $fila["rutaImg"];
    $rutaGrande = $fila["rutaImgGrande"];
} else {
    // Imagen por defecto si no existe ninguna subida
    $rutaMini = "img/default-mini.png";
    $rutaGrande = "img/default-grande.png";
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inicio</title>
</head>
<body>
    <header>
        <h1>Bienvenido, <?php echo htmlspecialchars($usuario); ?></h1>
        <a href="<?php echo htmlspecialchars($rutaGrande); ?>" target="_blank">
            <img src="<?php echo htmlspecialchars($rutaMini); ?>" 
                 alt="Foto de usuario" 
                 width="150" 
                 style="border-radius: 10px; border: 2px solid #333;">
        </a>
    </header>

    <hr>
    <h2>Listado de álbumes</h2>
    <?php
    $resultado = $conn->query('SELECT titulo, codigo FROM album;');

    while ($registro = $resultado->fetch(PDO::FETCH_ASSOC)) {
        echo '<p>';
        echo '<a href="canciones.php?cod=' . htmlspecialchars($registro["codigo"]) . '">';
        echo 'Título: ' . htmlspecialchars($registro["titulo"]);
        echo '</a> | ';
        echo '<a href="eliminarAlbum.php?cod=' . htmlspecialchars($registro["codigo"]) . '">🗑️</a>';
        echo '</p>';
    }
    ?>
</body>
</html>
