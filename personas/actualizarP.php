<?php

include('../conexion.php');

$cedula_persona = $_POST['cedula_persona'];
$nombre_persona = $_POST['nombre_persona'];
$apellido_persona  = $_POST['apellido_persona'];
$telefono = $_POST['telefono'];
$correo_persona = $_POST['correo_persona'];
$id_tipo_persona = $_POST['id_tipo_persona'];

$sql = "UPDATE persona SET nombre_persona='$nombre_persona', apellido_persona='$apellido_persona', telefono='$telefono',
 correo_persona='$correo_persona', id_tipo_persona='$id_tipo_persona' WHERE cedula_persona='$cedula_persona'";
$result = mysqli_query($conn, $sql);


if ($result) {
    header("Location: persona.php");
    exit();
} else {
  echo "Error al actualizar: " . mysqli_error($conn);
}

mysqli_close($conn);


?>