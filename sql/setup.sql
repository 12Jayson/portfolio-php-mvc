-- Crear la base de datos si no existe
CREATE DATABASE IF NOT EXISTS portfolio_db;
USE portfolio_db;

-- 1. Tabla de Administradores (Para el login de jayson_admin)
CREATE TABLE IF NOT EXISTS admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    last_login DATETIME DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- 2. Tabla de Mensajes de Contacto (La que ves en tu dashboard)
CREATE TABLE IF NOT EXISTS contact_messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    message TEXT NOT NULL,
    status ENUM('unread', 'read') DEFAULT 'unread',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- 3. Tabla de Usuarios (Para la lógica de pedidos e historial)
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    fullname VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'user') DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- INSERCIÓN DE DATOS INICIALES
-- Insertamos a jayson_admin con la contraseña '1234' (Hash verificado en tu captura 003603.png)
INSERT INTO admins (username, password) 
VALUES ('jayson_admin', '$2y$10$e/7JXEHM3wTzibg2sN0yyu8uv/rOAv8Dl5GYUpy/ZExUwzP8PqRxO')
ON DUPLICATE KEY UPDATE username=username;

-- Insertamos un mensaje de prueba para ver en el dashboard
INSERT INTO contact_messages (name, email, message) 
VALUES ('Samerly Perfumes', 'jaysonrojas281@gmail.com', 'Hola, solicito información sobre los servicios de ERP.');