<?php include('../conexion.php');
$query = "SELECT * FROM autor";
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
    
    <title>Autor</title>
</head>
<body>
    <div id="fixed"></div>
  
  <?php
        include("../login/cabeza.php");
		    include("../botones.php");
        cabezera();
		    botones();
        ?>

            <html>
                <head>
                    <meta charset="utf-8">
                    <title>Agregar Autor</title>
                </head>
            <body>
                <div>
                    <h2>Añadir Autor</h2>
                    <form action="agregar_autor_bd.php" method="POST">
                        <label for="id_autor">Id:</label>
                        <input type="number" id="id_autor" name="id_autor" required><br><br>
                        <label for="nombre_autor">Nombre:</label>
                        <input type="text" id="nombre_autor" name="nombre_autor" required><br><br>
                       
        
                            <?php
                              
                         /*     while ($row = mysqli_fetch_assoc($result)) {
                                 echo "<option value='" . $row['id_autor'] . "'>" . $row['rol'] . "</option>";
                                   } 
                             */
                            ?>
                        </select><br><br>

                <?php


    $errors = [];
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        
      
        // Validar id
        if (empty($_POST['id_autor'])&&empty($_POST['id_autor'])>0) {
          $errors[] = "El campo id es obligatorio";
        }
      
      // Validar el nombre
        if (strlen($_POST['nombre_autor'])>0) {
          $errors[] = "El campo nombre es obligatorio";
        }
      
       // Si no hay errores
       if (empty($errors)) {
        $id_autor = $_POST['id_autor'];
        $nombre_autor = $_POST['nombre_autor'];
        
      } else {
        // Si hay errores, mostrarlos
        foreach ($errors as $error) {
          echo $error . "<br>";
        }
      }
    }

?>

 <input type='submit' value='Agregar'>

       <a href="../Libro/autor.php">volver</a>
        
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