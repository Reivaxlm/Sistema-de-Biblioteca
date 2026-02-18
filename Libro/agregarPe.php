<?php include('../conexion.php');
$query = "SELECT * FROM tipo_persona";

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
                             ?></select><br><br>
                        <input type="submit" value="Agregar">
                        <a href="persona.php">volver</a>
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
    
    
