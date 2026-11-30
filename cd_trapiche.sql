-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 30-11-2026 a las 03:59:26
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
-- Base de datos: `cd_trapiche`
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

--
-- Volcado de datos para la tabla `asistencia_jugadores`
--

INSERT INTO `asistencia_jugadores` (`id_jugador_asist`, `fecha`, `tipo_actividad`, `rut_jugador`, `id_actividad`) VALUES
(1, '2026-11-08', 'Partido', '19876543-0', 1),
(2, '2026-11-08', 'Partido', '20123456-5', 1),
(3, '2026-11-08', 'Partido', '20654321-3', 1),
(4, '2026-11-08', 'Partido', '21034567-1', 1),
(5, '2026-11-08', 'Partido', '21345678-4', 1),
(6, '2026-11-22', 'Partido', '19876543-0', 5),
(7, '2026-11-22', 'Partido', '20123456-5', 5);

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

--
-- Volcado de datos para la tabla `asistencia_trabajadores`
--

INSERT INTO `asistencia_trabajadores` (`id_trabajador_asist`, `fecha`, `tipo_actividad`, `id_actividad`, `rut_trabajador`) VALUES
(1, '2026-11-08', 'Partido', 1, '17456789-1'),
(2, '2026-11-08', 'Venta', 2, '15234567-4'),
(3, '2026-11-15', 'Venta', 4, '16345678-8'),
(4, '2026-11-22', 'Venta', 6, '15234567-4'),
(5, '2026-11-22', 'Venta', 6, '16345678-8'),
(6, '2026-11-29', 'Venta', 8, '16345678-8');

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

--
-- Volcado de datos para la tabla `asociacion_deportiva`
--

INSERT INTO `asociacion_deportiva` (`id_asociacion`, `siglas`, `correo`, `n_telefono`, `fecha_inicio`, `malla_enviada`) VALUES
(1, 'ANFA', 'contacto@anfa.cl', '+56222345678', '2026-03-01', 1),
(2, 'AFCOQ', 'asociacion@futcoquimbo.cl', '+56512321456', '2026-03-05', 1),
(3, 'AFLS', 'contacto@futlaserena.cl', '+56512214433', '2026-03-10', 1),
(4, 'AFOV', 'secretaria@futovalle.cl', '+56532620011', '2026-03-15', 0),
(5, 'AFVIC', 'afvicuna@gmail.com', '+56512411022', '2026-04-01', 0);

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

--
-- Volcado de datos para la tabla `calendario_actividades`
--

INSERT INTO `calendario_actividades` (`id_actividad`, `fecha`, `tipo_actividad`, `id_asociacion`) VALUES
(1, '2026-11-08', 'Partido', 2),
(2, '2026-11-08', 'Venta', 2),
(3, '2026-11-15', 'Rifa', 2),
(4, '2026-11-15', 'Venta', 2),
(5, '2026-11-22', 'Partido', 3),
(6, '2026-11-22', 'Venta', 3),
(7, '2026-11-29', 'Rifa', 2),
(8, '2026-11-29', 'Venta', 2),
(9, '2026-12-06', 'Partido', 4),
(10, '2026-12-13', 'Partido', 1);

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

--
-- Volcado de datos para la tabla `clientes`
--

INSERT INTO `clientes` (`rut_cliente`, `nombre_cliente`, `apellido_cliente`, `direccion`, `n_telefono`, `cant_compras`) VALUES
('15123456-9', 'Javiera', 'Saavedra', 'Aldunate 990, Coquimbo', '+56987650123', 1),
('16789012-1', 'Valentina', 'Espinoza', 'Los Aromos 345, Coquimbo', '+56932109876', 2),
('17890123-0', 'Cristián', 'Rojo', 'Av. del Mar 1200, La Serena', '+56921098765', 1),
('18901234-9', 'Fernanda', 'Leiva', 'Pasaje Las Rosas 78, Coquimbo', '+56910987654', 1),
('19012345-6', 'Ignacio', 'Godoy', 'Balmaceda 455, La Serena', '+56998765432', 1);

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

--
-- Volcado de datos para la tabla `directiva`
--

INSERT INTO `directiva` (`rut_directiva`, `nombre_directiva`, `cargo`, `correo`, `estado`) VALUES
('10234567-3', 'Marcela Vega', 'Vicepresidente', 'vicepresidencia@cdtrapiche.cl', 1),
('11345678-7', 'Hernán Castro', 'Tesorero', 'tesoreria@cdtrapiche.cl', 1),
('12456789-0', 'Paula Contreras', 'Secretaria', 'secretaria@cdtrapiche.cl', 1),
('13567890-2', 'Óscar Bugueño', 'Director', 'obugueno@cdtrapiche.cl', 0),
('9123456-4', 'Ricardo Gallardo', 'Presidente', 'presidencia@cdtrapiche.cl', 1);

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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `donaciones`
--

INSERT INTO `donaciones` (`id_donacion`, `monto`, `fecha`, `id_simpatizante`, `id_actividad`) VALUES
(1, 5000, '2026-11-15', 1, 3),
(2, 10000, '2026-11-15', 2, 3),
(3, 3000, '2026-11-29', 1, 7),
(4, 20000, '2026-11-29', 3, 7),
(5, 15000, '2026-11-20', 4, NULL),
(6, 8000, '2026-11-29', 5, 7);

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
('19876543-0', 'Matías Araya', '2001-04-12', 'Pagado', 'Arquero', 'La Serena', 1.86, 82.50, '+56987654321'),
('20123456-5', 'Felipe Cortés', '2002-09-03', 'Pagado', 'Defensa', 'Coquimbo', 1.80, 76.00, '+56976543210'),
('20399652-7', 'Ignacio Castillo', '0000-00-00', 'Pagado', 'Mediocampista', 'Coquimbo', 1.00, 92.00, '956067005'),
('20654321-3', 'Sebastián Rivera', '2003-01-27', 'Pagado', 'Delantero', 'Ovalle', 1.75, 70.20, '+56965432109'),
('21034567-1', 'Tomás Alfaro', '2004-06-18', 'No pagado', 'Mediocampista', 'Coquimbo', 1.72, 68.40, '+56954321098'),
('21345678-4', 'Benjamín Pizarro', '2005-11-30', 'Invitado', 'Defensa', 'Vicuña', 1.78, 74.00, '+56943210987');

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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `movimientos_tesoreria`
--

INSERT INTO `movimientos_tesoreria` (`id_movimiento`, `tipo`, `monto`, `fecha`, `rut_directiva`, `id_venta`, `id_donacion`, `id_pago`) VALUES
(1, 'ingreso', 4400, '2026-11-08', '11345678-7', 1, NULL, NULL),
(2, 'ingreso', 18000, '2026-11-08', '11345678-7', 2, NULL, NULL),
(3, 'ingreso', 5000, '2026-11-15', '11345678-7', 3, NULL, NULL),
(4, 'ingreso', 5000, '2026-11-22', '11345678-7', 4, NULL, NULL),
(5, 'ingreso', 3600, '2026-11-22', '11345678-7', 5, NULL, NULL),
(6, 'ingreso', 19200, '2026-11-29', '11345678-7', 6, NULL, NULL),
(7, 'ingreso', 5000, '2026-11-15', '11345678-7', NULL, 1, NULL),
(8, 'ingreso', 10000, '2026-11-15', '11345678-7', NULL, 2, NULL),
(9, 'ingreso', 3000, '2026-11-29', '11345678-7', NULL, 3, NULL),
(10, 'ingreso', 20000, '2026-11-29', '11345678-7', NULL, 4, NULL),
(11, 'ingreso', 15000, '2026-11-20', '11345678-7', NULL, 5, NULL),
(12, 'ingreso', 8000, '2026-11-29', '11345678-7', NULL, 6, NULL),
(13, 'egreso', 350000, '2026-11-30', '11345678-7', NULL, NULL, 1),
(14, 'egreso', 350000, '2026-11-30', '11345678-7', NULL, NULL, 2),
(15, 'egreso', 300000, '2026-11-30', '11345678-7', NULL, NULL, 3),
(16, 'egreso', 460000, '2026-11-30', '11345678-7', NULL, NULL, 4),
(17, 'egreso', 460000, '2026-11-30', '11345678-7', NULL, NULL, 5),
(18, 'ingreso', 2500000, '2026-11-01', '11345678-7', NULL, NULL, NULL);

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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `pago_sueldos`
--

INSERT INTO `pago_sueldos` (`id_pago`, `fecha`, `monto_total`, `estado`, `rut_directiva`, `rut_jugador`, `rut_trabajador`) VALUES
(1, '2026-11-30', 350000, 'pagado', '9123456-4', '19876543-0', NULL),
(2, '2026-11-30', 350000, 'pagado', '9123456-4', '20123456-5', NULL),
(3, '2026-11-30', 300000, 'pagado', '9123456-4', '20654321-3', NULL),
(4, '2026-11-30', 460000, 'pagado', '9123456-4', NULL, '15234567-4'),
(5, '2026-11-30', 460000, 'pagado', '9123456-4', NULL, '16345678-8'),
(6, '2026-11-30', 500000, 'pendiente', '9123456-4', NULL, '17456789-1');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `productos`
--

CREATE TABLE `productos` (
  `id_producto` int(11) NOT NULL,
  `nombre` varchar(50) NOT NULL,
  `stock` int(11) NOT NULL DEFAULT 0,
  `precio` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `productos`
--

INSERT INTO `productos` (`id_producto`, `nombre`, `stock`, `precio`) VALUES
(1, 'Bebida 500 ml', 120, 1200),
(2, 'Completo', 60, 2000),
(3, 'Camiseta oficial', 25, 18000),
(4, 'Agua mineral', 80, 1000),
(5, 'Sopaipilla', 100, 500),
(6, 'Café', 70, 1500);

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

--
-- Volcado de datos para la tabla `simpatizantes`
--

INSERT INTO `simpatizantes` (`id_simpatizante`, `nombre_simpatizante`, `apellido_simpatizante`, `correo`, `n_telefono`, `fecha_creacion`, `cant_donaciones`) VALUES
(1, 'Rodrigo', 'Álvarez', 'ralvarez@gmail.com', '+56912340001', '2026-04-10', 2),
(2, 'Camila', 'Navarro', 'cnavarro@gmail.com', '+56912340002', '2026-05-02', 1),
(3, 'Andrés', 'Pinto', 'apinto@hotmail.com', '+56912340003', '2026-06-15', 1),
(4, 'Gloria', 'Ramírez', NULL, '+56912340004', '2026-08-20', 1),
(5, 'Esteban', 'Zepeda', 'ezepeda@gmail.com', '+56912340005', '2026-10-01', 1);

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

--
-- Volcado de datos para la tabla `trabajadores`
--

INSERT INTO `trabajadores` (`rut_trabajador`, `nombre_trabajador`, `tipo_contrato`, `correo`, `fecha_nacimiento`, `departamento`) VALUES
('14678901-3', 'Patricio Olivares', 'Indefinido', 'polivares@cdtrapiche.cl', '1979-12-01', 'Administración'),
('15234567-4', 'Carolina Rojas', 'Plazo fijo', 'crojas@cdtrapiche.cl', '1985-02-14', 'Ventas'),
('16345678-8', 'Jorge Castillo', 'Honorarios', 'jcastillo@cdtrapiche.cl', '1987-07-22', 'Ventas'),
('17456789-1', 'Luis Tapia', 'Indefinido', 'ltapia@cdtrapiche.cl', '1990-10-05', 'Utilería'),
('18567890-3', 'Daniela Muñoz', 'Indefinido', 'dmunoz@cdtrapiche.cl', '1993-03-19', 'Kinesiología');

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

--
-- Volcado de datos para la tabla `ventas`
--

INSERT INTO `ventas` (`id_venta`, `rut_cliente`, `rut_trabajador`, `fecha`, `total`) VALUES
(1, '16789012-1', '15234567-4', '2026-11-08', 4400),
(2, '17890123-0', '15234567-4', '2026-11-08', 18000),
(3, '18901234-9', '16345678-8', '2026-11-15', 5000),
(4, '16789012-1', '16345678-8', '2026-11-22', 5000),
(5, '19012345-6', '15234567-4', '2026-11-22', 3600),
(6, '15123456-9', '16345678-8', '2026-11-29', 19200);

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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `ventas_productos`
--

INSERT INTO `ventas_productos` (`id_detalle`, `id_venta`, `id_producto`, `precio_unitario`, `cantidad`) VALUES
(1, 1, 1, 1200, 2),
(2, 1, 2, 2000, 1),
(3, 2, 3, 18000, 1),
(4, 3, 5, 500, 4),
(5, 3, 6, 1500, 2),
(6, 4, 2, 2000, 2),
(7, 4, 4, 1000, 1),
(8, 5, 1, 1200, 3),
(9, 6, 3, 18000, 1),
(10, 6, 1, 1200, 1);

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
  MODIFY `id_jugador_asist` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT de la tabla `asistencia_trabajadores`
--
ALTER TABLE `asistencia_trabajadores`
  MODIFY `id_trabajador_asist` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT de la tabla `asociacion_deportiva`
--
ALTER TABLE `asociacion_deportiva`
  MODIFY `id_asociacion` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT de la tabla `calendario_actividades`
--
ALTER TABLE `calendario_actividades`
  MODIFY `id_actividad` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT de la tabla `donaciones`
--
ALTER TABLE `donaciones`
  MODIFY `id_donacion` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT de la tabla `movimientos_tesoreria`
--
ALTER TABLE `movimientos_tesoreria`
  MODIFY `id_movimiento` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT de la tabla `pago_sueldos`
--
ALTER TABLE `pago_sueldos`
  MODIFY `id_pago` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT de la tabla `productos`
--
ALTER TABLE `productos`
  MODIFY `id_producto` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT de la tabla `simpatizantes`
--
ALTER TABLE `simpatizantes`
  MODIFY `id_simpatizante` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT de la tabla `ventas`
--
ALTER TABLE `ventas`
  MODIFY `id_venta` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT de la tabla `ventas_productos`
--
ALTER TABLE `ventas_productos`
  MODIFY `id_detalle` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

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
