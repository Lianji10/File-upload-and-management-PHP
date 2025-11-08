<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buscador de canciones</title>
</head>
<body>
    <h2>Búsqueda de canciones</h2>

    <form action="buscador.php" method="post">
        <label for="texto">Texto a buscar:</label>
        <input type="text" id="texto" name="texto" required>
        <br><br>

        <input type="radio" name="buscarEn" value="titulo" id="titulo" checked>
        <label for="titulo">Títulos de canción</label>

        <input type="radio" name="buscarEn" value="album" id="album">
        <label for="album">Nombres de álbum</label>

        <input type="radio" name="buscarEn" value="ambos" id="ambos">
        <label for="ambos">Ambos campos</label>

        <br><br>
        <label for="genero">Género:</label>
        <select name="genero" id="genero">
            <option value="acustica">Acústica</option>
            <option value="bso">BSO</option>
            <option value="blues">Blues</option>
            <option value="folk">Folk</option>
            <option value="jazz">Jazz</option>
            <option value="new_age">New age</option>
            <option value="pop">Pop</option>
            <option value="rock">Rock</option>
            <option value="electronica">Electrónica</option>
        </select>
        <br><br>

        <input type="submit" value="Buscar">
    </form>
</body>
</html>

<?php
try {
    $conn = new PDO('mysql:host=localhost;dbname=discografia;charset=utf8mb4', 'root', '');
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die('Falló la conexión: ' . $e->getMessage());
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $texto = $_POST['texto'];
    $buscarEn = $_POST['buscarEn'];
    $genero = $_POST['genero'];

    $parametro = "%" . $texto . "%";

    // Elegimos la consulta según la opción seleccionada
    if ($buscarEn === "titulo") {
        $sql = "SELECT titulo FROM cancion WHERE titulo LIKE :busqueda";
    } elseif ($buscarEn === "album") {
        $sql = "SELECT titulo FROM album WHERE titulo LIKE :busqueda";
    } else { // ambos
        $sql = "SELECT titulo FROM cancion WHERE titulo LIKE :busqueda
                UNION
                SELECT titulo FROM album WHERE titulo LIKE :busqueda";
    }

    try {
        $consulta = $conn->prepare($sql);
        $consulta->bindParam(':busqueda', $parametro, PDO::PARAM_STR);
        //$consulta->bindParam(':genero', $genero, PDO::PARAM_STR); lo estaba haciendo con el genero pero no se por que no coge bien los datos del select pero seria agregando la comparacion a la consulta y poniendo el bind param
        $consulta->execute();

        $resultados = $consulta->fetchAll(PDO::FETCH_ASSOC);

        echo "<h3>Resultados de la búsqueda:</h3>";

        if ($resultados) {
            foreach ($resultados as $fila) {
                echo htmlspecialchars($fila['titulo']) . "<br>";
            }
        } else {
            echo "<p>No se encontraron resultados para '$texto'.</p>";
        }
    } catch (PDOException $e) {
        echo "Error en la búsqueda: " . $e->getMessage();
    }
}
?>
