<?php
session_start();

if (!isset($_SESSION["id_usuario"])) {
    header("Location: login.php");
    exit();
}

include "includes/conexion.php";

$id_usuario = $_SESSION["id_usuario"];

// 1. ¿Hay algún producto donde pida MÁS de lo que hay en el almacén?
$sql = "SELECT carrito.id_carrito
        FROM carrito
        JOIN productos ON carrito.id_producto = productos.id_producto
        WHERE carrito.id_usuario = $id_usuario AND carrito.cantidad > productos.cantidad;";
$resultado = mysqli_query($con, $sql);

if (mysqli_num_rows($resultado) > 0) {
    mysqli_close($con);
    header("Location: carrito.php?sin_existencias=1");
    exit();
}

// 2. Traemos los productos del carrito con su precio actual
$sql = "SELECT carrito.id_producto, carrito.cantidad, productos.precio
        FROM carrito
        JOIN productos ON carrito.id_producto = productos.id_producto
        WHERE carrito.id_usuario = $id_usuario;";
$resultado = mysqli_query($con, $sql);

// Si el carrito está vacío, no hay nada que comprar
if (mysqli_num_rows($resultado) == 0) {
    mysqli_close($con);
    header("Location: carrito.php");
    exit();
}

// 3. Por cada producto: guardarlo en el historial y descontarlo del inventario
while ($item = mysqli_fetch_array($resultado)) {
    $id_producto = $item["id_producto"];
    $cantidad    = $item["cantidad"];
    $precio      = $item["precio"];

    $sql = "INSERT INTO historial_compras (id_usuario, id_producto, cantidad, precio_unitario)
            VALUES ($id_usuario, $id_producto, $cantidad, $precio);";
    mysqli_query($con, $sql);

    $sql = "UPDATE productos SET cantidad = cantidad - $cantidad
            WHERE id_producto = $id_producto;";
    mysqli_query($con, $sql);
}

// 4. Vaciamos el carrito de este usuario
$sql = "DELETE FROM carrito WHERE id_usuario = $id_usuario;";
mysqli_query($con, $sql);

mysqli_close($con);
header("Location: carrito.php?comprado=1");
exit();