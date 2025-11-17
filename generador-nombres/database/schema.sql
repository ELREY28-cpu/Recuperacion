-- Generador de Nombres - Script de Base de Datos
-- Crear base de datos y tabla

CREATE DATABASE IF NOT EXISTS `name_generator` 
CHARACTER SET utf8mb4 
COLLATE utf8mb4_unicode_ci;

USE `name_generator`;

CREATE TABLE IF NOT EXISTS `generated_names` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(255) NOT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  INDEX `idx_name` (`name`(100)),
  INDEX `idx_created` (`created_at`)
) ENGINE=InnoDB 
DEFAULT CHARSET=utf8mb4 
COLLATE=utf8mb4_unicode_ci;
