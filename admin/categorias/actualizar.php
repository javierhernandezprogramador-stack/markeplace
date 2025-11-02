<?php
require '../../includes/funciones.php';

//incluyendo el desencriptado
require '../../includes/config/encriptacion.php';

//validar el ID
$id = desencriptar($_GET['id']);
$id = filter_var($id, FILTER_VALIDATE_INT);

//Si no es un numero devuelvase a la tabla de categorias
if(!$id) {
    header('Location: /admin/categorias');
}

//Importando la conexion de la base de datos
require '../../includes/config/database.php';
$db = conectarDB();

//Obtener los datos del registro a modificar
$query = "SELECT * FROM categorias WHERE id = $id";

$resultado = mysqli_query($db, $query);
$row = mysqli_fetch_assoc($resultado);

$errores = [];

//actualizar los datos del registro
if($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    //Sanitizando los datos
    $nombre = mysqli_real_escape_string($db, $_POST['nombre']);
    $descripcion = mysqli_real_escape_string($db, $_POST['descripcion']);

    $imagen = $_FILES['imagen'];


    if(!$nombre) {
        $errores[] = "El nombre es obligatorio";
    }

    if(!$descripcion) {
        $errores[] = "El nombre es obligatorio";
    }

    if(empty($errores)) {
        //Si no hay errores sigue el programa

        //Manejo de imagenes
        $carpetaImagenes = "../../imagenes/";

        if(!is_dir($carpetaImagenes)) {
            mkdir($carpetaImagenes);
        }

        $nombreImagen = '';

        if($imagen['name']) {

            //eliminar la imagen existente
            unlink($carpetaImagenes . $row['imagen']);

            //mover imagen nueva a la carpeta
            $nombreImagen = md5( uniqid( rand(), true ) ) . '.jpg';
            move_uploaded_file($imagen['tmp_name'], $carpetaImagenes . $nombreImagen);
        }else {
            $nombreImagen = $row['imagen'];
        }

        $query = "UPDATE categorias SET nombre = '$nombre', descripcion = '$descripcion', imagen = '$nombreImagen' WHERE id = $id";
        $resultado = mysqli_query($db, $query);

        header('Location: /admin/categorias');
    }
    
}

incluirTemplate('header', true);
?>

<main class="seccion-admin contenido">
    <h1>Actualizar Categoria</h1>

    <a href="index.php" class="boton-verde margin-bottom">Volver</a>

    <?php foreach($errores as $error): ?>
    <div class="alerta error">
        <?php echo $error; ?>
    </div>
    <?php endforeach; ?>

    <form method="POST" class="formulario" enctype="multipart/form-data">
        <fieldset>
            <label for="nombre">Nombre</label>
            <input type="text" id="nombre" name="nombre" placeholder="Escribe el nombre" value="<?php echo $row['nombre']; ?>">
        
            <label for="imagen">Imagen</label>
            <input type="file" class="imagen" id="imagen" name="imagen" accept="image/jpeg">

            <img src="/imagenes/<?php echo $row['imagen']; ?>" alt="Imagen formulario">

            <label for="descripcion">Descripción</label>
            <textarea name="descripcion" id="descripcion"><?php echo $row['descripcion']; ?></textarea>

        </fieldset>
        <input type="submit" value="Actualizar" class="boton-verde">
    </form>
</main>

<?php
incluirTemplate('footer', true);
?>