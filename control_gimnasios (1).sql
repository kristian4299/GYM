-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 07-11-2025 a las 14:49:31
-- Versión del servidor: 10.4.32-MariaDB
-- Versión de PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `control_gimnasios`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `accesos`
--

CREATE TABLE `accesos` (
  `id` int(11) NOT NULL,
  `cliente_id` int(11) NOT NULL,
  `gimnasio_id` int(11) NOT NULL,
  `fecha_hora` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `accesos`
--

INSERT INTO `accesos` (`id`, `cliente_id`, `gimnasio_id`, `fecha_hora`) VALUES
(1, 6, 3, '2025-11-01 11:30:44'),
(2, 8, 3, '2025-11-01 11:44:12'),
(3, 8, 3, '2025-11-01 11:44:40'),
(4, 6, 3, '2025-11-01 11:55:16'),
(5, 8, 3, '2025-11-01 11:55:46'),
(6, 7, 3, '2025-11-01 11:59:56'),
(7, 9, 3, '2025-11-04 11:41:50'),
(8, 6, 3, '2025-11-05 12:23:33'),
(9, 6, 3, '2025-11-05 12:29:28'),
(10, 6, 3, '2025-11-05 12:29:41'),
(11, 6, 3, '2025-11-05 12:32:30'),
(12, 7, 3, '2025-11-05 12:32:57'),
(13, 6, 3, '2025-11-05 12:35:08'),
(14, 6, 3, '2025-11-05 12:36:05'),
(15, 6, 3, '2025-11-05 12:37:04'),
(16, 6, 3, '2025-11-05 13:40:26'),
(17, 6, 3, '2025-11-05 13:41:42'),
(18, 6, 3, '2025-11-05 13:42:32'),
(19, 6, 3, '2025-11-05 13:44:30'),
(20, 6, 3, '2025-11-05 13:46:03'),
(21, 6, 3, '2025-11-05 13:47:22'),
(22, 6, 3, '2025-11-05 13:57:31'),
(23, 6, 3, '2025-11-05 14:13:01'),
(24, 6, 3, '2025-11-05 14:21:54'),
(25, 6, 3, '2025-11-05 14:23:26'),
(26, 6, 3, '2025-11-05 14:24:29'),
(27, 6, 3, '2025-11-05 14:56:42'),
(28, 6, 3, '2025-11-05 15:23:16'),
(29, 6, 3, '2025-11-05 16:02:47'),
(30, 6, 3, '2025-11-05 20:30:22'),
(31, 6, 3, '2025-11-05 20:54:44'),
(32, 6, 3, '2025-11-05 20:58:55'),
(33, 7, 3, '2025-11-05 20:59:05'),
(34, 6, 3, '2025-11-05 21:09:58'),
(35, 7, 3, '2025-11-05 21:17:55'),
(36, 6, 3, '2025-11-05 21:25:40'),
(37, 6, 3, '2025-11-05 21:29:30'),
(38, 6, 3, '2025-11-06 10:57:31'),
(39, 6, 3, '2025-11-06 11:22:42'),
(40, 6, 3, '2025-11-06 12:09:52'),
(41, 10, 9, '2025-11-06 12:24:03'),
(42, 11, 9, '2025-11-06 12:24:59'),
(43, 6, 3, '2025-11-06 12:48:00');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `admin_global`
--

CREATE TABLE `admin_global` (
  `id` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `creado_en` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `admin_global`
--

INSERT INTO `admin_global` (`id`, `nombre`, `email`, `password_hash`, `creado_en`) VALUES
(1, 'Kristian', 'kristian@gmail.com', '2929ed13f26ccfd6c841fcb40d3dde187596b735c78f4ad1e71fb4abae0bc3d4', '2025-11-01 01:02:18');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `clientes`
--

CREATE TABLE `clientes` (
  `id` int(11) NOT NULL,
  `gimnasio_id` int(11) NOT NULL,
  `nombre_completo` varchar(150) NOT NULL,
  `telefono` varchar(50) DEFAULT NULL,
  `dni` varchar(20) DEFAULT NULL,
  `foto` varchar(255) DEFAULT NULL,
  `fecha_registro` date DEFAULT curdate(),
  `tipo_membresia` enum('24_horas','mensual') DEFAULT 'mensual',
  `metodo_pago` enum('efectivo','transferencia') DEFAULT 'efectivo',
  `fecha_pago` date DEFAULT NULL,
  `fecha_vencimiento` date DEFAULT NULL,
  `comentario_actividad` text DEFAULT NULL,
  `ultimo_ingreso` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `clientes`
--

INSERT INTO `clientes` (`id`, `gimnasio_id`, `nombre_completo`, `telefono`, `dni`, `foto`, `fecha_registro`, `tipo_membresia`, `metodo_pago`, `fecha_pago`, `fecha_vencimiento`, `comentario_actividad`, `ultimo_ingreso`) VALUES
(6, 3, 'Cristian Alvarenga', '3704972416', '42992712', 'img/1761965790_WhatsApp Image 2025-10-18 at 20.23.15.jpeg', '2025-10-31', 'mensual', 'efectivo', '2025-11-01', '2025-12-01', 'musculos', '2025-11-01 11:43:57'),
(7, 3, 'Lucas Alvarenga', '3704972416', '43992712', 'img/1761966477_Captura de pantalla_27-10-2025_112324_www.gadnic.com.ar.jpeg', '2025-11-01', '24_horas', 'transferencia', '2025-11-03', '2025-11-07', 'CROFT', NULL),
(8, 3, 'Leandro Pena', '3704972416', '40123456', 'img/1762008217_WhatsApp Image 2025-10-22 at 18.56.25.jpeg', '2025-11-01', 'mensual', 'transferencia', '2025-11-01', '2025-12-01', 'GAP', NULL),
(9, 3, 'Leandro Pena', '3704972416', '40123453', 'img/1762267297_Captura de pantalla_27-10-2025_11259_www.gadnic.com.ar.jpeg', '2025-11-04', 'mensual', 'efectivo', '2025-11-04', '2025-12-04', 'gap', NULL),
(10, 9, 'Paola Mendez', '112345678', '12345678', 'img/1762442128_paola.jpg', '2025-11-06', 'mensual', 'transferencia', '2025-11-06', '2025-12-06', 'Gap', NULL),
(11, 9, 'Laura Duartez', '0987654321', '1212121212', 'img/1762442190_laura.jfif', '2025-11-06', 'mensual', 'transferencia', '2025-11-06', '2025-12-06', 'Musculacion', NULL),
(12, 9, 'Gonzalo Perez', '1110976543', '01234567', 'img/1762442240_matias.webp', '2025-11-06', 'mensual', 'efectivo', '2025-11-06', '2025-12-06', 'Crossfits', NULL),
(13, 9, 'Ramiro Alvarez', '112425674', '42992700', 'img/1762442370_retrato-hombre-negocios-expresion-cara-seria-fondo-estudio-espacio-copia-bengala-persona-corporativa-enfoque-pensamiento-duda-mirada-facial-dilema-o-concentracion_590464-84924.avif', '2025-11-06', 'mensual', 'transferencia', '2025-10-05', '2025-11-04', 'Crossfits', NULL);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `gimnasios`
--

CREATE TABLE `gimnasios` (
  `id` int(11) NOT NULL,
  `nombre` varchar(150) NOT NULL,
  `direccion` varchar(255) DEFAULT NULL,
  `telefono` varchar(50) DEFAULT NULL,
  `email` varchar(150) DEFAULT NULL,
  `password_hash` varchar(255) NOT NULL,
  `estado` enum('activo','inactivo') DEFAULT 'activo',
  `creado_en` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `gimnasios`
--

INSERT INTO `gimnasios` (`id`, `nombre`, `direccion`, `telefono`, `email`, `password_hash`, `estado`, `creado_en`) VALUES
(3, 'DiosaGYm', 'CABA', '3705008054', 'diosa@gmail.com', '2929ed13f26ccfd6c841fcb40d3dde187596b735c78f4ad1e71fb4abae0bc3d4', 'activo', '2025-11-01 02:09:18'),
(9, 'SportGYM', 'Buenos Aires 1014', '110987654', 'sportgym@gmail.com', '2929ed13f26ccfd6c841fcb40d3dde187596b735c78f4ad1e71fb4abae0bc3d4', 'activo', '2025-11-06 15:11:22');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `ingresos`
--

CREATE TABLE `ingresos` (
  `id` int(11) NOT NULL,
  `gimnasio_id` int(11) NOT NULL,
  `cliente_id` int(11) NOT NULL,
  `dni` varchar(20) DEFAULT NULL,
  `fecha_ingreso` timestamp NOT NULL DEFAULT current_timestamp(),
  `estado` enum('ACCESO_CONFIRMADO','ACCESO_DENEGADO') DEFAULT 'ACCESO_CONFIRMADO'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `solicitudes_qr`
--

CREATE TABLE `solicitudes_qr` (
  `id` int(11) NOT NULL,
  `gimnasio_id` int(11) NOT NULL,
  `dni` varchar(20) NOT NULL,
  `fecha_hora` timestamp NOT NULL DEFAULT current_timestamp(),
  `procesado` tinyint(4) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `solicitudes_qr`
--

INSERT INTO `solicitudes_qr` (`id`, `gimnasio_id`, `dni`, `fecha_hora`, `procesado`) VALUES
(1, 1, '42992712', '2025-11-06 15:57:36', 0),
(2, 1, '42992712', '2025-11-06 16:00:50', 0),
(3, 1, '42992777', '2025-11-06 16:01:19', 0),
(4, 1, '42992777', '2025-11-06 16:08:49', 0);

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `accesos`
--
ALTER TABLE `accesos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `cliente_id` (`cliente_id`),
  ADD KEY `gimnasio_id` (`gimnasio_id`);

--
-- Indices de la tabla `admin_global`
--
ALTER TABLE `admin_global`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indices de la tabla `clientes`
--
ALTER TABLE `clientes`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `dni` (`dni`),
  ADD KEY `gimnasio_id` (`gimnasio_id`);

--
-- Indices de la tabla `gimnasios`
--
ALTER TABLE `gimnasios`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indices de la tabla `ingresos`
--
ALTER TABLE `ingresos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `gimnasio_id` (`gimnasio_id`),
  ADD KEY `cliente_id` (`cliente_id`);

--
-- Indices de la tabla `solicitudes_qr`
--
ALTER TABLE `solicitudes_qr`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `accesos`
--
ALTER TABLE `accesos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=44;

--
-- AUTO_INCREMENT de la tabla `admin_global`
--
ALTER TABLE `admin_global`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de la tabla `clientes`
--
ALTER TABLE `clientes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT de la tabla `gimnasios`
--
ALTER TABLE `gimnasios`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT de la tabla `ingresos`
--
ALTER TABLE `ingresos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `solicitudes_qr`
--
ALTER TABLE `solicitudes_qr`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `accesos`
--
ALTER TABLE `accesos`
  ADD CONSTRAINT `accesos_ibfk_1` FOREIGN KEY (`cliente_id`) REFERENCES `clientes` (`id`),
  ADD CONSTRAINT `accesos_ibfk_2` FOREIGN KEY (`gimnasio_id`) REFERENCES `gimnasios` (`id`);

--
-- Filtros para la tabla `clientes`
--
ALTER TABLE `clientes`
  ADD CONSTRAINT `clientes_ibfk_1` FOREIGN KEY (`gimnasio_id`) REFERENCES `gimnasios` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `ingresos`
--
ALTER TABLE `ingresos`
  ADD CONSTRAINT `ingresos_ibfk_1` FOREIGN KEY (`gimnasio_id`) REFERENCES `gimnasios` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `ingresos_ibfk_2` FOREIGN KEY (`cliente_id`) REFERENCES `clientes` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
