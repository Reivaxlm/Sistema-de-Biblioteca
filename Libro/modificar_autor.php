<?php
    include("../conexion.php");

    $id_autor = $_GET["id_autor"];

    $sql = "SELECT * FROM autor WHERE id_autor='$id_autor'";
    $result = $conn->query($sql);
    $row = $result->fetch_assoc();

    $query1 = "SELECT * FROM  autor";

    $result1 = mysqli_query($conn, $query1);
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

    <title>Modificar Autor</title>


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


    <h1>Modificar autor</h1>

    <form action="../Libro/actualizar_autor.php" method="post">
        <label for="id_autor">Id:</label>
        <input type="text" id="id_autor" name="id_autor" value="<?php echo $row['id_autor']; ?>"><br><br>
        <label for="nombre_autor">Nombre:</label>
        <input type="select" id="nombre_autor" name="nombre_autor" value="<?php echo $row['nombre_autor']; ?>"><br><br>
        <br><br>
        


            <a href="autor.php"><button>Volver</button></a>
        <form action="actualizar_autor.php" method="post">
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
