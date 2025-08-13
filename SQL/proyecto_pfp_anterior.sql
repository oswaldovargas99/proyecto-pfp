-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 18-07-2025 a las 22:50:13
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
(5, '2025_06_23_234917_create_pfp_temas_table', 1),
(6, '2025_06_24_002555_create_pfp_solicitudes_table', 1),
(7, '2025_06_26_020012_create_pfp_documentaciones_table', 1),
(8, '2025_07_06_010216_create_pfp_categorias_mejoras_table', 1),
(9, '2025_07_06_010226_create_pfp_criterios_snp_table', 1),
(10, '2025_07_06_010236_create_pfp_tipos_beneficiarios_table', 1),
(11, '2025_07_07_164725_create_pfp_centros_universitarios_table', 1),
(12, '2025_07_07_164736_create_pfp_programas_posgrados_table', 1),
(13, '2025_07_07_164759_create_pfp_orientaciones_table', 1),
(14, '2025_07_07_164808_create_pfp_modalidades_table', 1),
(15, '2025_07_07_164816_create_pfp_niveles_academicos_table', 1),
(16, '2025_07_07_200347_create_pfp_niveles_estudios_table', 1),
(17, '2025_07_07_234147_create_pfp_informes_table', 1),
(18, '2025_07_08_013720_create_pfp_datos_generales_table', 1),
(19, '2025_07_14_175533_create_pfp_solicitudes_temas_table', 1),
(20, '2025_07_17_213814_create_pfp_rubros_table', 2),
(21, '2025_07_17_223849_create_pfp_rubros_solicitados_table', 3),
(22, '2025_07_18_023259_create_pfp_otros_rubros_table', 4);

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
-- Estructura de tabla para la tabla `pfp_categorias_mejoras`
--

CREATE TABLE `pfp_categorias_mejoras` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `categoria` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `pfp_categorias_mejoras`
--

INSERT INTO `pfp_categorias_mejoras` (`id`, `categoria`, `created_at`, `updated_at`) VALUES
(1, 'Compromiso Institucional (CI)', '2025-07-15 00:39:11', '2025-07-15 00:39:11'),
(2, 'Estructura y Personal Académico (EPA)', '2025-07-15 00:39:11', '2025-07-15 00:39:11'),
(3, 'Estudiantes (E)', '2025-07-15 00:39:11', '2025-07-15 00:39:11'),
(4, 'Infraestructura del Programa (IP)', '2025-07-15 00:39:11', '2025-07-15 00:39:11'),
(5, 'Resultados y Vinculación (RV)', '2025-07-15 00:39:11', '2025-07-15 00:39:11');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `pfp_centros_universitarios`
--

CREATE TABLE `pfp_centros_universitarios` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nombre_rector` varchar(255) NOT NULL,
  `tipo_centro_universitario` varchar(255) NOT NULL,
  `centro_universitario` varchar(255) NOT NULL,
  `siglas` varchar(10) NOT NULL,
  `direccion` varchar(255) NOT NULL,
  `telefonos` varchar(255) NOT NULL,
  `sitio_web` varchar(255) DEFAULT NULL,
  `colonia` varchar(255) NOT NULL,
  `codigo_postal` varchar(10) NOT NULL,
  `municipio` varchar(255) NOT NULL,
  `estado` varchar(255) NOT NULL,
  `pais` varchar(255) NOT NULL,
  `vigente` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `pfp_centros_universitarios`
--

INSERT INTO `pfp_centros_universitarios` (`id`, `nombre_rector`, `tipo_centro_universitario`, `centro_universitario`, `siglas`, `direccion`, `telefonos`, `sitio_web`, `colonia`, `codigo_postal`, `municipio`, `estado`, `pais`, `vigente`, `created_at`, `updated_at`) VALUES
(1, 'Dr. Héctor Solís Gadea', 'Centro Universitario Temático', 'Centro Universitario de Ciencias Sociales y Humanidades', 'CUCSH', 'Av. Alcalde 998, Guadalajara, Jalisco', '33 3819 3300', 'https://cucsh.udg.mx', 'Miraflores', '44260', 'Guadalajara', 'Jalisco', 'México', 1, '2025-07-15 00:39:10', '2025-07-15 00:39:10'),
(2, 'Dra. Ruth Padilla Muñoz', 'Centro Universitario Regional', 'Centro Universitario de los Valles', 'CUVALLES', 'Carretera Guadalajara-Ameca Km. 45.5, Ameca, Jalisco', '33 3669 1600', 'https://cuvalles.udg.mx', 'San Martín de Hidalgo', '46600', 'Ameca', 'Jalisco', 'México', 1, '2025-07-15 00:39:10', '2025-07-15 00:39:10'),
(3, 'Dra. Mara Nadiezhda Robles Villaseñor', 'Centro Universitario Temático', 'Centro Universitario de Ciencias Económico Administrativas', 'CUCEA', 'Periférico Norte 799, Zapopan, Jalisco', '33 3770 3300', 'https://cucea.udg.mx', 'Los Belenes', '45100', 'Zapopan', 'Jalisco', 'México', 1, '2025-07-15 00:39:10', '2025-07-15 00:39:10'),
(4, 'Dr. Héctor Solís Gadea', 'Centro Universitario Temático', 'Centro Universitario de Ciencias Sociales y Humanidades', 'CUCSH', 'Av. Alcalde 998, Guadalajara, Jalisco', '33 3819 3300', 'https://cucsh.udg.mx', 'Miraflores', '44260', 'Guadalajara', 'Jalisco', 'México', 1, '2025-07-18 04:30:42', '2025-07-18 04:30:42'),
(5, 'Dra. Ruth Padilla Muñoz', 'Centro Universitario Regional', 'Centro Universitario de los Valles', 'CUValles', 'Carretera Guadalajara-Ameca Km. 45.5, Ameca, Jalisco', '33 3669 1600', 'https://cuvalles.udg.mx', 'San Martín de Hidalgo', '46600', 'Ameca', 'Jalisco', 'México', 1, '2025-07-18 04:30:42', '2025-07-18 04:30:42'),
(6, 'Dr. Ricardo Villanueva Lomelí', 'Centro Universitario Temático', 'Centro Universitario de Ciencias Económico Administrativas', 'CUCEA', 'Periférico Norte 799, Zapopan, Jalisco', '33 3770 3300', 'https://cucea.udg.mx', 'Los Belenes', '45100', 'Zapopan', 'Jalisco', 'México', 1, '2025-07-18 04:30:42', '2025-07-18 04:30:42');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `pfp_criterios_snp`
--

CREATE TABLE `pfp_criterios_snp` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `criterio` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `pfp_criterios_snp`
--

INSERT INTO `pfp_criterios_snp` (`id`, `criterio`, `created_at`, `updated_at`) VALUES
(1, '(Cl) Compromiso Institucional', '2025-07-15 00:39:11', '2025-07-15 00:39:11'),
(2, '(CI) Sistema de Aseguramiento de la Calidad', '2025-07-15 00:39:11', '2025-07-15 00:39:11'),
(3, '(EPA) Plan de Estudios', '2025-07-15 00:39:11', '2025-07-15 00:39:11'),
(4, '(EPA) Proceso de Enseñanza-Aprendizaje', '2025-07-15 00:39:11', '2025-07-15 00:39:11'),
(5, '(EPA) Núcleo Académico Básico', '2025-07-15 00:39:11', '2025-07-15 00:39:11'),
(6, '(EPA) Líneas de Generación y Aplicación del Conocimiento', '2025-07-15 00:39:11', '2025-07-15 00:39:11'),
(7, '(E) Ingreso de Estudiantes', '2025-07-15 00:39:11', '2025-07-15 00:39:11'),
(8, '(E) Seguimiento de la Trayectoria Académica de los Estudiantes', '2025-07-15 00:39:11', '2025-07-15 00:39:11'),
(9, '(E) Movilidad de Estudiantes', '2025-07-15 00:39:11', '2025-07-15 00:39:11'),
(10, '(E) Dedicación de los Estudiantes al Programa', '2025-07-15 00:39:11', '2025-07-15 00:39:11'),
(11, '(IP) Espacios, Laboratorios, Talleres y Equipamiento', '2025-07-15 00:39:11', '2025-07-15 00:39:11'),
(12, '(IP) Biblioteca y Tecnologías de Información y Comunicación', '2025-07-15 00:39:11', '2025-07-15 00:39:11'),
(13, '(RV) Trascendencia, Cobertura y Evolución', '2025-07-15 00:39:11', '2025-07-15 00:39:11'),
(14, '(RV) Efectividad del Posgrado', '2025-07-15 00:39:11', '2025-07-15 00:39:11'),
(15, '(RV) Contribución al Conocimiento', '2025-07-15 00:39:11', '2025-07-15 00:39:11'),
(16, '(RV) Vinculación', '2025-07-15 00:39:11', '2025-07-15 00:39:11'),
(17, '(RV) Financiamiento', '2025-07-15 00:39:11', '2025-07-15 00:39:11'),
(18, 'Otro', '2025-07-15 00:39:11', '2025-07-15 00:39:11');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `pfp_datos_generales`
--

CREATE TABLE `pfp_datos_generales` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `centro_universitario` bigint(20) UNSIGNED NOT NULL,
  `nombre_posgrado` bigint(20) UNSIGNED NOT NULL,
  `nivel_academico` bigint(20) UNSIGNED NOT NULL,
  `orientacion` bigint(20) UNSIGNED NOT NULL,
  `modalidad` bigint(20) UNSIGNED NOT NULL,
  `codigo` varchar(255) NOT NULL,
  `clave_snp` varchar(255) NOT NULL,
  `nombre_coordinador` varchar(255) NOT NULL,
  `correo_institucional` varchar(255) NOT NULL,
  `correo_alternativo` varchar(255) DEFAULT NULL,
  `telefono` varchar(255) NOT NULL,
  `extension` varchar(255) DEFAULT NULL,
  `celular` varchar(255) NOT NULL,
  `nivel_estudio` bigint(20) UNSIGNED NOT NULL,
  `nombre_asistente` varchar(255) DEFAULT NULL,
  `correo_asistente` varchar(255) DEFAULT NULL,
  `telefono_asistente` varchar(255) DEFAULT NULL,
  `extension_asistente` varchar(255) DEFAULT NULL,
  `celular_asistente` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `pfp_datos_generales`
--

INSERT INTO `pfp_datos_generales` (`id`, `user_id`, `centro_universitario`, `nombre_posgrado`, `nivel_academico`, `orientacion`, `modalidad`, `codigo`, `clave_snp`, `nombre_coordinador`, `correo_institucional`, `correo_alternativo`, `telefono`, `extension`, `celular`, `nivel_estudio`, `nombre_asistente`, `correo_asistente`, `telefono_asistente`, `extension_asistente`, `celular_asistente`, `created_at`, `updated_at`) VALUES
(1, 1, 3, 3, 1, 2, 1, '399683562', '0332585', 'Mtro. Mario Oswaldo Efren Vargas Garcia', 'oswaldo.vargas@udg.mx', 'mario.vargas8356@alumnos.udg.mx', '3331342222', '11489', '52+ 3338148463', 2, 'Juan Medina Gutierrez', 'juan.medina@alumnos.udg.mx', '3446346753', '11452', '3332566546', '2025-07-15 00:41:18', '2025-07-17 23:47:04');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `pfp_documentaciones`
--

CREATE TABLE `pfp_documentaciones` (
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
-- Volcado de datos para la tabla `pfp_documentaciones`
--

INSERT INTO `pfp_documentaciones` (`id`, `usuario_id`, `acta_junta`, `carta_no_adeudo`, `p3e`, `solicitud_firmado`, `informe_firmado`, `created_at`, `updated_at`) VALUES
(1, 1, 'documentacion/1-acta_junta_convocatoria_2025.pdf', 'documentacion/1-carta_no_adeudo_convocatoria_2025.pdf', 'documentacion/1-p3e_convocatoria_2025.pdf', 'documentacion/1-solicitud_firmado_convocatoria_2025.pdf', 'documentacion/1-informe_firmado_convocatoria_2025.pdf', '2025-07-15 00:49:20', '2025-07-15 00:49:20');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `pfp_informes`
--

CREATE TABLE `pfp_informes` (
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

--
-- Volcado de datos para la tabla `pfp_informes`
--

INSERT INTO `pfp_informes` (`id`, `usuario_id`, `fecha`, `categoria_mejora`, `criterio_pnpc`, `impacto_academico`, `concepto_gasto`, `actividad_realizada`, `tipo_beneficiario`, `numero_beneficiario`, `monto_destinado`, `comentarios`, `informe_firmado`, `created_at`, `updated_at`) VALUES
(1, 1, '2025-07-14', 2, 14, 'php artisan db:seed --class=PfpTemasSeeder', 'php artisan db:seed --class=PfpTemasSeeder', 'php artisan db:seed --class=PfpTemasSeeder', 2, 6, 105000.00, 'php artisan db:seed --class=PfpTemasSeeder', 'informes/1-informe_convocatoria_2025.pdf', '2025-07-15 00:50:24', '2025-07-15 00:50:24');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `pfp_modalidades`
--

CREATE TABLE `pfp_modalidades` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `modalidad` varchar(255) NOT NULL,
  `descripcion` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `pfp_modalidades`
--

INSERT INTO `pfp_modalidades` (`id`, `modalidad`, `descripcion`, `created_at`, `updated_at`) VALUES
(1, 'Escolarizada', 'Modalidad presencial con asistencia regular a clases.', '2025-07-15 00:39:10', '2025-07-15 00:39:10'),
(2, 'No Escolarizada', 'Modalidad sin asistencia regular, basada en el autoaprendizaje.', '2025-07-15 00:39:10', '2025-07-15 00:39:10'),
(3, 'Semiescolarizada', 'Modalidad con combinación de actividades presenciales y no presenciales.', '2025-07-15 00:39:10', '2025-07-15 00:39:10'),
(4, 'Mixta', 'Combina clases presenciales y a distancia.', '2025-07-15 00:39:10', '2025-07-15 00:39:10'),
(5, 'Escolarizada y Mixta', 'Integra clases presenciales regulares y componentes mixtos.', '2025-07-15 00:39:10', '2025-07-15 00:39:10'),
(6, 'A distancia', 'Modalidad totalmente en línea, sin clases presenciales.', '2025-07-15 00:39:10', '2025-07-15 00:39:10'),
(7, 'Escolarizada y A Distancia', 'Mezcla entre asistencia presencial y actividades en línea.', '2025-07-15 00:39:10', '2025-07-15 00:39:10'),
(8, 'Mixta (Tutorial y A Distancia)', 'Modalidad que incluye tutorías personalizadas y actividades a distancia.', '2025-07-15 00:39:10', '2025-07-15 00:39:10');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `pfp_niveles_academicos`
--

CREATE TABLE `pfp_niveles_academicos` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nivel_academico` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `pfp_niveles_academicos`
--

INSERT INTO `pfp_niveles_academicos` (`id`, `nivel_academico`, `created_at`, `updated_at`) VALUES
(1, 'Maestría', '2025-07-15 00:39:10', '2025-07-15 00:39:10'),
(2, 'Especialidad', '2025-07-15 00:39:10', '2025-07-15 00:39:10'),
(3, 'Doctorado', '2025-07-15 00:39:10', '2025-07-15 00:39:10');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `pfp_niveles_estudios`
--

CREATE TABLE `pfp_niveles_estudios` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nivel_estudios` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `pfp_niveles_estudios`
--

INSERT INTO `pfp_niveles_estudios` (`id`, `nivel_estudios`, `created_at`, `updated_at`) VALUES
(1, 'Licenciatura', '2025-07-15 00:39:11', '2025-07-15 00:39:11'),
(2, 'Maestría', '2025-07-15 00:39:11', '2025-07-15 00:39:11'),
(3, 'Especialidad', '2025-07-15 00:39:11', '2025-07-15 00:39:11'),
(4, 'Doctorado', '2025-07-15 00:39:11', '2025-07-15 00:39:11');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `pfp_orientaciones`
--

CREATE TABLE `pfp_orientaciones` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `orientacion` varchar(255) NOT NULL,
  `descripcion` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `pfp_orientaciones`
--

INSERT INTO `pfp_orientaciones` (`id`, `orientacion`, `descripcion`, `created_at`, `updated_at`) VALUES
(1, 'Investigación', 'El posgrado con orientación a la investigación.', '2025-07-15 00:39:10', '2025-07-15 00:39:10'),
(2, 'Profesionalizante', 'Los posgrados de orientación profesional en los niveles de especialidad o de maestría.', '2025-07-15 00:39:10', '2025-07-15 00:39:10');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `pfp_otros_rubros`
--

CREATE TABLE `pfp_otros_rubros` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `rubro` varchar(255) NOT NULL,
  `descripcion` text DEFAULT NULL,
  `monto` decimal(10,2) NOT NULL,
  `fecha` date NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `pfp_otros_rubros`
--

INSERT INTO `pfp_otros_rubros` (`id`, `user_id`, `rubro`, `descripcion`, `monto`, `fecha`, `created_at`, `updated_at`) VALUES
(3, 1, 'Compra de Mobiliario', 'Mobiliario para equipas oficinas.', 20000.00, '2025-07-15', '2025-07-18 20:27:29', '2025-07-18 20:27:29');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `pfp_programas_posgrados`
--

CREATE TABLE `pfp_programas_posgrados` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `clave_posgrado` varchar(255) NOT NULL,
  `nombre_posgrado` varchar(255) NOT NULL,
  `coordinador_posgrado` varchar(255) NOT NULL,
  `genero` enum('M','F','Otro') NOT NULL,
  `nivel_academico` bigint(20) UNSIGNED NOT NULL,
  `centro_universitario` bigint(20) UNSIGNED NOT NULL,
  `estatus` varchar(255) NOT NULL DEFAULT 'Activo',
  `anio` int(11) NOT NULL,
  `convocatoria` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `pfp_programas_posgrados`
--

INSERT INTO `pfp_programas_posgrados` (`id`, `clave_posgrado`, `nombre_posgrado`, `coordinador_posgrado`, `genero`, `nivel_academico`, `centro_universitario`, `estatus`, `anio`, `convocatoria`, `created_at`, `updated_at`) VALUES
(1, 'PFP-001', 'Maestría en Ciencias de la Educación', 'Dra. Laura Méndez Pérez', 'F', 1, 1, 'Activo', 2025, 1, '2025-07-15 00:39:11', '2025-07-15 00:39:11'),
(2, 'PFP-002', 'Doctorado en Biotecnología', 'Dr. Jorge Gutiérrez López', 'M', 3, 2, 'Activo', 2025, 1, '2025-07-15 00:39:11', '2025-07-15 00:39:11'),
(3, 'PFP-002', 'Maestría en Tecnologías de Información', 'Dr. Antonio Orizaga Cruz', 'M', 3, 3, 'Activo', 2025, 1, '2025-07-15 00:39:11', '2025-07-15 00:39:11');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `pfp_rubros`
--

CREATE TABLE `pfp_rubros` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `clave` varchar(255) NOT NULL,
  `nombre` varchar(255) NOT NULL,
  `categoria` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `pfp_rubros`
--

INSERT INTO `pfp_rubros` (`id`, `clave`, `nombre`, `categoria`, `created_at`, `updated_at`) VALUES
(1, '2111', 'Materiales, útiles y equipos menores de oficina', '2000 - MATERIALES Y SUMINISTROS', NULL, NULL),
(2, '2211', 'Materiales y útiles de enseñanza', '2000 - MATERIALES Y SUMINISTROS', NULL, NULL),
(3, '3612', 'Pasajes aéreos nacionales e internacionales', '3000 - SERVICIOS GENERALES', NULL, NULL),
(4, '3711', 'Viáticos en el país', '3000 - SERVICIOS GENERALES', NULL, NULL),
(5, '3722', 'Viáticos en el extranjero', '3000 - SERVICIOS GENERALES', NULL, NULL),
(6, '3751', 'Honorarios a profesores nacionales', '3000 - SERVICIOS GENERALES', NULL, NULL),
(7, '3753', 'Honorarios a profesores del extranjero', '3000 - SERVICIOS GENERALES', NULL, NULL),
(8, '3831', 'Servicios de impresión, encuadernación, digitalización', '3000 - SERVICIOS GENERALES', NULL, NULL),
(9, '4411', 'Transferencias a alumnos para actividades académicas', '4000 - TRANSFERENCIAS Y SUBSIDIOS', NULL, NULL);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `pfp_rubros_solicitados`
--

CREATE TABLE `pfp_rubros_solicitados` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `clave_rubro` varchar(255) NOT NULL,
  `monto` decimal(10,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `pfp_rubros_solicitados`
--

INSERT INTO `pfp_rubros_solicitados` (`id`, `user_id`, `clave_rubro`, `monto`, `created_at`, `updated_at`) VALUES
(91, 1, '3751', 104000.01, '2025-07-18 08:22:46', '2025-07-18 08:22:46');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `pfp_solicitudes`
--

CREATE TABLE `pfp_solicitudes` (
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
-- Volcado de datos para la tabla `pfp_solicitudes`
--

INSERT INTO `pfp_solicitudes` (`id`, `usuario_id`, `fecha_solicitud`, `modalidad`, `objetivo`, `justificacion`, `resultados_esperados`, `created_at`, `updated_at`) VALUES
(1, 1, '2025-07-14', 'Modalidad 1', 'Lorem Ipsum es simplemente el texto de relleno de las imprentas y archivos de texto. Lorem Ipsum ha sido el texto de relleno estándar de las industrias desde el año 1500, cuando un impresor (N. del T. persona que se dedica a la imprenta) desconocido usó una galería de textos y los mezcló de tal manera que logró hacer un libro de textos especimen.', 'Lorem Ipsum es simplemente el texto de relleno de las imprentas y archivos de texto. Lorem Ipsum ha sido el texto de relleno estándar de las industrias desde el año 1500, cuando un impresor (N. del T. persona que se dedica a la imprenta) desconocido usó una galería de textos y los mezcló de tal manera que logró hacer un libro de textos especimen.', 'Lorem Ipsum es simplemente el texto de relleno de las imprentas y archivos de texto. Lorem Ipsum ha sido el texto de relleno estándar de las industrias desde el año 1500, cuando un impresor (N. del T. persona que se dedica a la imprenta) desconocido usó una galería de textos y los mezcló de tal manera que logró hacer un libro de textos especimen.', '2025-07-15 00:42:07', '2025-07-15 00:42:07'),
(2, 1, '2025-07-14', 'Modalidad 1', 'Lorem Ipsum es simplemente el texto de relleno de las imprentas y archivos de texto. Lorem Ipsum ha sido el texto de relleno estándar de las industrias desde el año 1500, cuando un impresor (N. del T. persona que se dedica a la imprenta) desconocido usó una galería de textos y los mezcló de tal manera que logró hacer un libro de textos especimen.', 'Lorem Ipsum es simplemente el texto de relleno de las imprentas y archivos de texto. Lorem Ipsum ha sido el texto de relleno estándar de las industrias desde el año 1500, cuando un impresor (N. del T. persona que se dedica a la imprenta) desconocido usó una galería de textos y los mezcló de tal manera que logró hacer un libro de textos especimen.', 'Lorem Ipsum es simplemente el texto de relleno de las imprentas y archivos de texto. Lorem Ipsum ha sido el texto de relleno estándar de las industrias desde el año 1500, cuando un impresor (N. del T. persona que se dedica a la imprenta) desconocido usó una galería de textos y los mezcló de tal manera que logró hacer un libro de textos especimen.', '2025-07-15 00:44:03', '2025-07-15 00:44:03');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `pfp_solicitudes_temas`
--

CREATE TABLE `pfp_solicitudes_temas` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `solicitud_id` bigint(20) UNSIGNED NOT NULL,
  `tema_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `pfp_solicitudes_temas`
--

INSERT INTO `pfp_solicitudes_temas` (`id`, `solicitud_id`, `tema_id`, `created_at`, `updated_at`) VALUES
(4, 2, 1, '2025-07-15 00:48:41', '2025-07-15 00:48:41'),
(5, 2, 8, '2025-07-15 00:48:41', '2025-07-15 00:48:41'),
(6, 2, 9, '2025-07-15 00:48:41', '2025-07-15 00:48:41'),
(10, 1, 4, '2025-07-15 01:56:44', '2025-07-15 01:56:44'),
(11, 1, 5, '2025-07-15 01:56:44', '2025-07-15 01:56:44'),
(12, 1, 6, '2025-07-15 01:56:44', '2025-07-15 01:56:44'),
(13, 1, 7, '2025-07-15 01:56:44', '2025-07-15 01:56:44'),
(14, 1, 8, '2025-07-15 01:56:44', '2025-07-15 01:56:44'),
(15, 1, 9, '2025-07-15 01:56:44', '2025-07-15 01:56:44'),
(16, 1, 10, '2025-07-15 01:56:44', '2025-07-15 01:56:44'),
(17, 1, 1, '2025-07-17 21:30:15', '2025-07-17 21:30:15'),
(18, 1, 2, '2025-07-17 21:30:15', '2025-07-17 21:30:15'),
(19, 1, 3, '2025-07-17 21:30:15', '2025-07-17 21:30:15');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `pfp_temas`
--

CREATE TABLE `pfp_temas` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nombre` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `pfp_temas`
--

INSERT INTO `pfp_temas` (`id`, `nombre`, `created_at`, `updated_at`) VALUES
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
-- Estructura de tabla para la tabla `pfp_tipos_beneficiarios`
--

CREATE TABLE `pfp_tipos_beneficiarios` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tipo` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `pfp_tipos_beneficiarios`
--

INSERT INTO `pfp_tipos_beneficiarios` (`id`, `tipo`, `created_at`, `updated_at`) VALUES
(1, 'Estudiantes', '2025-07-15 00:39:11', '2025-07-15 00:39:11'),
(2, 'Profesores', '2025-07-15 00:39:11', '2025-07-15 00:39:11'),
(3, 'Programa de Posgrado', '2025-07-15 00:39:11', '2025-07-15 00:39:11'),
(4, 'Otros', '2025-07-15 00:39:11', '2025-07-15 00:39:11');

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
('43091R9s9dBy3ejr77zaOZPtek5Zp9YOnw2mC4iT', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiSFNJY1dRTUpYWlA2dHdPTHNrNUtDSW5WYkpXVW1lUXBhNEFrbkhmUCI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MjE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMCI7fX0=', 1752871790),
('IBjpXpFulHOJliI8YUQ4jaOcxb5XMGK3XJdy3kQ0', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiRmZ5TGV2RWxwSE1ZUDlKaWQ1c2hUOUFPSFBZaXJrUWp2WjNYeDF5YyI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MjE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMCI7fX0=', 1752865487);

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
(1, 'Mario Oswaldo Vargas', 'oswaldo.vargas@udg.mx', NULL, '$2y$12$77Cs4/AbxAYYpzQZJJlh7uV9vbsqz6Bc495y4DMnBrF1ifsIL18pu', NULL, '2025-07-15 00:27:31', '2025-07-15 00:27:31', 1, NULL),
(2, 'Test User', 'test@example.com', '2025-07-15 00:39:11', '$2y$12$Ce.B5CRmAT3UzEzCPRRtZe4e293oC.9HNzdRjZLUR7/FLNX7mvNlu', 'kSiGD9j7xR', '2025-07-15 00:39:11', '2025-07-15 00:39:11', 1, NULL);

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
-- Indices de la tabla `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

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
-- Indices de la tabla `pfp_categorias_mejoras`
--
ALTER TABLE `pfp_categorias_mejoras`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `pfp_centros_universitarios`
--
ALTER TABLE `pfp_centros_universitarios`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `pfp_criterios_snp`
--
ALTER TABLE `pfp_criterios_snp`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `pfp_datos_generales`
--
ALTER TABLE `pfp_datos_generales`
  ADD PRIMARY KEY (`id`),
  ADD KEY `pfp_datos_generales_user_id_foreign` (`user_id`),
  ADD KEY `pfp_datos_generales_centro_universitario_foreign` (`centro_universitario`),
  ADD KEY `pfp_datos_generales_nombre_posgrado_foreign` (`nombre_posgrado`),
  ADD KEY `pfp_datos_generales_nivel_academico_foreign` (`nivel_academico`),
  ADD KEY `pfp_datos_generales_orientacion_foreign` (`orientacion`),
  ADD KEY `pfp_datos_generales_modalidad_foreign` (`modalidad`),
  ADD KEY `pfp_datos_generales_nivel_estudio_foreign` (`nivel_estudio`);

--
-- Indices de la tabla `pfp_documentaciones`
--
ALTER TABLE `pfp_documentaciones`
  ADD PRIMARY KEY (`id`),
  ADD KEY `pfp_documentaciones_usuario_id_foreign` (`usuario_id`);

--
-- Indices de la tabla `pfp_informes`
--
ALTER TABLE `pfp_informes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `pfp_informes_usuario_id_foreign` (`usuario_id`),
  ADD KEY `pfp_informes_categoria_mejora_foreign` (`categoria_mejora`),
  ADD KEY `pfp_informes_criterio_pnpc_foreign` (`criterio_pnpc`),
  ADD KEY `pfp_informes_tipo_beneficiario_foreign` (`tipo_beneficiario`);

--
-- Indices de la tabla `pfp_modalidades`
--
ALTER TABLE `pfp_modalidades`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `pfp_niveles_academicos`
--
ALTER TABLE `pfp_niveles_academicos`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `pfp_niveles_estudios`
--
ALTER TABLE `pfp_niveles_estudios`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `pfp_orientaciones`
--
ALTER TABLE `pfp_orientaciones`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `pfp_otros_rubros`
--
ALTER TABLE `pfp_otros_rubros`
  ADD PRIMARY KEY (`id`),
  ADD KEY `pfp_otros_rubros_user_id_foreign` (`user_id`);

--
-- Indices de la tabla `pfp_programas_posgrados`
--
ALTER TABLE `pfp_programas_posgrados`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `pfp_rubros`
--
ALTER TABLE `pfp_rubros`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `pfp_rubros_clave_unique` (`clave`);

--
-- Indices de la tabla `pfp_rubros_solicitados`
--
ALTER TABLE `pfp_rubros_solicitados`
  ADD PRIMARY KEY (`id`),
  ADD KEY `pfp_rubros_solicitados_user_id_foreign` (`user_id`);

--
-- Indices de la tabla `pfp_solicitudes`
--
ALTER TABLE `pfp_solicitudes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `pfp_solicitudes_usuario_id_foreign` (`usuario_id`);

--
-- Indices de la tabla `pfp_solicitudes_temas`
--
ALTER TABLE `pfp_solicitudes_temas`
  ADD PRIMARY KEY (`id`),
  ADD KEY `pfp_solicitudes_temas_solicitud_id_foreign` (`solicitud_id`),
  ADD KEY `pfp_solicitudes_temas_tema_id_foreign` (`tema_id`);

--
-- Indices de la tabla `pfp_temas`
--
ALTER TABLE `pfp_temas`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `pfp_tipos_beneficiarios`
--
ALTER TABLE `pfp_tipos_beneficiarios`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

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
-- AUTO_INCREMENT de la tabla `failed_jobs`
--
ALTER TABLE `failed_jobs`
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
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT de la tabla `pfp_categorias_mejoras`
--
ALTER TABLE `pfp_categorias_mejoras`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT de la tabla `pfp_centros_universitarios`
--
ALTER TABLE `pfp_centros_universitarios`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT de la tabla `pfp_criterios_snp`
--
ALTER TABLE `pfp_criterios_snp`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT de la tabla `pfp_datos_generales`
--
ALTER TABLE `pfp_datos_generales`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de la tabla `pfp_documentaciones`
--
ALTER TABLE `pfp_documentaciones`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de la tabla `pfp_informes`
--
ALTER TABLE `pfp_informes`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de la tabla `pfp_modalidades`
--
ALTER TABLE `pfp_modalidades`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT de la tabla `pfp_niveles_academicos`
--
ALTER TABLE `pfp_niveles_academicos`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `pfp_niveles_estudios`
--
ALTER TABLE `pfp_niveles_estudios`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de la tabla `pfp_orientaciones`
--
ALTER TABLE `pfp_orientaciones`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de la tabla `pfp_otros_rubros`
--
ALTER TABLE `pfp_otros_rubros`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `pfp_programas_posgrados`
--
ALTER TABLE `pfp_programas_posgrados`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `pfp_rubros`
--
ALTER TABLE `pfp_rubros`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT de la tabla `pfp_rubros_solicitados`
--
ALTER TABLE `pfp_rubros_solicitados`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=92;

--
-- AUTO_INCREMENT de la tabla `pfp_solicitudes`
--
ALTER TABLE `pfp_solicitudes`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de la tabla `pfp_solicitudes_temas`
--
ALTER TABLE `pfp_solicitudes_temas`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT de la tabla `pfp_temas`
--
ALTER TABLE `pfp_temas`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=41;

--
-- AUTO_INCREMENT de la tabla `pfp_tipos_beneficiarios`
--
ALTER TABLE `pfp_tipos_beneficiarios`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de la tabla `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `pfp_datos_generales`
--
ALTER TABLE `pfp_datos_generales`
  ADD CONSTRAINT `pfp_datos_generales_centro_universitario_foreign` FOREIGN KEY (`centro_universitario`) REFERENCES `pfp_centros_universitarios` (`id`),
  ADD CONSTRAINT `pfp_datos_generales_modalidad_foreign` FOREIGN KEY (`modalidad`) REFERENCES `pfp_modalidades` (`id`),
  ADD CONSTRAINT `pfp_datos_generales_nivel_academico_foreign` FOREIGN KEY (`nivel_academico`) REFERENCES `pfp_niveles_academicos` (`id`),
  ADD CONSTRAINT `pfp_datos_generales_nivel_estudio_foreign` FOREIGN KEY (`nivel_estudio`) REFERENCES `pfp_niveles_estudios` (`id`),
  ADD CONSTRAINT `pfp_datos_generales_nombre_posgrado_foreign` FOREIGN KEY (`nombre_posgrado`) REFERENCES `pfp_programas_posgrados` (`id`),
  ADD CONSTRAINT `pfp_datos_generales_orientacion_foreign` FOREIGN KEY (`orientacion`) REFERENCES `pfp_orientaciones` (`id`),
  ADD CONSTRAINT `pfp_datos_generales_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `pfp_documentaciones`
--
ALTER TABLE `pfp_documentaciones`
  ADD CONSTRAINT `pfp_documentaciones_usuario_id_foreign` FOREIGN KEY (`usuario_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `pfp_informes`
--
ALTER TABLE `pfp_informes`
  ADD CONSTRAINT `pfp_informes_categoria_mejora_foreign` FOREIGN KEY (`categoria_mejora`) REFERENCES `pfp_categorias_mejoras` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `pfp_informes_criterio_pnpc_foreign` FOREIGN KEY (`criterio_pnpc`) REFERENCES `pfp_criterios_snp` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `pfp_informes_tipo_beneficiario_foreign` FOREIGN KEY (`tipo_beneficiario`) REFERENCES `pfp_tipos_beneficiarios` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `pfp_informes_usuario_id_foreign` FOREIGN KEY (`usuario_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `pfp_otros_rubros`
--
ALTER TABLE `pfp_otros_rubros`
  ADD CONSTRAINT `pfp_otros_rubros_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `pfp_rubros_solicitados`
--
ALTER TABLE `pfp_rubros_solicitados`
  ADD CONSTRAINT `pfp_rubros_solicitados_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `pfp_solicitudes`
--
ALTER TABLE `pfp_solicitudes`
  ADD CONSTRAINT `pfp_solicitudes_usuario_id_foreign` FOREIGN KEY (`usuario_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `pfp_solicitudes_temas`
--
ALTER TABLE `pfp_solicitudes_temas`
  ADD CONSTRAINT `pfp_solicitudes_temas_solicitud_id_foreign` FOREIGN KEY (`solicitud_id`) REFERENCES `pfp_solicitudes` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `pfp_solicitudes_temas_tema_id_foreign` FOREIGN KEY (`tema_id`) REFERENCES `pfp_temas` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
