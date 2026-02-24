<?php
session_start();

// Seguridad: Si no es admin, fuera.
if (!isset($_SESSION['admin_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: login.php');
    exit;
}

// Traemos los mensajes de la base de datos
require_once __DIR__ . '/../app/controllers/ContactController.php';
$controller = new ContactController();
$messages = $controller->getMessages();

// Cargamos la vista que me mostraste
include __DIR__ . '/../app/views/admin/dashboard.php';