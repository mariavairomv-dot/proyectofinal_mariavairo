<?php
session_start();

// Solo el administrador puede entrar
if (!isset($_SESSION["rol"]) || $_SESSION["rol"] != "admin") {
    header("Location: login.php");
    exit();
}

include "includes/conexion.php";

// Traemos las categorías para la lista desplegable
$categorias = mysqli_query($con, "SELECT id_categoria, nombre FROM categorias;");
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <?php include "includes/head.php"; ?>
    <title>Agregar producto | Good Form</title>
</head>
<body class="d-flex flex-column min-vh-100 bg-nude">
    <?php include "includes/navbar.php"; ?>

    <main class="container px-4 px-lg-5 my-5 flex-grow-1">
        <div class="row justify-content-center">
            <div class="col-md-8">

                <h1 class="fw-bold text-cafe">Agregar producto</h1>
                <p class="text-muted mb-4">Llena los datos del producto nuevo.</p>

                <div class="card border-0 shadow-sm rounded-4">
                    <div class="card-body">
                        <form action="procesar_producto.php" method="post" enctype="multipart/form-data">

                            <div class="mb-3">
                                <label for="nombre" class="form-label">Nombre:</label>
                                <input type="text" class="form-control" id="nombre" name="nombre" placeholder="Ej. Mat de Pilates rosa 6 mm" required>
                            </div>

                            <div class="mb-3">
                                <label for="descripcion" class="form-label">Descripción:</label>
                                <textarea class="form-control" id="descripcion" name="descripcion" rows="3" required></textarea>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="precio" class="form-label">Precio (MXN):</label>
                                    <input type="number" class="form-control" id="precio" name="precio" step="0.01" min="0" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="cantidad" class="form-label">Cantidad en almacén:</label>
                                    <input type="number" class="form-control" id="cantidad" name="cantidad" min="0" required>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="fabricante" class="form-label">Fabricante:</label>
                                    <input type="text" class="form-control" id="fabricante" name="fabricante" placeholder="Ej. Good Form" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="origen" class="form-label">Origen:</label>
                                    <input type="text" class="form-control" id="origen" name="origen" placeholder="Ej. México" required>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="id_categoria" class="form-label">Categoría:</label>
                                <select class="form-select" id="id_categoria" name="id_categoria" required>
                                    <?php
                                    while ($cat = mysqli_fetch_array($categorias)) {
                                        echo "<option value='" . $cat["id_categoria"] . "'>" . $cat["nombre"] . "</option>";
                                    }
                                    ?>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label for="foto" class="form-label">Foto:</label>
                                <input type="file" class="form-control" id="foto" name="foto" accept="image/*" required>
                                <div class="form-text">JPG o PNG, máximo 2 MB.</div>
                            </div>

                            <button type="submit" class="btn btn-rosa">Guardar producto</button>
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