<?php
    include("../conexion.php");

    $cedula_persona = $_GET["cedula_persona"];

    $sql = "SELECT * FROM persona WHERE cedula_persona='$cedula_persona'";
    $result = $conn->query($sql);
    $row = $result->fetch_assoc();

    $query1 = "SELECT * FROM  tipo_persona";

    $result1 = mysqli_query($conn, $query1);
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
</head>
<body>
    <h1>Modificar Persona</h1>

    <form action="actualizarP.php" method="post">
        <label for="cedula_persona">C.I:</label>
        <input type="number" id="cedula_persona" name="cedula_persona" value="<?php echo $row['cedula_persona']; ?>"><br><br>
        <label for="nombre_persona">Nombre:</label>
        <input type="text" id="nombre_persona" name="nombre_persona" value="<?php echo $row['nombre_persona']; ?>"><br><br>
        <label for="apellido_persona">Apellido:</label>
        <input type="text" id="apellido_persona" name="apellido_persona" value="<?php echo $row['apellido_persona']; ?>"><br><br>
        <label for="telefono">Telefono:</label>
        <input type="number" id="telefono" name="telefono" value="<?php echo $row['telefono']; ?>"><br><br>
        <label for="correo_persona">Correo:</label>
        <input type="text" id="correo_persona" name="correo_persona" value="<?php echo $row['correo_persona']; ?>"><br><br>
        <label for="id_tipo_persona">Categoría:</label>
            <select name="id_tipo_persona">
                <?php
                    while ($row1 = mysqli_fetch_assoc($result1)) {
                        echo "<option value='" . $row1['id_tipo_persona'] . "'>" . $row1['rol'] . "</option>";
                    }
                ?></select><br><br>
            <a href="persona.php"><button>Volver</button></a>
        <form action="actualizar.php" method="post">
            <button type="submit" onclick="return confirmar();">Actualizar</button>
            <?php
             /*   if(is_numeric($_POST['cedula_persona'])&&strlen($_POST['cedula_persona'])>0&&strlen($_POST['nombre_persona'])>0&&strlen($_POST['apellido persona'])>0 &&strlen($_POST['telefono'])=11&&filter_var($_POST['correo_persona'], FILTER_VALIDATE_EMAIL)&&$_POST!=NULL){
                    echo "<button type='submit' onclick='return confirmar();'>Actualizar</button>";
                }else{
                    echo "<button>Desactivado</button>";
                } */
            ?>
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
