<?php
    include("../conexion.php");

    $id_prestamo = $_GET["id_prestamo"];

    $sql = "SELECT * FROM prestamo WHERE id_prestamo='$id_prestamo'";
    $result = $conn->query($sql);
    $row = $result->fetch_assoc();

    $query1 = "SELECT * FROM persona";
    $query2 = "SELECT * FROM libro";
    $query3 = "SELECT * FROM usuario";

    $result1 = mysqli_query($conn, $query1);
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

    <title>Modificar Prestamo</title>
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
</head>
<body>
    <h1>Modificar Prestamo</h1>

    <form action="actualizar.php" method="post">
        <input type="hidden" name="id_prestamo" value="<?php echo $row['id_prestamo']; ?>">
        <label for="cedula_persona">Cedula de la persona:</label>
        <select name="cedula_persona">
                             <?php
                                while ($row = mysqli_fetch_assoc($result1)) {
                                    $cedula_persona = $row['cedula_persona'];
                                    $nombre_persona = $row['nombre_persona'];
                                    echo "<option value='$cedula_persona'>$cedula_persona - $nombre_persona</option>";
                                   }
                                ?></select><br><br>
                        <label for="codigo_libro">Codigo del libro:</label>
                        <select name="codigo_libro">
                        <?php
                             while ($row = mysqli_fetch_assoc($result2)) {
                                $codigo_libro = $row['codigo_libro'];
                                $nombre_libro = $row['nombre_libro'];
                                echo "<option value='$codigo_libro'>$codigo_libro - $nombre_libro</option>";
                                }
                        ?></select><br><br>
                        <label for="cedula_usuario">Cedula del usuario:</label>
                        <select name="cedula_usuario">
                             <?php
                                while ($row = mysqli_fetch_assoc($result3)) {
                                    $cedula_usuario = $row['cedula_usuario'];
                                    $nombre_usuario = $row['nombre_usuario'];
                                    echo "<option value='$cedula_usuario'>$cedula_usuario - $nombre_usuario</option>";
                                   }
                                ?></select><br><br>
        <label for="fecha_retiro">Fecha del retiro:</label>
        <input type="date" id="fecha_retiro" name="fecha_retiro" value="<?php echo $row['fecha_retiro']; ?>"><br><br>
        <label for="fecha_entrega">Fecha de entrega:</label>
        <input type="date" id="fecha_entrega" name="fecha_entrega" value="<?php echo $row['fecha_entrega']; ?>"><br><br>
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
        <button type="submit" onclick="return confirmar();">Actualizar</button>  
        <a href="Prueba.php">Volver</a>
    </form>
    
</body>
            <?php
                mysqli_close($conn);
            ?>
<footer>
            <div>
                ©BIBLIOTECA 2023
                siguenos
            </div>
</footer> 
</html>
