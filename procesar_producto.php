<?php
session_start();

// Solo el administrador puede entrar
if (!isset($_SESSION["rol"]) || $_SESSION["rol"] != "admin") {
    header("Location: login.php");
    exit();
}

include "includes/conexion.php";

// Si abren el archivo sin llenar el formulario, los regresamos
if (!isset($_POST["nombre"])) {
    header("Location: agregar_producto.php");
    exit();
}

// 1. Datos del formulario
$nombre       = trim($_POST["nombre"]);
$descripcion  = trim($_POST["descripcion"]);
$precio       = $_POST["precio"];
$cantidad     = $_POST["cantidad"];
$fabricante   = trim($_POST["fabricante"]);
$origen       = trim($_POST["origen"]);
$id_categoria = $_POST["id_categoria"];

// 2. Datos de la foto (igual que en la Práctica 11)
$archivo = $_FILES["foto"];

if ($archivo["error"] != 0) {
    $mensaje = "<div class='alert alert-danger'>No se pudo subir la foto (máximo 2 MB).</div>";
} elseif (strpos($archivo["type"], "image/") !== 0) {
    $mensaje = "<div class='alert alert-danger'>El archivo debe ser una imagen.</div>";
} else {
    $foto = file_get_contents($archivo["tmp_name"]);
    $tipo = $archivo["type"];

    // 3. Guardamos el producto con una consulta preparada
    $sql = "INSERT INTO productos (nombre, descripcion, foto, tipo_imagen, precio, cantidad, fabricante, origen, id_categoria)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
    $stmt = mysqli_prepare($con, $sql);
    mysqli_stmt_bind_param($stmt, "ssssdissi", $nombre, $descripcion, $foto, $tipo, $precio, $cantidad, $fabricante, $origen, $id_categoria);

    if (mysqli_stmt_execute($stmt)) {
        $mensaje = "<div class='alert alert-success'>¡Producto <strong>" . htmlspecialchars($nombre) . "</strong> guardado correctamente!</div>";
    } else {
        $mensaje = "<div class='alert alert-danger'>Error al guardar: " . mysqli_error($con) . "</div>";
    }
}

mysqli_close($con);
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
                <h1 class="fw-bold text-cafe mb-4">Agregar producto</h1>
                <?php echo $mensaje; ?>
                <a href="agregar_producto.php" class="btn btn-rosa">Agregar otro</a>
                <a href="admin.php" class="btn btn-link text-rosa">Volver al panel</a>
            </div>
        </div>
    </main>

    <?php include "includes/footer.php"; ?>
</body>
</html>