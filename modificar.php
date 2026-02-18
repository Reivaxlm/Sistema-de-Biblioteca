<?php
    include("conexion.php");

    $id_prestamo = $_GET["id_prestamo"];

    $sql = "SELECT * FROM prestamo WHERE id_prestamo='$id_prestamo'";
    $result = $conn->query($sql);
    $row = $result->fetch_assoc();

    $conn->close();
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
        <input type="text" id="cedula_persona" name="cedula_persona" value="<?php echo $row['cedula_persona']; ?>"><br><br>
        <label for="codigo_libro">Codigo del libro:</label>
        <input type="text" id="codigo_libro" name="codigo_libro" value="<?php echo $row['codigo_libro']; ?>"><br><br>
        <label for="cedula_usuario">Cedula del usuario:</label>
        <input type="text" id="cedula_usuario" name="cedula_usuario" value="<?php echo $row['cedula_usuario']; ?>"><br><br>
        <label for="fecha_retiro">Fecha del retiro:</label>
        <input type="date" id="fecha_retiro" name="fecha_retiro" value="<?php echo $row['fecha_retiro']; ?>"><br><br>
        <label for="fecha_entrega">Fecha de entrega:</label>
        <input type="date" id="fecha_entrega" name="fecha_entrega" value="<?php echo $row['fecha_entrega']; ?>"><br><br>
        <label for="estatus">Estado:</label>
        <input type="text" id="estatus" name="estatus" value="<?php echo $row['estatus']; ?>"><br><br>
        <button><input type="submit" value="Actualizar" onclick="return confirmar();"></button>
        <a href="Prueba.php"><button>Volver</button></a>
    </form>
    
</body>

<footer>
            <div>
                ©BIBLIOTECA 2023
                siguenos
            </div>
</footer> 
</html>
