<?php
session_start();
require_once __DIR__ . '/../app/controllers/AuthController.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';

    $auth = new AuthController();
    
    if ($auth->login($username, $password)) {
        // Si es admin, al dashboard de mensajes
        header('Location: dashboard.php');
    } else {
        // Si falla, regresa con error
        header('Location: login.php?error=1');
    }
    exit;
}