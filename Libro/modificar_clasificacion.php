<?php
    include("../conexion.php");

    $id_clasificacion = $_GET["id_clasificacion"];

    $sql = "SELECT * FROM clasificacion WHERE id_clasificacion='$id_clasificacion'";
    $result = $conn->query($sql);
    $row = $result->fetch_assoc();

    $query1 = "SELECT * FROM  clasificacion";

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
    <title>Clasificacion</title>
</head>
<body>
    <div id="fixed"></div>         

        
        <?php
            include("../login/cabeza.php");
		    include("../botones.php");
            cabezera();
		    botones();
        ?>

    <title>Modificar Clasificacion</title>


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


    <h1>Modificar Clasificacion</h1>

    <form action="actualizar_clasificacion.php" method="post">
        <label for="id_clasificacion">Id:</label>
        <input type="text" id="id_clasificacion" name="id_clasificacion" value="<?php echo $row['id_clasificacion']; ?>"><br><br>
        <label for="nombre">Nombre:</label>
        <input type="text" id="nombre" name="nombre" value="<?php echo $row['nombre']; ?>"><br><br>
    
        <a href="clasificacion.php"><button>Volver</button></a>


            <form action="actualizar_clasificacion.php" method="post">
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
