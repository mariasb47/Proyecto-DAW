<?php
require_once __DIR__ . '/../src/bd.php';

$errores = [];
$nombre  = '';
$correo  = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
	$nombre = trim($_POST['usuario'] ?? '');
	$correo = trim($_POST['correo'] ?? '');
	$clave  = $_POST['clave'] ?? '';
	$clave2 = $_POST['clave2'] ?? '';

	if ($nombre === '' || mb_strlen($nombre) > 30) {
		$errores[] = 'El nombre de usuario es obligatorio y no puede pasar de 30 caracteres.';
	}
	if (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
		$errores[] = 'El correo no tiene un formato válido.';
	}
	if (mb_strlen($clave) < 8) {
		$errores[] = 'La contraseña debe tener al menos 8 caracteres.';
	}
	if ($clave !== $clave2) {
		$errores[] = 'Las dos contraseñas no coinciden.';
	}

	if (!$errores) {
		try {
			$pdo = conectar();
			$stmt = $pdo->prepare(
				"INSERT INTO usuario (nombre_usuario, correo, password_hash, rol)
				 VALUES (?, ?, ?, 'usuario')"
			);
			$stmt->execute([$nombre, $correo, password_hash($clave, PASSWORD_DEFAULT)]);

			header('Location: login.php?registrado=true');
			exit;

		} catch (PDOException $e) {
			if ($e->getCode() === '23000') {
				$errores[] = 'Ese usuario o ese correo ya están registrados.';
			} else {
				$errores[] = 'No se ha podido completar el registro. Inténtalo más tarde.';
			}
		}
	}
}
?>
<!DOCTYPE html>
<html lang="es">
	<head>
		<meta charset="UTF-8">
		<meta name="viewport" content="width=device-width, initial-scale=1">
		<title>Crear cuenta · myRunning</title>
		<link rel="stylesheet" href="css/estilo.css">
	</head>
	<body class="con-marca">

		<a class="marca esquina" href="index.php"><img src="img/Logo myRunning.png" alt="myRunning"></a>

		<main>
			<h1 class="titulo">Crear cuenta</h1>

			<?php if ($errores) { ?>
				<div class="aviso">
					<ul>
						<?php foreach ($errores as $e) { ?>
							<li><?php echo htmlspecialchars($e, ENT_QUOTES, 'UTF-8'); ?></li>
						<?php } ?>
					</ul>
				</div>
			<?php } ?>

			<form class="formulario" action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" method="POST">
				<div class="campo">
					<label for="usuario">Usuario</label>
					<input id="usuario" name="usuario" type="text" maxlength="30" required
						value="<?php echo htmlspecialchars($nombre, ENT_QUOTES, 'UTF-8'); ?>">
				</div>

				<div class="campo">
					<label for="correo">Correo</label>
					<input id="correo" name="correo" type="email" required
						value="<?php echo htmlspecialchars($correo, ENT_QUOTES, 'UTF-8'); ?>">
				</div>

				<div class="campo">
					<label for="clave">Contraseña</label>
					<input id="clave" name="clave" type="password" minlength="8" required>
				</div>

				<div class="campo">
					<label for="clave2">Repetir contraseña</label>
					<input id="clave2" name="clave2" type="password" minlength="8" required>
				</div>

				<button type="submit" class="boton boton-principal boton-enviar">Crear cuenta</button>
			</form>

			<a class="volver" href="login.php">¿Ya tienes cuenta? Inicia sesión</a>
		</main>
	</body>
</html>