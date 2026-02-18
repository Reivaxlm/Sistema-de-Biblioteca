<?php include('../conexion.php');
$query = "SELECT * FROM tipo_persona";
$query_cedula="SELECT cedula_persona from persona";



$result = mysqli_query($conn, $query);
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
    <?php
          include("../login/cabeza.php");
		      include("../botones.php");
          cabezera();
		      botones();
        ?>

            <html>
                <head>
                    <meta charset="utf-8">
                    <title>Agregar Persona</title>
                </head>
            <body>
                <div>
                    <h2>Añadir Personas</h2>
                    <form action="agregarP.php" method="POST">
                        <label for="cedula_persona">C.I:</label>
                        <input type="number" id="cedula_persona" name="cedula_persona" required><br><br>
                        <label for="nombre_persona">Nombre:</label>
                        <input type="text" id="nombre_persona" name="nombre_persona" required><br><br>
                        <label for="apellido_persona">Apellido:</label>
                        <input type="text" id="apellido_persona" name="apellido_persona" required><br><br>
                        <label for="telefono">Telefono:</label>
                        <input type="number" id="telefono" name="telefono" required><br><br>
                        <label for="correo_persona">Correo:</label>
                        <input type="text" id="correo_persona" name="correo_persona" required><br><br>
                        <label for="id_tipo_persona">Categoría:</label>
                        <select name="id_tipo_persona">
                            <?php
                                while ($row = mysqli_fetch_assoc($result)) {
                                 echo "<option value='" . $row['id_tipo_persona'] . "'>" . $row['rol'] . "</option>";
                                   }
                             
                            ?>
                        </select><br><br>

                        <?php


                       /*if(is_numeric($_POST['cedula_persona']) && strlen($_POST['cedula_persona'])>0 && strlen($_POST['nombre_persona'])>0 && strlen($_POST['apellido persona'])>0 &&strlen($_POST['telefono'])==11 && filter_var($_POST['correo_persona'], FILTER_VALIDATE_EMAIL)){
                                echo "<input type='submit' value='Agregar'>";
                            }
                            else{
                                echo "<input  value='Desactivado'>";
                        }*/


                        


    $errors = [];
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        
      
        // Validar la cedula
        if (is_numeric($_POST['cedula_persona'])&&strlen($_POST['cedula_persona'])>0) {
          $errors[] = "El campo cedula es obligatorio";
        }
      
      // Validar el nombre
        if (strlen($_POST['nombre_persona'])>0) {
          $errors[] = "El campo nombre es obligatorio";
        }
        
      // Validar el apellido
      if (strlen($_POST['apellido_persona'])>0) {
          $errors[] = "El campo apellido es obligatorio";
        }
      
      // Validar el telefono
      if (empty($_POST['telefono'])&&strlen($_POST['telefono'])<11||strlen($_POST['telefono'])>11) {
          $errors[] = "El campo telefono es obligatorio";
        }

        // Validar el correo
        if (filter_var($_POST['correo_persona'])) {
          $errors[] = "El campo correo es obligatorio";
        } elseif (!filter_var($_POST['correo_persona'], FILTER_VALIDATE_EMAIL)) {
          $errors[] = "El formato del correo es inválido";
        }
      
       // Si no hay errores
       if (empty($errors)) {
        $cedula_persona = $_POST['cedula_persona'];
        $nombre_persona = $_POST['nombre_persona'];
        $apellido_persona = $_POST['apellido_persona'];
        $telefono = $_POST['telefono'];
        $correo_persona = $_POST['correo_persona'];
        
      } else {
        // Si hay errores, mostrarlos
        foreach ($errors as $error) {
          echo $error . "<br>";
        }
      }
    }

?>

 <input type='submit' value='Agregar'>

<!--
<input type='submit' class="agregar_eleme" disabled value='Agregar'>
-->

       <a href="../personas/persona.php">volver</a>
        
</form>

<!-- <button  onclick="validar();"  value='confirmar'>confirmar</button> -->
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
<!--
<script type="text/javascript">
  	function agregar() {
        document.getElementsByClassName("agregar_elem").disabled = false;
    }
		
		
</script>
-->


    
    
