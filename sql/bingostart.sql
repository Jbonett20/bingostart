-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 30-07-2026 a las 22:38:54
-- Versión del servidor: 10.4.32-MariaDB
-- Versión de PHP: 8.1.25

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `bingostart`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `banco_de_numeros`
--

CREATE TABLE `banco_de_numeros` (
  `id` int(11) NOT NULL,
  `numero` int(11) NOT NULL,
  `opuesto` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `banco_de_numeros`
--

INSERT INTO `banco_de_numeros` (`id`, `numero`, `opuesto`) VALUES
(1, 1, NULL),
(2, 2, NULL),
(3, 3, NULL),
(4, 4, NULL),
(5, 5, NULL),
(6, 6, NULL),
(7, 7, NULL),
(8, 8, NULL),
(9, 9, NULL),
(10, 10, NULL),
(11, 11, NULL),
(12, 12, 21),
(13, 13, 31),
(14, 14, 41),
(15, 15, 51),
(16, 16, 61),
(17, 17, 71),
(18, 18, 81),
(19, 19, 91),
(20, 20, NULL),
(21, 21, 12),
(22, 22, NULL),
(23, 23, 32),
(24, 24, 42),
(25, 25, 52),
(26, 26, 62),
(27, 27, 72),
(28, 28, 82),
(29, 29, 92),
(30, 30, NULL),
(31, 31, 13),
(32, 32, 23),
(33, 33, NULL),
(34, 34, 43),
(35, 35, 53),
(36, 36, 63),
(37, 37, 73),
(38, 38, 83),
(39, 39, 93),
(40, 40, NULL),
(41, 41, 14),
(42, 42, 24),
(43, 43, 34),
(44, 44, NULL),
(45, 45, 54),
(46, 46, 64),
(47, 47, 74),
(48, 48, 84),
(49, 49, 94),
(50, 50, NULL),
(51, 51, 15),
(52, 52, 25),
(53, 53, 35),
(54, 54, 45),
(55, 55, NULL),
(56, 56, 65),
(57, 57, 75),
(58, 58, 85),
(59, 59, 95),
(60, 60, NULL),
(61, 61, 16),
(62, 62, 26),
(63, 63, 36),
(64, 64, 46),
(65, 65, 56),
(66, 66, NULL),
(67, 67, 76),
(68, 68, 86),
(69, 69, 96),
(70, 70, NULL),
(71, 71, 17),
(72, 72, 27),
(73, 73, 37),
(74, 74, 47),
(75, 75, 57),
(76, 76, 67),
(77, 77, NULL),
(78, 78, 87),
(79, 79, 97),
(80, 80, NULL),
(81, 81, 18),
(82, 82, 28),
(83, 83, 38),
(84, 84, 48),
(85, 85, 58),
(86, 86, 68),
(87, 87, 78),
(88, 88, NULL),
(89, 89, 98),
(90, 90, NULL);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `bingos`
--

CREATE TABLE `bingos` (
  `id_bingo` int(11) NOT NULL,
  `id_usuario_creador` int(11) NOT NULL,
  `id_tipo_bingo` int(11) NOT NULL DEFAULT 1,
  `cartones_por_fraccion` int(11) NOT NULL DEFAULT 6,
  `valor_fraccion` decimal(10,2) NOT NULL DEFAULT 0.00,
  `fracciones_vendidas` int(11) NOT NULL DEFAULT 0,
  `cartones_vendidos` int(11) NOT NULL DEFAULT 0,
  `premio_bingo` decimal(10,2) NOT NULL DEFAULT 0.00,
  `lleva_lineas` tinyint(1) NOT NULL DEFAULT 0,
  `cantidad_lineas` int(11) NOT NULL DEFAULT 0,
  `precio_linea` decimal(10,2) NOT NULL DEFAULT 0.00,
  `lleva_cuatro_esquinas` tinyint(1) NOT NULL DEFAULT 0,
  `premio_cuatro_esquinas` decimal(10,2) NOT NULL DEFAULT 0.00,
  `velocidad_segundos` int(11) NOT NULL DEFAULT 5,
  `estado` int(11) NOT NULL DEFAULT 1 COMMENT '1=activo(listo), 2=en_proceso, 3=finalizado, 4=cancelado',
  `ganancia` decimal(10,2) NOT NULL DEFAULT 0.00,
  `fecha_hora_inicio` datetime DEFAULT NULL,
  `fecha_hora_fin` datetime DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `fecha_hora_ultimo_numero` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `bingos`
--

INSERT INTO `bingos` (`id_bingo`, `id_usuario_creador`, `id_tipo_bingo`, `cartones_por_fraccion`, `valor_fraccion`, `fracciones_vendidas`, `cartones_vendidos`, `premio_bingo`, `lleva_lineas`, `cantidad_lineas`, `precio_linea`, `lleva_cuatro_esquinas`, `premio_cuatro_esquinas`, `velocidad_segundos`, `estado`, `ganancia`, `fecha_hora_inicio`, `fecha_hora_fin`, `created_at`, `updated_at`, `fecha_hora_ultimo_numero`) VALUES
(1, 1, 1, 6, 10000.00, 50, 10, 300000.00, 1, 3, 20000.00, 1, 0.00, 5, 1, 5000.00, NULL, NULL, '2026-07-30 16:06:40', '2026-07-30 16:06:40', NULL),
(2, 1, 2, 6, 2000.00, 200, 50, 200000.00, 1, 0, 0.00, 1, 0.00, 5, 3, 216666.67, '2026-07-30 12:41:18', NULL, '2026-07-30 16:40:38', '2026-07-30 19:14:37', '2026-07-30 14:03:00');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `jugadores`
--

CREATE TABLE `jugadores` (
  `id_jugador` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `apellido` varchar(100) NOT NULL,
  `usuario` varchar(50) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `email` varchar(100) DEFAULT NULL,
  `activo` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `jugadores`
--

INSERT INTO `jugadores` (`id_jugador`, `nombre`, `apellido`, `usuario`, `password_hash`, `email`, `activo`, `created_at`, `updated_at`) VALUES
(1, 'Jugador', 'Uno', 'jugador1', '$2y$10$oh3EB8FLlsDVkPN1O9JqLOZG7Ss3r1e1np39dA7RmlwszN9TWPDP.', 'jugador1@bingostart.com', 1, '2026-07-30 16:47:50', '2026-07-30 16:47:50');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `numeros_sorteados`
--

CREATE TABLE `numeros_sorteados` (
  `id_numero` int(11) NOT NULL,
  `id_bingo` int(11) NOT NULL,
  `numero` int(11) NOT NULL,
  `tipo_sorteo` varchar(10) DEFAULT 'normal',
  `orden` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `numeros_sorteados`
--

INSERT INTO `numeros_sorteados` (`id_numero`, `id_bingo`, `numero`, `tipo_sorteo`, `orden`, `created_at`) VALUES
(1, 2, 64, 'loco', 1, '2026-07-30 18:44:52'),
(2, 2, 46, 'loco', 2, '2026-07-30 18:44:53'),
(3, 2, 16, 'loco', 3, '2026-07-30 18:45:06'),
(4, 2, 61, 'loco', 4, '2026-07-30 18:45:06'),
(5, 2, 30, 'loco', 5, '2026-07-30 18:45:17'),
(6, 2, 26, 'loco', 6, '2026-07-30 18:45:25'),
(7, 2, 62, 'loco', 7, '2026-07-30 18:45:25'),
(8, 2, 87, 'loco', 8, '2026-07-30 18:45:36'),
(9, 2, 78, 'loco', 9, '2026-07-30 18:45:36'),
(10, 2, 7, 'loco', 10, '2026-07-30 18:45:49'),
(11, 2, 52, 'loco', 11, '2026-07-30 18:45:56'),
(12, 2, 25, 'loco', 12, '2026-07-30 18:45:56'),
(13, 2, 14, 'loco', 13, '2026-07-30 18:46:08'),
(14, 2, 41, 'loco', 14, '2026-07-30 18:46:08'),
(15, 2, 34, 'loco', 15, '2026-07-30 18:46:40'),
(16, 2, 43, 'loco', 16, '2026-07-30 18:46:40'),
(17, 2, 9, 'loco', 17, '2026-07-30 18:50:01'),
(18, 2, 82, 'loco', 18, '2026-07-30 18:50:10'),
(19, 2, 28, 'loco', 19, '2026-07-30 18:50:10'),
(20, 2, 56, 'loco', 20, '2026-07-30 18:50:17'),
(21, 2, 65, 'loco', 21, '2026-07-30 18:50:18'),
(22, 2, 20, 'loco', 22, '2026-07-30 18:50:31'),
(23, 2, 40, 'loco', 23, '2026-07-30 18:50:43'),
(24, 2, 10, 'loco', 24, '2026-07-30 18:51:15'),
(25, 2, 44, 'loco', 25, '2026-07-30 19:02:49'),
(26, 2, 71, 'loco', 26, '2026-07-30 19:03:00'),
(27, 2, 17, 'loco', 27, '2026-07-30 19:03:00');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `roles`
--

CREATE TABLE `roles` (
  `id_rol` int(11) NOT NULL,
  `nombre_rol` varchar(50) NOT NULL,
  `descripcion` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `roles`
--

INSERT INTO `roles` (`id_rol`, `nombre_rol`, `descripcion`, `created_at`, `updated_at`) VALUES
(1, 'superadmin', 'Super administrador con acceso total', '2026-07-29 23:52:46', '2026-07-29 23:52:46'),
(2, 'admin', 'Administrador que configura y gestiona bingos', '2026-07-29 23:52:46', '2026-07-29 23:52:46'),
(3, 'jugador', 'Jugador que solo visualiza bingos activos y en juego', '2026-07-29 23:52:46', '2026-07-29 23:52:46');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tipos_bingo`
--

CREATE TABLE `tipos_bingo` (
  `id_tipo_bingo` int(11) NOT NULL,
  `nombre_tipo` varchar(50) NOT NULL,
  `descripcion` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `tipos_bingo`
--

INSERT INTO `tipos_bingo` (`id_tipo_bingo`, `nombre_tipo`, `descripcion`, `created_at`, `updated_at`) VALUES
(1, 'normal', 'Bingo tradicional: se cantan números del 1 al 90', '2026-07-29 23:53:51', '2026-07-29 23:53:51'),
(2, 'loco', 'Bingo loco: cada número canta también su inverso', '2026-07-29 23:53:51', '2026-07-29 23:53:51');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios`
--

CREATE TABLE `usuarios` (
  `id_usuario` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `apellido` varchar(100) NOT NULL,
  `usuario` varchar(50) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `id_rol` int(11) NOT NULL DEFAULT 3,
  `activo` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `usuarios`
--

INSERT INTO `usuarios` (`id_usuario`, `nombre`, `apellido`, `usuario`, `password_hash`, `id_rol`, `activo`, `created_at`, `updated_at`) VALUES
(1, 'superadministrador', 'superadministrador', 'superadministrador', '$2y$10$020xkQfDF5MDbTtorILLv.qf5UkNx/GrfQwUKco75E2uQtxz8bAIu', 1, 1, '2026-07-30 15:24:35', '2026-07-30 15:24:35'),
(2, 'Jugador', 'Uno', 'jugador1', '$2y$10$f3LGz6zsvMFejyMDYrL0TeSz9mr.MOrmyXHR6mh68KLb31ZvuVMRW', 3, 1, '2026-07-30 16:55:15', '2026-07-30 17:11:33');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `ventas`
--

CREATE TABLE `ventas` (
  `id_venta` int(11) NOT NULL,
  `id_bingo` int(11) NOT NULL,
  `ganancia` decimal(10,2) NOT NULL DEFAULT 0.00,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `ventas`
--

INSERT INTO `ventas` (`id_venta`, `id_bingo`, `ganancia`, `created_at`) VALUES
(1, 2, 216666.67, '2026-07-30 19:14:37');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `banco_de_numeros`
--
ALTER TABLE `banco_de_numeros`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `bingos`
--
ALTER TABLE `bingos`
  ADD PRIMARY KEY (`id_bingo`),
  ADD KEY `id_usuario_creador` (`id_usuario_creador`),
  ADD KEY `id_tipo_bingo` (`id_tipo_bingo`);

--
-- Indices de la tabla `jugadores`
--
ALTER TABLE `jugadores`
  ADD PRIMARY KEY (`id_jugador`),
  ADD UNIQUE KEY `usuario` (`usuario`);

--
-- Indices de la tabla `numeros_sorteados`
--
ALTER TABLE `numeros_sorteados`
  ADD PRIMARY KEY (`id_numero`),
  ADD KEY `id_bingo` (`id_bingo`);

--
-- Indices de la tabla `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`id_rol`),
  ADD UNIQUE KEY `nombre_rol` (`nombre_rol`);

--
-- Indices de la tabla `tipos_bingo`
--
ALTER TABLE `tipos_bingo`
  ADD PRIMARY KEY (`id_tipo_bingo`),
  ADD UNIQUE KEY `nombre_tipo` (`nombre_tipo`);

--
-- Indices de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id_usuario`),
  ADD UNIQUE KEY `usuario` (`usuario`),
  ADD KEY `id_rol` (`id_rol`);

--
-- Indices de la tabla `ventas`
--
ALTER TABLE `ventas`
  ADD PRIMARY KEY (`id_venta`),
  ADD KEY `id_bingo` (`id_bingo`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `bingos`
--
ALTER TABLE `bingos`
  MODIFY `id_bingo` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de la tabla `jugadores`
--
ALTER TABLE `jugadores`
  MODIFY `id_jugador` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de la tabla `numeros_sorteados`
--
ALTER TABLE `numeros_sorteados`
  MODIFY `id_numero` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- AUTO_INCREMENT de la tabla `roles`
--
ALTER TABLE `roles`
  MODIFY `id_rol` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `tipos_bingo`
--
ALTER TABLE `tipos_bingo`
  MODIFY `id_tipo_bingo` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id_usuario` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de la tabla `ventas`
--
ALTER TABLE `ventas`
  MODIFY `id_venta` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `bingos`
--
ALTER TABLE `bingos`
  ADD CONSTRAINT `bingos_ibfk_1` FOREIGN KEY (`id_usuario_creador`) REFERENCES `usuarios` (`id_usuario`),
  ADD CONSTRAINT `bingos_ibfk_2` FOREIGN KEY (`id_tipo_bingo`) REFERENCES `tipos_bingo` (`id_tipo_bingo`);

--
-- Filtros para la tabla `numeros_sorteados`
--
ALTER TABLE `numeros_sorteados`
  ADD CONSTRAINT `numeros_sorteados_ibfk_1` FOREIGN KEY (`id_bingo`) REFERENCES `bingos` (`id_bingo`) ON DELETE CASCADE;

--
-- Filtros para la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD CONSTRAINT `usuarios_ibfk_1` FOREIGN KEY (`id_rol`) REFERENCES `roles` (`id_rol`);

--
-- Filtros para la tabla `ventas`
--
ALTER TABLE `ventas`
  ADD CONSTRAINT `ventas_ibfk_1` FOREIGN KEY (`id_bingo`) REFERENCES `bingos` (`id_bingo`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
