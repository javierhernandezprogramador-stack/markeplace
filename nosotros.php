<?php 
require 'includes/funciones.php';
incluirTemplate('header');
 ?>

    <main class="seccion contenido">
        <h1>Sobre Nosotros</h1>

        <div class="nosotros__principal">
            <div>
                <img src="src/img/nosotros.jpg" alt="Imagen de nosotros">
            </div>

            <div>
                <p>
                    En supermercado, nuestra misión es proporcionar productos de calidad a precios
                    accesibles, garantizando una experiencia de compra excepcional para todos nuestros clientes. Desde
                    nuestros humildes comienzos en 1979, nos hemos dedicado a ofrecer una amplia variedad
                    de productos frescos, locales y de marcas reconocidas, siempre con un servicio al cliente de primer
                    nivel.
                </p>

                <p>
                    Creemos en la importancia de apoyar a los productores
                    locales y trabajamos estrechamente con agricultores y proveedores para asegurar que nuestros
                    estantes estén llenos de productos frescos y de origen sostenible.
                </p>
            </div>
        </div>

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
    </main>

   <?php 
    incluirTemplate('footer');
   ?>