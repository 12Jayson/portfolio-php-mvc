<?php
require_once __DIR__ . '/../config/database.php';

$database = new Database();
$db = $database->getConnection();

$username = 'admin';
$password = '1234';
// Generamos el hash profesional
$passwordHash = password_hash($password, PASSWORD_DEFAULT);

try {
    // Primero limpiamos la tabla para evitar el error de "Duplicate entry" que vimos en tus capturas
    $db->exec("DELETE FROM admins WHERE username = '$username'");

    $sql = "INSERT INTO admins (username, password) VALUES (:username, :password)";
    $stmt = $db->prepare($sql);
    
    $stmt->bindParam(':username', $username);
    $stmt->bindParam(':password', $passwordHash);

    if ($stmt->execute()) {
        echo "<h3>¡Usuario creado con éxito!</h3>";
        echo "<b>Usuario:</b> " . $username . "<br>";
        echo "<b>Password:</b> " . $password . "<br>";
        echo "<b>Hash generado:</b> " . $passwordHash . "<br><br>";
        echo "<a href='login.php'>Ir al Login ahora</a>";
    }
} catch (PDOException $e) {
    echo "Error al insertar: " . $e->getMessage();
}