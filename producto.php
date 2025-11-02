<?php
require 'includes/funciones.php';

//validar el ID
$id = $_GET['id'];
$id = filter_var($id, FILTER_VALIDATE_INT);

if(!$id) {
    header('Location: /');
}

//incluir la base de datos
require 'includes/config/database.php';
$db = conectarDB();

//Obteniendo el producto
$query = "SELECT * FROM productos WHERE id = $id";

//haciendo la consulta
$resultado = mysqli_query($db, $query);
$row = mysqli_fetch_assoc($resultado);

incluirTemplate('header');
?>

<main class="seccion contenido">
    <h1><?php echo $row['nombre']; ?></h1>

    <div class="alinear-centro">
        <div class="principal-producto">
            <img src="/imagenes/<?php echo $row['imagen']; ?>" alt="Imagen de producto">

            <p>
                <?php echo $row['descripcion']; ?>
            </p>

            <p class="producto-precio">$ <?php echo $row['precio']; ?></p>
        </div>
    </div>
</main>
<?php
incluirTemplate('footer');
?>