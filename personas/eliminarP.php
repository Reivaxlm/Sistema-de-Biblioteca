<?php
    include("../conexion.php");
    $cedula_persona = $_GET["cedula_persona"];
    $sql="delete from persona where cedula_persona='".$cedula_persona."'";
    $resultado=mysqli_query($conn, $sql);
    if($resultado) {
    mysqli_query($conn, "ALTER TABLE prestamo AUTO_INCREMENT = 1");
      echo "<script languaje='JavaScript'>
              alert('Los datos se eliminaron correctamente');
              location.assign('persona.php');
              </script>";
        }else{
              echo "<script languaje='JavaScript'>
              alert('Los datos NO se eliminaron');
              location.assign('Prueba.php');
              </script>";
            }
    $conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta charset="UTF-8">
     <link rel="stylesheet" href="../main_style.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;700&display=swap" rel="stylesheet">
    
    <title>Persona</title>
</head>
<body>
    <div id="fixed"></div>
    <!--  <div id="page_container"> </div>-->
        <header>
            <h1>BIBLIOTECA</h1>
            <a class="user" href="">user</a>    
        </header>            

        <div id="button_container">
            <button class="buttons">Inicio</button> 
            <button>libros</button> 
            <button>persona</button> 
            <button>prestamos</button>
            <button>Autores</button>
    <a href="persona.php"><button>Volver</button></a>
</head>
<body>
    
</body>
</html>