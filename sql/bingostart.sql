-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 30-07-2026 a las 17:01:36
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
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `numeros_sorteados`
--

CREATE TABLE `numeros_sorteados` (
  `id_numero` int(11) NOT NULL,
  `id_bingo` int(11) NOT NULL,
  `numero` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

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
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `bingos`
--
ALTER TABLE `bingos`
  ADD PRIMARY KEY (`id_bingo`),
  ADD KEY `id_usuario_creador` (`id_usuario_creador`),
  ADD KEY `id_tipo_bingo` (`id_tipo_bingo`);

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
  MODIFY `id_bingo` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `numeros_sorteados`
--
ALTER TABLE `numeros_sorteados`
  MODIFY `id_numero` int(11) NOT NULL AUTO_INCREMENT;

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
  MODIFY `id_usuario` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `ventas`
--
ALTER TABLE `ventas`
  MODIFY `id_venta` int(11) NOT NULL AUTO_INCREMENT;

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
