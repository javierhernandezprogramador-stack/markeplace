<?php

require '../../includes/funciones.php';

//conectandome a la base de datos
require '../../includes/config/database.php';
$db = conectarDB();

$usuario = '';
$password = '';

$errores = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    //sanitizacion de los datos
    $usuario = mysqli_real_escape_string($db, $_POST['usuario']);
    $password = mysqli_real_escape_string($db, $_POST['password']);

    if (!$usuario) {
        $errores[] = "Por favor ingrese el usuario";
    }

    if (!$password) {
        $errores[] = "Por favor ingrese una contraseña";
    }

    if (empty($errores)) {

        try {
            //Ya no regresa a su estado original
            $passwordHash = password_hash($password, PASSWORD_DEFAULT);

            //creamos query
            $query = "INSERT INTO usuarios(usuario, password) VALUES('$usuario', '$passwordHash')";

            //crando la consulta
            $resultado = mysqli_query($db, $query);

            header('Location: /admin/usuarios/');

        } catch (mysqli_sql_exception $error) {
            echo $error->getMessage();
        }
    }
}

incluirTemplate('header', true);
?>

<main class="seccion-admin contenido">
    <h1>Nuevo Usuario</h1>

    <a href="/admin/usuarios/" class="boton-verde margin-bottom">Volver</a>

    <?php foreach ($errores as $error) { ?>
        <div class="alerta error">
            <?php echo $error; ?>
        </div>
    <?php } ?>

    <form method="POST" class="formulario">
        <fieldset>
            <label for="usuario">Usuario</label>
            <input type="text" id="usuario" name="usuario" placeholder="Escribe el usuario" value="<?php echo $usuario; ?>">

            <label for="password">Contraseña</label>
            <input type="password" class="password" id="password" name="password" placeholder="Escribe tu contraseña" value="<?php echo $password; ?>">
        </fieldset>
        <input type="submit" value="Agregar" class="boton-verde">
    </form>
</main>

<?php
incluirTemplate('footer', true);
?>