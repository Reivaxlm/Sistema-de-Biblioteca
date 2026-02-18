<!DOCTYPE html>
<?php session_start() ?>
<html lang="en">
<head>
	<meta charset="UTF-8">
    <link rel="stylesheet" href="../style_user.css">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta charset="UTF-8">
     <link rel="stylesheet" href="../main_style.css">
    <link rel="stylesheet" href="../Style_user.css">
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;700&display=swap" rel="stylesheet">
    
    <title>Persona</title>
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


	<!-- ACA VA EL CODIGO PHP  -->
	<br>

	<?php 
		// Establecer la conexión
		require("../conexion.php");

		// Cantidad de registros por página
		$por_pagina = 5;

		if (isset($_GET['cantidad'])) {
			$por_pagina = $_GET['cantidad'];
		}

		if (isset($_GET['pagina'])) {
			$pagina = $_GET['pagina'];
		} else {
			$pagina = 1;
		}

		// La página inicia en y se multiplica por_pagina
		$empieza = ($pagina - 1) * $por_pagina;

		// Seleccionar los registros de la tabla personas con LIMIT
		$query ="SELECT * FROM persona INNER JOIN tipo_persona ON tipo_persona.id_tipo_persona = persona.id_tipo_persona LIMIT $empieza, $por_pagina";
		$resultado = mysqli_query($conn, $query);
		
	?>
<form method="GET" action="" class="pagination-form">
  <label for="cantidad" class="pagination-label">Registros por página:</label>
  <select name="cantidad" id="cantidad" class="pagination-select">
    <option value="5" <?php if ($por_pagina == 5) echo "selected"; ?>>5</option>
    <option value="10" <?php if ($por_pagina == 10) echo "selected"; ?>>10</option>
    <option value="20" <?php if ($por_pagina == 20) echo "selected"; ?>>20</option>
  </select>
  <input type="submit" value="Actualizar" class="pagination-submit">
</form>
	
	<table class="table" style="width: 70%">
	
		<tr>
			<th>C.I<a href="?orderby=cedula_persona_asc">&#9650;</a><a href="?orderby=cedula_persona_desc">&#9660;</a></th>
			<th>Nombre<a href="?orderby=nombre_persona_asc">&#9650;</a><a href="?orderby=cedula_persona_desc">&#9660;</a></th>
			<th>Apellido<a href="?orderby=apellido_persona_asc">&#9650;</a><a href="?orderby=cedula_persona_desc">&#9660;</a></th>
			<th>Telefono<a href="?orderby=telefono_asc">&#9650;</a><a href="?orderby=cedula_persona_desc">&#9660;</a></th>
			<th>Correo<a href="?orderby=correo_persona_asc">&#9650;</a><a href="?orderby=cedula_persona_desc">&#9660;</a></th>
			<th>Categoría<a href="?orderby=id_tipo_persona_asc">&#9650;</a><a href="?orderby=cedula_persona_desc">&#9660;</a></th>
			<th>Acciones</th>
		</tr>

		<?php
		include("../conexion.php");

		$sql = "SELECT * FROM persona INNER JOIN tipo_persona ON tipo_persona.id_tipo_persona = persona.id_tipo_persona";
		$cedula_persona = "";

		if (!empty($_POST["search"])) {
   			$sql .= " WHERE cedula_persona LIKE '%" . $_POST["search"] . "%'";
		} 
		elseif ($cedula_persona == "") {
   			 //echo 'No se encontraron resultados';
		}


		if (isset($_GET['orderby'])) {
			if ($_GET['orderby'] == 'cedula_persona_asc') {
				$sql .= " ORDER BY persona.cedula_persona ASC";
			} elseif ($_GET['orderby'] == 'cedula_persona_desc') {
				$sql .= " ORDER BY persona.cedula_persona DESC";
			} elseif ($_GET['orderby'] == 'nombre_persona_asc') {
				$sql .= " ORDER BY persona.nombre_persona ASC";
			} elseif ($_GET['orderby'] == 'nombre_persona_desc') {
				$sql .= " ORDER BY persona.nombre_persona DESC";
			} elseif ($_GET['orderby'] == 'apellido_persona_asc') {
				$sql .= " ORDER BY persona.apellido_persona ASC";
			} elseif ($_GET['orderby'] == 'apellido_persona_desc') {
				$sql .= " ORDER BY persona.apellido_persona DESC";
			} elseif ($_GET['orderby'] == 'telefono_asc') {
				$sql .= " ORDER BY persona.telefono ASC";
			} elseif ($_GET['orderby'] == 'telefono_desc') {
				$sql .= " ORDER BY persona.telefono DESC";
			} elseif ($_GET['orderby'] == 'correo_persona_asc') {
				$sql .= " ORDER BY persona.correo_persona ASC";
			} elseif ($_GET['orderby'] == 'correo_persona_desc') {
				$sql .= " ORDER BY persona.correo_persona DESC";
			} elseif ($_GET['orderby'] == 'id_tipo_persona_asc') {
				$sql .= " ORDER BY tipo_persona.id_tipo_persona ASC";
			} elseif ($_GET['orderby'] == 'id_tipo_persona_desc') {
				$sql .= " ORDER BY tipo_persona.id_tipo_persona DESC";
			}
		}

		
		if (mysqli_num_rows($resultado) > 0) {
			while ($row = mysqli_fetch_assoc($resultado)) {
				echo "<tr>";
				echo "<td>" . $row["cedula_persona"] . "</td>";
				echo "<td>" . $row["nombre_persona"] . "</td>";
				echo "<td>" . $row["apellido_persona"] . "</td>";
				echo "<td>" . $row["telefono"] . "</td>";
				echo "<td>" . $row["correo_persona"] . "</td>";
				echo "<td>" . $row["rol"] . "</td>";
				echo "<td>";
				echo "<a href='modificarP.php?cedula_persona=" . $row["cedula_persona"] . "'class='btn'>Modificar</a><br> ";					
				echo "<a href='eliminarP.php?cedula_persona=". $row ['cedula_persona']."'onclick='return eliminar()' class='btn'>ELIMINAR</a>";
				echo "</td>";
				echo "</tr>";
			}
			} else {
			// No hay registros, mostrar un mensaje o acción alternativa
			echo "No se encontraron registros.";
		 }
		
			
		?>
	
	</table>

	<div class="pagination-background">
    <?php
	
        $query_total = "SELECT COUNT(*) AS total FROM persona";
		$resultado_total = mysqli_query($conn, $query_total);
		$fila_total = mysqli_fetch_assoc($resultado_total);
		$total_registros = $fila_total['total'];
		$total_paginas = ceil($total_registros / $por_pagina);
		$inicio = ($pagina - 1) * $por_pagina + 1;
		$fin = min($inicio + $por_pagina - 1, $total_registros);
		echo "<div class='total-records'>Mostrando $inicio a $fin de $total_registros entradas</div>";
		
		echo "<div class='pagination'>";
		
		if ($pagina > 1) {
			echo "<a href='persona.php?pagina=1' class='pagination-link first'>Primera</a>";
			$anterior = $pagina - 1;
			echo "<a href='persona.php?pagina=$anterior' class='pagination-link previous'>&laquo;</a>";
		}
		
		for ($i = 1; $i <= $total_paginas; $i++) {
			if ($i == $pagina) {
				echo "<span class='current-page pagination-link'>$i</span>";
			} else {
				echo "<a href='persona.php?pagina=$i' class='pagination-link'>$i</a>";
			}
		}
		
		if ($pagina < $total_paginas) {
			$siguiente = $pagina + 1;
			echo "<a href='persona.php?pagina=$siguiente' class='pagination-link next'>&raquo;</a>";
    		echo "<a href='persona.php?pagina=$total_paginas' class='pagination-link last'>Última</a>";
		}
		
		
		echo "</div>";
		
		$conn->close();
    ?>
</div>
	<style>
.pagination {
  margin-top: 20px;
  display: flex;
  justify-content: center;
  align-items: center;
}
table {
  margin-bottom: 10px;
}

.pagination-link,
.current-page {
  padding: 10px;
  margin: 0 5px;
  text-decoration: none;
  color: #fff;
  border-radius: 5px;
  border: 1px solid #2196F3;
  background-color: #2196F3;
 
}

.current-page {
  background-color: #27619b;
  border-color: #27619b;
}

.pagination-link.first,
.pagination-link.previous {
	background-color: #2196F3;
  border-color: #2196F3;
}

.pagination-link.first:hover,
.pagination-link.previous:hover {
	background-color: #2196F3;
  border-color: #2196F3;}

.pagination-link.first:active,
.pagination-link.previous:active {
	background-color: #2196F3;
  border-color: #2196F3;
}

.pagination-link.first:visited,
.pagination-link.previous:visited {
	background-color: #2196F3;
  border-color: #2196F3;
}

.pagination-link.next,
.pagination-link.last {
	background-color: #2196F3;
  border-color: #2196F3;
}

.pagination-link.next:hover,
.pagination-link.last:hover {
	background-color: #2196F3;
  border-color: #2196F3;
}

.pagination-link.next:active,
.pagination-link.last:active {
	background-color: #2196F3;
  border-color: #2196F3;
}

.pagination-link.next:visited,
.pagination-link.last:visited {
  background-color: #2196F3;
  border-color: #2196F3;
}

.total-records {
  margin-top: 10px;
  text-align: center;
  font-size: 14px;
  color: #777;
}

.pagination-background {
  background-color: #f5f5f5;
  padding: 10px;
  border-radius: 5px;
  display: flex;
  flex-direction: column;
  align-items: center;
}

.pagination-form {
    background-color: #f2f2f2;
    padding: 10px;
  }

  .pagination-label {
    color: #333;
    font-weight: bold;
    margin-right: 10px;
  }

  .pagination-select {
    padding: 5px 10px;
    border: 1px solid #ccc;
    border-radius: 4px;
    background-color: #fff;
    color: #333;
  }

  .pagination-submit {
    padding: 5px 10px;
    background-color: #4caf50;
    color: #fff;
    border: none;
    border-radius: 4px;
    cursor: pointer;
  }

  .pagination-submit:hover {
    background-color: #45a049;
  }

	</style>

		<script type="text/javascript">
			function eliminar() {
				return confirm("¿Estás seguro de que quieres eliminar el préstamo?");
			}	
		</script>

   
</body>
</html>
    
    
