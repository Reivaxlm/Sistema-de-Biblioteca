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

	<?php session_start() ?>
    
    <title>Clasificacion</title>
</head>
<body>
    <div id="fixed">

	</div>
		<?php
            include("../login/cabeza.php");
		    include("../botones.php");
            cabezera();
		    botones();
        ?>


	<a href="../Libro/agregar_clasificacion.php"><button>Añadir Clasificacion</button></a>

	<form action="" method="post">
		<label for="search">Buscar Clasificacion: </label>
		<input type="text" id="search" name="search">
		<input type="submit" value="Buscar">
	</form>

	<!-- ACA VA EL CODIGO PHP  -->
	<br>
	
	<table class="table" style="width: 70%">
	
		<tr>
			<th>Id<a href="?orderby=id_clasificacion_asc">&#9650;</a><a href="?orderby=id_clasificacion_desc">&#9660;</a></th>
			<th>Nombre<a href="?orderby=nombre_asc">&#9650;</a><a href="?orderby=id_clasificacion_desc">&#9660;</a></th>
			<th>Acciones</th>
		</tr>

		<?php
		//FALTA PONER CAMPO EJEMPLARES EDITORIAL
		include("../conexion.php");

		$sql = "SELECT * FROM clasificacion ";
		$id_clasificacion = "";

		if (!empty($_POST["search"])) {
   			$sql .= " WHERE id_clasificacion LIKE '%" . $_POST["search"] . "%'";
			$sql .= "OR nombre LIKE '%" . $_POST["search"] . "%'";

		} 
		elseif ($id_clasificacion == "") {
   			 //echo 'No se encontraron resultados';
		}


		if (isset($_GET['orderby'])) {
			if ($_GET['orderby'] == 'id_clasificacion_asc') {
				$sql .= " ORDER BY clasificacion.id_clasificacion ASC";
			} elseif ($_GET['orderby'] == 'nombre_desc') {
				$sql .= " ORDER BY clasificacion.nombre DESC";
			}
		}

		$result = $conn->query($sql);

		if ($result->num_rows > 0) {
			while($row = $result->fetch_assoc()) {
				echo "<tr>";
				echo "<td>" . $row["id_clasificacion"] . "</td>";
				echo "<td>" . $row["nombre"] . "</td>";
				echo "<td>";
				echo "<a href='modificar_clasificacion.php?id_clasificacion=" . $row["id_clasificacion"] . "'class='btn'>Modificar</a><br> ";					
				echo "<a href='eliminar_clasificacion.php?id_clasificacion=". $row ['id_clasificacion']."'onclick='return eliminar()' class='btn'>Eliminar</a>";
				echo "</td>";
				echo "</tr>";
			}
		}
		
		else {
			echo "No se encontraron resultados.";
		}
			$conn->close();
		?>
	
	</table>

	<script type="text/javascript">
  		function eliminar() {
  			return confirm("¿Estás seguro de que quieres eliminar la clasificacion?");
		}	
	</script>

    <footer>
        <div>
            ©BIBLIOTECA 2023
            siguenos
        </div>
    </footer>