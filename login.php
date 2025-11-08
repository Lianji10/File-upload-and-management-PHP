    <?php
    try {
        $conn = new PDO('mysql:host=localhost;dbname=discografia;charset=utf8mb4', 'root', '');
        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    } catch (PDOException $e) {
        die('Falló la conexión: ' . $e->getMessage());
    }

    // Si ya existe cookie de usuario y no ha respondido aún
    //Tambein con el uso de exit paramos la ejecucion del programa ahi y podemos mostrar lo que se haya ejecutado mas facilmente
    if (isset($_COOKIE["user"]) && !isset($_POST["choice"])) {
        echo '<p>¿Desea conectarse como usuario <strong>' . $_COOKIE["user"] . '</strong>?</p>';
        echo '<form action="login.php" method="post">';
        echo '<input type="submit" name="choice" value="Sí">';
        echo '<input type="submit" name="choice" value="No">';
        echo '</form>';
        exit;
    }

    // Si el form a sido enciado y la respuesta a sido SI se muestra el mensaje como conectado
    if (isset($_POST["choice"]) && $_POST["choice"] === "Sí") {
        header("Location: index.php");
        exit;
    }

    // Si el form a sido enciado y la respuesta a sido NO
    if (isset($_POST["choice"]) && $_POST["choice"] === "No") {
        // Borramos la cookie para volver al login normal
        setcookie("user", "", time() - 3600);
        header("Location: login.php"); // Recarga la página sin cookie de esta manera no entrara dentro del anterior ya que no tiene ningun valor dentro de la cookie USER
        exit;
    }

    // Si no hay cookie o ya se borró, mostramos el formulario de login normal
    ?>
    <!DOCTYPE html>
    <html lang="es">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Inicio de sesión</title>
    </head>
    <body>
        <form action="login.php" method="post">
            <label for="usuario">Usuario:</label>
            <input type="text" id="usuario" name="usuario" required><br><br>

            <label for="password">Contraseña:</label>
            <input type="password" id="password" name="password" required><br><br>

            <input type="submit" value="Iniciar sesión">
            <br>
            <?php  echo '<a href="registro.php?">Registro</a>'; ?>
        </form>
    </body>
    </html>
    <?php
    // Validación del formulario ponemos si las comprobacion si exite la coockie
    if ($_SERVER["REQUEST_METHOD"] === "POST" && !isset($_COOKIE["user"]) && !isset($_POST["choice"])) {
        $cookie_name = "user";
        $user = $_POST["usuario"];
        $pass = $_POST["password"];

        //Preparamos consulta pasamos los bind params y la ejecutamos
        $consulta = $conn->prepare("SELECT id, usuario, password FROM tabla_usuarios WHERE usuario = :user");
        $consulta->bindParam(':user', $user);
        $consulta->execute();

        //Con el row count  si almenos 1 resultado en la consulta entrara en el if con esto comprobamos si existe el usuario
        if ($consulta->rowCount() > 0) {
            $fila = $consulta->fetch(PDO::FETCH_ASSOC);
            $hash = $fila["password"];
            //Con la funcion password_verify comparamos la password introducida sin encripitar y la de la columna password que hemos introducido en el hash con el fetch associativo
            if (password_verify($pass, $hash)) {
                //Despues si el inicio es correcto guardamos la cookie durante 30 dias
                setcookie($cookie_name, $user, time() + (86400 * 30));
                session_start();
                $_SESSION["usuario"] = $user;
                //Redirigimos al index
                header("Location: index.php");
                exit;
            } else {
                echo 'Contraseña no válida';
            }
        } else {
            echo "El usuario no existe";
        }
    }
    ?>
