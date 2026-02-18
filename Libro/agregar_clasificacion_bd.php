<?php
include('../conexion.php');

if(isset($_POST['id_clasificacion']) && isset($_POST['nombre'])){

    $id_clasificacion = $_POST['id_clasificacion'];
    $nombre = $_POST['nombre'];


    $query = "INSERT INTO clasificacion (id_clasificacion, nombre) VALUES (?, ?)";
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, "ss", $id_clasificacion, $nombre);
    $result = mysqli_stmt_execute($stmt);

    if($result){
        header("Location: clasificacion.php");
        exit();
    }else{
        echo "Error al agregar a la clasificacion: " . mysqli_error($conn);
    }
}
?>