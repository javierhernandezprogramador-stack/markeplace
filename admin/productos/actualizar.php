<?php
require '../../includes/funciones.php';

//incluyendo la encriptacion
require '../../includes/config/encriptacion.php';

//Validando que el id sea correcto
$id = desencriptar( $_GET['id'] );
$id = filter_var($id, FILTER_VALIDATE_INT);

if(!$id) {
    header("Location: /admin/productos");
}

//Incluyendo la base de datos
require '../../includes/config/database.php';
$db = conectarDB();

//Obtener las categorias
$query = 'SELECT * FROM categorias';
$categorias = mysqli_query($db, $query);

//obtener los datos del producto seleccionado
$query = "SELECT * FROM productos WHERE id = $id";
$resultado = mysqli_query($db, $query);
$producto = mysqli_fetch_assoc($resultado);

$nombre = $producto['nombre'] ?? '';
$precio = floatval($producto['precio']) ?? '';
$categoria = $producto['categoria'] ?? '';
$descripcion = $producto['descripcion'] ?? '';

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

    if(empty($errores)) {

        //Creamos la carpeta imagenes
        $carpetaImagenes = "../../imagenes/";

        //verificando si existe la carpeta imagenes
        if(!is_dir($carpetaImagenes)) {
            //crear la carpeta
            is_dir($carpetaImagenes);
        }

        $nombreImagen = '';

        //verificar si existe la imagen
        if($imagen['name']) {

            //Eliminamos la imagen de raiz
            unlink($carpetaImagenes . $producto['imagen']);

            $nombreImagen = md5( uniqid( rand(), true ) ) . ".jpg";

            //subimos la imagen a la carpeta
            move_uploaded_file($imagen['tmp_name'], $carpetaImagenes . $nombreImagen);
        }else {
            $nombreImagen = $producto['imagen'];
        }

        //actualizando los datos
        $query = "UPDATE productos SET nombre = '$nombre', precio = $precio, categoria = $categoria, descripcion = '$descripcion', imagen = '$nombreImagen' WHERE id = $id";
        $resultado = mysqli_query($db, $query);

        header("Location: /admin/productos");
    }

}

incluirTemplate('header', true);
?>

<main class="seccion-admin contenido">
    <h1>Actualizar Producto</h1>

    <a href="index.php" class="boton-verde margin-bottom">Volver</a>

    <?php foreach($errores as $error): ?>
    <div class="alerta error">
        <?php echo $error; ?>
    </div>
    <?php endforeach; ?>

    <form method="POST" class="formulario" enctype="multipart/form-data">
        <fieldset>
            <label for="nombre">Nombre</label>
            <input type="text" 
            id="nombre" 
            name="nombre" 
            placeholder="Escribe el nombre"
            value="<?php echo $nombre; ?>">

            <label for="categoria">Categoria</label>
            <select name="categoria" id="categoria">
                <?php while($row = mysqli_fetch_assoc($categorias)): ?>
                    <option value="<?php echo $row['id']; ?>" <?php echo ($row['id'] === $categoria) ? 'selected' : '' ?>><?php echo $row['nombre']; ?></option>
                <?php endwhile; ?>
            </select>

            <label for="precio">Precio</label>
            <input 
            type="number" 
            min="0" 
            step=".01" 
            placeholder="Escriba el precio" 
            id="precio" 
            name="precio"
            value="<?php echo $precio; ?>">

            <label for="imagen">Imagen</label>
            <input type="file" id="imagen" name="imagen" accept="image/jpeg">

            <img src="/imagenes/<?php echo $producto['imagen']; ?>" alt="Imagen de DB producto">

            <label for="descripcion">Descripción</label>
            <textarea name="descripcion" id="descripcion"><?php echo $descripcion ?></textarea>
        </fieldset>
        <input type="submit" value="Actualizar" class="boton-verde">
    </form>
</main>

<?php

incluirTemplate('footer', true);
?>