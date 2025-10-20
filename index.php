<?php
	session_start(); 
	if( isset($_SESSION["usuario"]) ) {
		header("Location: inicio.php");
	}
	
	if( isset($_COOKIE["usuario"]) && isset($_COOKIE["contrasena"]) ) {
		$usuario = $_COOKIE["usuario"];
		$contrasena = $_COOKIE["contrasena"];
		if( $usuario == "admin" && $contrasena == "1234" ) {
			$_SESSION["usuario"] = $usuario;
			
			$tiempo = 86400 * 30; // 30 días
			setcookie("usuario", $usuario, time() + $tiempo);
			setcookie("contrasena", $contrasena, time() + $tiempo);
			header("Location: inicio.php");

		}else{
            setcookie("usuario", "", time() - 3600);
            setcookie("contrasena", "", time() - 3600);
        }
	}
	
	if( $_SERVER["REQUEST_METHOD"] == "POST" ) {
		$usuario = $_POST["usuario"];
		$contrasena = $_POST["contrasena"];
		$recuerdame = isset($_POST["recuerdame"]);
		
		if( $usuario == "admin" && $contrasena == "1234" ) {
			$_SESSION["usuario"] = $usuario;
			
			if( $recuerdame ) {
				$tiempo = 86400 * 30; 
				setcookie("usuario", $usuario, time() + $tiempo);
				setcookie("contrasena", $contrasena, time() + $tiempo);
			} else {
				setcookie("usuario", "", time() - 3600);
				setcookie("contrasena", "", time() - 3600);
			}
			header("Location: inicio.php");

		} else {
			header("Location: error.php");
		}
	}
?>
<!DOCTYPE html> 
<html>
<head>
	<meta charset="utf-8">
	<title>Inicio de Sesion</title>
</head>
<body>
	<form method="POST">
		<h1>Usuario</h1>
		<input name="usuario" required><br><br>
		
		<h1>Contraseña</h1>
		<input type="password" name="contrasena" required><br><br>
		
		<input type="checkbox" name="recuerdame">
		<label>Recordar</label><br><br>
		
		<button type="submit">Iniciar sesion</button>
	</form>
</body>
</html>