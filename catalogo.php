<?php
session_start();
include "includes/conexion.php";

// 1. ¿Eligió una categoría? (catalogo.php?categoria=2)
$categoria_actual = 0;
$filtro = "";

if (isset($_GET["categoria"])) {
    $categoria_actual = (int) $_GET["categoria"];
    $filtro = "WHERE productos.id_categoria = $categoria_actual";
}

// 2. Productos con el nombre de su categoría (sin la columna foto, que es muy pesada)
$sql = "SELECT productos.id_producto, productos.nombre, productos.descripcion, productos.precio,
               productos.cantidad, productos.fabricante, productos.origen, categorias.nombre AS categoria
        FROM productos
        JOIN categorias ON productos.id_categoria = categorias.id_categoria
        $filtro;";
$productos = mysqli_query($con, $sql);

// 3. Categorías para los botones de filtro
$categorias = mysqli_query($con, "SELECT id_categoria, nombre FROM categorias;");
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <?php include "includes/head.php"; ?>
    <title>Catálogo | Good Form</title>
</head>
<body class="d-flex flex-column min-vh-100">
    <?php include "includes/navbar.php"; ?>

    <!-- Encabezado -->
    <section class="bg-nude py-5">
        <div class="container px-4 px-lg-5 text-center">
            <p class="text-rosa text-uppercase fw-bold small mb-2">Catálogo</p>
            <h1 class="fw-bold text-cafe">Todo para tu práctica</h1>
            <p class="text-muted mb-0">Accesorios para Pilates, barre, yoga y baile.</p>
        </div>
    </section>

    <main class="container px-4 px-lg-5 my-5 flex-grow-1">

        <?php if (isset($_GET["agregado"])) { ?>
            <div class="alert alert-success">
                <i class="bi bi-bag-check"></i> ¡Producto agregado a tu carrito! <a href="carrito.php" class="alert-link">Ver carrito</a>
            </div>
        <?php } ?>

        <!-- Botones de categoría -->
        <div class="d-flex flex-wrap justify-content-center gap-2 mb-5">
            <a href="catalogo.php" class="btn btn-sm rounded-pill <?php if ($categoria_actual == 0) { echo 'btn-rosa'; } else { echo 'btn-outline-dark'; } ?>">
                Todos
            </a>
            <?php while ($cat = mysqli_fetch_array($categorias)) { ?>
                <a href="catalogo.php?categoria=<?php echo $cat["id_categoria"]; ?>"
                   class="btn btn-sm rounded-pill <?php if ($categoria_actual == $cat["id_categoria"]) { echo 'btn-rosa'; } else { echo 'btn-outline-dark'; } ?>">
                    <?php echo htmlspecialchars($cat["nombre"]); ?>
                </a>
            <?php } ?>
        </div>

        <?php if (mysqli_num_rows($productos) == 0) { ?>

            <div class="text-center text-muted py-5">
                <i class="bi bi-flower1 fs-1 text-rosa"></i>
                <p class="mt-2">Pronto tendremos productos en esta categoría.</p>
                <a href="catalogo.php" class="btn btn-outline-dark">Ver todos los productos</a>
            </div>

        <?php } else { ?>

            <div class="row g-4 row-cols-1 row-cols-sm-2 row-cols-lg-3 row-cols-xl-4">

                <?php while ($p = mysqli_fetch_array($productos)) { ?>
                    <div class="col">
                        <div class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden">
                            <!-- Foto desde la base de datos -->
                            <img class="card-img-top" src="foto.php?id=<?php echo $p["id_producto"]; ?>"
                                 alt="<?php echo htmlspecialchars($p["nombre"]); ?>">

                            <div class="card-body p-4">
                                <span class="badge bg-nude text-cafe mb-2"><?php echo htmlspecialchars($p["categoria"]); ?></span>
                                <h2 class="h6 fw-bold text-cafe"><?php echo htmlspecialchars($p["nombre"]); ?></h2>
                                <p class="small text-muted mb-2">
                                    <?php echo htmlspecialchars($p["fabricante"]); ?> · <?php echo htmlspecialchars($p["origen"]); ?>
                                </p>
                                <p class="small text-muted"><?php echo htmlspecialchars($p["descripcion"]); ?></p>
                                <p class="fs-5 fw-bold text-rosa mb-1">$<?php echo number_format($p["precio"], 2); ?> MXN</p>
                                <p class="small text-muted mb-0">Disponibles: <?php echo $p["cantidad"]; ?></p>
                            </div>

                            <div class="card-footer p-4 pt-0 border-top-0 bg-transparent">
                                <?php if ($p["cantidad"] > 0) { ?>
                                    <form action="agregar_carrito.php" method="post">
                                        <input type="hidden" name="id_producto" value="<?php echo $p["id_producto"]; ?>">
                                        <button type="submit" class="btn btn-rosa w-100">
                                            <i class="bi bi-bag-plus"></i> Agregar al carrito
                                        </button>
                                    </form>
                                <?php } else { ?>
                                    <button class="btn btn-secondary w-100" disabled>Agotado</button>
                                <?php } ?>
                            </div>
                        </div>
                    </div>
                <?php } ?>

            </div>

        <?php } ?>
    </main>

    <?php include "includes/footer.php"; ?>
</body>
</html>
<?php mysqli_close($con); ?>