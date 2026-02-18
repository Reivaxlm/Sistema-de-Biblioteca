<?php include('../conexion.php');
$query = "SELECT * FROM clasificacion";
$query2 = "SELECT * FROM autor";
$query3 = "SELECT * FROM tipo_persona";



$result = mysqli_query($conn, $query);
$result2 = mysqli_query($conn, $query2);
$result3 = mysqli_query($conn, $query3);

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
    
    <title>Agregar Libros</title>
</head>
<body>
    
    <!--  <div id="page_container"> </div>-->
        <?php
            include("../login/cabeza.php");
		    include("../botones.php");
            cabezera();
		    botones();
	    ?>            

        <div id="button_container">
            

            <html>
                <head>
                    <meta charset="utf-8">
                    <title>Agregar Libros</title>
                </head>
            <body>
                <div>
                    <h2>Agregar Libros</h2>
                    <form action="agregar_libro_bd.php" method="POST">

                        <label for="codigo_libro">Codigo:</label>
                        <input type="text" id="codigo_libro" name="codigo_libro" required><br><br>

                        <label for="nombre_libro">Nombre:</label>
                        <input type="text" id="nombre_libro" name="nombre_libro" required><br><br>

                        <label for="ejemplar">Cantidad de Ejemplares:</label>
                        <input type="number" id="ejemplar" name="ejemplar" required><br><br>

                        <label for="id_clasificacion">Clasificacion:</label>
                        <select name="id_clasificacion">
                            <?php
                                while ($row = mysqli_fetch_assoc($result)) {
                                 echo "<option value='" . $row['id_clasificacion'] . "'>" . $row['nombre'] . "</option>";
                                   }
                            ?>
                        </select><br><br>

                        <label for="id_autor">Autor:</label>
                        <select name="id_autor">
                        <?php
                                while ($row = mysqli_fetch_assoc($result2)) {
                                 echo "<option value='" . $row['id_autor'] . "'>" . $row['nombre_autor'] . "</option>";
                                   }
                            ?>
                        </select><br><br>

                        <label for="editorial">Editorial:</label>
                        <input type="text" id="editorial" name="editorial" required><br><br>

                        <label for="edicion">Edicion:</label>
                        <input type="edicion" id="edicion" name="edicion" required><br><br>

                        <label for="ano_publicidad">Año de Publicacion:</label>
                        <input type="date" id="ano_publicidad" name="ano_publicidad" required><br><br>
                        </select><br><br>
                        <input type="submit" value="Agregar">
                        <a href="tabla_libros.php">volver</a>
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
    
    
