<?php

session_start();

if (empty($_SESSION['usuario_id'])) {
    header('Location: login.html');
    exit;
}

$sesion_nombre = htmlspecialchars($_SESSION['usuario_nombre']);
$sesion_email  = htmlspecialchars($_SESSION['usuario_email']);
