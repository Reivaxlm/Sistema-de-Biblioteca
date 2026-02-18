<?php

include('../conexion.php');

$id_clasificacion = $_POST['id_clasificacion'];
$nombre = $_POST['nombre'];

$sql = "UPDATE clasificacion SET id_clasificacion='$id_clasificacion', nombre='$nombre' WHERE id_clasificacion= '$id_clasificacion'";
$result = mysqli_query($conn, $sql);


if ($result) {
    header("Location: clasificacion.php");
    exit();
} else {
  echo "Error al actualizar: " . mysqli_error($conn);
}

mysqli_close($conn);


?>