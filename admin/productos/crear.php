<?php
require '../../includes/funciones.php';

//Incluyendo la base de datos
require '../../includes/config/database.php';
$db = conectarDB();

//Obtener las categorias
$query = 'SELECT * FROM categorias';

$resultado = mysqli_query($db, $query);

$nombre = '';
$precio = '';
$categoria = '';
$descripcion = '';
$imagen = '';

$errores = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    //Sanitizando los datos
    $nombre = mysqli_real_escape_string($db, $_POST['nombre']);
    $precio = mysqli_real_escape_string($db, $_POST['precio']);
    $categoria = mysqli_real_escape_string($db, $_POST['categoria']);
    $descripcion = mysqli_real_escape_string($db, $_POST['descripcion']);
     
    //Manejo de imagenes
    $imagen = $_FILES['imagen'];

    if(!$nombre) {
        $errores[] = "El nombre es obligatorio";
    }

    if(!$precio) {
        $errores[] = "El precio es obligatorio";
    }

    if(!$categoria) {
        $errores[] = "La categoria es obligatoria";
    }

    if(!$descripcion) {
        $errores[] = "La descripcion es obligatoria";
    }

    if(!$imagen['name'] || $imagen['error'])  {
        $errores[] = "La imagen es requerida";
    }

    if(empty($errores)) {

        //crear una carpta para las imagenes
        $carpetaImagenes = "../../imagenes/";

        if(!is_dir($carpetaImagenes)) { //verifica si exite la carpeta
            mkdir($carpetaImagenes);
        }

        //Generamos el nombre de la image
        $nombreImagen = md5( uniqid(  rand(), true) ) . ".jpg";

        //guardamos la imagen en la carpeta
        move_uploaded_file($imagen['tmp_name'], $carpetaImagenes . $nombreImagen);

        $query = "INSERT INTO productos(nombre, precio, descripcion, categoria, imagen) VALUES ('$nombre', $precio, '$descripcion', $categoria, '$nombreImagen')";

        $resultado = mysqli_query($db, $query);

        header('Location: /admin/productos');
    }


}


incluirTemplate('header', true);
?>

<main class="seccion-admin contenido">
    <h1>Nuevo Producto</h1>

    <a href="index.php" class="boton-verde margin-bottom">Volver</a>

    <?php foreach($errores as $error): ?>
    <div class="alerta error">
        <?php echo $error; ?>
    </div>
    <?php endforeach; ?>

    <form action="/admin/productos/crear.php" method="POST" class="formulario" enctype="multipart/form-data">
        <fieldset>
            <label for="nombre">Nombre</label>
            <input type="text" id="nombre" name="nombre" placeholder="Escribe el nombre">

            <label for="categoria">Categoria</label>
            <select name="categoria" id="categoria">
                <?php while($row = mysqli_fetch_assoc($resultado)): ?>
                    <option value="<?php echo $row['id']; ?>"><?php echo $row['nombre']; ?></option>
                <?php endwhile; ?>
            </select>

            <label for="precio">Precio</label>
            <input type="number" min="0" step="0.1" placeholder="Escriba el precio" id="precio" name="precio">

            <label for="imagen">Imagen</label>
            <input type="file" id="imagen" name="imagen" accept="image/jpeg">

            <label for="descripcion">Descripción</label>
            <textarea name="descripcion" id="descripcion"></textarea>
        </fieldset>
        <input type="submit" value="Agregar" class="boton-verde">
    </form>
</main>

<?php

incluirTemplate('footer', true);
?>