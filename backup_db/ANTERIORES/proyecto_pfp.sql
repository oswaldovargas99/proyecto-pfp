-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 05-07-2025 a las 03:58:41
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
-- Estructura de tabla para la tabla `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `categorias_mejora`
--

CREATE TABLE `categorias_mejora` (
  `id` int(11) NOT NULL,
  `categorias` varchar(500) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Volcado de datos para la tabla `categorias_mejora`
--

INSERT INTO `categorias_mejora` (`id`, `categorias`) VALUES
(1, 'Compromiso Institucional (CI)'),
(2, 'Estructura y Personal Académico (EPA)'),
(3, 'Estudiantes (E)'),
(4, 'Infraestructura del Programa (IP)'),
(5, 'Resultados y Vinculación (RV)');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `criterios_pnpc`
--

CREATE TABLE `criterios_pnpc` (
  `id` int(11) NOT NULL,
  `criterios` varchar(500) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Volcado de datos para la tabla `criterios_pnpc`
--

INSERT INTO `criterios_pnpc` (`id`, `criterios`) VALUES
(1, '(CI) Compromiso Institucional'),
(2, '(CI) Sistema de Aseguramiento de la Calidad'),
(3, '(EPA) Plan de Estudios'),
(4, '(EPA) Proceso de Enseñanza-Aprendizaje'),
(5, '(EPA) Núcleo Académico Básico'),
(6, '(EPA) Líneas de Generación y Aplicación del Conocimiento'),
(7, '(E) Ingreso de Estudiantes'),
(8, '(E) Seguimiento de la Trayectoria Académica de los Estudiantes'),
(9, '(E) Movilidad de Estudiantes'),
(10, '(E) Dedicación de los Estudiantes al Programa'),
(11, '(IP) Espacios, Laboratorios, Talleres y Equipamiento'),
(12, '(IP) Biblioteca y Tecnologías de Información y Comunicación'),
(13, '(RV) Trascendencia, Cobertura y Evolución'),
(14, '(RV) Efectividad del Posgrado'),
(15, '(RV) Contribución al Conocimiento'),
(16, '(RV) Vinculación'),
(17, '(RV) Financiamiento'),
(18, 'Otro');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `datos_generales`
--

CREATE TABLE `datos_generales` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `centro_universitario` varchar(255) NOT NULL,
  `nombre_posgrado` varchar(255) NOT NULL,
  `nivel_academico` varchar(255) NOT NULL,
  `orientacion` varchar(255) NOT NULL,
  `modalidad` varchar(255) NOT NULL,
  `codigo` varchar(255) NOT NULL,
  `clave_snp` varchar(255) NOT NULL,
  `nombre_coordinador` varchar(255) NOT NULL,
  `correo_institucional` varchar(255) NOT NULL,
  `correo_alternativo` varchar(255) DEFAULT NULL,
  `telefono` varchar(255) NOT NULL,
  `extension` varchar(255) DEFAULT NULL,
  `celular` varchar(255) NOT NULL,
  `nombre_asistente` varchar(255) NOT NULL,
  `correo_asistente` varchar(255) NOT NULL,
  `telefono_asistente` varchar(255) NOT NULL,
  `extension_asistente` varchar(255) DEFAULT NULL,
  `celular_asistente` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `datos_generales`
--

INSERT INTO `datos_generales` (`id`, `user_id`, `centro_universitario`, `nombre_posgrado`, `nivel_academico`, `orientacion`, `modalidad`, `codigo`, `clave_snp`, `nombre_coordinador`, `correo_institucional`, `correo_alternativo`, `telefono`, `extension`, `celular`, `nombre_asistente`, `correo_asistente`, `telefono_asistente`, `extension_asistente`, `celular_asistente`, `created_at`, `updated_at`) VALUES
(1, 2, 'CUCEA', 'Maestría en Tecnologías de la Información', 'Maestría', 'Especializante', 'Escolarizada', '399683562', '0332585', 'Mario Oswaldo Efren Vargas Garcia', 'oswaldo.vargas@udg.mx', 'mario.vargas8356@alumnos.udg.mx', '(33) 3134 2222', '11489', '3338148463', 'Juan Medina Gutierrez', 'juan.medina@alumnos.udg.mx', '3446346753', '23445', '33332656584', '2025-06-27 22:10:57', '2025-07-05 01:39:42');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `documentaciones`
--

CREATE TABLE `documentaciones` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `usuario_id` bigint(20) UNSIGNED NOT NULL,
  `acta_junta` varchar(255) DEFAULT NULL,
  `carta_no_adeudo` varchar(255) DEFAULT NULL,
  `p3e` varchar(255) DEFAULT NULL,
  `solicitud_firmado` varchar(255) DEFAULT NULL,
  `informe_firmado` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `documentaciones`
--

INSERT INTO `documentaciones` (`id`, `usuario_id`, `acta_junta`, `carta_no_adeudo`, `p3e`, `solicitud_firmado`, `informe_firmado`, `created_at`, `updated_at`) VALUES
(2, 2, 'documentacion/2-acta_junta_convocatoria_2025.pdf', 'documentacion/2-carta_no_adeudo_convocatoria_2025.pdf', 'documentacion/2-p3e_convocatoria_2025.pdf', 'documentacion/2-solicitud_firmado_convocatoria_2025.pdf', 'documentacion/2-informe_firmado_convocatoria_2025.pdf', '2025-06-27 01:59:04', '2025-06-27 02:25:34'),
(3, 3, 'documentacion/3-acta_junta_convocatoria_2025.pdf', 'documentacion/3-carta_no_adeudo_convocatoria_2025.pdf', 'documentacion/3-p3e_convocatoria_2025.pdf', 'documentacion/3-solicitud_firmado_convocatoria_2025.pdf', 'documentacion/3-informe_firmado_convocatoria_2025.pdf', '2025-06-28 00:37:10', '2025-06-28 00:40:37');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `informes`
--

CREATE TABLE `informes` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `usuario_id` bigint(20) UNSIGNED NOT NULL,
  `fecha` date NOT NULL,
  `categoria_mejora` bigint(20) UNSIGNED NOT NULL,
  `criterio_pnpc` bigint(20) UNSIGNED NOT NULL,
  `impacto_academico` text NOT NULL,
  `concepto_gasto` text NOT NULL,
  `actividad_realizada` text NOT NULL,
  `tipo_beneficiario` bigint(20) UNSIGNED NOT NULL,
  `numero_beneficiario` int(11) NOT NULL,
  `monto_destinado` decimal(10,2) NOT NULL,
  `comentarios` text DEFAULT NULL,
  `informe_firmado` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` tinyint(3) UNSIGNED NOT NULL,
  `reserved_at` int(10) UNSIGNED DEFAULT NULL,
  `available_at` int(10) UNSIGNED NOT NULL,
  `created_at` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `job_batches`
--

CREATE TABLE `job_batches` (
  `id` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `total_jobs` int(11) NOT NULL,
  `pending_jobs` int(11) NOT NULL,
  `failed_jobs` int(11) NOT NULL,
  `failed_job_ids` longtext NOT NULL,
  `options` mediumtext DEFAULT NULL,
  `cancelled_at` int(11) DEFAULT NULL,
  `created_at` int(11) NOT NULL,
  `finished_at` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2025_06_22_195455_add_rol_and_codigo_to_users_table', 1),
(5, '2025_06_23_005435_create_datos_generales_table', 1),
(6, '2025_06_23_234917_create_temas_table', 1),
(7, '2025_06_24_002555_create_solicitudes_table', 1),
(8, '2025_06_24_002721_create_solicitudes_temas_table', 1),
(9, '2025_06_26_020012_create_documentaciones_table', 1),
(10, '2025_06_30_184301_create_informes_table', 2),
(11, '2025_06_30_190540_create_informes_table', 3);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('2jsabQ2b8pLjZ8jWCWotMiPBP7i5epI7dI4sxJ7r', 2, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/137.0.0.0 Safari/537.36', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiTW9wUHdBVTViODZmbUZXVlNCbXlmSXRTV3VZQ2JwTk45QmhkTDlIVSI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6Mzk6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC91c3VhcmlvL2Rhc2hib2FyZCI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fXM6NTA6ImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjtpOjI7fQ==', 1751679735),
('CJsdFlDmMyV5iIXoxUVcAIFucSXzEjEiWazOdoSF', 2, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/137.0.0.0 Safari/537.36', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiQzNIeG9pYjc5dHlCQmoxMVBTM0I4VkF4Q2h5REo5QndaNzZTRU9RMyI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6NDM6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC91c3VhcmlvL2luZm9ybWUvY3JlYXIiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX1zOjUwOiJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI7aToyO30=', 1751478297),
('FUyEyDpr8RL2P0EHHDahpI1dH2UM24VR8MN604sh', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/137.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiNm5ZeUJZR0tXemxwOGIydHJSc1lKNDZoQ2ZsZjduVmI4Q1ZTZ3FTViI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MjE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMCI7fX0=', 1751333694),
('or9uZUsSDIPG3vYUoWlHY1WoPJrXyXKkKU21niso', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/137.0.0.0 Safari/537.36', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiOVpFeWNYVlVsaVdIRW1oMW13YXRoTkppcVRvRWNHOUtVcmdaOG1ONSI7czozOiJ1cmwiO2E6MTp7czo4OiJpbnRlbmRlZCI7czo0NToiaHR0cDovLzEyNy4wLjAuMTo4MDAwL3VzdWFyaW8vZGF0b3MtZ2VuZXJhbGVzIjt9czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6Mjc6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9sb2dpbiI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1751486064),
('U3lwzc1Wk5dFjEpLRU934HyzzkZRtqNwT7dnYXfE', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/137.0.0.0 Safari/537.36', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiSDdzZDE4VmtVZGxyOFkwY2RJOUV0cmF1ZE03em9mMWdnM2VxRzRXNSI7czozOiJ1cmwiO2E6MTp7czo4OiJpbnRlbmRlZCI7czo0NToiaHR0cDovLzEyNy4wLjAuMTo4MDAwL3VzdWFyaW8vZGF0b3MtZ2VuZXJhbGVzIjt9czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6NDU6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC91c3VhcmlvL2RhdG9zLWdlbmVyYWxlcyI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1751486062);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `solicitudes`
--

CREATE TABLE `solicitudes` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `usuario_id` bigint(20) UNSIGNED NOT NULL,
  `fecha_solicitud` date NOT NULL,
  `modalidad` varchar(255) NOT NULL,
  `objetivo` text NOT NULL,
  `justificacion` text NOT NULL,
  `resultados_esperados` text NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `solicitudes`
--

INSERT INTO `solicitudes` (`id`, `usuario_id`, `fecha_solicitud`, `modalidad`, `objetivo`, `justificacion`, `resultados_esperados`, `created_at`, `updated_at`) VALUES
(1, 2, '2025-06-27', 'Modalidad 1', 'What is Lorem Ipsum?\r\nLorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry\'s standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book. It has survived not only five centuries, but also the leap into electronic typesetting, remaining essentially unchanged. It was popularised in the 1960s with the release of Letraset sheets containing Lorem Ipsum passages, and more recently with desktop publishing software like Aldus PageMaker including versions of Lorem Ipsum.', 'Where does it come from?\r\nContrary to popular belief, Lorem Ipsum is not simply random text. It has roots in a piece of classical Latin literature from 45 BC, making it over 2000 years old. Richard McClintock, a Latin professor at Hampden-Sydney College in Virginia, looked up one of the more obscure Latin words, consectetur, from a Lorem Ipsum passage, and going through the cites of the word in classical literature, discovered the undoubtable source. Lorem Ipsum comes from sections 1.10.32 and 1.10.33 of \"de Finibus Bonorum et Malorum\" (The Extremes of Good and Evil) by Cicero, written in 45 BC. This book is a treatise on the theory of ethics, very popular during the Renaissance. The first line of Lorem Ipsum, \"Lorem ipsum dolor sit amet..\", comes from a line in section 1.10.32.', 'Why do we use it?\r\nIt is a long established fact that a reader will be distracted by the readable content of a page when looking at its layout. The point of using Lorem Ipsum is that it has a more-or-less normal distribution of letters, as opposed to using \'Content here, content here\', making it look like readable English. Many desktop publishing packages and web page editors now use Lorem Ipsum as their default model text, and a search for \'lorem ipsum\' will uncover many web sites still in their infancy. Various versions have evolved over the years, sometimes by accident, sometimes on purpose (injected humour and the like).', '2025-06-27 22:14:29', '2025-06-27 22:14:29');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `solicitudes_temas`
--

CREATE TABLE `solicitudes_temas` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `solicitud_id` bigint(20) UNSIGNED NOT NULL,
  `tema_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `solicitudes_temas`
--

INSERT INTO `solicitudes_temas` (`id`, `solicitud_id`, `tema_id`, `created_at`, `updated_at`) VALUES
(9, 1, 8, '2025-06-27 23:02:50', '2025-06-27 23:02:50'),
(10, 1, 9, '2025-06-27 23:02:50', '2025-06-27 23:02:50'),
(11, 1, 10, '2025-06-27 23:02:50', '2025-06-27 23:02:50');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `temas`
--

CREATE TABLE `temas` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nombre` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `temas`
--

INSERT INTO `temas` (`id`, `nombre`, `created_at`, `updated_at`) VALUES
(1, 'Publicaciones y presentación de ponencias en congresos en coautoría profesores y alumnos del posgrado correspondiente.', NULL, NULL),
(2, 'Incorporación de alumnos en proyectos de investigación liderados por profesores del posgrado correspondiente.', NULL, NULL),
(3, 'Acciones para contar con suficientes solicitudes de ingreso que permita alcanzar la matrícula necesaria para la apertura del programa de posgrado.', NULL, NULL),
(4, 'Desarrollo de actividades de retribución social.', NULL, NULL),
(5, 'Incremento de la eficiencia terminal.', NULL, NULL),
(6, 'Vinculación con otras instituciones de educación y de otros sectores (social, económico, ambiental, gubernamental, salud, etcétera).', NULL, NULL),
(7, 'Movilidad de profesores y alumnos, así como acciones de internacionalización del currículo con instituciones nacionales e internacionales.', NULL, NULL),
(8, 'Desarrollo capacidades tecnológicas, operativas y/o de formación para la implementación de modelos híbridos de enseñanza.', NULL, NULL),
(9, 'Mejora del diseño curricular poniendo énfasis en la justificación y pertinencia científica y social del programa.', NULL, NULL),
(10, 'Seguimiento de egresados basados en la interacción continua y la formación de redes de cooperación y acción.', NULL, NULL);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tipos_beneficiario`
--

CREATE TABLE `tipos_beneficiario` (
  `id` int(11) NOT NULL,
  `tbeneficiarios` varchar(500) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Volcado de datos para la tabla `tipos_beneficiario`
--

INSERT INTO `tipos_beneficiario` (`id`, `tbeneficiarios`) VALUES
(1, 'Estudiantes'),
(2, 'Profesores'),
(3, 'Programa de Posgrado'),
(4, 'Otros');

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
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `rol` tinyint(4) NOT NULL DEFAULT 1,
  `codigo` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`, `rol`, `codigo`) VALUES
(1, 'Test User', 'test@example.com', '2025-06-26 21:57:12', '$2y$12$.RqKvoVFH4N61czL.ILzSOtkrlUyUy141E76TslTql5kMmJEhDeH2', 'nrTz0b5Mfy', '2025-06-26 21:57:12', '2025-06-26 21:57:12', 1, NULL),
(2, 'Mario Oswaldo Vargas', 'oswaldo.vargas@udg.mx', NULL, '$2y$12$wQhDQKTuwRk2vngmzhWcCuAeqYBjfD5qCtf5hybVsK5ib.SZ6KHY6', NULL, '2025-06-26 22:07:44', '2025-06-26 22:07:44', 1, NULL),
(3, 'Elsa Mendoza Gonzalez', 'elsa.mendoza@udg.mx', NULL, '$2y$12$az/8Tc31e3ZBtaE3FNXL3OAI9n2xyrZ3hMObvula3.c794s2V07eu', NULL, '2025-06-28 00:24:52', '2025-06-28 00:24:52', 1, NULL);

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`);

--
-- Indices de la tabla `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`);

--
-- Indices de la tabla `categorias_mejora`
--
ALTER TABLE `categorias_mejora`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `criterios_pnpc`
--
ALTER TABLE `criterios_pnpc`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `datos_generales`
--
ALTER TABLE `datos_generales`
  ADD PRIMARY KEY (`id`),
  ADD KEY `datos_generales_user_id_foreign` (`user_id`);

--
-- Indices de la tabla `documentaciones`
--
ALTER TABLE `documentaciones`
  ADD PRIMARY KEY (`id`),
  ADD KEY `documentaciones_usuario_id_foreign` (`usuario_id`);

--
-- Indices de la tabla `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indices de la tabla `informes`
--
ALTER TABLE `informes`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jobs_queue_index` (`queue`);

--
-- Indices de la tabla `job_batches`
--
ALTER TABLE `job_batches`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indices de la tabla `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indices de la tabla `solicitudes`
--
ALTER TABLE `solicitudes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `solicitudes_usuario_id_foreign` (`usuario_id`);

--
-- Indices de la tabla `solicitudes_temas`
--
ALTER TABLE `solicitudes_temas`
  ADD PRIMARY KEY (`id`),
  ADD KEY `solicitudes_temas_solicitud_id_foreign` (`solicitud_id`),
  ADD KEY `solicitudes_temas_tema_id_foreign` (`tema_id`);

--
-- Indices de la tabla `temas`
--
ALTER TABLE `temas`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `tipos_beneficiario`
--
ALTER TABLE `tipos_beneficiario`
  ADD PRIMARY KEY (`id`);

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
-- AUTO_INCREMENT de la tabla `categorias_mejora`
--
ALTER TABLE `categorias_mejora`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT de la tabla `criterios_pnpc`
--
ALTER TABLE `criterios_pnpc`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT de la tabla `datos_generales`
--
ALTER TABLE `datos_generales`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de la tabla `documentaciones`
--
ALTER TABLE `documentaciones`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `informes`
--
ALTER TABLE `informes`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT de la tabla `solicitudes`
--
ALTER TABLE `solicitudes`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de la tabla `solicitudes_temas`
--
ALTER TABLE `solicitudes_temas`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT de la tabla `temas`
--
ALTER TABLE `temas`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT de la tabla `tipos_beneficiario`
--
ALTER TABLE `tipos_beneficiario`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de la tabla `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `datos_generales`
--
ALTER TABLE `datos_generales`
  ADD CONSTRAINT `datos_generales_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `documentaciones`
--
ALTER TABLE `documentaciones`
  ADD CONSTRAINT `documentaciones_usuario_id_foreign` FOREIGN KEY (`usuario_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `solicitudes`
--
ALTER TABLE `solicitudes`
  ADD CONSTRAINT `solicitudes_usuario_id_foreign` FOREIGN KEY (`usuario_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `solicitudes_temas`
--
ALTER TABLE `solicitudes_temas`
  ADD CONSTRAINT `solicitudes_temas_solicitud_id_foreign` FOREIGN KEY (`solicitud_id`) REFERENCES `solicitudes` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `solicitudes_temas_tema_id_foreign` FOREIGN KEY (`tema_id`) REFERENCES `temas` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
