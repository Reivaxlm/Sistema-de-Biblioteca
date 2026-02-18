<?php
include('../conexion.php');

if(isset($_POST['cedula_persona']) && isset($_POST['nombre_persona']) && isset($_POST['apellido_persona']) && 
   isset($_POST['telefono']) && isset($_POST['correo_persona']) && isset($_POST['id_tipo_persona'])){

    $cedula_persona = $_POST['cedula_persona'];
    $nombre_persona = $_POST['nombre_persona'];
    $apellido_persona = $_POST['apellido_persona'];
    $telefono = $_POST['telefono'];
    $correo_persona = $_POST['correo_persona'];
    $id_tipo_persona = $_POST['id_tipo_persona'];


    $query = "INSERT INTO persona (cedula_persona, nombre_persona, apellido_persona, telefono, correo_persona, id_tipo_persona) VALUES (?, ?, ?, ?, ?, ?)";
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, "ssssss", $cedula_persona, $nombre_persona, $apellido_persona, $telefono, $correo_persona, $id_tipo_persona);
    $result = mysqli_stmt_execute($stmt);

    if($result){
        header("Location: ../personas/persona.php");
        exit();
    }else{
        echo "Error al agregar a la persona: " . mysqli_error($conn);
    }
}
?>