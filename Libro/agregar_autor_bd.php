<?php
include('../conexion.php');

if(isset($_POST['id_autor']) && isset($_POST['nombre_autor'])){

    $id_autor = $_POST['id_autor'];
    $nombre_autor = $_POST['nombre_autor'];


    $query = "INSERT INTO autor (id_autor, nombre_autor) VALUES (?, ?)";
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, "ss", $id_autor, $nombre_autor);
    $result = mysqli_stmt_execute($stmt);

    if($result){
        header("Location: autor.php");
        exit();
    }else{
        echo "Error al agregar a el autor: " . mysqli_error($conn);
    }
}
?>