<?php
include('../conexion.php');

if(isset($_POST['cedula_usuario']) && isset($_POST['nombre_usuario']) && isset($_POST['clave1']) && isset($_POST['clave2'])){
	$cedula_usuario = $_POST['cedula_usuario'];
	$nombre_usuario = $_POST['nombre_usuario'];
	$clave1 = $_POST['clave1'];
	$clave2 = $_POST['clave2'];

	if($clave1 == $clave2){
		$query = "INSERT INTO usuario (cedula_usuario, nombre_usuario, clave) VALUES ('$cedula_usuario', '$nombre_usuario', '$clave1')";
		$result = mysqli_query($conn, $query);

		if($result){
			header("Location: ../index.html");
            exit();
		}else{
			echo "Error al registrar el usuario";
		}
	}else{
		echo "Las contraseñas no coinciden";
	}
}
?>