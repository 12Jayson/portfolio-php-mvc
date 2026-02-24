<?php
// public/test_db.php

// Requerimos el archivo de configuración que ya tienes lleno (subiendo un nivel desde public)
require_once __DIR__ . '/../config/database.php';

header('Content-Type: text/plain; charset=utf-8');

echo "--- INICIANDO TEST DE CONEXIÓN ---" . PHP_EOL;

try {
    // Instanciamos la clase que vimos en tu captura de VS Code
    $database = new Database();
    $db = $database->getConnection();

    if ($db) {
        echo "✅ ÉXITO: PHP se ha conectado a MySQL correctamente." . PHP_EOL;
        
        // Verificamos si la tabla existe y cuántos mensajes hay
        $query = "SELECT COUNT(*) as total FROM contact_messages";
        $stmt = $db->prepare($query);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        
        echo "📊 Estado de la tabla 'contact_messages':" . PHP_EOL;
        echo "   Total de mensajes recibidos: " . $row['total'] . PHP_EOL;
        echo "----------------------------------" . PHP_EOL;
        echo "Todo listo para recibir propuestas de clientes." . PHP_EOL;
        
    } else {
        echo "❌ ERROR: El método getConnection() devolvió NULL." . PHP_EOL;
        echo "Revisa que los datos en config/database.php sean correctos." . PHP_EOL;
    }
} catch (PDOException $e) {
    echo "❌ ERROR DE PDO: " . $e->getMessage() . PHP_EOL;
} catch (Exception $e) {
    echo "❌ ERROR GENERAL: " . $e->getMessage() . PHP_EOL;
}

echo "--- FIN DEL TEST ---";