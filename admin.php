<?php
session_start();

// Solo el administrador puede entrar
if (!isset($_SESSION["rol"]) || $_SESSION["rol"] != "admin") {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <?php include "includes/head.php"; ?>
    <title>Administrador | Good Form</title>
</head>
<body class="d-flex flex-column min-vh-100">
    <?php include "includes/navbar.php"; ?>

    <main class="container px-4 px-lg-5 my-5 flex-grow-1">
        <h1 class="fw-bold">Panel de administrador</h1>
        <p class="text-muted">Aquí irá el inventario y el historial de compras.</p>
        <a href="agregar_producto.php" class="btn btn-dark">
    <i class="bi bi-plus-lg"></i> Agregar producto
</a>
    </main>

    <?php include "includes/footer.php"; ?>
</body>
</html>