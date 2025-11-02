<?php

//conexion a la db
require 'includes/config/database.php';
$db = conectarDB();

$query = "SELECT * FROM categorias LIMIT 6";
$resultado = mysqli_query($db, $query);

require 'includes/funciones.php';
incluirTemplate("header", false, true);

?>


<main class="seccion contenido">
    <h2>Más Sobre Nosotros</h2>

    <div class="sobre-nosotros">
        <div class="nosotros-contenido">
            <div class="sobre-nosotros__imagen">
                <img src="src/img/logo-nosotros-one.svg" alt="Imagen nosostros 1">
            </div>

            <section>
                <h3>Calidad</h3>
                <p>
                    Ofrecemos productos de la más alta calidad para nuestros clientes. Nuestro compromiso con la
                    excelencia se refleja en cada aspecto de nuestra operación
                </p>
            </section>
        </div> <!--nosotros-contenido-->

        <div class="nosotros-contenido">
            <div class="sobre-nosotros__imagen">
                <img src="src/img/logo-nosotros-three.svg" alt="Imagen nosostros 2">
            </div>

            <section>
                <h3>Economico</h3>
                <p>
                    Entendemos la importancia de ofrecer productos de calidad a precios accesibles. Nuestra misión
                    es brindarte una experiencia de compra que no solo satisfaga tus necesidades, sino que también
                    cuide de tu bolsillo.
                </p>
            </section>
        </div> <!--nosotros-contenido-->

        <div class="nosotros-contenido">
            <div class="sobre-nosotros__imagen">
                <img src="src/img/logo-nosotros-two.svg" alt="Imagen nosostros 3">
            </div>

            <section>
                <h3>Saludables</h3>
                <p>
                    Ofrecemos una selección de productos que promueven una vida saludable y equilibrada. Creemos que
                    la salud y el bienestar comienzan con una buena alimentación,
                </p>
            </section>
        </div> <!--nosotros-contenido-->
    </div> <!--Sobre nosotros-->

    <section>
        <h2>Compra a Precios Justos</h2>

        <div class="categoria">
            <?php while ($row = mysqli_fetch_assoc($resultado)): ?>
                <div class="categoria__contenido">
                    <img src="/imagenes/<?php echo $row['imagen']; ?>" alt="Imagen categoria 1" class="categoria-imagen">
                    <div class="contenido">
                        <h3><?php echo $row['nombre']; ?></h3>
                        <p><?php echo $row['descripcion']; ?></p>
                        <a href="productos.php?id=<?php echo $row['id']; ?>" class="boton-block-negro">Ver Productos</a>
                    </div>
                </div> <!--categoria__contenido-->
            <?php endwhile; ?>
        </div> <!--categoria-->

        <div class="alinear-derecha">
            <a href="#" class="boton-negro">Ver Todos</a>
        </div>
    </section>
</main>

<div class="fondo-anuncio">
    <section class="anuncio-contenido">
        <h2>!Ofertas Todos Los Dias¡</h2>
        <p>Compra productos Frescos y con garantia de calidad siempre</p>
        <div class="alinear-centro ">
            <a href="#" class="boton-amarillo">Comprar</a>
        </div>
    </section>
</div>

<?php

incluirTemplate("footer");

?>