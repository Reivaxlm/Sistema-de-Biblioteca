<?php
    include("../conexion.php");

    $codigo_libro = $_GET["codigo_libro"];

    $colon = "SELECT * FROM Libro WHERE codigo_libro = '$codigo_libro'";

    $result = $conn->query($colon);
    $row = $result->fetch_assoc();

    $query2 = "SELECT * FROM  autor";
    $result2 = mysqli_query($conn, $query2);


    $query3 = "SELECT * FROM  clasificacion";
    $result3 = mysqli_query($conn, $query3);

    $query4 = "SELECT * FROM  ejemplar";
    $result4 = mysqli_query($conn, $query4);
    $row4 = mysqli_fetch_assoc($result4)
?>




<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta charset="UTF-8">

    <link rel="stylesheet" href="../main_style.css">
    <link rel="stylesheet" href="../Style_botones.css">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;700&display=swap" rel="stylesheet">
    <title>Modificar</title>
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

    <title>Modificar Persona</title>


    <script>
  
        function confirmar() {
    
        var respuesta = confirm("¿Estás seguro que quieres actualizar?");
    
        if (respuesta == true) {
            return true;
        }
            else {
                return false;
            }
        }
    </script>


    <h1>Modificar libro</h1>

    <form action="actualizar_libro.php" method="post">
        <label for="codigo_libro">Codigo:</label>
        <input type="text" id="codigo_libro" name="codigo_libro" value="<?php echo $row['codigo_libro']; ?>"><br><br>
        <label for="nombre_libro">Nombre:</label>
        <input type="text" id="nombre_libro" name="nombre_libro" value="<?php echo $row['nombre_libro']; ?>"><br><br>



        <label for="n_ejemplar">Ejemplares:</label>
        <input type="text" id="n_ejemplar" name="n_ejemplar" value="<?php echo $row4['n_ejemplar']; ?>"><br><br>

        
        <label for="id_clasificacion">Clasificacion:</label>
        <select name="id_clasificacion">
                <?php
                    while ($row3 = mysqli_fetch_assoc($result3)) {
                        echo "<option value='" . $row3['id_clasificacion'] . "'>" . $row3['nombre'] . "</option>";
                    }
                ?>
        </select><br><br>

        <label for="id_autor">autor:</label> 
        <select name="id_autor">
            <?php
                while ($row2 = mysqli_fetch_assoc($result2)) {
                    echo "<option value='" . $row2['id_autor'] . "'>" . $row2['nombre_autor'] . "</option>";
                }
            ?>
        </select><br><br>


        <label for="editorial">Editorial:</label>
        <input type="text" id="editorial" name="editorial" value="<?php echo $row['Editorial']; ?>"><br><br>
        <label for="edicion">Edicion:</label>
        <input type="text" id="edicion" name="edicion" value="<?php echo $row['edicion']; ?>"><br><br>
        <label for="publicacion">Publicacion:</label>
        <input type="date" id="publicacion" name="publicacion" value="<?php echo $row['ano_publicidad']; ?>"><br><br>

            <a href="tabla_libro.php"><button>Volver</button></a>
        <form action="actualizar_libro.php" method="post">
            <button type="submit" onclick="return confirmar();">Actualizar</button>
        </form>
        
    </form>
    <?php
        mysqli_close($conn);
    ?>
</body>

<footer>
            <div>
                ©BIBLIOTECA 2023
                siguenos
            </div>
</footer> 
</html>
