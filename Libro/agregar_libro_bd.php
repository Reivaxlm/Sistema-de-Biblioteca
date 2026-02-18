<?php
include('../conexion.php');

if(isset($_POST['codigo_libro']) && isset($_POST['nombre_libro']) && isset($_POST['ejemplar']) && isset($_POST['id_clasificacion']) && 
   isset($_POST['id_autor']) && isset($_POST['editorial']) && isset($_POST['edicion'])&& isset($_POST['ano_publicidad'])){

    $codigo_libro = $_POST['codigo_libro'];
    $nombre_libro = $_POST['nombre_libro'];
    $n_ejemplar = $_POST['ejemplar'];
    $id_clasificacion = $_POST['id_clasificacion'];
    $id_autor = $_POST['id_autor'];
    $Editorial = $_POST['editorial'];
    $edicion = $_POST['edicion'];
    $publicacion = $_POST['ano_publicidad'];


        $query = "INSERT INTO `libro`(`codigo_libro`, `nombre_libro`, `id_clasificacion`, `Editorial`, `edicion`, `ano_publicidad`) VALUES (?, ?, ?, ?, ?, ?)";
        $stmt = mysqli_prepare($conn, $query);
        mysqli_stmt_bind_param($stmt, "ssssss", $codigo_libro, $nombre_libro, $id_clasificacion,  $Editorial, $edicion, $publicacion);
        $result = mysqli_stmt_execute($stmt);

        $query3 = "INSERT INTO `ejemplar`(`codigo_libro`, `n_ejemplar`) VALUES (?, ?)";
        $stmt3 = mysqli_prepare($conn, $query3);
        mysqli_stmt_bind_param($stmt3, "ss", $codigo_libro, $n_ejemplar);
        $result3 = mysqli_stmt_execute($stmt3);

        $query2 = "INSERT INTO `autor_libro`(`codigo_libro`, `id_autor`) VALUES (?, ?)";
        $stmt2 = mysqli_prepare($conn, $query2);
        mysqli_stmt_bind_param($stmt2, "ss", $codigo_libro, $id_autor);
        $result2 = mysqli_stmt_execute($stmt2);
    
        if($result && $result2 && $result3){
            header("Location: tabla_libros.php");
            exit();
        }else{
            echo "Error al agregar el Libro: " . mysqli_error($conn);
        }
   
}
    
?>