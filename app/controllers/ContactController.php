<?php
// app/controllers/ContactController.php

require_once __DIR__ . '/../../config/database.php';

class ContactController {
    
    // Método existente para insertar mensajes
    public function submitForm($name, $email, $message) {
        $database = new Database();
        $db = $database->getConnection();

        $name    = strip_tags($name);
        $email   = strip_tags($email);
        $message = strip_tags($message);

        if (!empty($name) && !empty($email) && !empty($message)) {
            try {
                $query = "INSERT INTO contact_messages (name, email, message) VALUES (:n, :e, :m)";
                $stmt = $db->prepare($query);
                $stmt->bindParam(':n', $name);
                $stmt->bindParam(':e', $email);
                $stmt->bindParam(':m', $message);
                return $stmt->execute();
            } catch (PDOException $e) {
                error_log("Error DB: " . $e->getMessage());
                return false;
            }
        }
        return false;
    }

    // NUEVO: Método para que el Admin vea los mensajes
    public function getMessages() {
        $database = new Database();
        $db = $database->getConnection();
        
        try {
            $query = "SELECT * FROM contact_messages ORDER BY created_at DESC";
            $stmt = $db->prepare($query);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Error al obtener mensajes: " . $e->getMessage());
            return [];
        }
    }
}