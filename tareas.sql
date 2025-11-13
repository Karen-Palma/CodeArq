-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 31-10-2025 a las 04:42:22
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
-- Base de datos: `tareas`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tareas`
--

CREATE TABLE `tareas` (
  `id` int(11) NOT NULL,
  `titulo` varchar(100) DEFAULT NULL,
  `prioridad` varchar(20) DEFAULT 'media',
  `estado` varchar(20) DEFAULT 'pendiente',
  `fecha` date DEFAULT NULL COMMENT 'fecha limite',
  `recordatorio` varchar(100) DEFAULT NULL COMMENT 'texto opcional'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Volcado de datos para la tabla `tareas`
--

INSERT INTO `tareas` (`id`, `titulo`, `prioridad`, `estado`, `fecha`, `recordatorio`) VALUES
(1, 'Definir requisitos', 'alta', 'pendiente', '2025-11-05', 'Completar RF/RNF'),
(2, 'Diseño de base de datos', 'media', 'en_progreso', '2025-11-08', 'Tablas y relaciones'),
(3, 'Maquetar landing', 'baja', 'pendiente', NULL, 'Secciones hero/beneficios'),
(4, 'Integrar login', 'alta', 'en_progreso', '2025-11-12', 'OAuth'),
(5, 'Revisión UX con cliente', 'media', 'pendiente', '2025-11-10', 'Feedback general'),
(6, 'Configurar hosting', 'baja', 'completada', '2025-10-30', 'DNS listo'),
(7, 'Pruebas E2E', 'alta', 'pendiente', '2025-11-18', 'Casos críticos'),
(8, 'Refactor componentes', 'media', 'pendiente', NULL, 'botones/tablas'),
(9, 'Optimizar imágenes', 'baja', 'en_progreso', NULL, 'webp'),
(10, 'Demo interna', 'alta', 'pendiente', '2025-11-15', 'rehearsal'),
(11, 'Plan de despliegue', 'media', 'pendiente', '2025-11-20', 'rollback'),
(12, 'Documentación API', 'baja', 'pendiente', NULL, 'README endpoints'),
(13, 'Backlog grooming', 'media', 'completada', '2025-10-27', 'estimar'),
(14, 'Reunión semanal', 'media', 'pendiente', '2025-11-06', 'equipo A'),
(15, 'Hotfix producción', 'alta', 'completada', '2025-10-29', '404 en /profile');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `tareas`
--
ALTER TABLE `tareas`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `tareas`
--
ALTER TABLE `tareas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
