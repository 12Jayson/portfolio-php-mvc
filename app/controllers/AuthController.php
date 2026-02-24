<?php
require_once __DIR__ . '/../../config/database.php';

class AuthController {
    /**
     * Valida las credenciales de acceso
     */
    public function login($username, $password) {
        $database = new Database();
        $db = $database->getConnection();

        try {
            // Buscamos en la tabla admins (donde está jayson_admin)
            $query = "SELECT * FROM admins WHERE username = :user LIMIT 1";
            $stmt = $db->prepare($query);
            $stmt->bindParam(':user', $username);
            $stmt->execute();

            $admin = $stmt->fetch(PDO::FETCH_ASSOC);

            // Verificación con password_verify (el hash de tu captura para '1234')
            if ($admin && password_verify($password, $admin['password'])) {
                
                // Aseguramos que la sesión esté activa
                if (session_status() === PHP_SESSION_NONE) {
                    session_start();
                }

                $_SESSION['admin_id'] = $admin['id'];
                $_SESSION['admin_user'] = $admin['username'];
                
                /**
                 * Definimos el ROL.
                 * Esto permitirá que el sidebar muestre el Dashboard de Mensajes
                 * y oculte las opciones de usuario (Order History, etc.)
                 */
                $_SESSION['role'] = 'admin'; 

                // Actualizamos el último acceso en HeidiSQL
                $update = $db->prepare("UPDATE admins SET last_login = NOW() WHERE id = :id");
                $update->execute(['id' => $admin['id']]);
                
                return true;
            }
            
            return false;

        } catch (PDOException $e) {
            error_log("Error en AuthController: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Cierra la sesión de forma limpia
     */
    public function logout() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        session_unset();
        session_destroy();
        header("Location: login.php");
        exit;
    }
}