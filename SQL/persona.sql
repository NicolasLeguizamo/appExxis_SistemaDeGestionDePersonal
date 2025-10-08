-- Script para MySQL 9.4: crea la base de datos y la tabla personas

-- Cambia estos nombres si lo necesitas
SET @db_name := 'ejercicioclase';

-- Crear base de datos si no existe (con UTF8MB4)
CREATE DATABASE IF NOT EXISTS `ejercicioclase`
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

-- Usar la base de datos
USE `ejercicioclase`;

-- Crear tabla personas
CREATE TABLE IF NOT EXISTS `personas`
(
    `id`             BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `identificacion` VARCHAR(20)     NOT NULL,
    `nombres`        VARCHAR(100)    NOT NULL,
    `apellidos`      VARCHAR(100)    NOT NULL,
    `correo`         VARCHAR(150)    NOT NULL,
    `telefono`       VARCHAR(30)     NULL,
    `creado_en`      TIMESTAMP       NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `actualizado_en` TIMESTAMP       NULL     DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_personas_identificacion` (`identificacion`),
    UNIQUE KEY `uq_personas_correo` (`correo`)
) ENGINE = InnoDB
  DEFAULT CHARSET = utf8mb4
  COLLATE = utf8mb4_unicode_ci;

-- Opcional: índices adicionales para búsquedas frecuentes
CREATE INDEX `idx_personas_apellidos` ON `personas` (`apellidos`);
CREATE INDEX `idx_personas_nombres` ON `personas` (`nombres`);

-- Datos de prueba iniciales
insert into ejercicioclase.personas (id, identificacion, nombres, apellidos, correo, telefono, creado_en, actualizado_en)
values  (1, '123', 'Edisson', 'Medina', '123@14.com', '1123', '2025-09-24 16:39:37', '2025-09-24 16:56:49'),
        (2, '321', 'Andres', 'Castellanos', '123@32.com', '314', '2025-09-24 16:58:12', '2025-09-24 17:05:41'),
        (3, '4321', 'Camilo', 'Parra', '321@50.com', '432', '2025-09-24 17:05:41', '2025-09-24 17:05:41');