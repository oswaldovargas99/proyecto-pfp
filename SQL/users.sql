-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 23-07-2025 a las 08:15:16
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
-- Base de datos: `proyecto_pfp`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `rol_id` tinyint(4) NOT NULL DEFAULT 1,
  `activo` tinyint(1) NOT NULL DEFAULT 1,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `rol` tinyint(4) NOT NULL DEFAULT 1,
  `codigo` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `rol_id`, `activo`, `remember_token`, `created_at`, `updated_at`, `rol`, `codigo`) VALUES
(1, 'Mario Oswaldo Vargas', 'oswaldo.vargas@udg.mx', NULL, '$2y$12$77Cs4/AbxAYYpzQZJJlh7uV9vbsqz6Bc495y4DMnBrF1ifsIL18pu', 3, 1, NULL, '2025-07-15 00:27:31', '2025-07-22 22:22:14', 3, NULL),
(2, 'Test User', 'test@example.com', '2025-07-15 00:39:11', '$2y$12$Ce.B5CRmAT3UzEzCPRRtZe4e293oC.9HNzdRjZLUR7/FLNX7mvNlu', 1, 1, 'kSiGD9j7xR', '2025-07-15 00:39:11', '2025-07-15 00:39:11', 1, NULL),
(3, 'Elsa Mendoza Gonzalez', 'elsa.mendoza@udg.mx', NULL, '$2y$12$8rkPbr0e3DToHpN.9.apUul5TRh4jBu6CaUnOtC62a8LV4tgkFo2.', 2, 1, NULL, '2025-07-22 22:22:02', '2025-07-23 02:19:10', 1, NULL),
(4, 'Espeeranza Garcia Marabel', 'esperanza.garcia@udg.mx', NULL, '$2y$12$EdG98oY8cVrT1eJaWTXMse.1wOPll3rsu5hJKILJDrKvne668oTce', 1, 1, NULL, '2025-07-23 01:41:27', '2025-07-23 01:41:27', 2, NULL);

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
