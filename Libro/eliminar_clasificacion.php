<?php
    include("C:/xampp/htdocs/PROYECTO_UNI2/conexion.php");

    $id_clasificacion = $_GET["id_clasificacion"];

    $sql="DELETE FROM clasificacion WHERE id_clasificacion='".$id_clasificacion."'";
    $resultado=mysqli_query($conn, $sql);


    if($resultado) {
    mysqli_query($conn, "ALTER TABLE clasificacion AUTO_INCREMENT = 1");
      echo "<script languaje='JavaScript'>
              alert('Los datos se eliminaron correctamente');
              location.assign('clasificacion.php');
              </script>";
        }else{
              echo "<script languaje='JavaScript'>
              alert('Los datos NO se eliminaron');
              location.assign('clasificacion.php');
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
    
    <title>Clasificacion</title>
</head>
<body>
    <div id="fixed"></div>
    <!--  <div id="page_container"> </div>-->          

        <?php
        include("../login/cabeza.php");
		include("../botones.php");
        cabezera();
		botones();
	?>
    <a href="clasificacion.php"><button>Volver</button></a>
</head>
<body>
    
</body>
</html>