-- =============================================
--   SISTEMA AMELIA - Base de Datos MySQL
--   Ejecutar en phpMyAdmin o MySQL 
-- =============================================

-- 1. Crear la base de datos
CREATE DATABASE IF NOT EXISTS sistema_amelia
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

-- 2. Seleccionar la base de datos
USE sistema_amelia;

-- 3. Crear la tabla de usuarios
CREATE TABLE IF NOT EXISTS usuarios (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    nombre      VARCHAR(100)        NOT NULL,
    email       VARCHAR(150)        NOT NULL UNIQUE,
    password    VARCHAR(255)        NOT NULL,   
    creado_en   TIMESTAMP           DEFAULT CURRENT_TIMESTAMP
);


INSERT INTO usuarios (nombre, email, password)
VALUES (
    'Admin Prueba',
    'admin@amelia.com',
    '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi'
);

