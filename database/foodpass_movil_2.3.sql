-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Nov 29, 2026 at 08:06 PM
-- Server version: 8.0.44
-- PHP Version: 8.3.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `foodpass_db2.3` (Móvil)
--

-- --------------------------------------------------------

--
-- Table structure for table `beneficiarios_sena`
--
CREATE TABLE IF NOT EXISTS `beneficiarios_sena` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `numero_documento` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nombre_completo` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `activo` tinyint(1) NOT NULL DEFAULT '1',
  `sincronizado_at` timestamp NULL DEFAULT NULL,
  `creado_en` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `actualizado_en` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `categorias`
--
CREATE TABLE IF NOT EXISTS `categorias` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nombre` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `descripcion` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `categorias` (`id`, `nombre`, `descripcion`) VALUES
(1, 'Almuerzo', 'Plato fuerte del día'),
(2, 'Desayuno', 'plato medio de la mañana'),
(3, 'refrigerio', 'plato medio de la tarde')
ON DUPLICATE KEY UPDATE `id`=`id`;

-- --------------------------------------------------------

--
-- Table structure for table `restaurantes`
--
CREATE TABLE IF NOT EXISTS `restaurantes` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `nombre` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `direccion` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `telefono` varchar(30) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `creado_en` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `actualizado_en` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `restaurantes` (`id`, `nombre`, `direccion`, `telefono`, `creado_en`, `actualizado_en`) VALUES
(1, 'Sena Salomia', 'Calle 123 #45-67', '3001234567', '2026-11-12 18:03:04', '2026-11-12 18:04:31')
ON DUPLICATE KEY UPDATE `id`=`id`;

-- --------------------------------------------------------

--
-- Table structure for table `roles`
--
CREATE TABLE IF NOT EXISTS `roles` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `nombre` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `descripcion` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `nombre` (`nombre`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `roles` (`id`, `nombre`, `descripcion`) VALUES
(1, 'admin', 'Administrador del sistema'),
(2, 'instructor', 'Líder o instructor'),
(3, 'tecnico', 'Técnico con permisos de gestión'),
(4, 'cliente', 'Usuario final'),
(5, 'beneficiario', 'Usuario beneficiario SENA FoodPass')
ON DUPLICATE KEY UPDATE `id`=`id`;

-- --------------------------------------------------------

--
-- Table structure for table `usuarios`
--
CREATE TABLE IF NOT EXISTS `usuarios` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `nombre` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `password_hash` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `documento` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `ficha` varchar(10) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tipo_comida` enum('Desayuno','Almuerzo','Refrigerio') COLLATE utf8mb4_unicode_ci DEFAULT 'Almuerzo',
  `activo` tinyint(1) NOT NULL DEFAULT '1',
  `creado_en` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `actualizado_en` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `usuarios` (`id`, `nombre`, `email`, `password_hash`, `documento`, `ficha`, `tipo_comida`, `activo`, `creado_en`, `actualizado_en`) VALUES
(1, 'Administrador', 'admin@foodpass.com', '\\.t8eSUB85c/TzRy9OYsph5Ze4brfWYtXURZAjZ9v9ZhgEE82', '123456789', NULL, 'Almuerzo', 1, '2026-11-12 18:03:04', '2026-11-29 19:57:58'),
(2, 'Felipe Rios Garcia', 'beneficiario.felipe.rios1@sena.edu.co', '$2b$10$PYEjFg5lvid3Dk28kqV3z.ljTfVIPowJUjdOgUtJkSKruu66xJ4oq', '1040000029', '2871401', 'Desayuno', 1, '2026-11-19 17:02:58', '2026-11-29 19:28:06'),
(3, 'Isabella Silva Amaya', 'beneficiario.isabella.silva2@sena.edu.co', '$2b$10$PYEjFg5lvid3Dk28kqV3z.ljTfVIPowJUjdOgUtJkSKruu66xJ4oq', '1040000058', '2871402', 'Almuerzo', 1, '2026-11-19 17:02:58', '2026-11-19 17:02:58'),
(4, 'Nicolas Ramirez Mendoza', 'beneficiario.nicolas.ramirez3@sena.edu.co', '$2b$10$PYEjFg5lvid3Dk28kqV3z.ljTfVIPowJUjdOgUtJkSKruu66xJ4oq', '1040000087', '2871403', 'Refrigerio', 1, '2026-11-19 17:02:58', '2026-11-24 22:21:37'),
(102, 'yostin', 'yostin@gmail.com', '$2b$10$7SAGhZewsVZC8zJS3Lplz.aySN0COWkG9zNwELck/BELJCnKjkjQi', '1234567891', '3177645', 'Almuerzo', 1, '2026-11-19 21:18:45', '2026-11-19 21:18:45')
ON DUPLICATE KEY UPDATE `id`=`id`;

-- --------------------------------------------------------

--
-- Table structure for table `rol_usuario`
--
CREATE TABLE IF NOT EXISTS `rol_usuario` (
  `usuario_id` bigint UNSIGNED NOT NULL,
  `rol_id` bigint UNSIGNED NOT NULL,
  PRIMARY KEY (`usuario_id`,`rol_id`),
  KEY `fk_rol_usuario_rol` (`rol_id`),
  CONSTRAINT `fk_rol_usuario_rol_movil` FOREIGN KEY (`rol_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_rol_usuario_usuario_movil` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `rol_usuario` (`usuario_id`, `rol_id`) VALUES
(1, 1),
(2, 5),
(3, 5),
(4, 5),
(102, 5)
ON DUPLICATE KEY UPDATE `usuario_id`=`usuario_id`;

-- --------------------------------------------------------

--
-- Table structure for table `platillos`
--
CREATE TABLE IF NOT EXISTS `platillos` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `restaurante_id` bigint UNSIGNED NOT NULL,
  `categoria_id` int NOT NULL,
  `nombre` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `descripcion` text COLLATE utf8mb4_unicode_ci,
  `ingredientes` text COLLATE utf8mb4_unicode_ci,
  `imagen` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `disponible` tinyint(1) NOT NULL DEFAULT '1',
  `creado_en` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `actualizado_en` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_restaurante_nombre` (`restaurante_id`,`nombre`),
  KEY `fk_platillos_categoria` (`categoria_id`),
  CONSTRAINT `fk_platillos_categoria_movil` FOREIGN KEY (`categoria_id`) REFERENCES `categorias` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `fk_platillos_restaurante_movil` FOREIGN KEY (`restaurante_id`) REFERENCES `restaurantes` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `platillos` (`id`, `restaurante_id`, `categoria_id`, `nombre`, `descripcion`, `ingredientes`, `imagen`, `disponible`, `creado_en`, `actualizado_en`) VALUES
(1, 1, 1, 'Arvejas', 'Arvejas tiernas guisadas con hogao y un toque de color.', 'Arvejas, tomate, cebolla, ajo, comino, color, sal', NULL, 1, '2026-11-12 18:03:04', '2026-11-12 18:03:04'),
(2, 1, 1, 'Ensalada Fresca', 'Ensalada del día con verduras frescas y aderezo de limón.', 'Lechuga, tomate, pepino, zanahoria, limón, sal, aceite de oliva', NULL, 1, '2026-11-12 18:03:04', '2026-11-12 18:03:04'),
(3, 1, 1, 'Frijoles', 'Frijoles rojos o negros cocidos con hogao.', 'Frijoles, tomate, cebolla larga, ajo, comino, color, cilantro', NULL, 1, '2026-11-12 18:03:04', '2026-11-12 18:03:04'),
(11, 1, 2, 'Huevos rancheros', 'Huevos fritos sobre tortilla de maíz con salsa criolla y arepa', 'Tortilla, maíz, salsa criolla, queso y arepa', NULL, 1, '2026-11-28 00:08:54', '2026-11-28 00:08:54')
ON DUPLICATE KEY UPDATE `id`=`id`;

-- --------------------------------------------------------

--
-- Table structure for table `canjes`
--
CREATE TABLE IF NOT EXISTS `canjes` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `usuario_id` bigint UNSIGNED NOT NULL,
  `beneficiario_sena_id` bigint UNSIGNED DEFAULT NULL,
  `restaurante_id` bigint UNSIGNED NOT NULL,
  `tipo_canje` enum('Desayuno','Almuerzo','Refrigerio') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Almuerzo',
  `monto` decimal(10,2) NOT NULL DEFAULT '0.00',
  `fecha_canje` datetime DEFAULT NULL,
  `periodo` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `estado` enum('entregado','pendiente','rechazado') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'entregado',
  `detalle` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `creado_en` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `actualizado_en` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_usuario_periodo` (`usuario_id`,`periodo`),
  KEY `fk_canje_beneficiario` (`beneficiario_sena_id`),
  KEY `fk_canje_restaurante` (`restaurante_id`),
  CONSTRAINT `fk_canje_beneficiario_movil` FOREIGN KEY (`beneficiario_sena_id`) REFERENCES `beneficiarios_sena` (`id`) ON DELETE SET NULL,
  CONSTRAINT `fk_canje_restaurante_movil` FOREIGN KEY (`restaurante_id`) REFERENCES `restaurantes` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `fk_canje_usuario_movil` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `notificaciones`
--
CREATE TABLE IF NOT EXISTS `notificaciones` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `usuario_id` bigint UNSIGNED NOT NULL,
  `tipo` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'general',
  `titulo` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `mensaje` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `leida` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_notificaciones_usuario_leida` (`usuario_id`,`leida`,`created_at`),
  CONSTRAINT `fk_notificaciones_usuario` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `push_tokens`
--
CREATE TABLE IF NOT EXISTS `push_tokens` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `usuario_id` bigint UNSIGNED NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `plataforma` varchar(30) COLLATE utf8mb4_unicode_ci DEFAULT 'android',
  `activo` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_push_tokens_token` (`token`),
  KEY `idx_push_tokens_usuario_activo` (`usuario_id`,`activo`),
  CONSTRAINT `fk_push_tokens_usuario` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `qr_tokens`
--
CREATE TABLE IF NOT EXISTS `qr_tokens` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `usuario_id` bigint UNSIGNED NOT NULL,
  `token` varchar(64) COLLATE utf8mb4_unicode_ci NOT NULL,
  `code` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tipo_canje` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `expires_at` datetime NOT NULL,
  `usado` tinyint(1) DEFAULT '0',
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `token` (`token`),
  KEY `fk_qr_usuario` (`usuario_id`),
  KEY `idx_qr_token` (`token`),
  CONSTRAINT `fk_qr_usuario` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `sesiones_activas`
--
CREATE TABLE IF NOT EXISTS `sesiones_activas` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `usuario_id` bigint UNSIGNED NOT NULL,
  `token_id` varchar(64) COLLATE utf8mb4_unicode_ci NOT NULL,
  `plataforma` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'mobile',
  `dispositivo` varchar(150) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `sistema_operativo` varchar(80) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `navegador` varchar(80) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `activo` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_sesiones_token_id` (`token_id`),
  KEY `idx_sesiones_usuario_activo` (`usuario_id`,`activo`),
  CONSTRAINT `fk_sesiones_usuario` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `historial_inicios`
--
CREATE TABLE IF NOT EXISTS `historial_inicios` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `usuario_id` bigint UNSIGNED NOT NULL,
  `dispositivo` varchar(150) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `plataforma` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'mobile',
  `fecha_inicio` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_historial_usuario_fecha` (`usuario_id`,`fecha_inicio`),
  CONSTRAINT `fk_historial_usuario` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

COMMIT;
