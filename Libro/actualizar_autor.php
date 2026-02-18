<?php

include('../conexion.php');

$id_autor = $_POST['id_autor'];
$nombre_autor = $_POST['nombre_autor'];

$sql = "UPDATE autor SET id_autor='$id_autor', nombre_autor='$nombre_autor' WHERE id_autor = '$id_autor'";
$result = mysqli_query($conn, $sql);


if ($result) {
    header("Location: autor.php");
    exit();
} else {
  echo "Error al actualizar: " . mysqli_error($conn);
}

mysqli_close($conn);


?>