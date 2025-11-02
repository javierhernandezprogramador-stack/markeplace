<?php

require '../../includes/funciones.php';

//conectandome a la base de datos
require '../../includes/config/database.php';
$db = conectarDB();

//incluyendo el desencriptado
require '../../includes/config/encriptacion.php';

$id = desencriptar( $_GET['id'] );
$id = filter_var($id, FILTER_VALIDATE_INT);

if (!$id) {
    header('Location: /admin/usuarios/');
}

//consultando el usuario de la base de datos
$query = "SELECT * FROM usuarios WHERE id = $id";

$resultado = mysqli_query($db, $query);
$row = mysqli_fetch_assoc($resultado);

$usuario = $row['usuario'];
$password = $row['password'];

$errores = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    //sanitizacion de los datos
    $usuario = mysqli_real_escape_string($db, $_POST['usuario']);
    $passwordNuevo = mysqli_real_escape_string($db, $_POST['password']);

    if ($passwordNuevo) {
        $password = password_hash($passwordNuevo, PASSWORD_DEFAULT);
    }

    if (!$usuario) {
        $errores[] = "Por favor ingrese el usuario";
    }

    if (empty($errores)) {

        try {
            //creamos query

            $query = "UPDATE usuarios SET usuario = '$usuario', password = '$password' WHERE id = $id";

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
    <h1>Actualizar Usuario</h1>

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

            <label for="password">Contraseña Nueva</label>
            <input type="password" class="password" id="password" name="password" placeholder="Escribe la contraseña nueva">
        </fieldset>
        <input type="submit" value="Actualizar" class="boton-verde">
    </form>
</main>

<?php
incluirTemplate('footer', true);
?>