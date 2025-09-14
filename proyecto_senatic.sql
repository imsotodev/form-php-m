-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 13-09-2025 a las 05:42:14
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
-- Base de datos: `proyecto_senatic`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `inventario_tecnologico`
--

CREATE TABLE `inventario_tecnologico` (
  `numeracion` int(11) NOT NULL,
  `marca` varchar(55) NOT NULL,
  `modelo` varchar(55) NOT NULL,
  `tipo_de_objeto_tecnologico` varchar(55) NOT NULL,
  `nombre_del_sistema` varchar(55) NOT NULL,
  `id` varchar(55) NOT NULL,
  `fecha_de_adquisicion` date NOT NULL,
  `mantenimiento` varchar(55) NOT NULL,
  `ubicacion_fisica` varchar(55) NOT NULL,
  `estado` varchar(55) NOT NULL,
  `por_que` varchar(55) NOT NULL,
  `ubicacion_dentro_de_la_sede` varchar(55) NOT NULL,
  `nombre_del_tecnico` varchar(55) NOT NULL,
  `apellido_del_tecnico` varchar(55) NOT NULL,
  `nombre_de_la_empresa` varchar(55) NOT NULL,
  `direccion_de_la_empresa` varchar(55) NOT NULL,
  `telefono_de_la_empresa` varchar(55) NOT NULL,
  `correo_de_la_empresa` varchar(55) NOT NULL,
  `acta_de_mantenimiento` varchar(10000) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `inventario_tecnologico`
--
ALTER TABLE `inventario_tecnologico`
  ADD PRIMARY KEY (`numeracion`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `inventario_tecnologico`
--
ALTER TABLE `inventario_tecnologico`
  MODIFY `numeracion` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
