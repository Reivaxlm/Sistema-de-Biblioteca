<?php

include ('../conexion.php');

$id_prestamo = $_POST['id_prestamo'];
$cedula_persona = $_POST['cedula_persona'];
$codigo_libro  = $_POST['codigo_libro'];
$cedula_usuario = $_POST['cedula_usuario'];
$fecha_retiro = $_POST['fecha_retiro'];
$fecha_entrega = $_POST['fecha_entrega'];
$estatus = $_POST['estatus'];

$sql = "UPDATE prestamo SET cedula_persona='$cedula_persona', codigo_libro='$codigo_libro', cedula_usuario='$cedula_usuario',
 fecha_retiro='$fecha_retiro', fecha_entrega='$fecha_entrega', estatus='$estatus' WHERE id_prestamo='$id_prestamo'";
$result = mysqli_query($conn, $sql);


if ($result) {
    header("Location: tabla_prestamo.php");
    exit();
} else {
    die("Error al actualizar: " . mysqli_error($conn));
}

mysqli_close($conn);


?>