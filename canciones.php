<?php
try {
    $conn = new PDO('mysql:host=localhost;dbname=discografia', 'root', '');
} catch (PDOException $e) {
    echo 'Falló la conexión: ' . $e->getMessage();
}
$resultado = $conn->query('SELECT titulo, album FROM cancion;');
$valor = $_GET["cod"];

while ($registro = $resultado->fetch()) {
    if ($registro['album'] == $valor){
        echo $registro["titulo"] . '<br>';
    }
}
echo '<a href="agregar.php?cod=' . $valor . '">Agregar una cancion</a>';
?>