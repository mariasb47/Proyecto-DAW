<?php
session_start();

if (!isset($_SESSION['usuario'])) {
	header('Location: login.php?redirigido=true');
	exit;
}

require_once __DIR__ . '/../src/bd.php';

$errores = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
	$fecha         = $_POST['fecha'] ?? '';
	$titulo        = trim($_POST['titulo'] ?? '');
	$intensidad    = $_POST['intensidad'] ?? '';
	$duracion      = $_POST['duracion'] ?? '';
	$distancia     = $_POST['distancia'] ?? '';
	$observaciones = trim($_POST['observaciones'] ?? '');

	if ($fecha === '')  { $errores[] = 'La fecha es obligatoria.'; }
	if ($titulo === '') { $errores[] = 'El título es obligatorio.'; }
	if (!in_array($intensidad, ['Baja', 'Media', 'Alta'], true)) {
		$errores[] = 'La intensidad no es válida.';
	}
	if (!is_numeric($duracion) || $duracion <= 0) {
		$errores[] = 'La duración debe ser un número de minutos mayor que cero.';
	}
	if (!is_numeric($distancia) || $distancia <= 0) {
		$errores[] = 'La distancia debe ser un número mayor que cero.';
	}

	if (!$errores) {
		crear_entrenamiento(
			$_SESSION['id'], $fecha, $titulo, $intensidad,
			(int) $duracion, $distancia, $observaciones
		);
		header('Location: pagina_usuario.php?guardado=true');
		exit;
	}
}

$entrenamientos = listar_entrenamientos($_SESSION['id']);
?>
<!DOCTYPE html>
<html lang="es">
	<head>
		<meta charset="UTF-8">
		<meta name="viewport" content="width=device-width, initial-scale=1">
		<title>Mis entrenamientos · myRunning</title>
		<link rel="stylesheet" href="css/estilo.css">
	</head>
	<body class="con-marca">

		<a class="marca esquina" href="pagina_usuario.php"><img src="img/Logo myRunning.png" alt="myRunning"></a>

		<main class="ancho">

			<div class="barra">
                <span>Hola <span class="nombre"><?php echo htmlspecialchars($_SESSION['usuario'], ENT_QUOTES, 'UTF-8'); ?></span>, gestiona aquí tus entrenamientos.</span>
				<a class="volver" href="logout.php">Salir</a>
			</div>

			<?php if (isset($_GET['guardado'])) { ?>
				<p class="aviso">Entrenamiento guardado.</p>
			<?php } ?>

			<?php if ($errores) { ?>
				<div class="aviso">
					<ul>
						<?php foreach ($errores as $e) { ?>
							<li><?php echo htmlspecialchars($e, ENT_QUOTES, 'UTF-8'); ?></li>
						<?php } ?>
					</ul>
				</div>
			<?php } ?>

			<section class="seccion">
				<h2>Nuevo entrenamiento</h2>

				<form method="POST" action="pagina_usuario.php">
					<div class="rejilla">
						<div class="campo">
							<label for="fecha">Fecha</label>
							<input id="fecha" name="fecha" type="date" required>
						</div>

						<div class="campo">
							<label for="titulo">Título</label>
							<input id="titulo" name="titulo" type="text" maxlength="100" required>
						</div>

						<div class="campo">
							<label for="intensidad">Intensidad</label>
							<select id="intensidad" name="intensidad">
								<option value="Baja">Baja</option>
								<option value="Media" selected>Media</option>
								<option value="Alta">Alta</option>
							</select>
						</div>

						<div class="campo">
							<label for="duracion">Duración (min)</label>
							<input id="duracion" name="duracion" type="number" min="1" required>
						</div>

						<div class="campo">
							<label for="distancia">Distancia (km)</label>
							<input id="distancia" name="distancia" type="number" step="0.01" min="0.01" required>
						</div>
					</div>

					<div class="campo campo-ancho">
						<label for="observaciones">Observaciones</label>
						<textarea id="observaciones" name="observaciones" rows="3"></textarea>
					</div>

					<button type="submit" class="boton boton-principal boton-guardar">Guardar</button>
				</form>
			</section>

			<section class="seccion">
				<h2>Historial</h2>

				<?php if (!$entrenamientos) { ?>
					<p class="vacio">Todavía no has registrado ningún entrenamiento.</p>
				<?php } else { ?>
					<table class="tabla">
						<thead>
							<tr>
								<th>Fecha</th>
								<th>Título</th>
								<th>Intensidad</th>
								<th>Duración</th>
								<th>Distancia</th>
							</tr>
						</thead>
						<tbody>
							<?php foreach ($entrenamientos as $e) { ?>
								<tr>
									<td><?php echo date('d/m/Y', strtotime($e['fecha'])); ?></td>
									<td><?php echo htmlspecialchars($e['titulo'], ENT_QUOTES, 'UTF-8'); ?></td>
									<td><?php echo htmlspecialchars($e['intensidad'], ENT_QUOTES, 'UTF-8'); ?></td>
									<td><?php echo (int) $e['duracion_min']; ?> min</td>
									<td><?php echo htmlspecialchars($e['distancia_km'], ENT_QUOTES, 'UTF-8'); ?> km</td>
								</tr>
							<?php } ?>
						</tbody>
					</table>
				<?php } ?>
			</section>

		</main>
	</body>
</html>