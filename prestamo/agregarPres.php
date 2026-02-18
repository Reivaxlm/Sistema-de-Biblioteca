<?php include('../conexion.php');
$query1 = "SELECT * FROM persona";
$query2 = "SELECT * FROM libro";
$query3 = "SELECT * FROM usuario";
$query4 = "SELECT * FROM prestamo";

$result1 = mysqli_query($conn, $query1);
$result2 = mysqli_query($conn, $query2);
$result3 = mysqli_query($conn, $query3);
$result4 = mysqli_query($conn, $query4);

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
    
    <title>Prestamo</title>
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
                    <title>Agregar prestamo</title>
                </head>
            <body>
                <div>
                    <h2>Añadir prestamo</h2>
                    <form action="agregar.php" method="POST">
                        <label for="cedula_persona">Cedula de la persona:</label>
                        <select name="cedula_persona">
                             <?php
                                while ($row1 = mysqli_fetch_assoc($result1)) {
                                    $cedula_persona = $row1['cedula_persona'];
                                    $nombre_persona = $row1['nombre_persona'];
                                    echo "<option value='$cedula_persona'>$cedula_persona - $nombre_persona</option>";
                                   }
                                ?></select><br><br>
                        <label for="codigo_libro">Codigo del libro:</label>
                        <select name="codigo_libro">
                        <?php
                             while ($row2 = mysqli_fetch_assoc($result2)) {
                                $codigo_libro = $row2['codigo_libro'];
                                $nombre_libro = $row2['nombre_libro'];
                                echo "<option value='$codigo_libro'>$codigo_libro - $nombre_libro</option>";
                                }
                        ?></select><br><br>
                        <label for="cedula_usuario">Cedula del usuario:</label>
                        <select name="cedula_usuario">
                             <?php
                                while ($row3 = mysqli_fetch_assoc($result3)) {
                                    $cedula_usuario = $row3['cedula_usuario'];
                                    $nombre_usuario = $row3['nombre_usuario'];
                                    echo "<option value='$cedula_usuario'>$cedula_usuario - $nombre_usuario</option>";
                                   }
                                ?></select><br><br>
                        <label for="fecha_retiro">Fecha de retiro:</label>
                        <input type="date" id="fecha_retiro" name="fecha_retiro" required><br><br>
                        <label for="fecha_entrega">Fecha de entrega:</label>
                        <input type="date" id="fecha_entrega" name="fecha_entrega" required><br><br>
                        <label for="estatus">Estado:</label>
                        <select name="estatus">
                                    <?php
                                $estatusValues = array(0, 1); // Array con los valores 0 y 1

                                // Mezclar aleatoriamente los valores
                                shuffle($estatusValues);

                                // Mostrar los valores en el select
                                foreach ($estatusValues as $valor) {
                                    echo "<option value='$valor'>$valor</option>";
                                }
                                ?></select><br><br>
                        <input type="submit" value="Agregar">
                        <a href="Prueba.php">volver</a>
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
    
    
