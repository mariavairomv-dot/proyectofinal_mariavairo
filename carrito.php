<?php
session_start();

// Para ver el carrito hay que iniciar sesión
if (!isset($_SESSION["id_usuario"])) {
    header("Location: login.php");
    exit();
}

include "includes/conexion.php";

$id_usuario = $_SESSION["id_usuario"];

// Productos del carrito de este usuario, unidos con sus datos de la tabla productos
$sql = "SELECT carrito.id_carrito, carrito.cantidad, productos.id_producto, productos.nombre,
               productos.precio, productos.cantidad AS existencias
        FROM carrito
        JOIN productos ON carrito.id_producto = productos.id_producto
        WHERE carrito.id_usuario = $id_usuario;";
$resultado = mysqli_query($con, $sql);

$total = 0;
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <?php include "includes/head.php"; ?>
    <title>Carrito | Good Form</title>
</head>
<body class="d-flex flex-column min-vh-100 bg-nude">
    <?php include "includes/navbar.php"; ?>

    <main class="container px-4 px-lg-5 my-5 flex-grow-1">
        <h1 class="fw-bold text-cafe mb-4">Mi carrito</h1>

        <?php if (isset($_GET["actualizado"])) { ?>
            <div class="alert alert-success">Cantidad actualizada.</div>
        <?php } ?>
        <?php if (isset($_GET["eliminado"])) { ?>
            <div class="alert alert-success">Producto eliminado del carrito.</div>
        <?php } ?>
        <?php if (isset($_GET["sin_existencias"])) { ?>
            <div class="alert alert-warning">No hay suficientes piezas en el almacén para esa cantidad.</div>
        <?php } ?>

        <?php if (isset($_GET["comprado"])) { ?>
            <div class="alert alert-success">
                <i class="bi bi-check-circle"></i> ¡Gracias por tu compra! Tu pedido quedó registrado.
            </div>
        <?php } ?>
        <?php if (mysqli_num_rows($resultado) == 0) { ?>

            <div class="alert alert-light border">Tu carrito está vacío.</div>
            <a href="catalogo.php" class="btn btn-rosa">Ir al catálogo</a>

        <?php } else { ?>

            <div class="table-responsive bg-white rounded-4 shadow-sm p-3">
                <table class="table align-middle">
                    <tr>
                        <th>Producto</th>
                        <th>Precio</th>
                        <th>Cantidad</th>
                        <th>Subtotal</th>
                        <th></th>
                    </tr>

                    <?php while ($item = mysqli_fetch_array($resultado)) {
                        $subtotal = $item["precio"] * $item["cantidad"];
                        $total = $total + $subtotal;
                    ?>
                        <tr>
                            <td>
                                <img src="foto.php?id=<?php echo $item["id_producto"]; ?>" width="60" class="rounded me-2" alt="">
                                <?php echo htmlspecialchars($item["nombre"]); ?>
                            </td>
                            <td>$<?php echo number_format($item["precio"], 2); ?></td>
                            <td>
                                <form action="actualizar_carrito.php" method="post" class="d-flex gap-2">
                                    <input type="hidden" name="id_carrito" value="<?php echo $item["id_carrito"]; ?>">
                                    <input type="number" name="cantidad" class="form-control form-control-sm"
                                           value="<?php echo $item["cantidad"]; ?>" min="1" required>
                                    <button type="submit" class="btn btn-sm btn-outline-dark">Actualizar</button>
                                </form>
                                <small class="text-muted">Disponibles: <?php echo $item["existencias"]; ?></small>
                            </td>
                            <td>$<?php echo number_format($subtotal, 2); ?></td>
                            <td>
                                <form action="eliminar_carrito.php" method="post">
                                    <input type="hidden" name="id_carrito" value="<?php echo $item["id_carrito"]; ?>">
                                    <button type="submit" class="btn btn-sm btn-outline-danger">
                                        <i class="bi bi-trash"></i> Eliminar
                                    </button>
                                </form>
                            </td>
                        </tr>
                    <?php } ?>

                    <tr>
                        <th colspan="3" class="text-end">Total:</th>
                        <th colspan="2" class="fs-5">$<?php echo number_format($total, 2); ?> MXN</th>
                    </tr>
                </table>
            </div>

                        <div class="d-flex justify-content-between flex-wrap gap-2">
                <a href="catalogo.php" class="btn btn-link text-rosa">Seguir comprando</a>
                <form action="finalizar_compra.php" method="post">
                    <button type="submit" class="btn btn-rosa btn-lg">
                        <i class="bi bi-credit-card"></i> Finalizar compra
                    </button>
                </form>
            </div>

        <?php } ?>
    </main>

    <?php include "includes/footer.php"; ?>
</body>
</html>
<?php mysqli_close($con); ?>