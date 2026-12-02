<?php
session_start();

// Solo el administrador puede entrar
if (!isset($_SESSION["rol"]) || $_SESSION["rol"] != "admin") {
    header("Location: login.php");
    exit();
}

include "includes/conexion.php";

// Todas las compras con el nombre del cliente y del producto, de la más reciente a la más antigua
$sql = "SELECT historial_compras.id_compra, historial_compras.cantidad, historial_compras.precio_unitario,
               historial_compras.fecha_compra, usuarios.nombre AS cliente, usuarios.correo,
               productos.nombre AS producto
        FROM historial_compras
        JOIN usuarios ON historial_compras.id_usuario = usuarios.id_usuario
        JOIN productos ON historial_compras.id_producto = productos.id_producto
        ORDER BY historial_compras.fecha_compra DESC;";
$resultado = mysqli_query($con, $sql);

$total_vendido = 0;
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <?php include "includes/head.php"; ?>
    <title>Historial de compras | Good Form</title>
</head>
<body class="d-flex flex-column min-vh-100 bg-nude">
    <?php include "includes/navbar.php"; ?>

    <main class="container px-4 px-lg-5 my-5 flex-grow-1">
        <h1 class="fw-bold text-cafe">Historial de compras</h1>
        <p class="text-muted">Todas las compras realizadas en la tienda.</p>

        <a href="admin.php" class="btn btn-outline-dark mb-4">
            <i class="bi bi-arrow-left"></i> Volver al panel
        </a>

        <?php if (mysqli_num_rows($resultado) == 0) { ?>

            <div class="alert alert-light border">Todavía no hay compras.</div>

        <?php } else { ?>

            <div class="table-responsive bg-white rounded-4 shadow-sm p-3">
                <table class="table align-middle">
                    <tr>
                        <th>#</th>
                        <th>Fecha</th>
                        <th>Cliente</th>
                        <th>Producto</th>
                        <th>Cantidad</th>
                        <th>Precio</th>
                        <th>Subtotal</th>
                    </tr>

                    <?php while ($compra = mysqli_fetch_array($resultado)) {
                        $subtotal = $compra["precio_unitario"] * $compra["cantidad"];
                        $total_vendido = $total_vendido + $subtotal;
                    ?>
                        <tr>
                            <td><?php echo $compra["id_compra"]; ?></td>
                            <td><?php echo $compra["fecha_compra"]; ?></td>
                            <td>
                                <?php echo htmlspecialchars($compra["cliente"]); ?><br>
                                <small class="text-muted"><?php echo htmlspecialchars($compra["correo"]); ?></small>
                            </td>
                            <td><?php echo htmlspecialchars($compra["producto"]); ?></td>
                            <td><?php echo $compra["cantidad"]; ?></td>
                            <td>$<?php echo number_format($compra["precio_unitario"], 2); ?></td>
                            <td>$<?php echo number_format($subtotal, 2); ?></td>
                        </tr>
                    <?php } ?>

                    <tr>
                        <th colspan="6" class="text-end">Total vendido:</th>
                        <th>$<?php echo number_format($total_vendido, 2); ?> MXN</th>
                    </tr>
                </table>
            </div>

        <?php } ?>
    </main>

    <?php include "includes/footer.php"; ?>
</body>
</html>
<?php mysqli_close($con); ?>