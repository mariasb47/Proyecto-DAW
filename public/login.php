<?php
session_start();
require_once __DIR__ . '/../src/bd.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
	$usu = comprobar_usuario($_POST['usuario'] ?? '', $_POST['clave'] ?? '');
	if ($usu == false) {
		$err = true;
		$usuario = $_POST['usuario'] ?? '';
	} else {
		session_regenerate_id(true);
		$_SESSION['usuario'] = $usu['nombre'];
		$_SESSION['rol']     = $usu['rol'];
		$_SESSION['id'] = $usu['id'];
		header("Location: pagina_usuario.php");
		exit;
	}
}
?>

<!DOCTYPE html>
<html lang="es">
	<head>
		<meta charset="UTF-8">
		<meta name="viewport" content="width=device-width, initial-scale=1">
		<title>Iniciar sesión · myRunning</title>
		<link rel="stylesheet" href="css/estilo.css">
	</head>
	<body class="con-marca">
		<main>
			<a class="marca esquina" href="index.php"><img src="img/Logo myRunning.png" alt="myRunning"></a>

			<h1 class="titulo">Iniciar sesión</h1>
	
			<?php if(isset($_GET["registrado"])){ ?>
				<p class="aviso">Cuenta creada. Ya puedes iniciar sesión.</p>
			<?php } ?>

			<?php if(isset($_GET["redirigido"])){ ?>
				<p class="aviso">Inicia sesión para continuar</p>
			<?php } ?>

			<?php if(isset($err) and $err == true){ ?>
				<p class="aviso">Revisa el usuario y la contraseña introducidos</p>
			<?php } ?>

			<form class="formulario" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="POST">
				<div class="campo">
					<label for="usuario">Usuario</label>
					<input id="usuario" name="usuario" type="text" required
						value="<?php if(isset($usuario)) echo htmlspecialchars($usuario, ENT_QUOTES, 'UTF-8'); ?>">
				</div>

				<div class="campo">
					<label for="clave">Contraseña</label>
					<input id="clave" name="clave" type="password" required>
				</div>

				<button type="submit" class="boton boton-principal boton-enviar">Entrar</button>
			</form>

			<a class="volver" href="registro.php">¿No tienes cuenta? Regístrate</a>
		</main>
	</body>
</html>