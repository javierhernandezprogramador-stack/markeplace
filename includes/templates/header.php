<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="/build/css/app.css">
</head>

<body>
    <header class="navegacion-fondo <?php echo $inicio ? 'inicio' : '' ?>">
        <div class="sombra">
            <div class="header-contenido contenido">
                <div class="navegacion__contenido">
                    <div class="navegacion__contenido-imagen">
                        <a href="/"><img src="/src/img/logo.svg" alt=""></a>
                    </div>

                    <nav class="navegacion__contenido-enlaces">
                        <?php if($admin === true): ?>
                        <a class="enlaces__navegacion" href="/admin/categorias/">Categorias</a>
                        <a class="enlaces__navegacion" href="/admin/productos/">Productos</a>
                        <a class="enlaces__navegacion" href="/admin/usuarios/">Usuarios</a>
                        <?php else: ?>
                        <a class="enlaces__navegacion" href="nosotros.php">Nosotros</a>
                        <a class="enlaces__navegacion" href="anuncios.php">Anuncios</a>
                        <a class="enlaces__navegacion" href="contacto.php">Contácto</a>
                        <?php endif; ?>
                    </nav>
                </div><!--navegacion-contenido-->
                
                <?php if($inicio) {?>
                <h1>"Alimentos de Calidad a Mejor Precio para Ti y tu Familia"</h1>
                <?php } ?>
            </div>
        </div>
    </header><!--navegacion-fondo-->