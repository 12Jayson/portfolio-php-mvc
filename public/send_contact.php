<?php
// public/send_contact.php
require_once __DIR__ . '/../app/controllers/ContactController.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name    = $_POST['name'] ?? '';
    $email   = $_POST['email'] ?? '';
    $message = $_POST['message'] ?? '';

    $controller = new ContactController();
    $result = $controller->submitForm($name, $email, $message);

    if ($result) {
        // Enviamos un código 200 (Éxito) para que el fetch de main.js lo capte
        http_response_code(200);
        echo "success"; 
    } else {
        // Enviamos un código 500 (Error de servidor)
        http_response_code(500);
        echo "error_al_guardar";
    }
} else {
    header("Location: index.php");
    exit();
}