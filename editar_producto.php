<?php
session_start();

// Solo el administrador puede entrar
if (!isset($_SESSION["rol"]) || $_SESSION["rol"] != "admin") {
    header("Location: login.php");
    exit();
}

include "includes/conexion.php";

// 1. Buscamos el producto que llega en la URL (editar_producto.php?id=3)
$id = (int) $_GET["id"];

$sql = "SELECT id_producto, nombre, descripcion, precio, cantidad, fabricante, origen, id_categoria
        FROM productos WHERE id_producto = $id;";
$resultado = mysqli_query($con, $sql);
$producto = mysqli_fetch_array($resultado);

// Si no existe, regresamos al panel
if (!$producto) {
    mysqli_close($con);
    header("Location: admin.php");
    exit();
}

// 2. Categorías para la lista desplegable
$categorias = mysqli_query($con, "SELECT id_categoria, nombre FROM categorias;");
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <?php include "includes/head.php"; ?>
    <title>Editar producto | Good Form</title>
</head>
<body class="d-flex flex-column min-vh-100 bg-nude">
    <?php include "includes/navbar.php"; ?>

    <main class="container px-4 px-lg-5 my-5 flex-grow-1">
        <div class="row justify-content-center">
            <div class="col-md-8">

                <h1 class="fw-bold text-cafe">Editar producto</h1>
                <p class="text-muted mb-4">Cambia los datos y presiona "Guardar cambios".</p>

                <?php if (isset($_GET["error"])) { ?>
                    <div class="alert alert-danger">No se pudo guardar. Revisa que la foto sea una imagen de máximo 2 MB.</div>
                <?php } ?>

                <div class="card border-0 shadow-sm rounded-4">
                    <div class="card-body">
                        <form action="procesar_editar.php" method="post" enctype="multipart/form-data">

                            <input type="hidden" name="id_producto" value="<?php echo $producto["id_producto"]; ?>">

                            <div class="mb-3">
                                <label for="nombre" class="form-label">Nombre:</label>
                                <input type="text" class="form-control" id="nombre" name="nombre"
                                       value="<?php echo htmlspecialchars($producto["nombre"]); ?>" required>
                            </div>

                            <div class="mb-3">
                                <label for="descripcion" class="form-label">Descripción:</label>
                                <textarea class="form-control" id="descripcion" name="descripcion" rows="3" required><?php echo htmlspecialchars($producto["descripcion"]); ?></textarea>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="precio" class="form-label">Precio (MXN):</label>
                                    <input type="number" class="form-control" id="precio" name="precio" step="0.01" min="0"
                                           value="<?php echo $producto["precio"]; ?>" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="cantidad" class="form-label">Cantidad en almacén:</label>
                                    <input type="number" class="form-control" id="cantidad" name="cantidad" min="0"
                                           value="<?php echo $producto["cantidad"]; ?>" required>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="fabricante" class="form-label">Fabricante:</label>
                                    <input type="text" class="form-control" id="fabricante" name="fabricante"
                                           value="<?php echo htmlspecialchars($producto["fabricante"]); ?>" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="origen" class="form-label">Origen:</label>
                                    <input type="text" class="form-control" id="origen" name="origen"
                                           value="<?php echo htmlspecialchars($producto["origen"]); ?>" required>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="id_categoria" class="form-label">Categoría:</label>
                                <select class="form-select" id="id_categoria" name="id_categoria" required>
                                    <?php
                                    while ($cat = mysqli_fetch_array($categorias)) {
                                        // La categoría actual del producto sale ya elegida
                                        if ($cat["id_categoria"] == $producto["id_categoria"]) {
                                            $seleccionada = "selected";
                                        } else {
                                            $seleccionada = "";
                                        }
                                        echo "<option value='" . $cat["id_categoria"] . "' " . $seleccionada . ">" . $cat["nombre"] . "</option>";
                                    }
                                    ?>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Foto actual:</label><br>
                                <img src="foto.php?id=<?php echo $producto["id_producto"]; ?>" width="120" class="rounded border mb-2" alt="">
                                <input type="file" class="form-control" id="foto" name="foto" accept="image/*">
                                <div class="form-text">Déjalo vacío para conservar la foto actual. JPG o PNG, máximo 2 MB.</div>
                            </div>

                            <button type="submit" class="btn btn-rosa">Guardar cambios</button>
                            <a href="admin.php" class="btn btn-link text-rosa">Cancelar</a>
                        </form>
                    </div>
                </div>

            </div>
        </div>
    </main>

    <?php include "includes/footer.php"; ?>
</body>
</html>
<?php mysqli_close($con); ?>