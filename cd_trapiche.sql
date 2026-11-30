-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 30-11-2026 a las 03:40:27
-- Versión del servidor: 10.11.19-MariaDB
-- Versión de PHP: 8.5.13

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `cdtrapiche`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `asistencia_jugadores`
--

CREATE TABLE `asistencia_jugadores` (
  `id_jugador_asist` int(11) NOT NULL,
  `fecha` date NOT NULL,
  `tipo_actividad` varchar(30) DEFAULT NULL,
  `rut_jugador` varchar(10) NOT NULL,
  `id_actividad` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `asistencia_trabajadores`
--

CREATE TABLE `asistencia_trabajadores` (
  `id_trabajador_asist` int(11) NOT NULL,
  `fecha` date NOT NULL,
  `tipo_actividad` varchar(30) DEFAULT NULL,
  `id_actividad` int(11) NOT NULL,
  `rut_trabajador` varchar(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `asociacion_deportiva`
--

CREATE TABLE `asociacion_deportiva` (
  `id_asociacion` int(11) NOT NULL,
  `siglas` varchar(7) DEFAULT NULL,
  `correo` varchar(50) NOT NULL,
  `n_telefono` varchar(15) NOT NULL,
  `fecha_inicio` date DEFAULT NULL,
  `malla_enviada` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `calendario_actividades`
--

CREATE TABLE `calendario_actividades` (
  `id_actividad` int(11) NOT NULL,
  `fecha` date NOT NULL,
  `tipo_actividad` varchar(30) NOT NULL,
  `id_asociacion` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `clientes`
--

CREATE TABLE `clientes` (
  `rut_cliente` varchar(10) NOT NULL,
  `nombre_cliente` varchar(20) NOT NULL,
  `apellido_cliente` varchar(30) NOT NULL,
  `direccion` varchar(50) DEFAULT NULL,
  `n_telefono` varchar(15) NOT NULL,
  `cant_compras` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `directiva`
--

CREATE TABLE `directiva` (
  `rut_directiva` varchar(10) NOT NULL,
  `nombre_directiva` varchar(50) NOT NULL,
  `cargo` varchar(15) NOT NULL,
  `correo` varchar(50) NOT NULL,
  `estado` tinyint(1) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `donaciones`
--

CREATE TABLE `donaciones` (
  `id_donacion` int(11) NOT NULL,
  `monto` int(11) NOT NULL,
  `fecha` date NOT NULL,
  `id_simpatizante` int(11) NOT NULL,
  `id_actividad` int(11) DEFAULT NULL
) ;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `jugadores`
--

CREATE TABLE `jugadores` (
  `rut_jugador` varchar(10) NOT NULL,
  `nombre_jugador` varchar(50) NOT NULL,
  `fecha_nacimiento` date NOT NULL,
  `contrato` varchar(10) NOT NULL,
  `posicion` varchar(20) NOT NULL,
  `localidad` varchar(15) NOT NULL,
  `altura` decimal(3,2) NOT NULL,
  `peso` decimal(5,2) NOT NULL,
  `n_telefono` varchar(15) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `jugadores`
--

INSERT INTO `jugadores` (`rut_jugador`, `nombre_jugador`, `fecha_nacimiento`, `contrato`, `posicion`, `localidad`, `altura`, `peso`, `n_telefono`) VALUES
('20399652-7', 'Ignacio Castillo', '0000-00-00', 'Pagado', 'Mediocampista', 'Coquimbo', 1.00, 92.00, '956067005');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `movimientos_tesoreria`
--

CREATE TABLE `movimientos_tesoreria` (
  `id_movimiento` int(11) NOT NULL,
  `tipo` enum('ingreso','egreso') NOT NULL,
  `monto` int(11) NOT NULL,
  `fecha` date NOT NULL,
  `rut_directiva` varchar(10) NOT NULL,
  `id_venta` int(11) DEFAULT NULL,
  `id_donacion` int(11) DEFAULT NULL,
  `id_pago` int(11) DEFAULT NULL
) ;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `pago_sueldos`
--

CREATE TABLE `pago_sueldos` (
  `id_pago` int(11) NOT NULL,
  `fecha` date NOT NULL,
  `monto_total` int(11) NOT NULL,
  `estado` varchar(15) NOT NULL DEFAULT 'pendiente',
  `rut_directiva` varchar(10) NOT NULL,
  `rut_jugador` varchar(10) DEFAULT NULL,
  `rut_trabajador` varchar(10) DEFAULT NULL
) ;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `productos`
--

CREATE TABLE `productos` (
  `id_producto` int(11) NOT NULL,
  `nombre` varchar(50) NOT NULL,
  `stock` int(11) NOT NULL DEFAULT 0,
  `precio` int(11) NOT NULL
) ;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `simpatizantes`
--

CREATE TABLE `simpatizantes` (
  `id_simpatizante` int(11) NOT NULL,
  `nombre_simpatizante` varchar(20) NOT NULL,
  `apellido_simpatizante` varchar(30) NOT NULL,
  `correo` varchar(50) DEFAULT NULL,
  `n_telefono` varchar(15) NOT NULL,
  `fecha_creacion` date DEFAULT NULL,
  `cant_donaciones` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `trabajadores`
--

CREATE TABLE `trabajadores` (
  `rut_trabajador` varchar(10) NOT NULL,
  `nombre_trabajador` varchar(50) NOT NULL,
  `tipo_contrato` varchar(20) NOT NULL,
  `correo` varchar(50) NOT NULL,
  `fecha_nacimiento` date NOT NULL,
  `departamento` varchar(15) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `ventas`
--

CREATE TABLE `ventas` (
  `id_venta` int(11) NOT NULL,
  `rut_cliente` varchar(10) NOT NULL,
  `rut_trabajador` varchar(10) NOT NULL,
  `fecha` date NOT NULL,
  `total` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `ventas_productos`
--

CREATE TABLE `ventas_productos` (
  `id_detalle` int(11) NOT NULL,
  `id_venta` int(11) NOT NULL,
  `id_producto` int(11) NOT NULL,
  `precio_unitario` int(11) NOT NULL,
  `cantidad` int(11) NOT NULL
) ;

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `asistencia_jugadores`
--
ALTER TABLE `asistencia_jugadores`
  ADD PRIMARY KEY (`id_jugador_asist`),
  ADD KEY `fk_asist_jug_jugador` (`rut_jugador`),
  ADD KEY `fk_asist_jug_actividad` (`id_actividad`);

--
-- Indices de la tabla `asistencia_trabajadores`
--
ALTER TABLE `asistencia_trabajadores`
  ADD PRIMARY KEY (`id_trabajador_asist`),
  ADD KEY `fk_asist_trab_actividad` (`id_actividad`),
  ADD KEY `fk_asist_trab_trabajador` (`rut_trabajador`);

--
-- Indices de la tabla `asociacion_deportiva`
--
ALTER TABLE `asociacion_deportiva`
  ADD PRIMARY KEY (`id_asociacion`);

--
-- Indices de la tabla `calendario_actividades`
--
ALTER TABLE `calendario_actividades`
  ADD PRIMARY KEY (`id_actividad`),
  ADD KEY `fk_calendario_asociacion` (`id_asociacion`);

--
-- Indices de la tabla `clientes`
--
ALTER TABLE `clientes`
  ADD PRIMARY KEY (`rut_cliente`);

--
-- Indices de la tabla `directiva`
--
ALTER TABLE `directiva`
  ADD PRIMARY KEY (`rut_directiva`);

--
-- Indices de la tabla `donaciones`
--
ALTER TABLE `donaciones`
  ADD PRIMARY KEY (`id_donacion`),
  ADD KEY `fk_donaciones_simpatizante` (`id_simpatizante`),
  ADD KEY `fk_donaciones_actividad` (`id_actividad`);

--
-- Indices de la tabla `jugadores`
--
ALTER TABLE `jugadores`
  ADD PRIMARY KEY (`rut_jugador`);

--
-- Indices de la tabla `movimientos_tesoreria`
--
ALTER TABLE `movimientos_tesoreria`
  ADD PRIMARY KEY (`id_movimiento`),
  ADD KEY `fk_mov_directiva` (`rut_directiva`),
  ADD KEY `fk_mov_venta` (`id_venta`),
  ADD KEY `fk_mov_donacion` (`id_donacion`),
  ADD KEY `fk_mov_pago` (`id_pago`);

--
-- Indices de la tabla `pago_sueldos`
--
ALTER TABLE `pago_sueldos`
  ADD PRIMARY KEY (`id_pago`),
  ADD KEY `fk_pago_directiva` (`rut_directiva`),
  ADD KEY `fk_pago_jugador` (`rut_jugador`),
  ADD KEY `fk_pago_trabajador` (`rut_trabajador`);

--
-- Indices de la tabla `productos`
--
ALTER TABLE `productos`
  ADD PRIMARY KEY (`id_producto`);

--
-- Indices de la tabla `simpatizantes`
--
ALTER TABLE `simpatizantes`
  ADD PRIMARY KEY (`id_simpatizante`);

--
-- Indices de la tabla `trabajadores`
--
ALTER TABLE `trabajadores`
  ADD PRIMARY KEY (`rut_trabajador`);

--
-- Indices de la tabla `ventas`
--
ALTER TABLE `ventas`
  ADD PRIMARY KEY (`id_venta`),
  ADD KEY `fk_ventas_cliente` (`rut_cliente`),
  ADD KEY `fk_ventas_trabajador` (`rut_trabajador`);

--
-- Indices de la tabla `ventas_productos`
--
ALTER TABLE `ventas_productos`
  ADD PRIMARY KEY (`id_detalle`),
  ADD KEY `fk_detalle_venta` (`id_venta`),
  ADD KEY `fk_detalle_producto` (`id_producto`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `asistencia_jugadores`
--
ALTER TABLE `asistencia_jugadores`
  MODIFY `id_jugador_asist` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `asistencia_trabajadores`
--
ALTER TABLE `asistencia_trabajadores`
  MODIFY `id_trabajador_asist` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `asociacion_deportiva`
--
ALTER TABLE `asociacion_deportiva`
  MODIFY `id_asociacion` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `calendario_actividades`
--
ALTER TABLE `calendario_actividades`
  MODIFY `id_actividad` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `donaciones`
--
ALTER TABLE `donaciones`
  MODIFY `id_donacion` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `movimientos_tesoreria`
--
ALTER TABLE `movimientos_tesoreria`
  MODIFY `id_movimiento` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `pago_sueldos`
--
ALTER TABLE `pago_sueldos`
  MODIFY `id_pago` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `productos`
--
ALTER TABLE `productos`
  MODIFY `id_producto` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `simpatizantes`
--
ALTER TABLE `simpatizantes`
  MODIFY `id_simpatizante` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `ventas`
--
ALTER TABLE `ventas`
  MODIFY `id_venta` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `ventas_productos`
--
ALTER TABLE `ventas_productos`
  MODIFY `id_detalle` int(11) NOT NULL AUTO_INCREMENT;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `asistencia_jugadores`
--
ALTER TABLE `asistencia_jugadores`
  ADD CONSTRAINT `fk_asist_jug_actividad` FOREIGN KEY (`id_actividad`) REFERENCES `calendario_actividades` (`id_actividad`),
  ADD CONSTRAINT `fk_asist_jug_jugador` FOREIGN KEY (`rut_jugador`) REFERENCES `jugadores` (`rut_jugador`);

--
-- Filtros para la tabla `asistencia_trabajadores`
--
ALTER TABLE `asistencia_trabajadores`
  ADD CONSTRAINT `fk_asist_trab_actividad` FOREIGN KEY (`id_actividad`) REFERENCES `calendario_actividades` (`id_actividad`),
  ADD CONSTRAINT `fk_asist_trab_trabajador` FOREIGN KEY (`rut_trabajador`) REFERENCES `trabajadores` (`rut_trabajador`);

--
-- Filtros para la tabla `calendario_actividades`
--
ALTER TABLE `calendario_actividades`
  ADD CONSTRAINT `fk_calendario_asociacion` FOREIGN KEY (`id_asociacion`) REFERENCES `asociacion_deportiva` (`id_asociacion`);

--
-- Filtros para la tabla `donaciones`
--
ALTER TABLE `donaciones`
  ADD CONSTRAINT `fk_donaciones_actividad` FOREIGN KEY (`id_actividad`) REFERENCES `calendario_actividades` (`id_actividad`),
  ADD CONSTRAINT `fk_donaciones_simpatizante` FOREIGN KEY (`id_simpatizante`) REFERENCES `simpatizantes` (`id_simpatizante`);

--
-- Filtros para la tabla `movimientos_tesoreria`
--
ALTER TABLE `movimientos_tesoreria`
  ADD CONSTRAINT `fk_mov_directiva` FOREIGN KEY (`rut_directiva`) REFERENCES `directiva` (`rut_directiva`),
  ADD CONSTRAINT `fk_mov_donacion` FOREIGN KEY (`id_donacion`) REFERENCES `donaciones` (`id_donacion`),
  ADD CONSTRAINT `fk_mov_pago` FOREIGN KEY (`id_pago`) REFERENCES `pago_sueldos` (`id_pago`),
  ADD CONSTRAINT `fk_mov_venta` FOREIGN KEY (`id_venta`) REFERENCES `ventas` (`id_venta`);

--
-- Filtros para la tabla `pago_sueldos`
--
ALTER TABLE `pago_sueldos`
  ADD CONSTRAINT `fk_pago_directiva` FOREIGN KEY (`rut_directiva`) REFERENCES `directiva` (`rut_directiva`),
  ADD CONSTRAINT `fk_pago_jugador` FOREIGN KEY (`rut_jugador`) REFERENCES `jugadores` (`rut_jugador`),
  ADD CONSTRAINT `fk_pago_trabajador` FOREIGN KEY (`rut_trabajador`) REFERENCES `trabajadores` (`rut_trabajador`);

--
-- Filtros para la tabla `ventas`
--
ALTER TABLE `ventas`
  ADD CONSTRAINT `fk_ventas_cliente` FOREIGN KEY (`rut_cliente`) REFERENCES `clientes` (`rut_cliente`),
  ADD CONSTRAINT `fk_ventas_trabajador` FOREIGN KEY (`rut_trabajador`) REFERENCES `trabajadores` (`rut_trabajador`);

--
-- Filtros para la tabla `ventas_productos`
--
ALTER TABLE `ventas_productos`
  ADD CONSTRAINT `fk_detalle_producto` FOREIGN KEY (`id_producto`) REFERENCES `productos` (`id_producto`),
  ADD CONSTRAINT `fk_detalle_venta` FOREIGN KEY (`id_venta`) REFERENCES `ventas` (`id_venta`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
