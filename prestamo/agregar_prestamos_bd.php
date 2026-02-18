<?php
include('../conexion.php');

if(isset($_POST['cedula_persona']) && isset($_POST['codigo_libro']) && isset($_POST['cedula_usuario']) && 
   isset($_POST['fecha_retiro']) && isset($_POST['fecha_entrega']) && isset($_POST['estatus'])){

    $cedula_persona = $_POST['cedula_persona'];
    $codigo_libro = $_POST['codigo_libro'];
    $cedula_usuario = $_POST['cedula_usuario'];
    $fecha_retiro = $_POST['fecha_retiro'];
    $fecha_entrega = $_POST['fecha_entrega'];
    $estatus = $_POST['estatus'];

    if($codigo_libro == $codigo_libro){
        $query = "INSERT INTO prestamo (cedula_persona, codigo_libro, cedula_usuario, fecha_retiro, fecha_entrega, estatus) VALUES (?, ?, ?, ?, ?, ?)";
        $stmt = mysqli_prepare($conn, $query);
        mysqli_stmt_bind_param($stmt, "ssssss", $cedula_persona, $codigo_libro, $cedula_usuario, $fecha_retiro, $fecha_entrega, $estatus);
        $result = mysqli_stmt_execute($stmt);

        

        if($result){
            header("Location: tabla_prestamo.php");
            exit();
        }else{
            echo "Error al agregar el préstamo";
        }
    }else{
        echo "El código del libro no existe";
    }
}
?>