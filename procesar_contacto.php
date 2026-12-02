<?php
include "includes/conexion.php";

// Si abren el archivo sin llenar el formulario, los regresamos
if (!isset($_POST["nombre"])) {
    header("Location: contacto.php");
    exit();
}

// 1. Datos del formulario, limpios
$nombre  = mysqli_real_escape_string($con, trim($_POST["nombre"]));
$correo  = mysqli_real_escape_string($con, trim($_POST["correo"]));
$mensaje = mysqli_real_escape_string($con, trim($_POST["mensaje"]));

// 2. Guardamos el mensaje
$sql = "INSERT INTO mensajes (nombre, correo, mensaje) VALUES ('$nombre', '$correo', '$mensaje');";
mysqli_query($con, $sql);

mysqli_close($con);
header("Location: contacto.php?enviado=1");
exit();