<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta charset="UTF-8">
     <link rel="stylesheet" href="../main_style.css">
	<link rel="stylesheet" href="prueba.css">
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
			<a href="../Login/inicio.php"><button>Inicio</button></a> 
            <button>libros</button> 
            <a href="../personas/persona.php"><button>persona</button></a> 
            <a href="Prueba.php"><button>prestamos</button></a> 
            <button>Autores</button>

        </div>
                <!-- ACA VA EL CODIGO PHP  -->
				<br>
				<table class="table">
		<tr>
		<a href="agregarPres.php"><button>Añadir nuevo prestamo</button></a>
		<form action="" method="post">
		<label for="search">Buscar Codigo del libro: </label>
		<input type="text" id="search" name="search">
		<input type="submit" value="Buscar">
		</form>
			<th>ID <a href="?orderby=id_prestamo_asc" width = 200px>&#9650;</a><a href="?orderby=id_prestamo_desc">&#9660;</a></th>
			<th>C.I de la persona<a href="?orderby=cedula_persona_asc">&#9650;</a><a href="?orderby=id_prestamo_desc">&#9660;</a></th>
			<th>Coidgo del libro<a href="?orderby=codigo_libro_asc">&#9650;</a><a href="?orderby=id_prestamo_desc">&#9660;</a></th>
			<th>C.I del usuario<a href="?orderby=cedula_usuario_asc">&#9650;</a><a href="?orderby=id_prestamo_desc">&#9660;</a></th>
			<th>Fecha de entrega<a href="?orderby=fecha_retiro_asc">&#9650;</a><a href="?orderby=id_prestamo_desc">&#9660;</a></th>
			<th>Fecha de retiro<a href="?orderby=fecha_entrega_asc">&#9650;</a><a href="?orderby=id_prestamo_desc">&#9660;</a></th>
			<th>Estados<a href="?orderby=estatus_asc">&#9650;</a><a href="?orderby=id_prestamo_desc">&#9660;</a></th>
			<th>Acciones</th>
		</tr>

		<?php
			include("../conexion.php");

			$sql = "SELECT * FROM prestamo";

			if(!empty($_POST["search"])) {
				$sql .= " WHERE codigo_libro LIKE '%" . $_POST["search"] . "%'";
			}elseif($codigo_libro = ""){
				echo 'No se encontraron resultados';
			}

			if (isset($_GET['orderby'])) {
				if ($_GET['orderby'] == 'id_prestamo_asc') {
					$sql .= " ORDER BY id_prestamo ASC";
				} elseif ($_GET['orderby'] == 'id_prestamo_desc') {
					$sql .= " ORDER BY id_prestamo DESC";
				} elseif ($_GET['orderby'] == 'cedula_persona_asc') {
					$sql .= " ORDER BY cedula_persona ASC";
				} elseif ($_GET['orderby'] == 'cedula_persona_desc') {
					$sql .= " ORDER BY cedula_persona DESC";
				} elseif ($_GET['orderby'] == 'codigo_libro_asc') {
					$sql .= " ORDER BY codigo_libro ASC";
				} elseif ($_GET['orderby'] == 'codigo_libro_desc') {
					$sql .= " ORDER BY codigo_libro DESC";
				} elseif ($_GET['orderby'] == 'cedula_usuario_asc') {
					$sql .= " ORDER BY cedula_usuario ASC";
				} elseif ($_GET['orderby'] == 'cedula_usuario_desc') {
					$sql .= " ORDER BY cedula_usuario DESC";
				} elseif ($_GET['orderby'] == 'fecha_retiro_asc') {
					$sql .= " ORDER BY fecha_retiro ASC";
				} elseif ($_GET['orderby'] == 'fecha_retiro_desc') {
					$sql .= " ORDER BY fecha_retiro DESC";
				} elseif ($_GET['orderby'] == 'fecha_entrega_asc') {
					$sql .= " ORDER BY fecha_entrega ASC";
				} elseif ($_GET['orderby'] == 'fecha_entrega_desc') {
					$sql .= " ORDER BY fecha_entrega DESC";
				} elseif ($_GET['orderby'] == 'estatus_asc') {
					$sql .= " ORDER BY estatus ASC";
				} elseif ($_GET['orderby'] == 'estatus_desc') {
					$sql .= " ORDER BY estatus DESC";
				}
			}

			$result = $conn->query($sql);

			if ($result->num_rows > 0) {
				while($row = $result->fetch_assoc()) {
					echo "<tr>";
					echo "<td>" . $row["id_prestamo"] . "</td>";
					echo "<td>" . $row["cedula_persona"] . "</td>";
					echo "<td>" . $row["codigo_libro"] . "</td>";
					echo "<td>" . $row["cedula_usuario"] . "</td>";
					echo "<td>" . $row["fecha_retiro"] . "</td>";
					echo "<td>" . $row["fecha_entrega"] . "</td>";
					echo "<td>" . (($row["estatus"] == 1) ? "Activo" : "Inactivo") . "</td>";
					echo "<td>";
					echo "<a href='modificar.php?id_prestamo=" . $row["id_prestamo"] . "'class='btn'>Modificar</a><br> ";					
					echo "<a href='eliminar.php?id_prestamo=". $row ['id_prestamo']."'onclick='return eliminar()' class='btn'>ELIMINAR</a>";
					echo "</td>";
					echo "</tr>";
				}
			} else {
				echo "No se encontraron resultados.";
			}

			$conn->close();
		?>
	
	</table>

	<script type="text/javascript">
  		function eliminar() {
  			return confirm("¿Estás seguro de que quieres eliminar el préstamo?");
		}	
	</script>
        <footer>
            <div>
                ©BIBLIOTECA 2023
                siguenos
            </div>
        </footer>
    
    
