<?php
include "includes/conexion.php";

// Número del producto que pide la imagen, por ejemplo foto.php?id=3
$id = (int) $_GET["id"];

$resultado = mysqli_query($con, "SELECT foto, tipo_imagen FROM productos WHERE id_producto = $id");
$producto = mysqli_fetch_assoc($resultado);

// Si no existe ese producto, no mostramos nada
if (!$producto) {
    http_response_code(404);
    exit();
}

// Le decimos al navegador "esto es una imagen JPG/PNG" y mandamos la foto
header("Content-Type: " . $producto["tipo_imagen"]);
echo $producto["foto"];