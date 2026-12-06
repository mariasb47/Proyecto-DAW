<?php
require_once __DIR__ . '/../config/config.php';

function conectar() {
    $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=' . DB_CHARSET;

    return new PDO($dsn, DB_USER, DB_PASS, [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ]);
}

function comprobar_usuario($nombre, $clave) {
    $pdo = conectar();
    $stmt = $pdo->prepare(
        "SELECT id_usuario, nombre_usuario, password_hash, rol FROM usuario
        WHERE nombre_usuario = ?"
    );
    $stmt->execute([$nombre]);
    $fila = $stmt->fetch();

    if ($fila === false) {
        return false;
    }

    if (!password_verify($clave, $fila['password_hash'])) {
        return false;
    }

    return [
        'id'     => $fila['id_usuario'],
        'nombre' => $fila['nombre_usuario'],
        'rol'    => $fila['rol'],
    ];
}

function crear_entrenamiento($id_usuario, $fecha, $titulo, $intensidad, $duracion, $distancia, $observaciones) {
    $pdo = conectar();
    $stmt = $pdo->prepare(
        "INSERT INTO entrenamiento
            (id_usuario, fecha, titulo, intensidad, duracion_min, distancia_km, observaciones)
         VALUES (?, ?, ?, ?, ?, ?, ?)"
    );
    $stmt->execute([$id_usuario, $fecha, $titulo, $intensidad, $duracion, $distancia, $observaciones]);
}

function listar_entrenamientos($id_usuario) {
    $pdo = conectar();
    $stmt = $pdo->prepare(
        "SELECT fecha, titulo, intensidad, duracion_min, distancia_km, observaciones
         FROM entrenamiento
         WHERE id_usuario = ?
         ORDER BY fecha DESC, id_entrenamiento DESC"
    );
    $stmt->execute([$id_usuario]);
    return $stmt->fetchAll();
}