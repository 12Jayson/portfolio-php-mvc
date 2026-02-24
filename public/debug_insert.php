<?php
// Incluimos el controlador
require_once __DIR__ . '/../app/controllers/ContactController.php';

echo "<h2>--- DEBUG DE INSERCIÓN DIRECTA ---</h2>";

// Datos de prueba "quemados" (Hardcoded)
$name = "Test Jayson " . date('H:i:s');
$email = "test@jayson.com";
$message = "Si ves esto en HeidiSQL, el controlador y la BD están PERFECTOS.";

try {
    $controller = new ContactController();
    echo "Instanciando controlador... OK<br>";
    
    $result = $controller->submitForm($name, $email, $message);
    
    if ($result) {
        echo "<h3 style='color: green;'>✅ ÉXITO: El registro se insertó correctamente.</h3>";
        echo "Revisa HeidiSQL ahora mismo y dale a F5.";
    } else {
        echo "<h3 style='color: red;'>❌ ERROR: El controlador devolvió FALSE.</h3>";
        echo "Posibles causas: Campos vacíos detectados por el controlador o error en el SQL.";
    }
} catch (Exception $e) {
    echo "<h3 style='color: red;'>❌ EXCEPCIÓN: " . $e->getMessage() . "</h3>";
}

echo "<br><a href='index.php'>Volver al inicio</a>";