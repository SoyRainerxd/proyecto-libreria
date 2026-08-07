-- Tabla contacto: almacena los mensajes enviados desde el formulario de contacto
-- Ejecutar este script DESPUÉS de importar dblibreria.sql, dentro de la misma base de datos
-- (en phpMyAdmin, selecciona primero tu base de datos y luego importa este archivo).

CREATE TABLE IF NOT EXISTS `contacto` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `fecha` DATETIME NOT NULL,
  `nombre` VARCHAR(100) NOT NULL,
  `correo` VARCHAR(100) NOT NULL,
  `asunto` VARCHAR(150) NOT NULL,
  `comentario` TEXT NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
