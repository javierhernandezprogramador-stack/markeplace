<?php

//conectarse a la base de datos
include 'includes/config/database.php';
$db = conectarDB();

$query = "SELECT * FROM categorias";

$resultado = mysqli_query($db, $query);


require 'includes/funciones.php';
incluirTemplate('header');

?>

<main class="seccion contenido">
    <h1>Anuncios</h1>

    <div class="categoria">
        <?php while ($row = mysqli_fetch_assoc($resultado)): ?>
            <div class="categoria__contenido">
                <div>
                    <img src="/imagenes/<?php echo $row['imagen']; ?>" alt="Imagen categoria" class="categoria-imagen">
                </div>
                <div class="contenido">
                    <h3><?php echo $row['nombre']; ?></h3>
                    <p>
                        <?php echo $row['descripcion']; ?>
                    </p>
                    <a href="productos.php?id=<?php echo $row['id']; ?>" class="boton-block-negro">Ver Productos</a>
                </div>
            </div> <!--categoria__contenido-->
        <?php endwhile; ?>
    </div> <!--categoria-->
</main>
<?php

mysqli_close($db);

incluirTemplate('footer');
?>