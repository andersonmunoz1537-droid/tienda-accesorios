-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 22-07-2026 a las 07:36:58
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
-- Base de datos: `tienda_accesorios`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `categorias`
--

CREATE TABLE `categorias` (
  `idcategoria` char(2) NOT NULL,
  `nomcategoria` varchar(128) NOT NULL,
  `idcategoriapadre` char(2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `categorias`
--

INSERT INTO `categorias` (`idcategoria`, `nomcategoria`, `idcategoriapadre`) VALUES
('01', 'Hombre', NULL),
('02', 'Mujer', NULL),
('03', 'Relojes', '01'),
('04', 'Billeteras', '01'),
('05', 'Correas', '01'),
('06', 'Aretes', '02'),
('07', 'Collares', '02'),
('08', 'Pulseras', '02'),
('09', 'Bolsos', '02'),
('10', 'Gafas', '01');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `clientes`
--

CREATE TABLE `clientes` (
  `idcliente` varchar(10) NOT NULL,
  `nomcliente` varchar(128) NOT NULL,
  `rucliente` varchar(11) DEFAULT NULL,
  `dircliente` varchar(128) DEFAULT NULL,
  `telcliente` varchar(9) DEFAULT NULL,
  `emailcliente` varchar(64) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `clientes`
--

INSERT INTO `clientes` (`idcliente`, `nomcliente`, `rucliente`, `dircliente`, `telcliente`, `emailcliente`) VALUES
('C001', 'Ana Torres', '10456789123', 'Av. Ejercito 100', '955111222', 'ana.torres@mail.com'),
('C002', 'Luis Fernandez', '10456789124', 'Jr. Sucre 200', '955111223', 'luis.fernandez@mail.com'),
('C003', 'Maria Quispe', '10456789125', 'Av. Cayma 300', '955111224', 'maria.quispe@mail.com'),
('C004', 'Jorge Salas', '10456789126', 'Calle Bolivar 400', '955111225', 'jorge.salas@mail.com'),
('C005', 'Carla Rodriguez', '10456789127', 'Av. Parra 500', '955111226', 'carla.rodriguez@mail.com'),
('C006', 'Pedro Vargas', '10456789128', 'Jr. Peru 600', '955111227', 'pedro.vargas@mail.com'),
('C007', 'Diana Chavez', '10456789129', 'Av. Independencia 700', '955111228', 'diana.chavez@mail.com'),
('C008', 'Miguel Rios', '10456789130', 'Calle Consuelo 800', '955111229', 'miguel.rios@mail.com'),
('C009', 'Paola Nina', '10456789131', 'Av. Kennedy 900', '955111230', 'paola.nina@mail.com'),
('C010', 'Ricardo Flores', '10456789132', 'Jr. Moral 1000', '955111231', 'ricardo.flores@mail.com');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `condicionventa`
--

CREATE TABLE `condicionventa` (
  `idcondicion` char(2) NOT NULL,
  `nomcondicion` varchar(64) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `condicionventa`
--

INSERT INTO `condicionventa` (`idcondicion`, `nomcondicion`) VALUES
('01', 'Contado'),
('02', 'Crédito');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `detallefactura`
--

CREATE TABLE `detallefactura` (
  `iddetalle` int(11) NOT NULL,
  `idfactura` int(11) DEFAULT NULL,
  `idproducto` varchar(10) DEFAULT NULL,
  `cant` int(11) NOT NULL,
  `cosuni` decimal(19,4) DEFAULT NULL,
  `preuni` decimal(10,4) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `facturas`
--

CREATE TABLE `facturas` (
  `idfactura` int(11) NOT NULL,
  `fecha` date NOT NULL,
  `idcliente` varchar(10) DEFAULT NULL,
  `idusuario` char(3) DEFAULT NULL,
  `fechareg` datetime DEFAULT current_timestamp(),
  `idcondicion` char(2) DEFAULT NULL,
  `valorventa` decimal(10,4) DEFAULT NULL,
  `igv` decimal(10,4) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `productos`
--

CREATE TABLE `productos` (
  `idproducto` varchar(10) NOT NULL,
  `idproveedor` char(3) DEFAULT NULL,
  `nomproducto` varchar(128) NOT NULL,
  `unimed` varchar(15) DEFAULT NULL,
  `stock` int(11) DEFAULT 0,
  `cosuni` decimal(10,4) DEFAULT NULL,
  `preuni` decimal(10,4) DEFAULT NULL,
  `idcategoria` char(2) DEFAULT NULL,
  `estado` char(1) DEFAULT '1'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `productos`
--

INSERT INTO `productos` (`idproducto`, `idproveedor`, `nomproducto`, `unimed`, `stock`, `cosuni`, `preuni`, `idcategoria`, `estado`) VALUES
('P0001', '001', 'Reloj clasico cuero', 'UND', 20, 45.0000, 89.9000, '03', '1'),
('P0002', '002', 'Billetera cuero negro', 'UND', 30, 18.0000, 39.9000, '04', '1'),
('P0003', '003', 'Correa cuero marron', 'UND', 25, 12.0000, 29.9000, '05', '1'),
('P0004', '004', 'Aretes plata perla', 'UND', 40, 8.0000, 19.9000, '06', '1'),
('P0005', '005', 'Collar cadena fina', 'UND', 35, 15.0000, 34.9000, '07', '1'),
('P0006', '006', 'Pulsera charms', 'UND', 50, 6.0000, 15.9000, '08', '1'),
('P0007', '007', 'Bolso mano cuero', 'UND', 15, 60.0000, 129.9000, '09', '1'),
('P0008', '008', 'Gafas sol aviador', 'UND', 22, 25.0000, 59.9000, '10', '1'),
('P0009', '009', 'Reloj deportivo digital', 'UND', 18, 30.0000, 69.9000, '03', '1'),
('P0010', '010', 'Collar perlas mujer', 'UND', 28, 20.0000, 44.9000, '07', '1');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `proveedores`
--

CREATE TABLE `proveedores` (
  `idproveedor` char(3) NOT NULL,
  `nomproveedor` varchar(128) NOT NULL,
  `rucproveedor` varchar(11) DEFAULT NULL,
  `dirproveedor` varchar(128) DEFAULT NULL,
  `telproveedor` varchar(9) DEFAULT NULL,
  `emailproveedor` varchar(64) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `proveedores`
--

INSERT INTO `proveedores` (`idproveedor`, `nomproveedor`, `rucproveedor`, `dirproveedor`, `telproveedor`, `emailproveedor`) VALUES
('001', 'Accesorios Lima SAC', '20123456781', 'Av. Arequipa 123', '987654321', 'contacto@acclima.com'),
('002', 'Moda Total EIRL', '20123456782', 'Jr. Comercio 456', '987654322', 'ventas@modatotal.com'),
('003', 'Estilo Andino SAC', '20123456783', 'Av. Ejercito 789', '987654323', 'info@estiloandino.com'),
('004', 'Bijou Import', '20123456784', 'Calle Real 321', '987654324', 'contacto@bijou.com'),
('005', 'GlamStore Perú', '20123456785', 'Av. Dolores 654', '987654325', 'ventas@glamstore.pe'),
('006', 'Urban Wear SAC', '20123456786', 'Calle Piura 111', '987654326', 'urban@urbanwear.com'),
('007', 'Distribuidora Sur', '20123456787', 'Av. La Marina 222', '987654327', 'sur@distsur.com'),
('008', 'Cuero Fino EIRL', '20123456788', 'Jr. Puno 333', '987654328', 'cuerofino@correo.com'),
('009', 'Joyas del Sol SAC', '20123456789', 'Av. Goyeneche 444', '987654329', 'joyas@delsol.com'),
('010', 'Import Style', '20123456780', 'Calle Mercaderes 555', '987654330', 'contact@importstyle.com');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios`
--

CREATE TABLE `usuarios` (
  `idusuario` char(3) NOT NULL,
  `nomusuario` varchar(15) NOT NULL,
  `password` varchar(255) NOT NULL,
  `apellidos` varchar(64) DEFAULT NULL,
  `nombres` varchar(64) DEFAULT NULL,
  `email` varchar(64) DEFAULT NULL,
  `estado` char(1) DEFAULT '1'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `usuarios`
--

INSERT INTO `usuarios` (`idusuario`, `nomusuario`, `password`, `apellidos`, `nombres`, `email`, `estado`) VALUES
('001', 'admin', 'admin123', 'Perez Gomez', 'Carlos', 'carlos@tienda.com', '1'),
('002', 'jrivas', 'jrivas123', 'Rivas Soto', 'Julia', 'julia@tienda.com', '1'),
('003', 'mlopez', 'mlopez123', 'Lopez Diaz', 'Marco', 'marco@tienda.com', '1');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `categorias`
--
ALTER TABLE `categorias`
  ADD PRIMARY KEY (`idcategoria`),
  ADD KEY `fk_categoria_padre` (`idcategoriapadre`);

--
-- Indices de la tabla `clientes`
--
ALTER TABLE `clientes`
  ADD PRIMARY KEY (`idcliente`);

--
-- Indices de la tabla `condicionventa`
--
ALTER TABLE `condicionventa`
  ADD PRIMARY KEY (`idcondicion`);

--
-- Indices de la tabla `detallefactura`
--
ALTER TABLE `detallefactura`
  ADD PRIMARY KEY (`iddetalle`),
  ADD KEY `fk_detalle_factura` (`idfactura`),
  ADD KEY `fk_detalle_producto` (`idproducto`);

--
-- Indices de la tabla `facturas`
--
ALTER TABLE `facturas`
  ADD PRIMARY KEY (`idfactura`),
  ADD KEY `fk_factura_cliente` (`idcliente`),
  ADD KEY `fk_factura_usuario` (`idusuario`),
  ADD KEY `fk_factura_condicion` (`idcondicion`);

--
-- Indices de la tabla `productos`
--
ALTER TABLE `productos`
  ADD PRIMARY KEY (`idproducto`),
  ADD KEY `fk_producto_proveedor` (`idproveedor`),
  ADD KEY `fk_producto_categoria` (`idcategoria`);

--
-- Indices de la tabla `proveedores`
--
ALTER TABLE `proveedores`
  ADD PRIMARY KEY (`idproveedor`);

--
-- Indices de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`idusuario`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `detallefactura`
--
ALTER TABLE `detallefactura`
  MODIFY `iddetalle` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `facturas`
--
ALTER TABLE `facturas`
  MODIFY `idfactura` int(11) NOT NULL AUTO_INCREMENT;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `categorias`
--
ALTER TABLE `categorias`
  ADD CONSTRAINT `fk_categoria_padre` FOREIGN KEY (`idcategoriapadre`) REFERENCES `categorias` (`idcategoria`);

--
-- Filtros para la tabla `detallefactura`
--
ALTER TABLE `detallefactura`
  ADD CONSTRAINT `fk_detalle_factura` FOREIGN KEY (`idfactura`) REFERENCES `facturas` (`idfactura`),
  ADD CONSTRAINT `fk_detalle_producto` FOREIGN KEY (`idproducto`) REFERENCES `productos` (`idproducto`);

--
-- Filtros para la tabla `facturas`
--
ALTER TABLE `facturas`
  ADD CONSTRAINT `fk_factura_cliente` FOREIGN KEY (`idcliente`) REFERENCES `clientes` (`idcliente`),
  ADD CONSTRAINT `fk_factura_condicion` FOREIGN KEY (`idcondicion`) REFERENCES `condicionventa` (`idcondicion`),
  ADD CONSTRAINT `fk_factura_usuario` FOREIGN KEY (`idusuario`) REFERENCES `usuarios` (`idusuario`);

--
-- Filtros para la tabla `productos`
--
ALTER TABLE `productos`
  ADD CONSTRAINT `fk_producto_categoria` FOREIGN KEY (`idcategoria`) REFERENCES `categorias` (`idcategoria`),
  ADD CONSTRAINT `fk_producto_proveedor` FOREIGN KEY (`idproveedor`) REFERENCES `proveedores` (`idproveedor`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
