-- phpMyAdmin SQL Dump
-- version 6.0.0-dev+20261105.6f240a8f64
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Nov 29, 2026 at 07:30 PM
-- Server version: 8.4.3
-- PHP Version: 8.3.36

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `foodpass_db2.1`
--

-- --------------------------------------------------------

--
-- Table structure for table `audit_logs`
--
CREATE TABLE IF NOT EXISTS `audit_logs` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `evento_codigo` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `modulo` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `descripcion` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `actor_id` bigint UNSIGNED DEFAULT NULL,
  `actor_nombre` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `actor_rol` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `ip_address` varchar(45) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `metadata_json` json DEFAULT NULL,
  `hash_integridad` varchar(64) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `audit_logs`
--

INSERT INTO `audit_logs` (`id`, `evento_codigo`, `modulo`, `descripcion`, `actor_id`, `actor_nombre`, `actor_rol`, `ip_address`, `metadata_json`, `hash_integridad`, `created_at`) VALUES
(1, 'PADRON_SINCRONIZADO', 'Administración', 'Padrón oficial sincronizado con archivo \'pad6F8B.tmp.csv\'. Activados: 3, Inactivados: 3, Errores: 0 por Test Automático.', NULL, 'Sistema Automatizado / Guest', 'SYSTEM', '127.0.0.1', '{\"archivo\": \"pad6F8B.tmp.csv\", \"errores\": 0, \"carga_id\": 1, \"activados\": 3, \"inactivados\": 3}', 'a09967ee8d74fc5e7a3aa825a81b47a3e32ba07c635d6af841b434598f2df942', '2026-11-17 09:26:50'),
(2, 'QR_ENVIADO_CORREO', 'Beneficios SENA', 'Credencial QR FP-QR-TEST-1794889579 enviada satisfactoriamente al correo carlos.aprendiz@soy.sena.edu.co.', 3, 'Carlos Santiago Aprendiz', 'ROLE_APRENDIZ', '127.0.0.1', '{\"email\": \"carlos.aprendiz@soy.sena.edu.co\", \"canje_id\": 1, \"codigo_qr\": \"FP-QR-TEST-1794889579\", \"fecha_canje\": \"2026-11-17T00:00:00.000000Z\"}', '7b4f5a4e6de7fbce66f7a8f663eb8a89b484006587e5d1bc25035603ba8002a3', '2026-11-17 09:57:21')
ON DUPLICATE KEY UPDATE `id`=`id`;

-- --------------------------------------------------------

--
-- Table structure for table `beneficiarios_sena`
--
CREATE TABLE IF NOT EXISTS `beneficiarios_sena` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `numero_documento` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nombre_completo` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `activo` tinyint(1) NOT NULL DEFAULT '1',
  `sincronizado_at` timestamp NULL DEFAULT NULL,
  `creado_en` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `actualizado_en` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `beneficiarios_sena`
--

INSERT INTO `beneficiarios_sena` (`id`, `numero_documento`, `nombre_completo`, `email`, `activo`, `sincronizado_at`, `creado_en`, `actualizado_en`) VALUES
(1, '1144098312', 'Carlos Eduardo Aprendiz', 'carlos.aprendiz@soy.sena.edu.co', 1, '2026-11-17 09:26:50', '2026-11-17 04:08:02', '2026-11-17 09:26:50'),
(2, '1144098312', 'Jose Alejandro Delgado', 'jose.delgado@soy.sena.edu.co', 1, '2026-11-17 04:08:02', '2026-11-17 04:08:02', '2026-11-17 04:08:02'),
(3, '1006508918', 'Laura Camila Silva', 'laura.silva@soy.sena.edu.co', 0, '2026-11-17 09:26:50', '2026-11-17 04:08:02', '2026-11-17 09:26:50'),
(4, '1098456789', 'Ana María Rodríguez', 'ana@soy.sena.edu.co', 0, '2026-11-17 09:26:50', '2026-11-17 04:08:02', '2026-11-17 09:26:50'),
(5, '1006441023', 'Luisa Fernanda Lane', 'luisa@soy.sena.edu.co', 0, '2026-11-17 09:26:50', '2026-11-17 04:08:02', '2026-11-17 09:26:50'),
(6, '1001001001', 'Nuevo Aprendiz Beneficiario Uno', 'nuevo1@sena.edu.co', 1, '2026-11-17 09:26:50', '2026-11-17 09:26:50', '2026-11-17 09:26:50'),
(7, '1002002002', 'Nuevo Aprendiz Beneficiario Dos', 'nuevo2@sena.edu.co', 1, '2026-11-17 09:26:50', '2026-11-17 09:26:50', '2026-11-17 09:26:50'),
(8, '90000000001', 'Beneficiario de Prueba', 'beneficiario.prueba@example.test', 1, '2026-11-28 23:25:54', '2026-11-28 23:25:54', '2026-11-28 23:25:54')
ON DUPLICATE KEY UPDATE `id`=`id`;

-- --------------------------------------------------------

--
-- Table structure for table `categorias`
--
CREATE TABLE IF NOT EXISTS `categorias` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nombre` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `descripcion` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `categorias` (`id`, `nombre`, `descripcion`) VALUES
(1, 'Almuerzo Ejecutivo', 'Plato fuerte del día'),
(2, 'Bebidas Calientes', 'Café, chocolate, infusiones'),
(3, 'Postres', 'Dulces después del almuerzo')
ON DUPLICATE KEY UPDATE `id`=`id`;

-- --------------------------------------------------------

--
-- Table structure for table `restaurantes`
--
CREATE TABLE IF NOT EXISTS `restaurantes` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `nombre` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `direccion` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `telefono` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `creado_en` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `actualizado_en` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `restaurantes` (`id`, `nombre`, `direccion`, `telefono`, `creado_en`, `actualizado_en`) VALUES
(1, 'FoodPass Café', 'Calle 123 #45-67', '3001234567', '2026-11-12 17:02:05', '2026-11-12 17:02:05')
ON DUPLICATE KEY UPDATE `id`=`id`;

-- --------------------------------------------------------

--
-- Table structure for table `roles`
--
CREATE TABLE IF NOT EXISTS `roles` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `nombre` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `descripcion` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `nombre` (`nombre`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `roles` (`id`, `nombre`, `descripcion`) VALUES
(1, 'admin', 'Administrador del sistema'),
(2, 'instructor', 'Líder o instructor'),
(3, 'tecnico', 'Técnico con permisos de gestión'),
(4, 'cliente', 'Usuario final'),
(5, 'beneficiario', 'Beneficiario')
ON DUPLICATE KEY UPDATE `id`=`id`;

-- --------------------------------------------------------

--
-- Table structure for table `usuarios`
--
CREATE TABLE IF NOT EXISTS `usuarios` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `nombre` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `password_hash` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `documento` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `activo` tinyint(1) NOT NULL DEFAULT '1',
  `creado_en` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `actualizado_en` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `usuarios` (`id`, `nombre`, `email`, `password_hash`, `documento`, `activo`, `creado_en`, `actualizado_en`) VALUES
(1, 'Administrador SENA FoodPass', 'admin@foodpass.com', '$2y$10$IvfzIH7WXlmtkYa6KnzdienHw7afoFHKJfXveEje7OxL3S/1S9rPi', '123456789', 1, '2026-11-12 17:02:05', '2026-11-17 09:44:38'),
(2, 'Instructor SENA CEAI', 'instructor@foodpass.com', '$2y$10$IvfzIH7WXlmtkYa6KnzdienHw7afoFHKJfXveEje7OxL3S/1S9rPi', '987654321', 1, '2026-11-17 04:08:02', '2026-11-17 04:08:02'),
(3, 'Carlos Santiago Aprendiz', 'carlos.aprendiz@soy.sena.edu.co', '$2y$10$IvfzIH7WXlmtkYa6KnzdienHw7afoFHKJfXveEje7OxL3S/1S9rPi', '1005894321', 1, '2026-11-17 04:08:02', '2026-11-17 09:26:50'),
(4, 'Juan Aprendiz Regular', 'aprendiz@foodpass.com', '$2y$10$IvfzIH7WXlmtkYa6KnzdienHw7afoFHKJfXveEje7OxL3S/1S9rPi', '1006999888', 1, '2026-11-17 04:08:02', '2026-11-17 04:08:02'),
(5, 'Nuevo Usuario Google Test', 'prueba.google.1794891211@gmail.com', '$2y$12$yYsWBtFpGK9iERtlAkrsx.D9AvqV37Zeu9ROsLCSuXF3FRYiaCuR6', NULL, 1, '2026-11-17 09:53:31', '2026-11-17 09:53:31'),
(6, 'Nuevo Usuario Google Test', 'prueba.google.1794891250@gmail.com', '$2y$12$bzp6XkFlzRdSt/nRp1hB0.SV2BKFNSxnemhCswW.w7s22YpIdGNYW', NULL, 1, '2026-11-17 09:54:10', '2026-11-17 09:54:10'),
(8, 'Beneficiario de Prueba', 'beneficiario.prueba@example.test', '$2y$12$pEPoKk8Y0A4QPZh0A.v38eiDB7LBEKhzAc0JFJOGC3LvI8hVC7.XO', '90000000001', 1, '2026-11-28 23:28:05', '2026-11-30 00:13:46')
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
  CONSTRAINT `fk_rol_usuario_rol` FOREIGN KEY (`rol_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_rol_usuario_usuario` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `rol_usuario` (`usuario_id`, `rol_id`) VALUES
(1, 1),
(2, 2),
(3, 4),
(4, 4),
(5, 4),
(6, 4),
(8, 5)
ON DUPLICATE KEY UPDATE `usuario_id`=`usuario_id`;

-- --------------------------------------------------------

--
-- Table structure for table `platillos`
--
CREATE TABLE IF NOT EXISTS `platillos` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `restaurante_id` bigint UNSIGNED NOT NULL,
  `categoria_id` int NOT NULL,
  `nombre` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `descripcion` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `precio` decimal(10,2) NOT NULL,
  `ingredientes` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `imagen` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `disponible` tinyint(1) NOT NULL DEFAULT '1',
  `stock` int DEFAULT NULL,
  `creado_en` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `actualizado_en` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `momento` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'almuerzo',
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_restaurante_nombre` (`restaurante_id`,`nombre`),
  KEY `fk_platillos_categoria` (`categoria_id`),
  CONSTRAINT `fk_platillos_categoria` FOREIGN KEY (`categoria_id`) REFERENCES `categorias` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `fk_platillos_restaurante` FOREIGN KEY (`restaurante_id`) REFERENCES `restaurantes` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `platillos` (`id`, `restaurante_id`, `categoria_id`, `nombre`, `descripcion`, `precio`, `ingredientes`, `imagen`, `disponible`, `stock`, `creado_en`, `actualizado_en`, `momento`) VALUES
(1, 1, 1, 'Arvejas', 'Arvejas tiernas guisadas con hogao y un toque de color.', 2500.00, 'Arvejas, tomate, cebolla, ajo, comino, color, sal', NULL, 1, NULL, '2026-11-12 17:02:05', '2026-11-12 17:02:05', 'almuerzo'),
(2, 1, 1, 'Ensalada Fresca', 'Ensalada del día con verduras frescas y aderezo de limón.', 3500.00, 'Lechuga, tomate, pepino, zanahoria, limón, sal, aceite de oliva', NULL, 1, NULL, '2026-11-12 17:02:05', '2026-11-12 17:02:05', 'almuerzo'),
(3, 1, 1, 'Frijoles', 'Frijoles rojos o negros cocidos con hogao.', 2500.00, 'Frijoles, tomate, cebolla larga, ajo, comino, color, cilantro', NULL, 1, NULL, '2026-11-12 17:02:05', '2026-11-12 17:02:05', 'almuerzo'),
(4, 1, 1, 'Lentejas', 'Sopa espesa de lentejas con plátano maduro y zanahoria.', 2500.00, 'Lentejas, plátano maduro, zanahoria, cebolla, ajo, comino, sal', NULL, 1, NULL, '2026-11-12 17:02:05', '2026-11-12 17:02:05', 'almuerzo'),
(5, 1, 1, 'Puré de Papa', 'Puré cremoso de papa criolla con mantequilla.', 3000.00, 'Papa criolla, mantequilla, leche, sal, pimienta', NULL, 1, NULL, '2026-11-12 17:02:05', '2026-11-12 17:02:05', 'almuerzo'),
(6, 1, 1, 'Verduras Variadas', 'Mezcla de verduras al vapor.', 3000.00, 'Brócoli, zanahoria, habichuela, calabacín, sal, aceite', NULL, 1, NULL, '2026-11-12 17:02:05', '2026-11-12 17:02:05', 'almuerzo'),
(7, 1, 2, 'Arroz con Pollo', 'Arroz con pollo y vegetales.', 8500.00, 'Arroz, pollo, zanahoria, arveja, ajo, cebolla, comino, color, sal', NULL, 0, NULL, '2026-11-12 17:02:05', '2026-11-12 17:02:05', 'almuerzo'),
(8, 1, 1, 'Carne de Cerdo', 'Carne de cerdo guisada en salsa criolla.', 9000.00, 'Cerdo, tomate, cebolla, ajo, comino, color, cilantro, sal', NULL, 1, NULL, '2026-11-12 17:02:05', '2026-11-12 17:02:05', 'almuerzo'),
(9, 1, 1, 'Carne de Res', 'Bistec de res en salsa criolla.', 9500.00, 'Res, tomate, cebolla larga, ajo, comino, sal, pimienta', NULL, 1, NULL, '2026-11-12 17:02:05', '2026-11-12 17:02:05', 'almuerzo'),
(10, 1, 1, 'Pollo Guisado', 'Pollo en salsa de tomate con arroz y ensalada.', 8000.00, 'Pollo, tomate, cebolla, ajo, pimentón, comino, laurel, sal', NULL, 1, NULL, '2026-11-12 17:02:05', '2026-11-12 17:02:05', 'almuerzo'),
(11, 1, 1, 'arroz de verduras', 'es sabroza para el medio dia', 8500.00, NULL, 'platillos/dJeJi38OH0SM3a5jwEOXBzFziD89sjduhAxsBfoV.jpg', 1, NULL, '2026-11-28 23:58:23', '2026-11-29 00:00:04', 'almuerzo'),
(12, 1, 1, 'pescado', 'es buen opara desayudar', 8555.00, NULL, 'platillos/zwC8tDy4Jr1rbWE8e2twzzngjCXfB20haBOGemls.jpg', 1, NULL, '2026-11-29 05:18:23', '2026-11-29 05:18:23', 'desayuno')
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
  `monto` decimal(10,2) NOT NULL DEFAULT '0.00',
  `fecha_canje` date DEFAULT NULL,
  `periodo` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `estado` enum('entregado','pendiente','rechazado') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'entregado',
  `detalle` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `codigo_qr` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `expira_en` timestamp NULL DEFAULT NULL,
  `creado_en` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `actualizado_en` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_usuario_periodo` (`usuario_id`,`periodo`),
  UNIQUE KEY `codigo_qr` (`codigo_qr`),
  KEY `fk_canje_beneficiario` (`beneficiario_sena_id`),
  KEY `fk_canje_restaurante` (`restaurante_id`),
  CONSTRAINT `fk_canje_beneficiario` FOREIGN KEY (`beneficiario_sena_id`) REFERENCES `beneficiarios_sena` (`id`) ON DELETE SET NULL,
  CONSTRAINT `fk_canje_restaurante` FOREIGN KEY (`restaurante_id`) REFERENCES `restaurantes` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `fk_canje_usuario` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `canjes` (`id`, `usuario_id`, `beneficiario_sena_id`, `restaurante_id`, `monto`, `fecha_canje`, `periodo`, `estado`, `detalle`, `codigo_qr`, `expira_en`, `creado_en`, `actualizado_en`) VALUES
(1, 3, 1, 1, 0.00, '2026-11-17', '2026-11-17 04:26:20', 'pendiente', 'Beneficio Almuerzo SENA', 'FP-QR-TEST-1794889579', '2026-11-18 05:00:00', '2026-11-17 09:26:20', '2026-11-17 09:26:20'),
(2, 8, 8, 1, 0.00, '2026-11-28', '2026-11-28 18:28:55', 'pendiente', 'Beneficio Almuerzo SENA', 'FP-QR-8-20261128182855-8XE3GKCRGF', '2026-11-29 05:00:00', '2026-11-28 23:28:55', '2026-11-28 23:28:55')
ON DUPLICATE KEY UPDATE `id`=`id`;

-- --------------------------------------------------------

--
-- Table structure for table `pedidos`
--
CREATE TABLE IF NOT EXISTS `pedidos` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `usuario_id` bigint UNSIGNED NOT NULL,
  `restaurante_id` bigint UNSIGNED NOT NULL,
  `total` decimal(10,2) NOT NULL,
  `estado` enum('pendiente','preparacion','entregado','cancelado') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pendiente',
  `fecha_pedido` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `creado_en` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `actualizado_en` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `fk_pedidos_usuario` (`usuario_id`),
  KEY `fk_pedidos_restaurante` (`restaurante_id`),
  CONSTRAINT `fk_pedidos_restaurante` FOREIGN KEY (`restaurante_id`) REFERENCES `restaurantes` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `fk_pedidos_usuario` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `pedidos` (`id`, `usuario_id`, `restaurante_id`, `total`, `estado`, `fecha_pedido`, `creado_en`, `actualizado_en`) VALUES
(1, 3, 1, 2500.00, 'pendiente', '2026-11-17 09:56:57', '2026-11-17 09:56:57', '2026-11-17 09:56:57'),
(2, 8, 1, 2500.00, 'pendiente', '2026-11-29 00:20:58', '2026-11-29 00:20:58', '2026-11-29 00:20:58'),
(3, 8, 1, 17000.00, 'pendiente', '2026-11-29 02:20:13', '2026-11-29 02:20:13', '2026-11-29 02:20:13')
ON DUPLICATE KEY UPDATE `id`=`id`;

-- --------------------------------------------------------

--
-- Table structure for table `detalle_pedidos`
--
CREATE TABLE IF NOT EXISTS `detalle_pedidos` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `pedido_id` bigint UNSIGNED NOT NULL,
  `platillo_id` bigint UNSIGNED NOT NULL,
  `cantidad` int NOT NULL,
  `precio_unitario` decimal(10,2) NOT NULL,
  `creado_en` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `actualizado_en` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `fk_detalle_pedido` (`pedido_id`),
  KEY `fk_detalle_platillo` (`platillo_id`),
  CONSTRAINT `fk_detalle_pedido` FOREIGN KEY (`pedido_id`) REFERENCES `pedidos` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_detalle_platillo` FOREIGN KEY (`platillo_id`) REFERENCES `platillos` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `detalle_pedidos` (`id`, `pedido_id`, `platillo_id`, `cantidad`, `precio_unitario`, `creado_en`, `actualizado_en`) VALUES
(1, 1, 1, 1, 2500.00, '2026-11-17 09:56:57', '2026-11-17 09:56:57'),
(2, 2, 1, 1, 2500.00, '2026-11-29 00:20:58', '2026-11-29 00:20:58'),
(3, 3, 11, 2, 8500.00, '2026-11-29 02:20:13', '2026-11-29 02:20:13')
ON DUPLICATE KEY UPDATE `id`=`id`;

COMMIT;
