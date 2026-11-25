<?php
session_start();

if (!isset($_SESSION["id_usuario"])) {
    header("Location: login.php");
    exit();
}

include "includes/conexion.php";

$id_usuario = $_SESSION["id_usuario"];
$id_carrito = (int) $_POST["id_carrito"];

// Borramos ese renglón, solo si es del carrito de este usuario
$sql = "DELETE FROM carrito WHERE id_carrito = $id_carrito AND id_usuario = $id_usuario;";
mysqli_query($con, $sql);

mysqli_close($con);
header("Location: carrito.php?eliminado=1");
exit();