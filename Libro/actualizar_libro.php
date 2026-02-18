<?php

include('../conexion.php');

$codigo_libro = $_POST['codigo_libro'];
$nombre_libro = $_POST['nombre_libro'];
$id_clasificacion  = $_POST['id_clasificacion'];
$n_ejemplar = $_POST['n_ejemplar'];
$autor = $_POST['id_autor'];
$editorial = $_POST['editorial'];
$edicion = $_POST['edicion'];
$publicacion = $_POST['publicacion'];

$sql = "UPDATE libro SET codigo_libro='$codigo_libro', nombre_libro='$nombre_libro', id_clasificacion='$id_clasificacion',
 editorial='$editorial', edicion='$edicion', ano_publicidad='$publicacion' WHERE codigo_libro='$codigo_libro'";
$result = mysqli_query($conn, $sql);

$sql2 = "UPDATE autor_libro SET id_autor= '$autor' WHERE codigo_libro='$codigo_libro'";
$result2 = mysqli_query($conn, $sql2);

$sql3 = "UPDATE ejemplar SET n_ejemplar= '$n_ejemplar' WHERE codigo_libro='$codigo_libro'";
$result3 = mysqli_query($conn, $sql3);


if ($result) {
    header("Location: tabla_libros.php");
    exit();
} else {
  echo "Error al actualizar: " . mysqli_error($conn);
}

mysqli_close($conn);


?>