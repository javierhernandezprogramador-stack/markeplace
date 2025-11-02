<footer class="footer">
    <div class="contenido">
        <nav class="navegacion__contenido-enlaces">
            <?php if ($admin === true): ?>
                <a class="enlaces__navegacion" href="/admin/categorias/">Categorias</a>
                <a class="enlaces__navegacion" href="/admin/productos/">Productos</a>
                <a class="enlaces__navegacion" href="/admin/usuarios/">Usuarios</a>
            <?php else: ?>
                <a class="enlaces__navegacion" href="nosotros.php">Nosotros</a>
                <a class="enlaces__navegacion" href="anuncios.php">Anuncios</a>
                <a class="enlaces__navegacion" href="contacto.php">Contácto</a>
            <?php endif; ?>
        </nav>
    </div>

    <p> &copy; Todos los derechos reservados 2024</p>
</footer>
</body>

</html>