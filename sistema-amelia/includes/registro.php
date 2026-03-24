<?php

session_start();
header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['exito' => false, 'mensaje' => 'Método no permitido.']);
    exit;
}

require_once '../config/conexion.php';

$nombre   = trim($_POST['nombre']   ?? '');
$email    = trim($_POST['email']    ?? '');
$password = trim($_POST['password'] ?? '');
$confirm  = trim($_POST['confirm']  ?? '');

$errores = [];

if (strlen($nombre) < 3) {
    $errores[] = 'El nombre debe tener mínimo 3 caracteres.';
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errores[] = 'El correo electrónico no es válido.';
}

if (strlen($password) < 6) {
    $errores[] = 'La contraseña debe tener mínimo 6 caracteres.';
}

if ($password !== $confirm) {
    $errores[] = 'Las contraseñas no coinciden.';
}

if (!empty($errores)) {
    echo json_encode(['exito' => false, 'mensaje' => implode(' ', $errores)]);
    exit;
}

$conn = conectar();

$stmt = $conn->prepare("SELECT id FROM usuarios WHERE email = ? LIMIT 1");
$stmt->bind_param('s', $email);
$stmt->execute();
$stmt->store_result();

if ($stmt->num_rows > 0) {
    $stmt->close();
    $conn->close();
    echo json_encode(['exito' => false, 'mensaje' => 'Este correo ya está registrado.']);
    exit;
}
$stmt->close();

$hashPassword = password_hash($password, PASSWORD_BCRYPT);

$stmt = $conn->prepare(
    "INSERT INTO usuarios (nombre, email, password) VALUES (?, ?, ?)"
);
$stmt->bind_param('sss', $nombre, $email, $hashPassword);

if ($stmt->execute()) {
    echo json_encode([
        'exito'   => true,
        'mensaje' => '¡Registro exitoso! Redirigiendo al login...'
    ]);
} else {
    echo json_encode([
        'exito'   => false,
        'mensaje' => 'Error al guardar el usuario. Intenta de nuevo.'
    ]);
}

$stmt->close();
$conn->close();
