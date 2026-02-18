<!DOCTYPE html>
<?php session_start() ?>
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


	

    
    <title>Prestamo</title>
</head>
<body>
    <div id="fixed">
	</div>
    <!--  <div id="page_container"> </div>-->
    
		<?php
            include("../login/cabeza.php");
		    include("../botones.php");
            cabezera();
		    botones();
        ?>

	<form action="" method="post">
			<a href="../prestamo/agregar_prestamos.php"><button>Añadir nuevo prestamo</button></a>
			<label for="search">Buscar Codigo prestamo: </label>
			<input type="text" id="search" name="search">
			<input type="submit" value="Buscar">
	</form>
        
		
	<!-- ACA VA EL CODIGO PHP  -->
	<br>
	<div class="report-container">
	<table style="width: 70%">
			<tr>
				<thead>
				<th>ID <a href="?orderby=id_prestamo_asc">&#9650;</a><a href="?orderby=id_prestamo_desc">&#9660;</a></th>
				<th>Persona<a href="?orderby=cedula_persona_asc">&#9650;</a><a href="?orderby=id_prestamo_desc">&#9660;</a></th>
				<th>Libro<a href="?orderby=codigo_libro_asc">&#9650;</a><a href="?orderby=id_prestamo_desc">&#9660;</a></th>
				<th>Atendido Por<a href="?orderby=cedula_usuario_asc">&#9650;</a><a href="?orderby=id_prestamo_desc">&#9660;</a></th>
				<th>Fecha de entrega<a href="?orderby=fecha_retiro_asc">&#9650;</a><a href="?orderby=id_prestamo_desc">&#9660;</a></th>
				<th>Fecha de retiro<a href="?orderby=fecha_entrega_asc">&#9650;</a><a href="?orderby=id_prestamo_desc">&#9660;</a></th>
				<th>Estado<a href="?orderby=estatus_asc">&#9650;</a><a href="?orderby=id_prestamo_desc">&#9660;</a></th>
				<th>Acciones</th>
				</thead>
			</tr>

			<?php
			include("../conexion.php");

			$sql = "SELECT pre.id_prestamo, p.nombre_persona, l.nombre_libro, u.nombre_usuario, pre.fecha_retiro, pre.fecha_entrega, pre.estatus 
			FROM prestamo pre, persona p, libro l, usuario u
			WHERE pre.cedula_persona = p.cedula_persona AND pre.codigo_libro =l.codigo_libro AND pre.cedula_usuario = u.cedula_usuario";

			if(!empty($_POST["search"])) {
				$sql .= " AND pre.id_prestamo LIKE '%" . $_POST["search"] . "%'";
				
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

			$pdf_consul= $sql;

			$result = $conn->query($sql);


			
			echo "<tbody>";

			if ($result->num_rows > 0) {
				while($row = $result->fetch_assoc()) {
					echo "<tr>";
					echo "<td>" . $row["id_prestamo"] . "</td>";
					echo "<td>" . $row["nombre_persona"] . "</td>";
					echo "<td>" . $row["nombre_libro"] . "</td>";
					echo "<td>" . $row["nombre_usuario"] . "</td>";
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

			echo "</tbody>";

			$conn->close();
		?>
	
	</table>

	<script scr="C:\xampp\htdocs\PROYECTO_UNI2\js\bootstrap.min.js"></script>
	<script src="C:\xampp\htdocs\PROYECTO_UNI2\main.js"></script>

	<?php $report = $sql;?>
	
		<form action="../fpdf/reporte_2.php" method="post">
			<input type="hidden" name="reporte" value="<?= $report ?>" >Exportar </input>
			<input type="submit" value="<?php $report ?>" >
		</form>
		
	</div>

	<style>
		.report-container{
			display:flex;
			flex-direction: column-reverse;
		}
	</style>


	<script type="text/javascript">
  		function eliminar() {
		return confirm("¿Estás seguro de que quieres eliminar el préstamo?");
	}	
	</script>


    <footer>
        <div>
             ©BIBLIOTECA 2023  siguenos
        </div>
    </footer>
</body>
    
