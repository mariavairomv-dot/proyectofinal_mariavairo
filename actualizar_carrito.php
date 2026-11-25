<?php
session_start();

if (!isset($_SESSION["id_usuario"])) {
    header("Location: login.php");
    exit();
}

include "includes/conexion.php";

$id_usuario = $_SESSION["id_usuario"];
$id_carrito = (int) $_POST["id_carrito"];
$cantidad   = (int) $_POST["cantidad"];

// 1. ¿Cuántas piezas hay en el almacén de este producto?
$sql = "SELECT productos.cantidad AS existencias
        FROM carrito
        JOIN productos ON carrito.id_producto = productos.id_producto
        WHERE carrito.id_carrito = $id_carrito AND carrito.id_usuario = $id_usuario;";
$resultado = mysqli_query($con, $sql);
$row = mysqli_fetch_array($resultado);

// 2. Revisamos la cantidad que pidió
if ($row && $cantidad >= 1 && $cantidad <= $row["existencias"]) {
    $sql = "UPDATE carrito SET cantidad = $cantidad
            WHERE id_carrito = $id_carrito AND id_usuario = $id_usuario;";
    mysqli_query($con, $sql);
    $destino = "carrito.php?actualizado=1";
} else {
    $destino = "carrito.php?sin_existencias=1";
}

mysqli_close($con);
header("Location: $destino");
exit();