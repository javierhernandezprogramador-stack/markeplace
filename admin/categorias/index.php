<?php
require '../../includes/funciones.php';

//importar la base de datos
require '../../includes/config/database.php';
$db = conectarDB();

//incluyendo la encriptacion 
require '../../includes/config/encriptacion.php';

$id = "";
$nombre = "";

$query = "SELECT * FROM categorias";

//ruta absoluta
$ruta = __DIR__ . "\\";

$listado = mysqli_query($db, $query);
$errores = [];

//Eliminar registro selecciondo
if ($_SERVER['REQUEST_METHOD'] === "POST") {
    $id = $_POST['id'];
    $id = filter_var($id, FILTER_VALIDATE_INT);

    if (!$id) {
        header("Location: /admin/categorias");
    }

    //Obtener la imagen de la base de datos
    $query = "SELECT * FROM categorias WHERE id = $id";
    $resultado = mysqli_query($db, $query);
    $row = mysqli_fetch_assoc($resultado);

    try {
        $query = "DELETE FROM categorias WHERE id = $id";
        $resultado = mysqli_query($db, $query);

        //Eliminar la imagen de la carpeta
        $imagenCarpeta = "../../imagenes/";
        unlink($imagenCarpeta . $row['imagen']);
    }catch(mysqli_sql_exception $error) {
        $error->getMessage();
    }   

    header("Location: /admin/categorias");
}



incluirTemplate('header', true);
?>

<main class="seccion contenido">
    <h1>Listado de Categorias</h1>

    <a href="/admin/categorias/crear.php" class="boton-verde margin-bottom">Nuevo</a>

    <table class="propiedades">
        <thead>
            <th>codigo</th>
            <th>Nombre</th>
            <th>Imagen</th>
            <th>
                Acciones
            </th>
        </thead>
        <tbody>
            <?php $i = 1; while ($row = mysqli_fetch_assoc($listado)): ?>
                <tr>
                    <td><?php echo $i; ?></td>
                    <td><?php echo $row['nombre']; ?></td>
                    <td>
                        <img src="/imagenes/<?php echo $row['imagen']; ?>" alt="Imagen de categoria">
                    </td>
                    <td class="acciones-form">
                        <?php 
                            $idEncriptado = encriptar( $row['id'] );
                        ?>
                        <a href="/admin/categorias/actualizar.php?id=<?php echo $idEncriptado; ?>" class="boton-verde height-100">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-edit">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                <path d="M7 7h-1a2 2 0 0 0 -2 2v9a2 2 0 0 0 2 2h9a2 2 0 0 0 2 -2v-1" />
                                <path d="M20.385 6.585a2.1 2.1 0 0 0 -2.97 -2.97l-8.415 8.385v3h3l8.385 -8.415z" />
                                <path d="M16 5l3 3" />
                            </svg>
                        </a>

                        <form method="POST">
                            <button class="boton-rojo">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="currentColor" class="icon icon-tabler icons-tabler-filled icon-tabler-trash">
                                    <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                    <path d="M20 6a1 1 0 0 1 .117 1.993l-.117 .007h-.081l-.919 11a3 3 0 0 1 -2.824 2.995l-.176 .005h-8c-1.598 0 -2.904 -1.249 -2.992 -2.75l-.005 -.167l-.923 -11.083h-.08a1 1 0 0 1 -.117 -1.993l.117 -.007h16z" />
                                    <path d="M14 2a2 2 0 0 1 2 2a1 1 0 0 1 -1.993 .117l-.007 -.117h-4l-.007 .117a1 1 0 0 1 -1.993 -.117a2 2 0 0 1 1.85 -1.995l.15 -.005h4z" />
                                </svg>
                            </button>
                            <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
                        </form>

                        <!--
                    <a href="#" class="boton-rojo">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="currentColor" class="icon icon-tabler icons-tabler-filled icon-tabler-trash">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                            <path d="M20 6a1 1 0 0 1 .117 1.993l-.117 .007h-.081l-.919 11a3 3 0 0 1 -2.824 2.995l-.176 .005h-8c-1.598 0 -2.904 -1.249 -2.992 -2.75l-.005 -.167l-.923 -11.083h-.08a1 1 0 0 1 -.117 -1.993l.117 -.007h16z" />
                            <path d="M14 2a2 2 0 0 1 2 2a1 1 0 0 1 -1.993 .117l-.007 -.117h-4l-.007 .117a1 1 0 0 1 -1.993 -.117a2 2 0 0 1 1.85 -1.995l.15 -.005h4z" />
                        </svg>
                    </a> -->
                    </td>
                </tr>
            <?php $i++; endwhile; ?>
        </tbody>
    </table>
</main>

<?php
incluirTemplate('footer', true);
?>