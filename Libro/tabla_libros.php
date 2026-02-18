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
    
    <title>Persona</title>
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


	<a href="../Libro/agregar_libro.php"><button>Añadir Libro</button></a>

	<form action="" method="post">
		<label for="search">Buscar Libro: </label>
		<input type="text" id="search" name="search">
		<input type="submit" value="Buscar">
	</form>

	<!-- ACA VA EL CODIGO PHP  -->
	<br>
	<div class="report-container">
	
		<table class="table" style="width: 70%">
	
		<tr>
			<th>Codigo<a href="?orderby=codigo_libro_asc">&#9650;</a><a href="?orderby=codigo_libro_desc">&#9660;</a></th>
			<th>Nombre<a href="?orderby=nombre_libro_asc">&#9650;</a><a href="?orderby=cedula_libro_desc">&#9660;</a></th>
			<th>Ejemplares Disponibles<a href="?orderby=nombre_libro_asc">&#9650;</a><a href="?orderby=cedula_libro_desc">&#9660;</a></th>
			<th>Clasificacion<a href="?orderby=id_clasificacion_asc">&#9650;</a><a href="?orderby=id_clasificacion_desc">&#9660;</a></th>
			<th>Autor<a href="?orderby=autor_asc">&#9650;</a><a href="?orderby=autor_desc">&#9660;</a></th>
			<th>Editorial<a href="?orderby=id_edicion_asc">&#9650;</a><a href="?orderby=edicion_desc">&#9660;</a></th>
			<th>Edicion<a href="?orderby=id_edicion_asc">&#9650;</a><a href="?orderby=edicion_desc">&#9660;</a></th>
			<th>Publicacion<a href="?orderby=ano_publicidad_asc">&#9650;</a><a href="?orderby=ano_publicidad_desc">&#9660;</a></th>

			<th>Acciones</th>
		</tr>

		<?php
		include("C:/xampp/htdocs/PROYECTO_UNI2/conexion.php");

		$sql = "SELECT l.codigo_libro, l.nombre_libro, e.n_ejemplar, c.nombre, a.nombre_autor, l.Editorial, l.edicion, l.ano_publicidad 
		FROM  libro l, ejemplar e, autor_libro al, autor a, clasificacion c
		WHERE e.codigo_libro=l.codigo_libro AND l.codigo_libro = al.codigo_libro AND al.id_autor = a.id_autor AND
		 l.id_clasificacion=c.id_clasificacion ";
		$codigo_libro='';
		

		if (!empty($_POST["search"])) {
			$sql .= " AND l.codigo_libro LIKE '%" . $_POST["search"] . "%'";			 
		}


		elseif ($codigo_libro == "") {
   			 //echo 'No se encontraron resultados';
		}


		if (isset($_GET['orderby'])) {
			if ($_GET['orderby'] == 'codigo_libro_asc') {
				$sql .= " ORDER BY libro.codigo_libro ASC";
			} elseif ($_GET['orderby'] == 'codigo_libro_desc') {
				$sql .= " ORDER BY libro.codigo_libro DESC";
			} elseif ($_GET['orderby'] == 'nombre_libro_asc') {
				$sql .= " ORDER BY libro.nombre_libro ASC";
			} elseif ($_GET['orderby'] == 'nombre_libro_desc') {
				$sql .= " ORDER BY libro.nombre_libro DESC";
			} elseif ($_GET['orderby'] == 'id_clasificacion_asc') {
				$sql .= " ORDER BY libro.id_clasificacion ASC";
			} elseif ($_GET['orderby'] == 'id_clasificacion_desc') {
				$sql .= " ORDER BY libro.id_clasificacion DESC";
			} elseif ($_GET['orderby'] == 'autor') {
				$sql .= " ORDER BY libro.autor ASC";
			} elseif ($_GET['orderby'] == 'autor_desc') {
				$sql .= " ORDER BY libro.autor DESC";
			} elseif ($_GET['orderby'] == 'edicion_asc') {
				$sql .= " ORDER BY libro.edicion ASC";
			} elseif ($_GET['orderby'] == 'edicion_desc') {
				$sql .= " ORDER BY libro.edicion DESC";
			} elseif ($_GET['orderby'] == 'ano_publicidad_asc') {
				$sql .= " ORDER BY libro.ano_publicidad ASC";
			} elseif ($_GET['orderby'] == 'ano_publicidad_desc') {
				$sql .= " ORDER BY ano_publicidad DESC";
			}
		}
		

		$result = $conn->query($sql);


		

		if ($result->num_rows > 0) {
			while($row = $result->fetch_assoc()) {
				echo "<tr>";
				echo "<td>" . $row["codigo_libro"] . "</td>";
				echo "<td>" . $row["nombre_libro"] . "</td>";
				echo "<td>" . $row["n_ejemplar"] . "</td>";
				echo "<td>" . $row["nombre"] . "</td>";
				echo "<td>" . $row["nombre_autor"] . "</td>";
				echo "<td>" . $row["Editorial"] . "</td>";
				echo "<td>" . $row["edicion"] . "</td>";
				echo "<td>" . $row["ano_publicidad"] . "</td>";
				echo "<td>";
				echo "<a href='modificar_libro.php?codigo_libro=" . $row["codigo_libro"] . "'class='btn'>Modificar</a><br> ";					
				echo "<a href='eliminar_libro.php?codigo_libro=". $row ['codigo_libro']."'onclick='return eliminar()' class='btn'>Eliminar</a>";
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

	<?php $report = $sql;?>
	<form action="../fpdf/reporte_3.php" method="post">
			<input type="hidden" name="reporte" value="<?= $report ?>" >Exportar </input>
			<input type="submit" value="<?php $report ?>" >
		</form>
		
	

		<style>
		.report-container{
			display:flex;
			flex-direction: column-reverse;
		}
		</style>

	</div>
	</div>

	<script type="text/javascript">
  		function eliminar() {
  			return confirm("¿Estás seguro de que quieres eliminar el libro?");
		}	
	</script>

    <footer>
        <div>
            ©BIBLIOTECA 2023
            siguenos
        </div>
    </footer>
    
    
