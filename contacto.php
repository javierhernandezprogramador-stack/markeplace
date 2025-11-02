<?php
require 'includes/funciones.php';
incluirTemplate('header');
?>

<main class="seccion contenido">
    <h1>Contacto</h1>

    <form action="" class="formulario">
        <fieldset>
            <legend>Datos Personales</legend>

            <label for="nombre">Nombre *</label>
            <input type="text" id="nombre">

            <label for="apellido">Apellido *</label>
            <input type="text" id="apellido">

            <label for="email">E-mail *</label>
            <input type="email" id="email">

            <label for="telefono">Teléfono *</label>
            <input type="tel" id="telefono">

            <label for="mensaje">Mensaje *</label>
            <textarea name="" id="mensaje"></textarea>
        </fieldset>

        <input type="submit" value="Enviar" class="boton-verde">
    </form>
</main>
<?php
incluirTemplate('footer');
?>