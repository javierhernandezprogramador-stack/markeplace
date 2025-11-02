<?php
require 'includes/funciones.php';

//Validar el ID
$id = $_GET['id'];
$id = filter_var($id, FILTER_VALIDATE_INT);

if(!$id) {
    header("Location: /");
}

//importando la base de datos
include 'includes/config/database.php';
$db = conectarDB();

//crendo query
$query = "SELECT * FROM productos WHERE categoria = $id";

//creando la consulta
$resultado = mysqli_query($db, $query);

incluirTemplate('header');
?>

<main class="seccion contenido">
    <h1>Productos</h1>

    <div class="productos">
        <?php while($row = mysqli_fetch_assoc($resultado)): ?>
        <div class="producto__contenido">
            <img src="/imagenes/<?php echo $row['imagen']; ?>" alt="Imagen de producto" class="categoria-imagen">
            <div class="contenido">
                <h4><?php echo $row['nombre']; ?></h4>
                <p>
                    <?php echo $row['descripcion']; ?>
                </p>
                <p class="producto-precio">$ <?php echo $row['precio']; ?></p>
                <a href="producto.php?id=<?php echo $row['id']; ?>" class="boton-block-negro margin-bottom">Ver Producto</a>
            </div>
        </div>
        <?php endwhile; ?>
    </div>
</main>

<?php
incluirTemplate('footer');
?>