<?php
require '../../includes/funciones.php';

//conexion a la base de datos
require '../../includes/config/database.php';
$db = conectarDB();

//inicializando variables
$errores = [];
$nombre = '';
$descripcion = '';
$imagen = '';

//validar si estan enviando datos por el metodo POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    //sanitizar los datos
    $nombre = mysqli_real_escape_string($db, $_POST['nombre']);
    $descripcion = mysqli_real_escape_string($db, $_POST['descripcion']);

    $imagen = $_FILES['imagen'];

    //valdiar datos
    if (!$nombre) {
        $errores[] = "El nombre es obligatorio";
    }

    if (!$descripcion) {
        $errores[] = "La descripción es obligatoria";
    }

    if (!$imagen['name'] || $imagen['error']) {
        $errores[] = "La imagen es obligatoria";
    }

    //Validar si no hay errores seguir con la aplicación
    if (empty($errores)) {

        //Manejo de imagenes
        $carpetaImagenes = "../../imagenes/";

        //verificando si existe la carpeta imagenes para crearla
        if(!is_dir($carpetaImagenes)) {
            mkdir($carpetaImagenes);
        }

        //creamos un nombre unico
        $nombreImagen = md5( uniqid( rand(), true ) ) . '.jpg';

        //movemos la imagen a la carpeta imagenes
        move_uploaded_file($imagen['tmp_name'], $carpetaImagenes . $nombreImagen);


        $query = "INSERT INTO categorias(nombre, descripcion, imagen) VALUES('$nombre', '$descripcion', '$nombreImagen')";

        $resultado = mysqli_query($db, $query);

        header("Location: /admin/categorias");
    }
}

incluirTemplate('header', true);
?>

<main class="seccion-admin contenido">
    <h1>Nueva Categoria</h1>

    <a href="index.php" class="boton-verde margin-bottom">Volver</a>

    <?php foreach ($errores as $error) { ?>
        <div class="alerta error">
            <?php echo $error; ?>
        </div>
    <?php } ?>

    <form method="POST" class="formulario" enctype="multipart/form-data">
        <fieldset>
            <label for="nombre">Nombre</label>
            <input type="text" id="nombre" name="nombre" placeholder="Escribe el nombre">

            <label for="imagen">Imagen</label>
            <input type="file" class="imagen" id="imagen" name="imagen" accept="image/jpeg">

            <label for="descripcion">Descripción</label>
            <textarea name="descripcion" id="descripcion"></textarea>
        </fieldset>
        <input type="submit" value="Agregar" class="boton-verde">
    </form>
</main>

<?php
//cerrar la conexion
mysqli_close($db);

incluirTemplate('footer', true);
?>