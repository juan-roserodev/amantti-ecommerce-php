-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 20-11-2024 a las 04:34:52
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
-- Base de datos: `amantti`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `categorias`
--

CREATE TABLE `categorias` (
  `id` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `estado` int(11) NOT NULL,
  `color` char(7) NOT NULL DEFAULT '#6a45a0' COMMENT 'Color con el que se distingue la categoría en el panel'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `categorias`
--

INSERT INTO `categorias` (`id`, `nombre`, `estado`, `color`) VALUES
(1, 'Labiales', 1, '#b02a3c'),
(2, 'Bases', 1, '#9a6a36'),
(3, 'Delineadores', 1, '#2465ae'),
(4, 'Correctores', 1, '#17734a'),
(5, 'Polvos', 1, '#e9b872'),
(6, 'Pestañinas', 1, '#6a45a0'),
(7, 'Rubores', 1, '#b8426a'),
(8, 'Paletas', 1, '#be4f14');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `detalle_facturas`
--

CREATE TABLE `detalle_facturas` (
  `id` int(11) NOT NULL,
  `factura_id` int(11) DEFAULT NULL,
  `producto_id` int(11) DEFAULT NULL,
  `cantidad` int(11) NOT NULL,
  `precio` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `detalle_facturas`
--

INSERT INTO `detalle_facturas` (`id`, `factura_id`, `producto_id`, `cantidad`, `precio`) VALUES
(1, 1, 2, 2, 10000.00),
(2, 1, 14, 1, 25000.00),
(3, 2, 1, 1, 50000.00),
(4, 2, 12, 1, 60000.00),
(5, 2, 6, 2, 10000.00),
(6, 3, 15, 1, 25000.00),
(7, 3, 9, 1, 30000.00),
(8, 4, 5, 1, 20000.00),
(9, 4, 7, 1, 17000.00),
(10, 4, 11, 2, 15000.00),
(11, 5, 3, 1, 150000.00);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `factura`
--

CREATE TABLE `factura` (
  `id` int(11) NOT NULL,
  `fecha` datetime NOT NULL,
  `usuario_id` int(11) DEFAULT NULL,
  `total` decimal(10,2) NOT NULL,
  `estado` int(11) DEFAULT NULL,
  `metodo_pago` varchar(30) NOT NULL DEFAULT 'Pago contra entrega'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `factura`
--

INSERT INTO `factura` (`id`, `fecha`, `usuario_id`, `total`, `estado`, `metodo_pago`) VALUES
(1, '2026-12-18 10:42:00', 2, 45000.00, 4, 'Pago contra entrega'),
(2, '2026-12-19 16:05:00', 3, 130000.00, 4, 'PSE'),
(3, '2026-12-21 09:20:00', 2, 55000.00, 4, 'PSE'),
(4, '2026-12-22 19:33:00', 3, 67000.00, 4, 'Pago contra entrega'),
(5, '2026-12-23 12:10:00', 2, 150000.00, 4, 'Pago contra entrega');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `parametros`
--

CREATE TABLE `parametros` (
  `id` int(11) NOT NULL,
  `valor` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `parametros`
--

INSERT INTO `parametros` (`id`, `valor`) VALUES
(1, 'activo'),
(2, 'inactivo'),
(3, 'carrito'),
(4, 'comprado');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `productos`
--

CREATE TABLE `productos` (
  `id` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `descripcion` text DEFAULT NULL,
  `precio` int(11) NOT NULL,
  `imagen` varchar(255) DEFAULT NULL,
  `cantidad` int(11) NOT NULL,
  `categoria` int(11) DEFAULT NULL,
  `proveedor` int(11) DEFAULT NULL,
  `estado` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `productos`
--

INSERT INTO `productos` (`id`, `nombre`, `descripcion`, `precio`, `imagen`, `cantidad`, `categoria`, `proveedor`, `estado`) VALUES
(1, 'Labial Maybelline', 'Tono natural y parejo, con textura cremosa.', 50000, 'labial-maybelline.webp', 10, 1, 1, 1),
(2, 'Labial Trendy', 'Textura ultrasuave que se difumina con el dedo.', 10000, 'labial-trendy.webp', 10, 1, 1, 1),
(3, 'Base Chanel', 'Tono natural y uniforme, sin efecto de máscara.', 150000, 'base-chanel.webp', 5, 2, 6, 1),
(4, 'Base TLM', 'Cobertura completa para ocultar imperfecciones.', 95000, 'base-tlm.webp', 10, 2, 6, 1),
(5, 'Delineador Trendy', 'Marcador con sello para hacer la cola del delineado.', 20000, 'delineador-trendy.webp', 30, 3, 7, 1),
(6, 'Delineador Samy', 'Líneas precisas que realzan la forma del ojo.', 10000, 'delineador-samy.webp', 40, 3, 7, 1),
(7, 'Corrector Ruby Rose', 'Cubre ojeras, manchas y cicatrices.', 17000, 'corrector-ruby-rose.webp', 25, 4, 4, 1),
(8, 'Corrector Maybelline', 'Cubre ojeras e imperfecciones sin que se note.', 42500, 'corrector-maybelline.webp', 15, 4, 4, 1),
(9, 'Polvos sueltos Ruby Rose', 'Controlan el brillo, fijan el maquillaje y suavizan la piel.', 30000, 'polvos-ruby-rose.webp', 10, 5, 5, 1),
(10, 'Polvos compactos Trendy', 'Quitan el brillo y disimulan marcas leves.', 20000, 'polvos-trendy.webp', 40, 5, 5, 1),
(11, 'Pestañina Trendy', 'Microfibras que dan volumen desde la primera pasada.', 15000, 'pestanina-trendy.webp', 50, 6, 3, 1),
(12, 'Pestañina Maybelline', 'Mucho volumen con una fórmula ligera.', 60000, 'pestanina-maybelline.webp', 10, 6, 3, 1),
(13, 'Rubor Maybelline', 'Color natural que dura todo el día.', 30000, 'rubor-maybelline.webp', 15, 7, 2, 1),
(14, 'Rubor Trendy', 'Un toque de color que define los pómulos.', 25000, 'rubor-trendy.webp', 35, 7, 2, 1),
(15, 'Paleta Nude Huda Beauty', '18 tonos neutros y rosados: mates, metálicos y con brillo.', 25000, 'paleta-huda.webp', 10, 8, 8, 1),
(16, 'Paleta Gorgeous Me', 'Tonos neutros, cálidos y vibrantes, en mate, satinado y brillante.', 40000, 'paleta-gorgeous-me.webp', 20, 8, 8, 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `proveedores`
--

CREATE TABLE `proveedores` (
  `id` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `direccion` varchar(255) DEFAULT NULL,
  `telefono` varchar(20) DEFAULT NULL,
  `producto` varchar(255) DEFAULT NULL,
  `estado` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `proveedores`
--

INSERT INTO `proveedores` (`id`, `nombre`, `direccion`, `telefono`, `producto`, `estado`) VALUES
(1, 'Distribuidora Belleza Uno', 'Calle 1 # 10-01', '3000000001', 'Labial', 1),
(2, 'Cosméticos del Valle', 'Calle 2 # 20-02', '3000000002', 'Rubor', 1),
(3, 'Importadora Glam', 'Calle 3 # 30-03', '3000000003', 'Pestañina', 1),
(4, 'Proveedora Rostro Ideal', 'Calle 4 # 40-04', '3000000004', 'Corrector', 1),
(5, 'Suministros Polvo Fino', 'Calle 5 # 50-05', '3000000005', 'Polvos', 1),
(6, 'Bases y Tonos S.A.S.', 'Calle 6 # 60-06', '3000000006', 'Base', 1),
(7, 'Trazo Perfecto Ltda.', 'Calle 7 # 70-07', '3000000007', 'Delineador', 1),
(8, 'Paletas Color Demo', 'Calle 8 # 80-08', '3000000008', 'Paletas', 2);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `roles`
--

CREATE TABLE `roles` (
  `id` int(11) NOT NULL,
  `rol` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `roles`
--

INSERT INTO `roles` (`id`, `rol`) VALUES
(1, 'Administrador'),
(2, 'Usuario');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios`
--

CREATE TABLE `usuarios` (
  `id` int(11) NOT NULL,
  `nombres` varchar(100) NOT NULL,
  `apellidos` varchar(100) NOT NULL,
  `correo` varchar(100) NOT NULL,
  `contraseña` varchar(255) NOT NULL,
  `rol_id` int(11) DEFAULT NULL,
  `estado` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `usuarios`
--

INSERT INTO `usuarios` (`id`, `nombres`, `apellidos`, `correo`, `contraseña`, `rol_id`, `estado`) VALUES
(1, 'Admin', 'Demo', 'admin@amantti.com', '$2y$10$67ptGuX0GW5bl2ohO/XdWOaIYE39AJc4kDV.qkvMqxTXsBLsLUWmq', 1, 1),
(2, 'Cliente', 'Demo', 'cliente@amantti.com', '$2y$10$ztly2PTGdwUiQOi9nsmM4e8FlR0zF7ob9I3fqPkKasTDkU9hGgjr.', 2, 1),
(3, 'Laura', 'Gómez', 'laura.gomez@example.com', '$2y$10$ztly2PTGdwUiQOi9nsmM4e8FlR0zF7ob9I3fqPkKasTDkU9hGgjr.', 2, 1),
(4, 'Andrés', 'Pérez', 'andres.perez@example.com', '$2y$10$ztly2PTGdwUiQOi9nsmM4e8FlR0zF7ob9I3fqPkKasTDkU9hGgjr.', 2, 2);

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `categorias`
--
ALTER TABLE `categorias`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `detalle_facturas`
--
ALTER TABLE `detalle_facturas`
  ADD PRIMARY KEY (`id`),
  ADD KEY `factura_id` (`factura_id`),
  ADD KEY `producto_id` (`producto_id`);

--
-- Indices de la tabla `factura`
--
ALTER TABLE `factura`
  ADD PRIMARY KEY (`id`),
  ADD KEY `usuario_id` (`usuario_id`),
  ADD KEY `fk_estado_parametros` (`estado`);

--
-- Indices de la tabla `parametros`
--
ALTER TABLE `parametros`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `productos`
--
ALTER TABLE `productos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_categoria` (`categoria`),
  ADD KEY `fk_proveedor` (`proveedor`),
  ADD KEY `fk_estado` (`estado`);

--
-- Indices de la tabla `proveedores`
--
ALTER TABLE `proveedores`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `correo` (`correo`),
  ADD KEY `rol_id` (`rol_id`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `categorias`
--
ALTER TABLE `categorias`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT de la tabla `detalle_facturas`
--
ALTER TABLE `detalle_facturas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT de la tabla `factura`
--
ALTER TABLE `factura`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT de la tabla `parametros`
--
ALTER TABLE `parametros`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de la tabla `productos`
--
ALTER TABLE `productos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT de la tabla `proveedores`
--
ALTER TABLE `proveedores`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT de la tabla `roles`
--
ALTER TABLE `roles`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `detalle_facturas`
--
ALTER TABLE `detalle_facturas`
  ADD CONSTRAINT `detalle_facturas_ibfk_1` FOREIGN KEY (`factura_id`) REFERENCES `factura` (`id`),
  ADD CONSTRAINT `detalle_facturas_ibfk_2` FOREIGN KEY (`producto_id`) REFERENCES `productos` (`id`);

--
-- Filtros para la tabla `factura`
--
ALTER TABLE `factura`
  ADD CONSTRAINT `factura_ibfk_1` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`),
  ADD CONSTRAINT `fk_estado_parametros` FOREIGN KEY (`estado`) REFERENCES `parametros` (`id`);

--
-- Filtros para la tabla `productos`
--
ALTER TABLE `productos`
  ADD CONSTRAINT `fk_categoria` FOREIGN KEY (`categoria`) REFERENCES `categorias` (`id`),
  ADD CONSTRAINT `fk_estado` FOREIGN KEY (`estado`) REFERENCES `parametros` (`id`),
  ADD CONSTRAINT `fk_proveedor` FOREIGN KEY (`proveedor`) REFERENCES `proveedores` (`id`);

--
-- Filtros para la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD CONSTRAINT `usuarios_ibfk_1` FOREIGN KEY (`rol_id`) REFERENCES `roles` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
