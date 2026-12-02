<?php
session_start();

// Solo el administrador puede entrar
if (!isset($_SESSION["rol"]) || $_SESSION["rol"] != "admin") {
    header("Location: login.php");
    exit();
}

include "includes/conexion.php";

// Todos los productos con el nombre de su categoría, de menos a más existencias
$sql = "SELECT productos.id_producto, productos.nombre, productos.precio, productos.cantidad,
               categorias.nombre AS categoria
        FROM productos
        JOIN categorias ON productos.id_categoria = categorias.id_categoria
        ORDER BY productos.cantidad;";
$resultado = mysqli_query($con, $sql);

$total_piezas = 0;
$valor_inventario = 0;
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <?php include "includes/head.php"; ?>
    <title>Administrador | Good Form</title>
</head>
<body class="d-flex flex-column min-vh-100 bg-nude">
    <?php include "includes/navbar.php"; ?>

    <main class="container px-4 px-lg-5 my-5 flex-grow-1">
        <h1 class="fw-bold text-cafe">Panel de administrador</h1>
        <p class="text-muted">Reporte de inventario</p>

        <div class="d-flex flex-wrap gap-2 mb-4">
            <a href="agregar_producto.php" class="btn btn-rosa">
                <i class="bi bi-plus-lg"></i> Agregar producto
            </a>
            <a href="historial.php" class="btn btn-outline-dark">
                <i class="bi bi-receipt"></i> Historial de compras
            </a>
        </div>

        <?php if (isset($_GET["editado"])) { ?>
            <div class="alert alert-success">Producto actualizado correctamente.</div>
        <?php } ?>

        <div class="table-responsive bg-white rounded-4 shadow-sm p-3">
            <table class="table align-middle">
                <tr>
                    <th>Producto</th>
                    <th>Categoría</th>
                    <th>Precio</th>
                    <th>Existencias</th>
                    <th>Estado</th>
                    <th></th>
                </tr>

                <?php while ($producto = mysqli_fetch_array($resultado)) {
                    $total_piezas = $total_piezas + $producto["cantidad"];
                    $valor_inventario = $valor_inventario + ($producto["precio"] * $producto["cantidad"]);
                ?>
                    <tr>
                        <td>
                            <img src="foto.php?id=<?php echo $producto["id_producto"]; ?>" width="50" class="rounded me-2" alt="">
                            <?php echo htmlspecialchars($producto["nombre"]); ?>
                        </td>
                        <td><?php echo htmlspecialchars($producto["categoria"]); ?></td>
                        <td>$<?php echo number_format($producto["precio"], 2); ?></td>
                        <td><?php echo $producto["cantidad"]; ?></td>
                        <td>
                            <?php if ($producto["cantidad"] == 0) { ?>
                                <span class="badge bg-danger">Agotado</span>
                            <?php } elseif ($producto["cantidad"] < 10) { ?>
                                <span class="badge bg-warning text-dark">Pocas</span>
                            <?php } else { ?>
                                <span class="badge bg-success">Disponible</span>
                            <?php } ?>
                        </td>
                        <td>
                            <a href="editar_producto.php?id=<?php echo $producto["id_producto"]; ?>" class="btn btn-sm btn-outline-dark">
                                <i class="bi bi-pencil"></i> Editar
                            </a>
                        </td>
                    </tr>
                <?php } ?>

                <tr>
                    <th colspan="3" class="text-end">Total de piezas:</th>
                    <th colspan="3"><?php echo $total_piezas; ?></th>
                </tr>
                <tr>
                    <th colspan="3" class="text-end">Valor del inventario:</th>
                    <th colspan="3">$<?php echo number_format($valor_inventario, 2); ?> MXN</th>
                </tr>
            </table>
        </div>
    </main>

    <?php include "includes/footer.php"; ?>
</body>
</html>
<?php mysqli_close($con); ?>