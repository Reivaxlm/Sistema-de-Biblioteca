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

	<?php session_start() ?>
    
    <title>Autor</title>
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


	<a href="../Libro/agregar_autor.php"><button>Añadir Autor</button></a>

	<form action="" method="post">
		<label for="search">Buscar Autor: </label>
		<input type="text" id="search" name="search">
		<input type="submit" value="Buscar">
	</form>

	<!-- ACA VA EL CODIGO PHP  -->
	<br>
	
	<table class="table" style="width: 70%">
	
		<tr>
			<th>Id<a href="?orderby=id_autor_asc">&#9650;</a><a href="?orderby=id_autor_desc">&#9660;</a></th>
			<th>Nombre<a href="?orderby=nombre_autor_asc">&#9650;</a><a href="?orderby=id_autor_desc">&#9660;</a></th>
			<th>Acciones</th>
		</tr>

		<?php
		//FALTA PONER CAMPO EJEMPLARES EDITORIAL
		include("../conexion.php");

		$sql = "SELECT * FROM autor ";
		$id_autor = "";

		if (!empty($_POST["search"])) {
   			$sql .= " WHERE id_autor LIKE '%" . $_POST["search"] . "%'";
			$sql .= "OR nombre_autor LIKE '%" . $_POST["search"] . "%'";

		} 
		elseif ($id_autor == "") {
   			 //echo 'No se encontraron resultados';
		}


		if (isset($_GET['orderby'])) {
			if ($_GET['orderby'] == 'id_autor_asc') {
				$sql .= " ORDER BY autor.id_autor ASC";
			} elseif ($_GET['orderby'] == 'nombre_autor_desc') {
				$sql .= " ORDER BY autor.nombre_autor DESC";
			}
		}

		$result = $conn->query($sql);

		if ($result->num_rows > 0) {
			while($row = $result->fetch_assoc()) {
				echo "<tr>";
				echo "<td>" . $row["id_autor"] . "</td>";
				echo "<td>" . $row["nombre_autor"] . "</td>";
				echo "<td>";
				echo "<a href='../Libro/modificar_autor.php?id_autor=" . $row["id_autor"] . "'class='btn'>Modificar</a><br> ";					
				echo "<a href='../Libro/eliminar_autor.php?id_autor=". $row ['id_autor']."'onclick='return eliminar()' class='btn'>Eliminar</a>";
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
  			return confirm("¿Estás seguro de que quieres eliminar el autor?");
		}	
	</script>

    <footer>
        <div>
            ©BIBLIOTECA 2023
            siguenos
        </div>
    </footer>
    
    
