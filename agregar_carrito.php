<?php
session_start();

// Para tener carrito hay que iniciar sesión
if (!isset($_SESSION["id_usuario"])) {
    header("Location: login.php");
    exit();
}

include "includes/conexion.php";

$id_usuario  = $_SESSION["id_usuario"];
$id_producto = (int) $_POST["id_producto"];

// 1. ¿Este producto ya está en el carrito de este usuario?
$sql = "SELECT cantidad FROM carrito WHERE id_usuario = $id_usuario AND id_producto = $id_producto;";
$resultado = mysqli_query($con, $sql);
$row = mysqli_fetch_array($resultado);

if ($row) {
    // 2a. Sí estaba: le sumamos 1 a la cantidad
    $sql = "UPDATE carrito SET cantidad = cantidad + 1
            WHERE id_usuario = $id_usuario AND id_producto = $id_producto;";
} else {
    // 2b. No estaba: lo agregamos con cantidad 1
    $sql = "INSERT INTO carrito (id_usuario, id_producto, cantidad)
            VALUES ($id_usuario, $id_producto, 1);";
}
mysqli_query($con, $sql);
mysqli_close($con);

// 3. Regresamos al catálogo con el mensaje de "agregado"
header("Location: catalogo.php?agregado=1");
exit();