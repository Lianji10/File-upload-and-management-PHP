<form action="añadirAlbum.php" method="post">

    <label for="titulo">Titulo album:</label>
    <input type="text" id="titulo" name="titulo" required>
    <br>
    <input type="submit" value="Añadir">

    <br>
</form>

<?php
try {
    $conn = new PDO('mysql:host=localhost;dbname=discografia', 'root', '');
} catch (PDOException $e) {
    echo 'Falló la conexión: ' . $e->getMessage();
}
try {
    if ($_SERVER["REQUEST_METHOD"] == "POST") {

        $titulo = $_POST['titulo'];

        $consulta = $conn->prepare('INSERT INTO album (titulo) VALUES (?);');
        $consulta->execute([$titulo]);
        echo "Album añadido correctamente.";
        header("Location: index.php");
        exit;
    }
} catch (PDOException $e) {
    echo 'No se puede añadir ese elemento: ' . $e->getMessage();
}

?>