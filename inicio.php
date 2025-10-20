<?php
	session_start();
	if( !isset($_SESSION["usuario"]) ) {

		if( isset($_COOKIE["usuario"]) && isset($_COOKIE["contrasena"]) ) {
			$usuario = $_COOKIE["usuario"];
			$contrasena = $_COOKIE["contrasena"];
			
			if( $usuario == "admin" && $contrasena == "1234" ) {
				$_SESSION["usuario"] = $usuario;
			} else {
				setcookie("usuario", "", time() - 3600);
				setcookie("contrasena", "", time() - 3600);
				
				header("Location: error.php");
			}
		} else {
			header("Location: error.php");
		}
	}
	
	if( isset($_POST["cerrar_sesion"]) ) {
		session_destroy();
		if( isset($_COOKIE["usuario"]) && isset($_COOKIE["contrasena"]) ) {
			setcookie("usuario", "", time() - 3600);
			setcookie("contrasena", "", time() - 3600);
		}
		header("Location: index.php");
	}
?>
<!DOCTYPE html> 
<html>
<head>
	<meta charset="utf-8">
	<title>Bienvenido</title>
</head>
<body>
	<h1>¡Bienvenido, <?php echo $_SESSION["usuario"]; ?>!</h1>
	<p>Has iniciado sesión correctamente.</p>
	
	<form method="POST">
		<button type="submit" name="cerrar_sesion">Cerrar Sesión</button>
	</form>
</body>
</html>