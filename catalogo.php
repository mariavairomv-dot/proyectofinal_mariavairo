<?php
session_start();
include "includes/conexion.php";

// Traemos los productos (sin la columna foto, que es muy pesada)
$sql = "SELECT id_producto, nombre, descripcion, precio, cantidad, fabricante, origen FROM productos;";
$productos = mysqli_query($con, $sql);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <?php include "includes/head.php"; ?>
    <title>Catálogo | Good Form</title>
</head>
<body class="d-flex flex-column min-vh-100">
    <?php include "includes/navbar.php"; ?>

    <main class="container px-4 px-lg-5 my-5 flex-grow-1">
        <h1 class="fw-bold">Catálogo</h1>
        <p class="text-muted mb-4">Accesorios para Pilates, baile y movimiento.</p>

        <?php if (isset($_GET["agregado"])) { ?>
            <div class="alert alert-success">
                ¡Producto agregado a tu carrito! <a href="carrito.php" class="alert-link">Ver carrito</a>
            </div>
        <?php } ?>

        <div class="row gx-4 gx-lg-5 row-cols-1 row-cols-sm-2 row-cols-lg-3 row-cols-xl-4">

            <?php while ($p = mysqli_fetch_array($productos)) { ?>
                <div class="col mb-5">
                    <div class="card h-100">
                        <!-- Foto desde la base de datos -->
                        <img class="card-img-top" src="foto.php?id=<?php echo $p["id_producto"]; ?>"
                             alt="<?php echo htmlspecialchars($p["nombre"]); ?>">

                        <div class="card-body p-4">
                            <h2 class="h5 fw-bolder"><?php echo htmlspecialchars($p["nombre"]); ?></h2>
                            <p class="small text-muted mb-2">
                                <?php echo htmlspecialchars($p["fabricante"]); ?> · <?php echo htmlspecialchars($p["origen"]); ?>
                            </p>
                            <p class="small"><?php echo htmlspecialchars($p["descripcion"]); ?></p>
                            <p class="fs-5 fw-bold mb-1">$<?php echo number_format($p["precio"], 2); ?> MXN</p>
                            <p class="small text-muted mb-0">Disponibles: <?php echo $p["cantidad"]; ?></p>
                        </div>

                        <div class="card-footer p-4 pt-0 border-top-0 bg-transparent">
                            <?php if ($p["cantidad"] > 0) { ?>
                                <form action="agregar_carrito.php" method="post">
                                    <input type="hidden" name="id_producto" value="<?php echo $p["id_producto"]; ?>">
                                    <button type="submit" class="btn btn-outline-dark w-100">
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
    </main>

    <?php include "includes/footer.php"; ?>
</body>
</html>
<?php mysqli_close($con); ?>