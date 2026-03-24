Sistema Amelia

Sistema Amelia es una aplicación web desarrollada con PHP y MySQL que permite registrar usuarios, iniciar sesión y acceder a un panel privado de manera segura.

El sistema funciona sobre un servidor local como XAMPP o AppServ, donde Apache ejecuta PHP y MySQL almacena la información de los usuarios.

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

🔹 Funcionamiento general

Primero, el usuario se registra completando un formulario.
Los datos enviados se procesan con POST, se validan y luego se guardan en la base de datos mediante INSERT INTO.

Cuando el usuario inicia sesión:

el sistema busca el correo en MySQL usando SELECT,
verifica la contraseña,
y crea una sesión segura con PHP Sessions.
🔹 Seguridad aplicada

Para proteger la información:

las contraseñas se guardan encriptadas con bcrypt,
se usan Prepared Statements para evitar ataques SQL Injection,
y la sesión se controla del lado del servidor.
🔹 Ventaja frente a LocalStorage

Antes los datos se guardaban en el navegador; ahora se almacenan en MySQL, lo que permite:

✅ mayor seguridad
✅ acceso desde cualquier dispositivo
✅ persistencia real de datos

🔹 Estructura del sistema

El proyecto está organizado en carpetas:

config/ → conexión a MySQL
includes/ → lógica PHP
pages/ → formularios y panel
css/ → estilos
js/ → validaciones y envío de datos
🔹 Flujo básico

Registro → Login → Verificación → Dashboard

👥 Desarrollado por Grupo 2