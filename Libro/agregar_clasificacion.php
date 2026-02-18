<?php include('../conexion.php');
$query = "SELECT * FROM clasificacion";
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
    
     <?php
            include("../login/cabeza.php");
		        include("../botones.php");
            cabezera();
		        botones();
        ?>

            <html>
                <head>
                    <meta charset="utf-8">
                    <title>Agregar Clasificacion</title>
                </head>
            <body>
                <div>
                    <h2>Añadir Clasificacion</h2>
                    <form action="agregar_clasificacion_bd.php" method="POST">
                        <label for="id_clasificacion">Id:</label>
                        <input type="number" id="id_clasificacion" name="id_clasificacion" required><br><br>
                        <label for="nombre">Nombre:</label>
                        <input type="text" id="nombre" name="nombre" required><br><br>
                       
        
                            <?php
                              
                         /*     while ($row = mysqli_fetch_assoc($result)) {
                                 echo "<option value='" . $row['id_clasificacion'] . "'>" . $row['rol'] . "</option>";
                                   } 
                             */
                            ?>
                        </select><br><br>

                <?php


    $errors = [];
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        
      
        // Validar id
        if (empty($_POST['id_clasificacion'])&&empty($_POST['id_clasificacion'])>0) {
          $errors[] = "El campo id es obligatorio";
        }
      
      // Validar el nombre
        if (strlen($_POST['nombre'])>0) {
          $errors[] = "El campo nombre es obligatorio";
        }
      
       // Si no hay errores
       if (empty($errors)) {
        $id_clasificacion = $_POST['id_clasificacion'];
        $nombre = $_POST['nombre'];
        
      } else {
        // Si hay errores, mostrarlos
        foreach ($errors as $error) {
          echo $error . "<br>";
        }
      }
    }

?>

 <input type='submit' value='Agregar'>

       <a href="../Libro/clasificacion.php">volver</a>
        
</form>
                </div>
            </body>
            </html>
        <?php
            mysqli_close($conn);
        ?>
<footer>
    <div>
        ©BIBLIOTECA 2023
        siguenos
    </div>
</footer>