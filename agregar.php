<form action="agregar.php" method="post">
    <br>
    <label for="titulo">Titulo:</label>
    <input type="text" id="titulo" name="titulo" required>
    <br>
    <label for="minutos">Minutos:</label>
    <input type="number" id="minutos" name="minutos" min="0" max="59" step="1" required>
    <label for="segundos">Segundos:</label>
    <input type="number" id="segundos" name="segundos" min="0" max="59" step="1" required>
    <br>
    <label>
        Género:
        <select name="genero">
            <option value="acustica">Acustica</option>
            <option value="bso">BSO</option>
            <option value="blues">Blues</option>
            <option value="folk">Folk</option>
            <option value="jazz">Jazz</option>
            <option value="new_age">New age</option>
            <option value="pop">Pop</option>
            <option value="rock">Rock</option>
            <option value="electronica">Electronica</option>
        </select>
    </label>
    <br>

    <!-- Campo oculto para mantener el código del álbum y poder coger el codigo -->
    <?php
    if (isset($_GET['cod'])) {
        echo '<input type="hidden" name="cod" value="' . htmlspecialchars($_GET['cod']) . '">';
    }
    ?>

    <input type="submit" value="Agregar">
    <br>
</form>

<?php
try {
    $conn = new PDO('mysql:host=localhost;dbname=discografia;charset=utf8mb4', 'root', '');
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    echo 'Falló la conexión: ' . $e->getMessage();
}

try {
    // Solo si el formulario fue enviado
    if ($_SERVER["REQUEST_METHOD"] == "POST") {

        $titulo = $_POST['titulo'];
        $minutos = str_pad($_POST['minutos'], 2, "0", STR_PAD_LEFT);
        $segundos = str_pad($_POST['segundos'], 2, "0", STR_PAD_LEFT);
        $minysecs = "00:" . $minutos . ":" . $segundos;
        $genero = $_POST['genero'];
        $cod = $_POST['cod']; // viene del campo oculto

        $consulta = $conn->prepare('INSERT INTO cancion (titulo, album, duracion, genero) VALUES (?, ?, ?, ?);');
        $consulta->execute([$titulo, $cod, $minysecs, $genero]);

        echo "Canción agregada correctamente.";
    }
} catch (PDOException $e) {
    echo 'No se puede introducir ese elemento: ' . $e->getMessage();
}
?>
