<?php
session_start();

// Solo el administrador puede entrar
if (!isset($_SESSION["rol"]) || $_SESSION["rol"] != "admin") {
    header("Location: login.php");
    exit();
}

include "includes/conexion.php";

if (!isset($_POST["id_producto"])) {
    header("Location: admin.php");
    exit();
}

// 1. Datos del formulario
$id_producto  = (int) $_POST["id_producto"];
$nombre       = trim($_POST["nombre"]);
$descripcion  = trim($_POST["descripcion"]);
$precio       = $_POST["precio"];
$cantidad     = $_POST["cantidad"];
$fabricante   = trim($_POST["fabricante"]);
$origen       = trim($_POST["origen"]);
$id_categoria = $_POST["id_categoria"];

$archivo = $_FILES["foto"];
$guardado = false;

// 2. ¿Eligió una foto nueva?
if ($archivo["error"] == 4) {
    // Error 4 = no eligió archivo → actualizamos todo MENOS la foto
    $sql = "UPDATE productos
            SET nombre = ?, descripcion = ?, precio = ?, cantidad = ?, fabricante = ?, origen = ?, id_categoria = ?
            WHERE id_producto = ?";
    $stmt = mysqli_prepare($con, $sql);
    mysqli_stmt_bind_param($stmt, "ssdissii", $nombre, $descripcion, $precio, $cantidad, $fabricante, $origen, $id_categoria, $id_producto);
    $guardado = mysqli_stmt_execute($stmt);

} elseif ($archivo["error"] == 0 && strpos($archivo["type"], "image/") === 0) {
    // Sí eligió una foto y es imagen → actualizamos todo, CON la foto nueva
    $foto = file_get_contents($archivo["tmp_name"]);
    $tipo = $archivo["type"];

    $sql = "UPDATE productos
            SET nombre = ?, descripcion = ?, foto = ?, tipo_imagen = ?, precio = ?, cantidad = ?, fabricante = ?, origen = ?, id_categoria = ?
            WHERE id_producto = ?";
    $stmt = mysqli_prepare($con, $sql);
    mysqli_stmt_bind_param($stmt, "ssssdissii", $nombre, $descripcion, $foto, $tipo, $precio, $cantidad, $fabricante, $origen, $id_categoria, $id_producto);
    $guardado = mysqli_stmt_execute($stmt);
}

mysqli_close($con);

// 3. Si se guardó, al panel. Si no, de regreso al formulario con error
if ($guardado) {
    header("Location: admin.php?editado=1");
} else {
    header("Location: editar_producto.php?id=$id_producto&error=1");
}
exit();