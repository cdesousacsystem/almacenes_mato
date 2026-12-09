-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1:3306
-- Tiempo de generación: 30-01-2025 a las 09:31:17
-- Versión del servidor: 5.7.40
-- Versión de PHP: 7.4.26

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `ferreteria`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios`
--

DROP TABLE IF EXISTS `usuarios`;
CREATE TABLE IF NOT EXISTS `usuarios` (
  `id_usuario` int(5) NOT NULL AUTO_INCREMENT,
  `nombre` varchar(100) NOT NULL,
  `user` varchar(100) NOT NULL,
  `clave` varchar(255) NOT NULL,
  `admin` varchar(1) NOT NULL,
  `nif` varchar(15) NOT NULL,
  `banco` varchar(50) NOT NULL,
  `sexo` varchar(2) NOT NULL,
  `direccion` varchar(255) NOT NULL,
  `cp` varchar(20) NOT NULL,
  `poblacion` varchar(255) NOT NULL,
  `provincia` varchar(255) NOT NULL,
  `telefonos` varchar(50) NOT NULL,
  `movil` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `fecha_nac` date NOT NULL,
  `obs` longtext NOT NULL,
  `id_rol` int(3) NOT NULL,
  `sec_soc` varchar(255) NOT NULL,
  `id_horario` int(11) NOT NULL,
  `lu_m_e` time NOT NULL,
  `lu_m_s` time NOT NULL,
  `lu_t_e` time NOT NULL,
  `lu_t_s` time NOT NULL,
  `ma_m_e` time NOT NULL,
  `ma_m_s` time NOT NULL,
  `ma_t_e` time NOT NULL,
  `ma_t_s` time NOT NULL,
  `mi_m_e` time NOT NULL,
  `mi_m_s` time NOT NULL,
  `mi_t_e` time NOT NULL,
  `mi_t_s` time NOT NULL,
  `ju_m_e` time NOT NULL,
  `ju_m_s` time NOT NULL,
  `ju_t_e` time NOT NULL,
  `ju_t_s` time NOT NULL,
  `vi_m_e` time NOT NULL,
  `vi_m_s` time NOT NULL,
  `vi_t_e` time NOT NULL,
  `vi_t_s` time NOT NULL,
  `sa_m_e` time NOT NULL,
  `sa_m_s` time NOT NULL,
  `sa_t_e` time NOT NULL,
  `sa_t_s` time NOT NULL,
  `do_m_e` time NOT NULL,
  `do_m_s` time NOT NULL,
  `do_t_e` time NOT NULL,
  `do_t_s` time NOT NULL,
  `pin` int(4) NOT NULL,
  `fecha_contrato` date NOT NULL,
  PRIMARY KEY (`id_usuario`),
  KEY `fk_usuarios_roles` (`id_rol`)
) ENGINE=MyISAM DEFAULT CHARSET=latin1;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
