<?php
try {
    $conn = new PDO('mysql:host=localhost;dbname=discografia;charset=utf8mb4', 'root', '');
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die('Falló de conexión: ' . $e->getMessage());
}

if (isset($_GET['cod'])) {
    $cod = $_GET['cod'];

    try {
        $consulta = $conn->prepare('DELETE FROM album WHERE codigo = ?');
        $consulta->execute([$cod]);
        header("Location: index.php");
        exit;
    } catch (PDOException $e) {
        echo 'No se puede eliminar ese elemento: ' . htmlspecialchars($e->getMessage());
    }
} else {
    echo 'No se ha proporcionado ningún código de álbum para eliminar.';
}
?>
