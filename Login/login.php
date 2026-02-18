<?php
session_start();
include('../conexion.php');

if(isset($_POST['nombre_usuario']) && isset($_POST['clave'])){
	$nombre_usuario = $_POST['nombre_usuario'];
	$clave = $_POST['clave'];

	$query = "SELECT * FROM usuario WHERE nombre_usuario='$nombre_usuario' AND clave='$clave'";
	$result = mysqli_query($conn, $query);
	$count = mysqli_num_rows($result);

	  if ($count > 0) {
        $_SESSION['nombre_usuario'] = $nombre_usuario;
        header('Location: inicio.php');
        exit();
    } else {
        echo "Nombre de Usuario o Contraseña incorrectos";
    }
}