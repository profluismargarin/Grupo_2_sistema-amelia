<?php

session_start();
header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['exito' => false, 'mensaje' => 'Método no permitido.']);
    exit;
}

require_once '../config/conexion.php';

$email    = trim($_POST['email']    ?? '');
$password = trim($_POST['password'] ?? '');

if (empty($email) || empty($password)) {
    echo json_encode(['exito' => false, 'mensaje' => 'Por favor, completa todos los campos.']);
    exit;
}

$conn = conectar();

$stmt = $conn->prepare(
    "SELECT id, nombre, email, password FROM usuarios WHERE email = ? LIMIT 1"
);
$stmt->bind_param('s', $email);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    $stmt->close();
    $conn->close();
    echo json_encode(['exito' => false, 'mensaje' => 'Credenciales incorrectas.']);
    exit;
}

$usuario = $result->fetch_assoc();
$stmt->close();
$conn->close();

if (!password_verify($password, $usuario['password'])) {
    echo json_encode(['exito' => false, 'mensaje' => 'Credenciales incorrectas.']);
    exit;
}

$_SESSION['usuario_id']     = $usuario['id'];
$_SESSION['usuario_nombre'] = $usuario['nombre'];
$_SESSION['usuario_email']  = $usuario['email'];

echo json_encode([
    'exito'   => true,
    'nombre'  => $usuario['nombre'],
    'mensaje' => '¡Bienvenido, ' . htmlspecialchars($usuario['nombre']) . '!'
]);
