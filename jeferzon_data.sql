-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 19-02-2026 a las 23:45:46
-- Versión del servidor: 10.4.27-MariaDB
-- Versión de PHP: 8.2.0

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `jeferzon_data`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `ajuste_stock_cabecera`
--

CREATE TABLE `ajuste_stock_cabecera` (
  `id_ajuste_cabecera` int(11) NOT NULL,
  `fecha_ajuste` datetime NOT NULL,
  `id_deposito` int(11) NOT NULL,
  `id_usuario` int(11) NOT NULL,
  `id_tipo_ajuste` int(11) NOT NULL,
  `motivo` varchar(255) DEFAULT NULL,
  `estado` enum('ACTIVO','ANULADO') DEFAULT 'ACTIVO'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Volcado de datos para la tabla `ajuste_stock_cabecera`
--

INSERT INTO `ajuste_stock_cabecera` (`id_ajuste_cabecera`, `fecha_ajuste`, `id_deposito`, `id_usuario`, `id_tipo_ajuste`, `motivo`, `estado`) VALUES
(1, '2025-11-25 00:43:34', 1, 1, 1, 'ads', 'ACTIVO'),
(2, '2025-11-25 00:47:32', 1, 1, 2, 'asda', 'ACTIVO'),
(3, '2025-12-14 14:36:45', 1, 1, 1, 'SDAD', 'ACTIVO'),
(4, '2025-12-14 14:39:40', 1, 1, 1, 'dsd', 'ANULADO'),
(5, '2026-01-10 16:47:28', 1, 1, 1, 'ewe', 'ACTIVO'),
(6, '2026-01-10 16:49:32', 1, 1, 1, 'koko', 'ACTIVO'),
(7, '2026-01-10 16:50:39', 1, 1, 1, 'as', 'ACTIVO');

--
-- Disparadores `ajuste_stock_cabecera`
--
DELIMITER $$
CREATE TRIGGER `trg_ajuste_stock_cabecera_after_update` AFTER UPDATE ON `ajuste_stock_cabecera` FOR EACH ROW BEGIN
    DECLARE tipo_ajuste_desc VARCHAR(100);

    -- Solo actuamos si el estado pasa de ACTIVO a ANULADO
    IF OLD.estado = 'ACTIVO' AND NEW.estado = 'ANULADO' THEN
        
        -- Obtener descripción del tipo de ajuste (ENTRADA / SALIDA)
        SELECT ta.descripcion 
        INTO tipo_ajuste_desc
        FROM tipo_ajuste ta
        WHERE ta.id_tipo_ajuste = NEW.id_tipo_ajuste
        LIMIT 1;

        -- Si era ENTRADA: al anular, RESTAR del stock
        IF tipo_ajuste_desc = 'ENTRADA' THEN
            
            UPDATE stock s
            JOIN ajuste_stock_detalle d 
                ON d.id_producto = s.id_articulo
               AND s.id_deposito = NEW.id_deposito
            SET s.cantidad = s.cantidad - d.cantidad
            WHERE d.id_ajuste_cabecera = NEW.id_ajuste_cabecera;

        -- Si era SALIDA: al anular, SUMAR al stock
        ELSEIF tipo_ajuste_desc = 'SALIDA' THEN

            UPDATE stock s
            JOIN ajuste_stock_detalle d 
                ON d.id_producto = s.id_articulo
               AND s.id_deposito = NEW.id_deposito
            SET s.cantidad = s.cantidad + d.cantidad
            WHERE d.id_ajuste_cabecera = NEW.id_ajuste_cabecera;

        END IF;
    END IF;
END
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `ajuste_stock_detalle`
--

CREATE TABLE `ajuste_stock_detalle` (
  `id_detalle` int(11) NOT NULL,
  `id_ajuste_cabecera` int(11) NOT NULL,
  `id_producto` int(11) NOT NULL,
  `cantidad` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Volcado de datos para la tabla `ajuste_stock_detalle`
--

INSERT INTO `ajuste_stock_detalle` (`id_detalle`, `id_ajuste_cabecera`, `id_producto`, `cantidad`) VALUES
(1, 1, 5, 5),
(2, 1, 6, 10),
(3, 2, 5, 5),
(5, 4, 5, 1),
(6, 4, 6, 3),
(7, 7, 10, 10);

--
-- Disparadores `ajuste_stock_detalle`
--
DELIMITER $$
CREATE TRIGGER `trg_ajuste_stock_detalle_after_insert` AFTER INSERT ON `ajuste_stock_detalle` FOR EACH ROW BEGIN
    DECLARE tipo_ajuste_desc VARCHAR(100);
    DECLARE stock_actual INT DEFAULT 0;
    DECLARE id_dep INT;

    -- Obtener el tipo de ajuste y el depósito de la cabecera
    SELECT ta.descripcion, a.id_deposito INTO tipo_ajuste_desc, id_dep
    FROM ajuste_stock_cabecera a
    JOIN tipo_ajuste ta ON a.id_tipo_ajuste = ta.id_tipo_ajuste
    WHERE a.id_ajuste_cabecera = NEW.id_ajuste_cabecera;

    -- Verificar si existe fila en stock
    SELECT cantidad INTO stock_actual
    FROM stock
    WHERE id_articulo = NEW.id_producto AND id_deposito = id_dep;

    IF tipo_ajuste_desc = 'ENTRADA' THEN
        -- Sumar al stock
        IF stock_actual IS NULL THEN
            INSERT INTO stock (id_articulo, id_deposito, cantidad) 
            VALUES (NEW.id_producto, id_dep, NEW.cantidad);
        ELSE
            UPDATE stock 
            SET cantidad = cantidad + NEW.cantidad 
            WHERE id_articulo = NEW.id_producto AND id_deposito = id_dep;
        END IF;
    ELSEIF tipo_ajuste_desc = 'SALIDA' THEN
        -- Verificar si hay suficiente stock
        IF stock_actual IS NULL OR stock_actual < NEW.cantidad THEN
            -- Permitir guardar aunque no haya stock suficiente
            UPDATE stock 
            SET cantidad = GREATEST(0, cantidad - NEW.cantidad) 
            WHERE id_articulo = NEW.id_producto AND id_deposito = id_dep;
        ELSE
            -- Restar del stock
            UPDATE stock 
            SET cantidad = cantidad - NEW.cantidad 
            WHERE id_articulo = NEW.id_producto AND id_deposito = id_dep;
        END IF;
    END IF;
END
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `arqueo_caja`
--

CREATE TABLE `arqueo_caja` (
  `id_arqueo` int(11) NOT NULL,
  `fecha` datetime NOT NULL DEFAULT current_timestamp(),
  `id_apertura_cierre` int(11) NOT NULL,
  `efectivo_contado` decimal(15,2) NOT NULL,
  `total_sistema` decimal(15,2) NOT NULL,
  `diferencia` decimal(15,2) NOT NULL,
  `observacion` varchar(255) DEFAULT NULL,
  `id_usuario` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `arqueo_caja`
--

INSERT INTO `arqueo_caja` (`id_arqueo`, `fecha`, `id_apertura_cierre`, `efectivo_contado`, `total_sistema`, `diferencia`, `observacion`, `id_usuario`) VALUES
(2, '2026-01-29 00:00:00', 2, '80000.00', '80000.00', '0.00', '', 1),
(3, '2026-01-29 00:00:00', 2, '90000.00', '80000.00', '10000.00', '', 1),
(4, '2026-01-29 00:00:00', 2, '2035000.00', '2035000.00', '0.00', 'todo bien', 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `arqueo_caja_denominacion`
--

CREATE TABLE `arqueo_caja_denominacion` (
  `id_arqueo_denominacion` int(11) NOT NULL,
  `id_arqueo` int(11) NOT NULL,
  `id_denominacion` int(11) NOT NULL,
  `cantidad` int(11) NOT NULL DEFAULT 0,
  `subtotal` decimal(15,2) NOT NULL DEFAULT 0.00
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `arqueo_caja_denominacion`
--

INSERT INTO `arqueo_caja_denominacion` (`id_arqueo_denominacion`, `id_arqueo`, `id_denominacion`, `cantidad`, `subtotal`) VALUES
(2, 2, 4, 4, '80000.00'),
(3, 3, 5, 1, '50000.00'),
(4, 3, 4, 2, '40000.00'),
(5, 4, 6, 10, '1000000.00'),
(6, 4, 5, 20, '1000000.00'),
(7, 4, 4, 1, '20000.00'),
(8, 4, 3, 1, '10000.00'),
(9, 4, 2, 1, '5000.00');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `articulo`
--

CREATE TABLE `articulo` (
  `id_articulo` int(11) NOT NULL,
  `descripcion` varchar(45) DEFAULT NULL,
  `id_marca` int(11) DEFAULT NULL,
  `id_modelo` int(11) DEFAULT NULL,
  `id_categoria` int(11) DEFAULT NULL,
  `id_unidad` int(11) DEFAULT NULL,
  `descripcion_larga` text DEFAULT NULL,
  `precio_compra` int(11) NOT NULL,
  `precio_venta` int(11) NOT NULL,
  `estado` varchar(30) NOT NULL,
  `id_impuesto` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Volcado de datos para la tabla `articulo`
--

INSERT INTO `articulo` (`id_articulo`, `descripcion`, `id_marca`, `id_modelo`, `id_categoria`, `id_unidad`, `descripcion_larga`, `precio_compra`, `precio_venta`, `estado`, `id_impuesto`) VALUES
(5, 'Producto 1', 1, 1, 1, 1, 'a', 15000, 150000, 'ACTIVO', 10),
(6, 'Producto 2', 1, 1, 1, 1, 'a', 2000, 8000, 'ACTIVO', 0),
(10, 'nuevo', 1, 1, 1, 2, '', 20000, 95000, 'ACTIVO', 10),
(11, 'nuevo 1801', 1, 1, 2, 2, '', 20000, 80000, 'ACTIVO', 10);

--
-- Disparadores `articulo`
--
DELIMITER $$
CREATE TRIGGER `trg_articulo_crear_stock` AFTER INSERT ON `articulo` FOR EACH ROW BEGIN
  DECLARE done INT DEFAULT 0;
  DECLARE v_id_deposito INT;

  DECLARE cur_depositos CURSOR FOR
    SELECT id_deposito FROM deposito;

  DECLARE CONTINUE HANDLER FOR NOT FOUND SET done = 1;

  OPEN cur_depositos;

  read_loop: LOOP
    FETCH cur_depositos INTO v_id_deposito;

    IF done = 1 THEN
      LEAVE read_loop;
    END IF;

    -- Inserta solo si no existe (por seguridad)
    IF NOT EXISTS (
      SELECT 1
      FROM stock
      WHERE id_articulo = NEW.id_articulo
        AND id_deposito = v_id_deposito
    ) THEN
      INSERT INTO stock (id_articulo, id_deposito, cantidad)
      VALUES (NEW.id_articulo, v_id_deposito, 0);
    END IF;

  END LOOP;

  CLOSE cur_depositos;
END
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `auditoria`
--

CREATE TABLE `auditoria` (
  `id_auditoria` int(11) NOT NULL,
  `id_usuario` int(11) DEFAULT NULL,
  `usuario` varchar(50) DEFAULT NULL,
  `accion` varchar(20) NOT NULL,
  `tabla` varchar(50) NOT NULL,
  `id_registro` int(11) DEFAULT NULL,
  `detalles` text DEFAULT NULL,
  `fecha` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `bancos`
--

CREATE TABLE `bancos` (
  `id_banco` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `codigo` varchar(20) DEFAULT NULL,
  `estado` varchar(20) DEFAULT 'ACTIVO',
  `fecha_creacion` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `caja`
--

CREATE TABLE `caja` (
  `id_caja` int(11) NOT NULL,
  `id_sucursal` int(11) DEFAULT NULL,
  `descripcion` varchar(100) DEFAULT NULL,
  `estado` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `caja`
--

INSERT INTO `caja` (`id_caja`, `id_sucursal`, `descripcion`, `estado`) VALUES
(1, 10, 'Caja 1', 'ACTIVO');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `caja_apertura_cierre`
--

CREATE TABLE `caja_apertura_cierre` (
  `id_apertura_cierre` int(11) NOT NULL,
  `id_caja` int(11) NOT NULL,
  `fecha_apertura` datetime NOT NULL DEFAULT current_timestamp(),
  `fecha_cierre` datetime DEFAULT NULL,
  `saldo_inicial` decimal(15,2) NOT NULL,
  `saldo_final` decimal(15,2) DEFAULT NULL,
  `estado` enum('ABIERTA','CERRADA','ANULADA') DEFAULT 'ABIERTA',
  `observacion` varchar(255) DEFAULT NULL,
  `id_usuario` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `caja_apertura_cierre`
--

INSERT INTO `caja_apertura_cierre` (`id_apertura_cierre`, `id_caja`, `fecha_apertura`, `fecha_cierre`, `saldo_inicial`, `saldo_final`, `estado`, `observacion`, `id_usuario`, `created_at`) VALUES
(1, 1, '2026-01-24 13:30:00', '2026-01-30 00:02:00', '1500000.00', '1500000.00', 'CERRADA', 'sdadas', 1, '2026-01-24 16:30:12'),
(2, 1, '2026-01-29 21:02:00', NULL, '80000.00', NULL, 'ABIERTA', 'abierto normalmente', 1, '2026-01-30 00:03:11');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `caja_denominacion`
--

CREATE TABLE `caja_denominacion` (
  `id_denominacion` int(11) NOT NULL,
  `valor` decimal(15,2) NOT NULL,
  `tipo` enum('BILLETE','MONEDA') NOT NULL,
  `estado` enum('ACTIVO','INACTIVO') NOT NULL DEFAULT 'ACTIVO'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `caja_denominacion`
--

INSERT INTO `caja_denominacion` (`id_denominacion`, `valor`, `tipo`, `estado`) VALUES
(1, '2000.00', 'BILLETE', 'ACTIVO'),
(2, '5000.00', 'BILLETE', 'ACTIVO'),
(3, '10000.00', 'BILLETE', 'ACTIVO'),
(4, '20000.00', 'BILLETE', 'ACTIVO'),
(5, '50000.00', 'BILLETE', 'ACTIVO'),
(6, '100000.00', 'BILLETE', 'ACTIVO'),
(7, '50.00', 'MONEDA', 'ACTIVO'),
(8, '100.00', 'MONEDA', 'ACTIVO'),
(9, '500.00', 'MONEDA', 'ACTIVO'),
(10, '1000.00', 'MONEDA', 'ACTIVO');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `cargo`
--

CREATE TABLE `cargo` (
  `id_cargo` int(11) NOT NULL,
  `descripcion` varchar(100) DEFAULT NULL,
  `estado` varchar(45) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Volcado de datos para la tabla `cargo`
--

INSERT INTO `cargo` (`id_cargo`, `descripcion`, `estado`) VALUES
(1, 'Administrador', 'ACTIVO'),
(2, 'Secretaria', 'ACTIVO'),
(3, 'Administrador', 'ACTIVO');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `categoria`
--

CREATE TABLE `categoria` (
  `id_categoria` int(11) NOT NULL,
  `nombre` varchar(150) NOT NULL,
  `estado` varchar(30) NOT NULL DEFAULT 'ACTIVO'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `categoria`
--

INSERT INTO `categoria` (`id_categoria`, `nombre`, `estado`) VALUES
(1, 'Notebook', 'ACTIVO'),
(2, 'Celular', 'ACTIVO'),
(3, 'Tablet', 'ACTIVO'),
(4, 'Impresora', 'ACTIVO'),
(5, 'Accesorio', 'ACTIVO');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `cliente`
--

CREATE TABLE `cliente` (
  `id_cliente` int(11) NOT NULL,
  `id_persona` int(11) NOT NULL,
  `estado` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Volcado de datos para la tabla `cliente`
--

INSERT INTO `cliente` (`id_cliente`, `id_persona`, `estado`) VALUES
(1, 1, 'ACTIVO'),
(2, 2, 'ACTIVO'),
(3, 3, 'ACTIVO'),
(4, 4, 'ACTIVO'),
(5, 5, 'ACTIVO'),
(6, 6, 'ACTIVO');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `cliente_equipo`
--

CREATE TABLE `cliente_equipo` (
  `id_cliente_equipo` int(11) NOT NULL,
  `id_cliente` int(11) NOT NULL,
  `id_equipo` int(11) NOT NULL,
  `imei` varchar(50) NOT NULL,
  `tipo_pass` varchar(80) NOT NULL,
  `pass` varchar(150) NOT NULL,
  `estado` varchar(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Volcado de datos para la tabla `cliente_equipo`
--

INSERT INTO `cliente_equipo` (`id_cliente_equipo`, `id_cliente`, `id_equipo`, `imei`, `tipo_pass`, `pass`, `estado`) VALUES
(1, 4, 14, '5484848', 'patron', '1234', 'ACTIVO'),
(5, 6, 11, '5959595', 'contrasenha', '1555n', 'ACTIVO');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `cobranzas`
--

CREATE TABLE `cobranzas` (
  `id_cobranza` int(11) NOT NULL,
  `fecha` datetime NOT NULL DEFAULT current_timestamp(),
  `id_factura` int(11) NOT NULL,
  `monto` decimal(15,2) NOT NULL,
  `tipo_pago` enum('EFECTIVO','TRANSFERENCIA','TARJETA','CHEQUE') NOT NULL,
  `referencia` varchar(100) DEFAULT NULL,
  `estado` enum('COBRADO','ANULADO') DEFAULT 'COBRADO',
  `id_apertura_cierre` int(11) NOT NULL,
  `cheque_tipo` enum('VISTA','DIFERIDO') DEFAULT NULL,
  `cheque_vencimiento` date DEFAULT NULL,
  `tarjeta_tipo` enum('DEBITO','CREDITO') DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `cobranzas`
--

INSERT INTO `cobranzas` (`id_cobranza`, `fecha`, `id_factura`, `monto`, `tipo_pago`, `referencia`, `estado`, `id_apertura_cierre`, `cheque_tipo`, `cheque_vencimiento`, `tarjeta_tipo`) VALUES
(4, '2026-01-29 15:03:23', 5, '388000.00', 'EFECTIVO', NULL, 'COBRADO', 1, NULL, NULL, NULL),
(5, '2026-01-29 16:10:42', 7, '200000.00', 'EFECTIVO', NULL, 'COBRADO', 1, NULL, NULL, NULL),
(8, '2026-01-29 16:17:09', 7, '200000.00', 'EFECTIVO', NULL, 'COBRADO', 1, NULL, NULL, NULL),
(9, '2026-01-29 16:49:47', 8, '190000.00', 'TRANSFERENCIA', '33333', 'COBRADO', 1, NULL, NULL, NULL),
(10, '2026-01-29 21:52:54', 9, '2000000.00', 'EFECTIVO', NULL, 'COBRADO', 2, NULL, NULL, NULL),
(11, '2026-01-29 21:52:54', 9, '2040000.00', 'TRANSFERENCIA', 'lggg', 'COBRADO', 2, NULL, NULL, NULL),
(12, '2026-01-29 22:18:11', 10, '496000.00', 'EFECTIVO', NULL, 'COBRADO', 2, NULL, NULL, NULL),
(13, '2026-02-06 21:02:41', 7, '100000.00', 'EFECTIVO', NULL, 'COBRADO', 2, NULL, NULL, NULL),
(14, '2026-02-06 21:04:35', 12, '1140000.00', 'EFECTIVO', NULL, 'COBRADO', 2, NULL, NULL, NULL),
(15, '2026-02-11 11:49:12', 7, '8000.00', 'CHEQUE', '123123', 'COBRADO', 2, 'DIFERIDO', '2026-02-25', NULL),
(16, '2026-02-11 12:00:14', 7, '500.00', 'TARJETA', '23121', 'COBRADO', 2, NULL, NULL, 'DEBITO'),
(17, '2026-02-17 20:39:19', 15, '95000.00', 'EFECTIVO', NULL, 'COBRADO', 2, NULL, NULL, NULL),
(18, '2026-02-17 21:22:45', 16, '950000.00', 'EFECTIVO', NULL, 'COBRADO', 2, NULL, NULL, NULL),
(19, '2026-02-19 10:29:28', 13, '400000.00', 'EFECTIVO', NULL, 'COBRADO', 2, NULL, NULL, NULL),
(20, '2026-02-19 10:31:24', 17, '475000.00', 'EFECTIVO', NULL, 'COBRADO', 2, NULL, NULL, NULL),
(21, '2026-02-19 10:38:00', 18, '80000.00', 'EFECTIVO', NULL, 'COBRADO', 2, NULL, NULL, NULL),
(22, '2026-02-19 10:49:20', 20, '190000.00', 'EFECTIVO', NULL, 'COBRADO', 2, NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `compra_cabecera`
--

CREATE TABLE `compra_cabecera` (
  `id_compra` int(11) NOT NULL,
  `fecha` date NOT NULL DEFAULT curdate(),
  `condicion` varchar(20) NOT NULL,
  `nro_factura` varchar(30) NOT NULL,
  `timbrado` varchar(15) NOT NULL,
  `fecha_timbrado` date NOT NULL,
  `id_proveedor` int(11) NOT NULL,
  `id_deposito` int(11) NOT NULL,
  `total_compra` int(11) NOT NULL DEFAULT 0,
  `estado` enum('ACTIVO','ANULADO') NOT NULL DEFAULT 'ACTIVO',
  `id_usuario` int(11) NOT NULL,
  `id_orden_compra` int(11) DEFAULT 0,
  `id_apertura_cierre` int(11) DEFAULT 0,
  `id_tipo_pago` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `compra_cabecera`
--

INSERT INTO `compra_cabecera` (`id_compra`, `fecha`, `condicion`, `nro_factura`, `timbrado`, `fecha_timbrado`, `id_proveedor`, `id_deposito`, `total_compra`, `estado`, `id_usuario`, `id_orden_compra`, `id_apertura_cierre`, `id_tipo_pago`) VALUES
(1, '2025-11-25', '', '001-001-0000010', '12345878', '2025-11-26', 1, 1, 400000, 'ACTIVO', 1, 1, 0, 1),
(2, '2025-12-03', '', '002-001-0000077', '12345678', '2025-12-03', 1, 1, 800000, 'ACTIVO', 1, 0, 0, 1),
(3, '2025-12-03', 'CONTADO', '002-001-0000076', '12345678', '2025-12-10', 1, 1, 120000, 'ACTIVO', 1, 0, 0, 1),
(4, '2025-12-03', 'CONTADO', '001-001-0000054', '12345678', '2025-12-10', 1, 1, 20000, 'ACTIVO', 1, 0, 0, 1),
(5, '2025-12-03', 'CONTADO', '002-001-0000073', '12345678', '2025-12-10', 1, 1, 80000, 'ACTIVO', 1, 0, 0, 1),
(6, '2025-12-03', 'CONTADO', '001-001-0000456', '12345678', '2025-12-10', 1, 1, 200000, 'ACTIVO', 1, 0, 0, 1),
(7, '2025-12-03', 'CREDITO', '001-001-0078051', '12345678', '2025-12-24', 1, 1, 20000, 'ACTIVO', 1, 0, 0, 1),
(8, '2025-12-04', 'CREDITO', '002-001-1000078', '12345678', '2025-12-24', 1, 1, 100000, 'ACTIVO', 1, 0, 0, 1),
(9, '2025-12-04', 'CONTADO', '002-001-0000477', '12345678', '2025-12-23', 1, 1, 150000, 'ACTIVO', 1, 0, 0, 1),
(10, '2025-12-14', 'CONTADO', '001-001-0700010', '85848484', '2025-12-21', 1, 1, 186000, 'ACTIVO', 1, 2, 0, 1),
(11, '2025-12-14', 'CONTADO', '001-001-1000006', '78547896', '2025-12-21', 1, 1, 300000, 'ANULADO', 1, 3, 0, 1),
(12, '2025-12-14', 'CONTADO', '001-001-0070010', '85848484', '2025-12-21', 1, 1, 300000, 'ANULADO', 1, 3, 0, 1),
(13, '2025-12-14', 'CONTADO', '001-001-0710010', '85848484', '2025-12-14', 1, 1, 300000, 'ANULADO', 1, 3, 0, 1),
(14, '2025-12-14', 'CONTADO', '001-001-0450006', '85848484', '2025-12-14', 1, 1, 300000, 'ACTIVO', 1, 3, 0, 1),
(15, '2026-01-10', 'CONTADO', '002-001-0004576', '12345678', '2026-01-10', 1, 1, 500000, 'ACTIVO', 1, 4, 0, 1),
(16, '2026-01-24', 'CONTADO', '001-001-1234567', '12345678', '2026-01-31', 1, 1, 500000, 'ACTIVO', 1, 4, 1, 1);

--
-- Disparadores `compra_cabecera`
--
DELIMITER $$
CREATE TRIGGER `trg_compra_cabecera_au_anular` AFTER UPDATE ON `compra_cabecera` FOR EACH ROW BEGIN
    -- Solo actuar cuando el estado cambia a ANULADO
    IF NEW.estado = 'ANULADO' AND OLD.estado <> 'ANULADO' THEN
        
        UPDATE stock s
        JOIN compra_detalle d 
          ON d.id_producto = s.id_articulo
         AND d.id_compra = NEW.id_compra
        SET s.cantidad = s.cantidad - d.cantidad
        WHERE s.id_deposito = NEW.id_deposito;
        -- NEW.id_deposito: depósito donde entró originalmente la compra

    END IF;
END
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `compra_detalle`
--

CREATE TABLE `compra_detalle` (
  `id_detalle` int(11) NOT NULL,
  `id_compra` int(11) NOT NULL,
  `id_producto` int(11) NOT NULL,
  `cantidad` int(11) NOT NULL,
  `precio_unitario` int(11) NOT NULL,
  `subtotal` int(11) GENERATED ALWAYS AS (`cantidad` * `precio_unitario`) STORED
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `compra_detalle`
--

INSERT INTO `compra_detalle` (`id_detalle`, `id_compra`, `id_producto`, `cantidad`, `precio_unitario`) VALUES
(1, 1, 5, 20, 20000),
(2, 2, 5, 4, 50000),
(3, 2, 6, 10, 60000),
(4, 3, 5, 2, 60000),
(5, 4, 5, 1, 20000),
(6, 5, 5, 1, 80000),
(7, 6, 5, 4, 50000),
(8, 7, 5, 1, 20000),
(9, 8, 5, 2, 50000),
(10, 9, 6, 3, 50000),
(15, 14, 5, 6, 50000),
(16, 15, 9, 10, 50000),
(17, 16, 11, 1, 20000);

--
-- Disparadores `compra_detalle`
--
DELIMITER $$
CREATE TRIGGER `trg_compra_detalle_ai` AFTER INSERT ON `compra_detalle` FOR EACH ROW BEGIN
    DECLARE v_deposito INT;

    -- 1️⃣ Obtener el depósito desde la cabecera
    SELECT id_deposito INTO v_deposito
    FROM compra_cabecera
    WHERE id_compra = NEW.id_compra;

    -- 2️⃣ Intentar actualizar stock existente
    UPDATE stock
    SET cantidad = cantidad + NEW.cantidad
    WHERE id_articulo = NEW.id_producto
      AND id_deposito = v_deposito;

    -- 3️⃣ Si no existe registro, crearlo (producto + depósito)
    IF ROW_COUNT() = 0 THEN
        INSERT INTO stock(id_articulo, id_deposito, cantidad)
        VALUES (NEW.id_producto, v_deposito, NEW.cantidad);
    END IF;

END
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `cuenta_pagar_cabecera`
--

CREATE TABLE `cuenta_pagar_cabecera` (
  `id_cuenta_pagar` int(11) NOT NULL,
  `id_compra` int(11) NOT NULL,
  `id_proveedor` int(11) NOT NULL,
  `total` int(11) NOT NULL,
  `estado` enum('PENDIENTE','PAGADO') NOT NULL DEFAULT 'PENDIENTE'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `cuenta_pagar_cabecera`
--

INSERT INTO `cuenta_pagar_cabecera` (`id_cuenta_pagar`, `id_compra`, `id_proveedor`, `total`, `estado`) VALUES
(1, 7, 1, 20000, 'PENDIENTE'),
(2, 8, 1, 100000, 'PENDIENTE');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `cuenta_pagar_detalle`
--

CREATE TABLE `cuenta_pagar_detalle` (
  `id_detalle` int(11) NOT NULL,
  `id_cuenta_pagar` int(11) NOT NULL,
  `fecha_vencimiento` date NOT NULL,
  `monto` int(11) NOT NULL,
  `estado` enum('PENDIENTE','PAGADO') NOT NULL DEFAULT 'PENDIENTE'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `cuenta_pagar_detalle`
--

INSERT INTO `cuenta_pagar_detalle` (`id_detalle`, `id_cuenta_pagar`, `fecha_vencimiento`, `monto`, `estado`) VALUES
(1, 1, '2025-12-18', 20000, 'PENDIENTE'),
(2, 2, '2025-12-25', 50000, 'PENDIENTE'),
(3, 2, '2025-12-25', 50000, 'PENDIENTE');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `cuenta_recibir_cabecera`
--

CREATE TABLE `cuenta_recibir_cabecera` (
  `id_cuenta_recibir` int(11) NOT NULL,
  `id_factura_cabecera` int(11) NOT NULL,
  `total` int(11) NOT NULL,
  `numero_cuotas` int(11) NOT NULL,
  `frecuencia` varchar(20) NOT NULL,
  `fecha_inicio` date NOT NULL,
  `estado` varchar(20) NOT NULL DEFAULT 'VIGENTE',
  `observaciones` text DEFAULT NULL,
  `fecha_creacion` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `cuenta_recibir_cabecera`
--

INSERT INTO `cuenta_recibir_cabecera` (`id_cuenta_recibir`, `id_factura_cabecera`, `total`, `numero_cuotas`, `frecuencia`, `fecha_inicio`, `estado`, `observaciones`, `fecha_creacion`) VALUES
(1, 7, 388000, 1, 'MENSUAL', '2026-02-27', 'VIGENTE', NULL, '2026-01-28 15:24:47');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `cuenta_recibir_detalle`
--

CREATE TABLE `cuenta_recibir_detalle` (
  `id_cuenta_recibir_detalle` int(11) NOT NULL,
  `id_cuenta_recibir` int(11) NOT NULL,
  `cuota_num` int(11) NOT NULL,
  `fecha_vencimiento` date NOT NULL,
  `monto` int(11) NOT NULL,
  `estado` varchar(20) NOT NULL DEFAULT 'PENDIENTE',
  `pago_id` int(11) DEFAULT NULL,
  `id_apertura` int(11) DEFAULT 0,
  `id_tipo_pago` int(11) DEFAULT 0,
  `nro_cuota` int(11) DEFAULT NULL,
  `descripcion` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `cuenta_recibir_detalle`
--

INSERT INTO `cuenta_recibir_detalle` (`id_cuenta_recibir_detalle`, `id_cuenta_recibir`, `cuota_num`, `fecha_vencimiento`, `monto`, `estado`, `pago_id`, `id_apertura`, `id_tipo_pago`, `nro_cuota`, `descripcion`) VALUES
(1, 1, 1, '2026-02-27', 388000, 'PAGADO', 8, 0, 0, NULL, NULL),
(2, 1, 0, '2026-03-29', 188000, 'PAGADO', 13, 0, 0, NULL, NULL),
(3, 1, 0, '2026-04-28', 88000, 'PAGADO', 15, 0, 0, NULL, NULL),
(4, 1, 0, '2026-05-28', 80000, 'PAGADO', 16, 0, 0, NULL, NULL),
(5, 1, 0, '2026-06-27', 79500, 'PENDIENTE', NULL, 0, 0, NULL, NULL);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `deposito`
--

CREATE TABLE `deposito` (
  `id_deposito` int(11) NOT NULL,
  `descripcion` varchar(255) NOT NULL,
  `id_sucursal` int(11) DEFAULT NULL,
  `estado` varchar(20) NOT NULL DEFAULT 'ACTIVO'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `deposito`
--

INSERT INTO `deposito` (`id_deposito`, `descripcion`, `id_sucursal`, `estado`) VALUES
(1, 'Deposito central', 1, 'ACTIVO'),
(2, 'Deposito Principal', 1, 'ACTIVO'),
(3, 'Deposito Principal', 1, 'ACTIVO');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `detalle_diagnostico`
--

CREATE TABLE `detalle_diagnostico` (
  `id_detalle_diagnostico` int(11) NOT NULL,
  `id_diagostico` int(11) NOT NULL,
  `descripcion` varchar(255) NOT NULL,
  `costo_estimado` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Volcado de datos para la tabla `detalle_diagnostico`
--

INSERT INTO `detalle_diagnostico` (`id_detalle_diagnostico`, `id_diagostico`, `descripcion`, `costo_estimado`) VALUES
(1, 1, 'asdasd', '0.00'),
(2, 2, 'de diagnostico que hay problema de ficha de carga', '220000.00');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `detalle_insumos_utilizados`
--

CREATE TABLE `detalle_insumos_utilizados` (
  `id_detalle_insumos_utilizados` int(11) NOT NULL,
  `id_insumos_utilizados` int(11) NOT NULL,
  `id_articulo` int(11) NOT NULL,
  `id_deposito` int(11) NOT NULL,
  `cantidad` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Volcado de datos para la tabla `detalle_insumos_utilizados`
--

INSERT INTO `detalle_insumos_utilizados` (`id_detalle_insumos_utilizados`, `id_insumos_utilizados`, `id_articulo`, `id_deposito`, `cantidad`) VALUES
(1, 1, 10, 1, 5);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `detalle_orden_servicio`
--

CREATE TABLE `detalle_orden_servicio` (
  `id_detalle_orden_servicio` int(11) NOT NULL,
  `id_orden_servicio` int(11) NOT NULL,
  `id_reparacion` int(11) NOT NULL,
  `cantidad` int(11) NOT NULL,
  `precio` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Volcado de datos para la tabla `detalle_orden_servicio`
--

INSERT INTO `detalle_orden_servicio` (`id_detalle_orden_servicio`, `id_orden_servicio`, `id_reparacion`, `cantidad`, `precio`) VALUES
(1, 1, 1, 1, 5000),
(2, 1, 2, 1, 60000);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `detalle_presupuesto_servicio`
--

CREATE TABLE `detalle_presupuesto_servicio` (
  `id_detalle_presupuesto_servicio` int(11) NOT NULL,
  `id_presupuesto_servicio` int(11) NOT NULL,
  `id_reparacion` int(11) NOT NULL,
  `precio_unitario` int(11) NOT NULL,
  `sub_total` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Volcado de datos para la tabla `detalle_presupuesto_servicio`
--

INSERT INTO `detalle_presupuesto_servicio` (`id_detalle_presupuesto_servicio`, `id_presupuesto_servicio`, `id_reparacion`, `precio_unitario`, `sub_total`) VALUES
(1, 1, 1, 5000, 5000),
(2, 1, 2, 60000, 60000),
(3, 2, 7, 100000, 100000);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `detalle_recepcion`
--

CREATE TABLE `detalle_recepcion` (
  `id_detalle_recepcion` int(11) NOT NULL,
  `id_recepcion` int(11) NOT NULL,
  `descripcion` varchar(200) NOT NULL,
  `estado` varchar(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Volcado de datos para la tabla `detalle_recepcion`
--

INSERT INTO `detalle_recepcion` (`id_detalle_recepcion`, `id_recepcion`, `descripcion`, `estado`) VALUES
(1, 1, 'Problema de placa', 'PENDIENTE'),
(2, 1, 'Problema de display', 'PENDIENTE'),
(3, 2, 'no carga', 'PENDIENTE');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `detalle_reclamos`
--

CREATE TABLE `detalle_reclamos` (
  `id_detalle_reclamo` int(11) NOT NULL,
  `id_reclamo` int(11) NOT NULL,
  `descripcion` varchar(100) NOT NULL,
  `estado` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Volcado de datos para la tabla `detalle_reclamos`
--

INSERT INTO `detalle_reclamos` (`id_detalle_reclamo`, `id_reclamo`, `descripcion`, `estado`) VALUES
(1, 1, 'algo', 'PENDIENTE');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `detalle_servicio_terminado`
--

CREATE TABLE `detalle_servicio_terminado` (
  `id_detalle_servicio_terminado` int(11) NOT NULL,
  `id_servicio_terminado` int(11) NOT NULL,
  `id_reparacion` int(11) NOT NULL,
  `cantidad` int(11) NOT NULL,
  `precio` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Volcado de datos para la tabla `detalle_servicio_terminado`
--

INSERT INTO `detalle_servicio_terminado` (`id_detalle_servicio_terminado`, `id_servicio_terminado`, `id_reparacion`, `cantidad`, `precio`) VALUES
(1, 1, 1, 1, 5000),
(2, 1, 2, 1, 60000);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `diagnostico`
--

CREATE TABLE `diagnostico` (
  `id_diagnostico` int(11) NOT NULL,
  `id_recepcion` int(11) NOT NULL,
  `fecha_diagnostico` date NOT NULL,
  `id_cliente` int(11) NOT NULL,
  `id_equipo` int(11) NOT NULL,
  `id_empleado` int(11) NOT NULL,
  `descripcion` varchar(150) NOT NULL,
  `estado` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Volcado de datos para la tabla `diagnostico`
--

INSERT INTO `diagnostico` (`id_diagnostico`, `id_recepcion`, `fecha_diagnostico`, `id_cliente`, `id_equipo`, `id_empleado`, `descripcion`, `estado`) VALUES
(1, 1, '2026-01-18', 4, 14, 1, 'asdasd', 'UTILIZADO'),
(2, 2, '2026-01-18', 6, 11, 1, 'ver', 'UTILIZADO');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `empleado`
--

CREATE TABLE `empleado` (
  `id_empleado` int(11) NOT NULL,
  `fecha_ingreso` date NOT NULL,
  `fecha_salida` date DEFAULT NULL,
  `id_persona` int(11) NOT NULL,
  `id_rol` int(11) NOT NULL,
  `antiguedad` varchar(30) NOT NULL,
  `salario` int(11) NOT NULL,
  `estado` varchar(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Volcado de datos para la tabla `empleado`
--

INSERT INTO `empleado` (`id_empleado`, `fecha_ingreso`, `fecha_salida`, `id_persona`, `id_rol`, `antiguedad`, `salario`, `estado`) VALUES
(1, '2025-12-01', NULL, 1, 1, '1', 200000, 'ACTIVO');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `entrega_equipo`
--

CREATE TABLE `entrega_equipo` (
  `id_entrega_equipo` int(11) NOT NULL,
  `fecha_entrega` date NOT NULL,
  `id_trabajo_terminado` int(11) NOT NULL,
  `id_usuario` int(11) NOT NULL,
  `estado` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Volcado de datos para la tabla `entrega_equipo`
--

INSERT INTO `entrega_equipo` (`id_entrega_equipo`, `fecha_entrega`, `id_trabajo_terminado`, `id_usuario`, `estado`) VALUES
(5, '2025-12-14', 1, 1, 'ENTREGADO'),
(6, '2025-12-14', 1, 1, 'ENTREGADO'),
(7, '2025-12-14', 1, 1, 'ENTREGADO'),
(8, '2025-12-14', 1, 1, 'ENTREGADO'),
(9, '2025-12-15', 1, 1, 'ENTREGADO'),
(10, '2026-01-18', 3, 1, 'ENTREGADO'),
(11, '2026-01-18', 1, 1, 'ENTREGADO');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `equipo`
--

CREATE TABLE `equipo` (
  `id_equipo` int(11) NOT NULL,
  `descripcion` varchar(100) NOT NULL,
  `estado` varchar(30) NOT NULL,
  `id_marca` int(11) DEFAULT NULL,
  `id_modelo` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Volcado de datos para la tabla `equipo`
--

INSERT INTO `equipo` (`id_equipo`, `descripcion`, `estado`, `id_marca`, `id_modelo`) VALUES
(11, 'Celular', 'ACTIVO', 7, 8),
(12, 'Celular', 'ACTIVO', 6, 12),
(13, 'Celular', 'ACTIVO', 6, 7),
(14, 'Celular', 'ACTIVO', 6, 7);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `factura_cabecera`
--

CREATE TABLE `factura_cabecera` (
  `id_factura_cabecera` int(11) NOT NULL,
  `nro_factura` varchar(20) DEFAULT NULL,
  `fecha` date DEFAULT NULL,
  `id_cliente` int(11) DEFAULT NULL,
  `condicion` varchar(20) DEFAULT NULL,
  `tipo_pago` varchar(50) NOT NULL,
  `timbrado` varchar(20) DEFAULT NULL,
  `estado` varchar(20) DEFAULT NULL,
  `id_pedido` int(11) NOT NULL,
  `id_deposito` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Volcado de datos para la tabla `factura_cabecera`
--

INSERT INTO `factura_cabecera` (`id_factura_cabecera`, `nro_factura`, `fecha`, `id_cliente`, `condicion`, `tipo_pago`, `timbrado`, `estado`, `id_pedido`, `id_deposito`) VALUES
(1, '001-002-0000001', '2026-01-27', 6, 'CONTADO', '', '12345678', 'CANCELADO', 1, 1),
(2, '001-002-0000002', '2026-01-27', 5, 'CONTADO', 'EFECTIVO', '12345678', 'CANCELADO', 3, 1),
(3, '001-002-0000003', '2026-01-27', 6, 'CONTADO', 'EFECTIVO', '12345678', 'CANCELADO', 5, 1),
(4, '001-002-0000004', '2026-01-28', 5, 'CONTADO', 'EFECTIVO', '12345678', 'PENDIENTE', 3, 1),
(5, '001-002-0000005', '2026-01-28', 5, 'CONTADO', 'EFECTIVO', '12345678', 'COBRADO', 3, 1),
(6, '001-002-0000006', '2026-01-28', 6, 'CREDITO', 'EFECTIVO', '12345678', 'PENDIENTE', 5, 1),
(7, '001-002-0000007', '2026-01-28', 5, 'CREDITO', 'EFECTIVO', '12345678', 'PENDIENTE', 3, 1),
(8, '001-002-0000008', '2026-01-29', 6, 'CONTADO', 'TRANSFERENCIA', '12345678', 'PENDIENTE', 5, 1),
(9, '001-002-0000009', '2026-01-29', 5, 'CONTADO', 'EFECTIVO', '12345678', 'PENDIENTE', 6, 1),
(10, '001-002-0000010', '2026-01-29', 3, 'CONTADO', 'EFECTIVO', '12345678', 'PENDIENTE', 7, 1),
(12, '001-002-0000011', '2026-02-06', 6, 'CONTADO', 'EFECTIVO', '12345678', 'PENDIENTE', 8, 1),
(13, '001-002-0000012', '2026-02-17', 5, 'CONTADO', 'EFECTIVO', '12345678', 'COBRADO', 9, 1),
(15, '001-002-0000013', '2026-02-17', 2, 'CONTADO', 'EFECTIVO', '12345678', 'COBRADO', 10, 1),
(16, '001-002-0000014', '2026-02-17', 4, 'CONTADO', 'EFECTIVO', '12345678', 'COBRADO', 11, 1),
(17, '001-002-0000015', '2026-02-19', 4, 'CONTADO', 'EFECTIVO', '12345678', 'COBRADO', 12, 3),
(18, '001-002-0000016', '2026-02-19', 1, 'CONTADO', 'EFECTIVO', '12345678', 'COBRADO', 13, 3),
(20, '001-002-0000017', '2026-02-19', 2, 'CONTADO', 'EFECTIVO', '12345678', 'COBRADO', 14, 3),
(21, '001-002-0000018', '2026-02-19', 4, 'CONTADO', 'EFECTIVO', '12345678', 'PENDIENTE', 15, 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `factura_detalle`
--

CREATE TABLE `factura_detalle` (
  `id_factura_detalle` int(11) NOT NULL,
  `id_factura_cabecera` int(11) NOT NULL,
  `id_producto` int(11) NOT NULL,
  `cantidad` int(11) DEFAULT NULL,
  `precio` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Volcado de datos para la tabla `factura_detalle`
--

INSERT INTO `factura_detalle` (`id_factura_detalle`, `id_factura_cabecera`, `id_producto`, `cantidad`, `precio`) VALUES
(1, 1, 10, 2, 95000),
(2, 2, 6, 1, 8000),
(3, 2, 10, 4, 95000),
(4, 3, 10, 2, 95000),
(5, 4, 6, 1, 8000),
(6, 4, 10, 4, 95000),
(7, 5, 6, 1, 8000),
(8, 5, 10, 4, 95000),
(9, 6, 10, 2, 95000),
(10, 7, 6, 1, 8000),
(11, 7, 10, 4, 95000),
(12, 8, 10, 2, 95000),
(13, 9, 11, 45, 80000),
(14, 9, 6, 55, 8000),
(15, 10, 11, 5, 80000),
(16, 10, 6, 12, 8000),
(17, 12, 10, 12, 95000),
(18, 13, 11, 5, 80000),
(19, 15, 10, 1, 95000),
(20, 16, 10, 10, 95000),
(21, 17, 10, 5, 95000),
(22, 18, 11, 1, 80000),
(23, 20, 10, 2, 95000),
(24, 21, 6, 4, 8000);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `insumos_utilizado`
--

CREATE TABLE `insumos_utilizado` (
  `id_insumos_utilizado` int(11) NOT NULL,
  `fecha` date NOT NULL,
  `id_orden_servicio` int(11) NOT NULL,
  `observacion` varchar(100) NOT NULL,
  `estado` varchar(20) NOT NULL,
  `id_usuario` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Volcado de datos para la tabla `insumos_utilizado`
--

INSERT INTO `insumos_utilizado` (`id_insumos_utilizado`, `fecha`, `id_orden_servicio`, `observacion`, `estado`, `id_usuario`) VALUES
(1, '2026-01-18', 1, 'asd', 'ACTIVO', 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `libro_compra`
--

CREATE TABLE `libro_compra` (
  `id_libro_compra` int(11) NOT NULL,
  `fecha` date NOT NULL,
  `id_compra` int(11) NOT NULL,
  `nro_factura` varchar(30) NOT NULL,
  `timbrado` varchar(15) NOT NULL,
  `fecha_timbrado` date NOT NULL,
  `ruc` varchar(30) DEFAULT NULL,
  `nombre_proveedor` varchar(150) DEFAULT NULL,
  `importe_total` int(11) NOT NULL DEFAULT 0,
  `gravada_10` int(11) NOT NULL DEFAULT 0,
  `iva_10` int(11) NOT NULL DEFAULT 0,
  `gravada_5` int(11) NOT NULL DEFAULT 0,
  `iva_5` int(11) NOT NULL DEFAULT 0,
  `exenta` int(11) NOT NULL DEFAULT 0,
  `estado` enum('ACTIVO','ANULADO') NOT NULL DEFAULT 'ACTIVO'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `libro_compra`
--

INSERT INTO `libro_compra` (`id_libro_compra`, `fecha`, `id_compra`, `nro_factura`, `timbrado`, `fecha_timbrado`, `ruc`, `nombre_proveedor`, `importe_total`, `gravada_10`, `iva_10`, `gravada_5`, `iva_5`, `exenta`, `estado`) VALUES
(1, '2025-11-25', 1, '001-001-0000010', '12345878', '2025-11-26', '595959-8', 'PROVEEDOR1', 400000, 400000, 40000, 0, 0, 0, 'ACTIVO'),
(2, '2025-12-03', 2, '002-001-0000077', '12345678', '2025-12-03', '595959-8', 'PROVEEDOR1', 800000, 800000, 80000, 0, 0, 0, 'ACTIVO'),
(3, '2025-12-03', 3, '002-001-0000076', '12345678', '2025-12-10', '595959-8', 'PROVEEDOR1', 120000, 120000, 12000, 0, 0, 0, 'ACTIVO'),
(4, '2025-12-03', 4, '001-001-0000054', '12345678', '2025-12-10', '595959-8', 'PROVEEDOR1', 20000, 20000, 2000, 0, 0, 0, 'ACTIVO'),
(5, '2025-12-03', 5, '002-001-0000073', '12345678', '2025-12-10', '595959-8', 'PROVEEDOR1', 80000, 80000, 8000, 0, 0, 0, 'ACTIVO'),
(6, '2025-12-03', 6, '001-001-0000456', '12345678', '2025-12-10', '595959-8', 'PROVEEDOR1', 200000, 200000, 20000, 0, 0, 0, 'ACTIVO'),
(7, '2025-12-03', 7, '001-001-0078051', '12345678', '2025-12-24', '595959-8', 'PROVEEDOR1', 20000, 20000, 2000, 0, 0, 0, 'ACTIVO'),
(8, '2025-12-04', 8, '002-001-1000078', '12345678', '2025-12-24', '595959-8', 'PROVEEDOR1', 100000, 100000, 10000, 0, 0, 0, 'ACTIVO'),
(9, '2025-12-04', 9, '002-001-0000477', '12345678', '2025-12-23', '595959-8', 'PROVEEDOR1', 150000, 150000, 15000, 0, 0, 0, 'ACTIVO'),
(10, '2025-12-14', 10, '001-001-0700010', '85848484', '2025-12-21', '595959-8', 'PROVEEDOR1', 186000, 0, 0, 0, 0, 0, 'ACTIVO'),
(11, '2025-12-14', 13, '001-001-0710010', '85848484', '2025-12-14', '595959-8', 'PROVEEDOR1', 300000, 0, 0, 0, 0, 0, 'ANULADO'),
(12, '2025-12-14', 14, '001-001-0450006', '85848484', '2025-12-14', '595959-8', 'PROVEEDOR1', 300000, 300000, 30000, 0, 0, 0, 'ACTIVO'),
(13, '2026-01-10', 15, '002-001-0004576', '12345678', '2026-01-10', '595959-8', 'PROVEEDOR1', 500000, 500000, 50000, 0, 0, 0, 'ACTIVO'),
(14, '2026-01-24', 16, '001-001-1234567', '12345678', '2026-01-31', '595959-8', 'PROVEEDOR1', 0, 20000, 2000, 0, 0, 0, 'ACTIVO');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `libro_venta`
--

CREATE TABLE `libro_venta` (
  `id_libro_venta` int(11) NOT NULL,
  `id_factura_cabecera` int(11) NOT NULL,
  `fecha` date NOT NULL,
  `nro_factura` varchar(20) DEFAULT NULL,
  `total_factura` int(11) DEFAULT 0,
  `gravada_5` int(11) DEFAULT 0,
  `iva_5` int(11) DEFAULT 0,
  `gravada_10` int(11) DEFAULT 0,
  `iva_10` int(11) DEFAULT 0,
  `exento` int(11) DEFAULT 0,
  `total_iva` int(11) DEFAULT 0,
  `fecha_creacion` timestamp NOT NULL DEFAULT current_timestamp(),
  `tipo` varchar(50) DEFAULT 'FACTURA, ' COMMENT 'FACTURA, NOTA CREDITO, NOTA DEBITO, REMISION'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Volcado de datos para la tabla `libro_venta`
--

INSERT INTO `libro_venta` (`id_libro_venta`, `id_factura_cabecera`, `fecha`, `nro_factura`, `total_factura`, `gravada_5`, `iva_5`, `gravada_10`, `iva_10`, `exento`, `total_iva`, `fecha_creacion`, `tipo`) VALUES
(1, 3, '2026-01-27', '001-002-0000003', -190000, 0, 0, 0, 0, -190000, 0, '2026-01-27 19:10:28', 'FACTURA'),
(2, 4, '2026-01-28', '001-002-0000004', 0, 0, 0, 0, 0, 0, 0, '2026-01-28 17:30:47', 'FACTURA'),
(3, 5, '2026-01-28', '001-002-0000005', 388000, 0, 0, 0, 0, 388000, 0, '2026-01-28 18:01:58', 'FACTURA'),
(4, 6, '2026-01-28', '001-002-0000006', 190000, 0, 0, 0, 0, 190000, 0, '2026-01-28 18:18:27', 'FACTURA'),
(5, 7, '2026-01-28', '001-002-0000007', 388000, 0, 0, 0, 0, 388000, 0, '2026-01-28 18:24:47', 'FACTURA'),
(6, 8, '2026-01-29', '001-002-0000008', 190000, 0, 0, 0, 0, 190000, 0, '2026-01-29 19:49:32', 'FACTURA, '),
(7, 9, '2026-01-29', '001-002-0000009', 4040000, 0, 0, 0, 0, 4040000, 0, '2026-01-30 00:49:13', 'FACTURA, '),
(8, 10, '2026-01-29', '001-002-0000010', 496000, 0, 0, 0, 0, 496000, 0, '2026-01-30 01:17:18', 'FACTURA, '),
(9, 12, '2026-02-06', '001-002-0000011', 1140000, 0, 0, 0, 0, 1140000, 0, '2026-02-07 00:04:22', 'FACTURA, '),
(10, 13, '2026-02-17', '001-002-0000012', 400000, 0, 0, 0, 0, 400000, 0, '2026-02-17 23:22:37', 'FACTURA, '),
(11, 15, '2026-02-17', '001-002-0000013', 95000, 0, 0, 0, 0, 95000, 0, '2026-02-17 23:34:40', 'FACTURA, '),
(12, 16, '2026-02-17', '001-002-0000014', 950000, 0, 0, 0, 0, 950000, 0, '2026-02-18 00:21:33', 'FACTURA, '),
(13, 17, '2026-02-19', '001-002-0000015', 475000, 0, 0, 0, 0, 475000, 0, '2026-02-19 13:31:05', 'FACTURA, '),
(14, 18, '2026-02-19', '001-002-0000016', 80000, 0, 0, 0, 0, 80000, 0, '2026-02-19 13:37:48', 'FACTURA, '),
(15, 20, '2026-02-19', '001-002-0000017', 190000, 0, 0, 0, 0, 190000, 0, '2026-02-19 13:49:06', 'FACTURA, '),
(16, 21, '2026-02-19', '001-002-0000018', 32000, 0, 0, 0, 0, 32000, 0, '2026-02-19 22:32:27', 'FACTURA, ');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `marca`
--

CREATE TABLE `marca` (
  `id_marca` int(11) NOT NULL,
  `descripcion` varchar(150) NOT NULL,
  `estado` varchar(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Volcado de datos para la tabla `marca`
--

INSERT INTO `marca` (`id_marca`, `descripcion`, `estado`) VALUES
(1, 'Dell', 'ACTIVO'),
(2, 'HP', 'ACTIVO'),
(3, 'Lenovo', 'ACTIVO'),
(4, 'ASUS', 'ACTIVO'),
(5, 'Acer', 'ACTIVO'),
(6, 'Apple', 'ACTIVO'),
(7, 'Samsung', 'ACTIVO'),
(8, 'Xiaomi', 'ACTIVO'),
(9, 'Motorola', 'ACTIVO');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `modelo`
--

CREATE TABLE `modelo` (
  `id_modelo` int(11) NOT NULL,
  `descripcion` varchar(150) NOT NULL,
  `estado` varchar(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Volcado de datos para la tabla `modelo`
--

INSERT INTO `modelo` (`id_modelo`, `descripcion`, `estado`) VALUES
(1, 'Inspiron 15 3511', 'ACTIVO'),
(2, 'Latitude 5490', 'ACTIVO'),
(3, 'Pavilion 14', 'ACTIVO'),
(4, 'IdeaPad 3', 'ACTIVO'),
(5, 'VivoBook 15', 'ACTIVO'),
(6, 'Aspire 5', 'ACTIVO'),
(7, 'MacBook Pro 13\"', 'ACTIVO'),
(8, 'Galaxy A14', 'ACTIVO'),
(9, 'Galaxy S21', 'ACTIVO'),
(10, 'Redmi Note 12', 'ACTIVO'),
(11, 'Moto G54', 'ACTIVO'),
(12, 'iPhone 11', 'ACTIVO');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `nota_compra_cabecera`
--

CREATE TABLE `nota_compra_cabecera` (
  `id_nota_compra` int(11) NOT NULL,
  `id_compra` int(11) NOT NULL,
  `id_deposito` int(11) NOT NULL,
  `tipo_nota` enum('CREDITO','DEBITO') NOT NULL,
  `numero_nota` varchar(30) NOT NULL,
  `fecha` datetime NOT NULL DEFAULT current_timestamp(),
  `motivo` text DEFAULT NULL,
  `total_nota` decimal(14,2) NOT NULL DEFAULT 0.00,
  `estado` enum('ACTIVO','ANULADO') DEFAULT 'ACTIVO'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `nota_compra_cabecera`
--

INSERT INTO `nota_compra_cabecera` (`id_nota_compra`, `id_compra`, `id_deposito`, `tipo_nota`, `numero_nota`, `fecha`, `motivo`, `total_nota`, `estado`) VALUES
(1, 1, 1, 'CREDITO', '001-008-4587854', '2025-11-25 00:56:52', 'fdxf', '418000.00', 'ANULADO'),
(2, 14, 1, 'CREDITO', '001-008-4587854', '2025-12-14 14:10:15', 'adasd', '330000.00', 'ANULADO'),
(3, 9, 1, 'CREDITO', '55959595', '2025-12-14 14:13:37', 'czczxc', '165000.00', 'ACTIVO'),
(4, 8, 1, 'CREDITO', '001-008-4587858', '2025-12-14 14:15:10', 'dasd', '110000.00', 'ACTIVO');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `nota_compra_detalle`
--

CREATE TABLE `nota_compra_detalle` (
  `id_detalle_nota` int(11) NOT NULL,
  `id_nota_compra` int(11) NOT NULL,
  `id_producto` int(11) NOT NULL,
  `descripcion` varchar(255) DEFAULT NULL,
  `cantidad` decimal(14,3) NOT NULL DEFAULT 0.000,
  `precio_unitario` decimal(14,2) NOT NULL DEFAULT 0.00,
  `porc_iva` tinyint(4) NOT NULL DEFAULT 10,
  `subtotal` decimal(14,2) NOT NULL DEFAULT 0.00,
  `monto_iva` decimal(14,2) NOT NULL DEFAULT 0.00
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `nota_compra_detalle`
--

INSERT INTO `nota_compra_detalle` (`id_detalle_nota`, `id_nota_compra`, `id_producto`, `descripcion`, `cantidad`, `precio_unitario`, `porc_iva`, `subtotal`, `monto_iva`) VALUES
(1, 1, 5, 'Producto 1', '19.000', '20000.00', 10, '380000.00', '38000.00'),
(2, 2, 5, 'Producto 1', '6.000', '50000.00', 10, '300000.00', '30000.00'),
(3, 3, 6, 'Producto 2', '3.000', '50000.00', 10, '150000.00', '15000.00'),
(4, 4, 5, 'Producto 1', '2.000', '50000.00', 10, '100000.00', '10000.00');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `nota_venta_cabecera`
--

CREATE TABLE `nota_venta_cabecera` (
  `id_nota_venta` int(11) NOT NULL,
  `id_factura_cabecera` int(11) NOT NULL,
  `id_deposito` int(11) NOT NULL,
  `tipo_nota` enum('CREDITO','DEBITO') NOT NULL,
  `numero_nota` varchar(30) NOT NULL,
  `fecha` datetime NOT NULL DEFAULT current_timestamp(),
  `motivo` text DEFAULT NULL,
  `total_nota` decimal(14,2) NOT NULL DEFAULT 0.00,
  `estado` enum('ACTIVO','ANULADO') DEFAULT 'ACTIVO',
  `condicion` varchar(10) NOT NULL DEFAULT ''
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `nota_venta_cabecera`
--

INSERT INTO `nota_venta_cabecera` (`id_nota_venta`, `id_factura_cabecera`, `id_deposito`, `tipo_nota`, `numero_nota`, `fecha`, `motivo`, `total_nota`, `estado`, `condicion`) VALUES
(1, 7, 1, 'DEBITO', '001-002-0000001', '2026-01-29 14:22:49', '', '8000.00', 'ACTIVO', ''),
(2, 6, 1, 'DEBITO', '001-002-0000001', '2026-01-29 14:28:23', 'asdasdasdasdas', '190000.00', 'ACTIVO', ''),
(4, 5, 1, 'DEBITO', '001-002-0000001', '2026-01-29 14:38:14', 'ssdf', '380000.00', '', ''),
(5, 4, 1, 'DEBITO', '001-002-0000001', '2026-01-29 14:48:36', 'uuu', '8000.00', 'ACTIVO', ''),
(6, 5, 1, 'DEBITO', '001-002-0000002', '2026-01-29 15:27:48', 'ggg', '285000.00', 'ACTIVO', ''),
(7, 5, 1, 'DEBITO', '001-002-0000003', '2026-01-29 22:18:53', 'esta danado', '190000.00', 'ACTIVO', ''),
(8, 5, 1, 'DEBITO', '001-002-0000004', '2026-02-17 20:23:14', '', '388000.00', 'ACTIVO', ''),
(9, 15, 1, 'DEBITO', '001-002-0000005', '2026-02-17 21:23:04', '', '95000.00', 'ACTIVO', ''),
(10, 16, 1, 'DEBITO', '001-002-0000006', '2026-02-17 21:30:10', '', '950000.00', 'ACTIVO', 'CRÉDITO'),
(11, 16, 1, 'DEBITO', '001-002-0000007', '2026-02-19 10:29:58', '', '950000.00', 'ACTIVO', ''),
(12, 17, 3, 'DEBITO', '001-002-0000008', '2026-02-19 10:34:52', 'GR', '475000.00', 'ACTIVO', ''),
(13, 18, 3, 'CREDITO', '001-002-0000009', '2026-02-19 19:37:18', '', '80000.00', 'ANULADO', 'CREDITO'),
(14, 20, 3, 'CREDITO', '001-002-0000010', '2026-02-19 19:42:58', '', '190000.00', 'ACTIVO', 'DEBITO'),
(15, 18, 3, 'CREDITO', '001-002-0000011', '2026-02-19 19:45:25', 'KO', '80000.00', 'ACTIVO', 'DEBITO');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `nota_venta_detalle`
--

CREATE TABLE `nota_venta_detalle` (
  `id_detalle_nota_venta` int(11) NOT NULL,
  `id_nota_venta` int(11) NOT NULL,
  `id_producto` int(11) NOT NULL,
  `descripcion` varchar(255) DEFAULT NULL,
  `cantidad` decimal(14,3) NOT NULL DEFAULT 0.000,
  `precio_unitario` decimal(14,2) NOT NULL DEFAULT 0.00,
  `porc_iva` tinyint(4) NOT NULL DEFAULT 10,
  `subtotal` decimal(14,2) NOT NULL DEFAULT 0.00,
  `monto_iva` decimal(14,2) NOT NULL DEFAULT 0.00
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `nota_venta_detalle`
--

INSERT INTO `nota_venta_detalle` (`id_detalle_nota_venta`, `id_nota_venta`, `id_producto`, `descripcion`, `cantidad`, `precio_unitario`, `porc_iva`, `subtotal`, `monto_iva`) VALUES
(1, 1, 6, 'Producto 2', '1.000', '8000.00', 10, '8000.00', '727.27'),
(2, 2, 10, 'nuevo', '2.000', '95000.00', 10, '190000.00', '17272.73'),
(3, 4, 10, 'nuevo', '4.000', '95000.00', 10, '380000.00', '34545.45'),
(4, 5, 6, 'Producto 2', '1.000', '8000.00', 10, '8000.00', '727.27'),
(5, 6, 10, 'nuevo', '3.000', '95000.00', 10, '285000.00', '25909.09'),
(6, 7, 10, 'nuevo', '2.000', '95000.00', 10, '190000.00', '17272.73'),
(7, 8, 6, 'Producto 2', '1.000', '8000.00', 10, '8000.00', '727.27'),
(8, 8, 10, 'nuevo', '4.000', '95000.00', 10, '380000.00', '34545.45'),
(9, 9, 10, 'nuevo', '1.000', '95000.00', 10, '95000.00', '8636.36'),
(10, 10, 10, 'nuevo', '10.000', '95000.00', 10, '950000.00', '86363.64'),
(11, 11, 10, 'nuevo', '10.000', '95000.00', 10, '950000.00', '86363.64'),
(12, 12, 10, 'nuevo', '5.000', '95000.00', 10, '475000.00', '43181.82'),
(13, 13, 11, 'nuevo 1801', '1.000', '80000.00', 10, '80000.00', '7272.73'),
(14, 14, 10, 'nuevo', '2.000', '95000.00', 10, '190000.00', '17272.73'),
(15, 15, 11, 'nuevo 1801', '1.000', '80000.00', 10, '80000.00', '7272.73');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `orden_compra_cabecera`
--

CREATE TABLE `orden_compra_cabecera` (
  `id_orden` int(11) NOT NULL,
  `fecha` date DEFAULT NULL,
  `observacion` varchar(255) DEFAULT NULL,
  `id_proveedor` int(11) DEFAULT NULL,
  `total` int(11) DEFAULT NULL,
  `id_presupuesto_compra_cabecera` int(11) DEFAULT 0,
  `id_deposito` int(11) NOT NULL,
  `id_usuario` int(11) NOT NULL,
  `estado` varchar(45) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Volcado de datos para la tabla `orden_compra_cabecera`
--

INSERT INTO `orden_compra_cabecera` (`id_orden`, `fecha`, `observacion`, `id_proveedor`, `total`, `id_presupuesto_compra_cabecera`, `id_deposito`, `id_usuario`, `estado`) VALUES
(1, '2025-11-25', 'Depósito: Deposito central', 1, 400000, 1, 1, 1, 'UTILIZADO'),
(2, '2025-12-14', 'Depósito: Deposito central', 1, 186000, 3, 1, 1, 'UTILIZADO'),
(3, '2025-12-14', 'algo', 1, 300000, 2, 1, 1, 'UTILIZADO'),
(4, '2026-01-10', 'Depósito: Deposito central', 1, 500000, 4, 1, 1, 'UTILIZADO');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `orden_compra_detalle`
--

CREATE TABLE `orden_compra_detalle` (
  `id_detalle_orden` int(11) NOT NULL,
  `id_orden` int(11) NOT NULL,
  `id_producto` int(11) NOT NULL,
  `cantidad` int(11) DEFAULT NULL,
  `precio` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Volcado de datos para la tabla `orden_compra_detalle`
--

INSERT INTO `orden_compra_detalle` (`id_detalle_orden`, `id_orden`, `id_producto`, `cantidad`, `precio`) VALUES
(1, 1, 5, 20, 20000),
(2, 2, 5, 3, 50000),
(3, 2, 6, 3, 12000),
(4, 3, 5, 6, 50000),
(5, 4, 9, 10, 50000);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `orden_servicio`
--

CREATE TABLE `orden_servicio` (
  `id_orden_servicio` int(11) NOT NULL,
  `id_presupuesto_servicio` int(11) NOT NULL,
  `fecha_orden` date NOT NULL,
  `estado` varchar(20) NOT NULL,
  `total_orden` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Volcado de datos para la tabla `orden_servicio`
--

INSERT INTO `orden_servicio` (`id_orden_servicio`, `id_presupuesto_servicio`, `fecha_orden`, `estado`, `total_orden`) VALUES
(1, 1, '2026-01-18', 'TERMINADO', 65000);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `pedido_cliente`
--

CREATE TABLE `pedido_cliente` (
  `id_pedido` int(11) NOT NULL,
  `fecha` datetime NOT NULL DEFAULT current_timestamp(),
  `id_cliente` int(11) NOT NULL,
  `total` decimal(15,2) NOT NULL,
  `estado` enum('PENDIENTE','FACTURADO','CANCELADO') DEFAULT 'PENDIENTE',
  `observacion` varchar(255) DEFAULT NULL,
  `id_usuario` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `pedido_cliente`
--

INSERT INTO `pedido_cliente` (`id_pedido`, `fecha`, `id_cliente`, `total`, `estado`, `observacion`, `id_usuario`) VALUES
(1, '2026-01-27 00:00:00', 6, '0.00', 'CANCELADO', 'Pedido de cliente', 1),
(2, '2026-01-27 00:00:00', 5, '0.00', 'CANCELADO', 'sssss', 1),
(3, '2026-01-27 00:00:00', 5, '0.00', 'FACTURADO', 'asdfff', 1),
(4, '2026-01-27 00:00:00', 3, '0.00', 'FACTURADO', 'ddddd', 1),
(5, '2026-01-27 00:00:00', 6, '0.00', 'FACTURADO', 'asdasd', 1),
(6, '2026-01-29 00:00:00', 5, '0.00', 'FACTURADO', 'urgente', 1),
(7, '2026-01-29 00:00:00', 3, '0.00', 'FACTURADO', 'urgente', 1),
(8, '2026-02-06 00:00:00', 6, '0.00', 'FACTURADO', 'ggggg', 1),
(9, '2026-02-17 00:00:00', 5, '0.00', 'FACTURADO', 'f', 1),
(10, '2026-02-17 00:00:00', 2, '0.00', 'FACTURADO', 'as', 1),
(11, '2026-02-17 00:00:00', 4, '0.00', 'FACTURADO', '', 1),
(12, '2026-02-19 00:00:00', 4, '0.00', 'FACTURADO', '', 1),
(13, '2026-02-19 00:00:00', 1, '0.00', 'FACTURADO', '', 1),
(14, '2026-02-19 00:00:00', 2, '0.00', 'FACTURADO', '', 1),
(15, '2026-02-19 00:00:00', 4, '0.00', 'FACTURADO', '', 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `pedido_cliente_detalle`
--

CREATE TABLE `pedido_cliente_detalle` (
  `id_detalle` int(11) NOT NULL,
  `id_pedido` int(11) NOT NULL,
  `id_articulo` int(11) NOT NULL,
  `cantidad` int(11) NOT NULL DEFAULT 0,
  `precio` int(11) NOT NULL DEFAULT 0,
  `subtotal` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `pedido_cliente_detalle`
--

INSERT INTO `pedido_cliente_detalle` (`id_detalle`, `id_pedido`, `id_articulo`, `cantidad`, `precio`, `subtotal`) VALUES
(1, 3, 6, 1, 0, 0),
(2, 3, 10, 4, 0, 0),
(3, 5, 10, 2, 0, 0),
(4, 6, 11, 45, 0, 0),
(5, 6, 6, 55, 0, 0),
(6, 7, 11, 5, 0, 0),
(7, 7, 6, 12, 0, 0),
(8, 8, 10, 12, 0, 0),
(9, 9, 11, 5, 0, 0),
(10, 10, 10, 1, 0, 0),
(11, 11, 10, 10, 0, 0),
(12, 12, 10, 5, 0, 0),
(13, 13, 11, 1, 0, 0),
(14, 14, 10, 2, 0, 0),
(15, 15, 6, 4, 0, 0);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `pedido_compra_cabecera`
--

CREATE TABLE `pedido_compra_cabecera` (
  `id_pedido_compra` int(11) NOT NULL,
  `fecha` date DEFAULT NULL,
  `observacion` varchar(255) DEFAULT NULL,
  `id_proveedor` int(11) DEFAULT NULL,
  `id_deposito` int(11) NOT NULL,
  `id_usuario` int(11) NOT NULL,
  `estado` varchar(45) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Volcado de datos para la tabla `pedido_compra_cabecera`
--

INSERT INTO `pedido_compra_cabecera` (`id_pedido_compra`, `fecha`, `observacion`, `id_proveedor`, `id_deposito`, `id_usuario`, `estado`) VALUES
(1, '2025-11-25', 'Depósito: Deposito central', 1, 1, 1, 'UTILIZADO'),
(2, '2025-12-03', 'Depósito: Deposito central', 1, 1, 1, 'PENDIENTE'),
(3, '2025-12-13', 'Depósito: Deposito central', 1, 1, 1, 'PENDIENTE'),
(4, '2025-12-14', 'Depósito: Deposito central', 1, 1, 1, 'UTILIZADO'),
(5, '2026-01-10', 'Depósito: Deposito central', 1, 1, 1, 'PENDIENTE'),
(6, '2026-01-10', 'Depósito: Deposito Principal', 1, 2, 1, 'PENDIENTE'),
(7, '2026-01-10', 'Depósito: Deposito central', 1, 1, 1, 'UTILIZADO');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `pedido_compra_detalle`
--

CREATE TABLE `pedido_compra_detalle` (
  `id_detalle` int(11) NOT NULL,
  `id_pedido_compra` int(11) NOT NULL,
  `id_producto` int(11) NOT NULL,
  `cantidad` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Volcado de datos para la tabla `pedido_compra_detalle`
--

INSERT INTO `pedido_compra_detalle` (`id_detalle`, `id_pedido_compra`, `id_producto`, `cantidad`) VALUES
(1, 1, 5, 20),
(3, 2, 5, 10),
(4, 2, 6, 40),
(5, 3, 5, 2),
(6, 4, 5, 3),
(7, 4, 6, 3),
(8, 5, 9, 50),
(9, 6, 9, 10),
(10, 6, 5, 5),
(11, 7, 9, 10);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `permiso`
--

CREATE TABLE `permiso` (
  `id_permiso` int(11) NOT NULL,
  `descripcion` varchar(100) DEFAULT NULL,
  `estado` varchar(45) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Volcado de datos para la tabla `permiso`
--

INSERT INTO `permiso` (`id_permiso`, `descripcion`, `estado`) VALUES
(1, 'Administrado de sistemas', 'ACTIVO'),
(2, 'Encargado de deposito', 'ACTIVO'),
(3, 'Cajero', 'ACTIVO'),
(4, 'Recepcionista', 'ACTIVO'),
(5, 'Supervisor de ventas', 'ACTIVO'),
(6, 'Encargado de servicio', 'ACTIVO'),
(7, 'Encargado de compras', 'ACTIVO');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `persona`
--

CREATE TABLE `persona` (
  `id_persona` int(11) NOT NULL,
  `fecha_creacion` date NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `apellido` varchar(100) NOT NULL,
  `direccion` varchar(100) NOT NULL,
  `cedula_ruc` varchar(50) NOT NULL,
  `telefono` varchar(20) NOT NULL,
  `estado` varchar(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Volcado de datos para la tabla `persona`
--

INSERT INTO `persona` (`id_persona`, `fecha_creacion`, `nombre`, `apellido`, `direccion`, `cedula_ruc`, `telefono`, `estado`) VALUES
(1, '2026-01-10', 'Juan', 'Pérez', 'Av. Mariscal López 123', '1234567-8', '0981-123456', 'ACTIVO'),
(2, '2026-01-11', 'María', 'González', 'Barrio Centro, Calle Palma', '2345678-9', '0972-456789', 'ACTIVO'),
(3, '2026-01-12', 'Carlos', 'Fernández', 'Ruta 2 Km 25', '3456789-0', '0991-789456', 'ACTIVO'),
(4, '2026-01-13', 'Ana', 'Martínez', 'San Lorenzo, Barrio Villa Amelia', '4567890-1', '0985-321654', 'ACTIVO'),
(5, '2026-01-14', 'Luis', 'Benítez', 'Itauguá, Barrio San Roque', '5678901-2', '0971-654987', 'ACTIVO'),
(6, '2026-01-18', 'Carlos', 'Castro', '', '5874587', '0985458788', 'ACTIVO');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `plan_pago_cabecera`
--

CREATE TABLE `plan_pago_cabecera` (
  `id_plan` int(11) NOT NULL,
  `id_factura_cabecera` int(11) NOT NULL,
  `total` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `plan_pago_detalle`
--

CREATE TABLE `plan_pago_detalle` (
  `id_plan_detalle` int(11) NOT NULL,
  `id_plan` int(11) NOT NULL,
  `nro_cuota` int(11) NOT NULL,
  `fecha_vencimiento` date NOT NULL,
  `monto_cuota` int(11) NOT NULL,
  `estado` varchar(20) DEFAULT 'PENDIENTE'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `presupuesto_compra_cabecera`
--

CREATE TABLE `presupuesto_compra_cabecera` (
  `id_presupuesto_cabecera` int(11) NOT NULL,
  `id_pedido_compra_cabecera` int(11) DEFAULT 0,
  `fecha` date DEFAULT NULL,
  `descripcion` varchar(255) DEFAULT NULL,
  `id_proveedor` int(11) NOT NULL,
  `id_deposito` int(11) NOT NULL,
  `total` int(11) NOT NULL,
  `id_usuario` int(11) NOT NULL,
  `estado` varchar(45) DEFAULT NULL,
  `fecha_vencimiento` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Volcado de datos para la tabla `presupuesto_compra_cabecera`
--

INSERT INTO `presupuesto_compra_cabecera` (`id_presupuesto_cabecera`, `id_pedido_compra_cabecera`, `fecha`, `descripcion`, `id_proveedor`, `id_deposito`, `total`, `id_usuario`, `estado`, `fecha_vencimiento`) VALUES
(1, 1, '2025-11-25', 'Depósito: Deposito central', 1, 1, 400000, 1, 'UTILIZADO', NULL),
(2, 0, '2025-12-03', 'algo', 1, 1, 300000, 1, 'UTILIZADO', '2025-12-03'),
(3, 4, '2025-12-14', 'Depósito: Deposito central', 1, 1, 186000, 1, 'UTILIZADO', '2025-12-14'),
(4, 7, '2026-01-10', 'Depósito: Deposito central', 1, 1, 500000, 1, 'UTILIZADO', '2026-01-10');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `presupuesto_compra_detalle`
--

CREATE TABLE `presupuesto_compra_detalle` (
  `id_detalle` int(11) NOT NULL,
  `id_presupuesto` int(11) NOT NULL,
  `id_producto` int(11) NOT NULL,
  `cantidad` int(11) DEFAULT NULL,
  `precio` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Volcado de datos para la tabla `presupuesto_compra_detalle`
--

INSERT INTO `presupuesto_compra_detalle` (`id_detalle`, `id_presupuesto`, `id_producto`, `cantidad`, `precio`) VALUES
(1, 1, 5, 20, 20000),
(2, 2, 5, 6, 50000),
(3, 3, 5, 3, 50000),
(4, 3, 6, 3, 12000),
(5, 4, 9, 10, 50000);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `presupuesto_servicio`
--

CREATE TABLE `presupuesto_servicio` (
  `id_presupuesto_servicio` int(11) NOT NULL,
  `id_diagnostico` int(11) NOT NULL,
  `condicion` varchar(30) NOT NULL,
  `fecha` date NOT NULL,
  `fecha_venci` date NOT NULL,
  `total_estimado` int(11) NOT NULL,
  `estado` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Volcado de datos para la tabla `presupuesto_servicio`
--

INSERT INTO `presupuesto_servicio` (`id_presupuesto_servicio`, `id_diagnostico`, `condicion`, `fecha`, `fecha_venci`, `total_estimado`, `estado`) VALUES
(1, 1, 'CONTADO', '2026-01-18', '2026-01-25', 65000, 'UTILIZADO'),
(2, 2, 'CONTADO', '2026-01-18', '2026-01-25', 100000, 'ACTIVO');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `proveedor`
--

CREATE TABLE `proveedor` (
  `id_proveedor` int(11) NOT NULL,
  `nombre_proveedor` varchar(100) DEFAULT NULL,
  `ruc` varchar(45) DEFAULT NULL,
  `direccion` varchar(100) DEFAULT NULL,
  `telefono` varchar(45) DEFAULT NULL,
  `estado` varchar(45) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Volcado de datos para la tabla `proveedor`
--

INSERT INTO `proveedor` (`id_proveedor`, `nombre_proveedor`, `ruc`, `direccion`, `telefono`, `estado`) VALUES
(1, 'PROVEEDOR1', '595959-8', NULL, '09595959', 'ACTIVO');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `recaudaciones_depositar`
--

CREATE TABLE `recaudaciones_depositar` (
  `id_recaudacion` int(11) NOT NULL,
  `fecha` date NOT NULL,
  `monto` decimal(15,2) NOT NULL,
  `referencia` varchar(100) DEFAULT NULL,
  `estado` enum('PENDIENTE','DEPOSITADO','ANULADO') DEFAULT 'PENDIENTE',
  `id_apertura_cierre` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `recaudaciones_depositar`
--

INSERT INTO `recaudaciones_depositar` (`id_recaudacion`, `fecha`, `monto`, `referencia`, `estado`, `id_apertura_cierre`, `created_at`) VALUES
(1, '2026-01-29', '45000.00', '123123', 'PENDIENTE', 1, '2026-01-29 20:09:01'),
(2, '2026-01-29', '45000.00', '1111', 'PENDIENTE', 2, '2026-01-30 00:36:53'),
(3, '2026-01-29', '1000000.00', 'ffghf', 'PENDIENTE', 2, '2026-01-30 01:15:27');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `recepcion_equipo`
--

CREATE TABLE `recepcion_equipo` (
  `id_recepcion` int(11) NOT NULL,
  `id_cliente` int(11) NOT NULL,
  `id_equipo` int(11) NOT NULL,
  `fecha_recepcion` date NOT NULL,
  `observacion` varchar(150) NOT NULL,
  `id_usuario` int(11) NOT NULL,
  `id_sucursal` int(11) NOT NULL,
  `estado` varchar(20) DEFAULT 'ACTIVO'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Volcado de datos para la tabla `recepcion_equipo`
--

INSERT INTO `recepcion_equipo` (`id_recepcion`, `id_cliente`, `id_equipo`, `fecha_recepcion`, `observacion`, `id_usuario`, `id_sucursal`, `estado`) VALUES
(1, 4, 14, '2026-01-18', 'Deja para observacion', 1, 1, 'UTILIZADO'),
(2, 6, 11, '2026-01-18', 'observar', 1, 1, 'UTILIZADO');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `reclamo`
--

CREATE TABLE `reclamo` (
  `id_reclamo` int(11) NOT NULL,
  `id_servicio_terminado` int(11) NOT NULL,
  `fecha_reclamo` date NOT NULL,
  `descripcion` varchar(100) NOT NULL,
  `id_usuario` int(11) NOT NULL,
  `estado` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Volcado de datos para la tabla `reclamo`
--

INSERT INTO `reclamo` (`id_reclamo`, `id_servicio_terminado`, `fecha_reclamo`, `descripcion`, `id_usuario`, `estado`) VALUES
(1, 1, '2026-01-18', 'arerer', 1, 'ACTIVO');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `remision_compra_cabecera`
--

CREATE TABLE `remision_compra_cabecera` (
  `id_remision` int(11) NOT NULL,
  `id_compra` int(11) NOT NULL,
  `fecha_remision` date NOT NULL DEFAULT curdate(),
  `nro_remision` varchar(30) NOT NULL,
  `estado` enum('ACTIVO','ANULADO') NOT NULL DEFAULT 'ACTIVO'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Volcado de datos para la tabla `remision_compra_cabecera`
--

INSERT INTO `remision_compra_cabecera` (`id_remision`, `id_compra`, `fecha_remision`, `nro_remision`, `estado`) VALUES
(1, 1, '2025-11-25', '2', 'ACTIVO'),
(2, 14, '2025-12-14', '58484', 'ACTIVO');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `remision_compra_detalle`
--

CREATE TABLE `remision_compra_detalle` (
  `id_remision_detalle` int(11) NOT NULL,
  `id_remision` int(11) NOT NULL,
  `id_producto` int(11) NOT NULL,
  `cantidad` int(11) NOT NULL,
  `cantidad_recibida` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `remision_compra_detalle`
--

INSERT INTO `remision_compra_detalle` (`id_remision_detalle`, `id_remision`, `id_producto`, `cantidad`, `cantidad_recibida`) VALUES
(1, 1, 5, 20, 20),
(2, 2, 5, 6, 6);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `reparacion`
--

CREATE TABLE `reparacion` (
  `id_reparacion` int(11) NOT NULL,
  `descripcion` varchar(200) NOT NULL,
  `costo` int(11) NOT NULL,
  `id_tipo_reparacion` int(11) NOT NULL,
  `estado` varchar(20) DEFAULT 'ACTIVO'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Volcado de datos para la tabla `reparacion`
--

INSERT INTO `reparacion` (`id_reparacion`, `descripcion`, `costo`, `id_tipo_reparacion`, `estado`) VALUES
(1, 'Reparacion 1', 5000, 1, 'ACTIVO'),
(2, 'Reparacion 2', 60000, 1, 'ACTIVO'),
(3, 'Cambio de pantalla', 350000, 1, 'ACTIVO'),
(4, 'Cambio de batería', 180000, 1, 'ACTIVO'),
(5, 'Cambio de conector de carga', 200000, 1, 'ACTIVO'),
(6, 'Reparación de micrófono', 150000, 1, 'ACTIVO'),
(7, 'Actualización de software', 100000, 2, 'ACTIVO'),
(8, 'Formateo e instalación de sistema operativo', 200000, 2, 'ACTIVO'),
(9, 'Cambio de disco HDD a SSD', 450000, 3, 'ACTIVO'),
(10, 'Limpieza interna y mantenimiento', 150000, 3, 'ACTIVO'),
(11, 'Reparación de teclado', 300000, 3, 'ACTIVO'),
(12, 'Cambio de pantalla notebook', 600000, 3, 'ACTIVO');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `repuesto`
--

CREATE TABLE `repuesto` (
  `id_repuesto` int(11) NOT NULL,
  `nombre_repuesto` varchar(100) DEFAULT NULL,
  `precio` int(11) DEFAULT NULL,
  `estado` varchar(45) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `rol`
--

CREATE TABLE `rol` (
  `id_rol` int(11) NOT NULL,
  `descripcion` varchar(50) NOT NULL,
  `estado` varchar(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Volcado de datos para la tabla `rol`
--

INSERT INTO `rol` (`id_rol`, `descripcion`, `estado`) VALUES
(1, 'Encargado de servicio', 'ACTIVO');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `servicio_cabecera`
--

CREATE TABLE `servicio_cabecera` (
  `id_servicio` int(11) NOT NULL,
  `id_presupuesto` int(11) NOT NULL,
  `id_tecnico` int(11) DEFAULT NULL,
  `fecha_inicio` date NOT NULL,
  `fecha_fin` date DEFAULT NULL,
  `estado` varchar(20) NOT NULL DEFAULT 'En Proceso',
  `observaciones` text DEFAULT NULL,
  `total_general` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `servicio_detalle`
--

CREATE TABLE `servicio_detalle` (
  `id_detalle_srv` int(11) NOT NULL,
  `id_servicio` int(11) NOT NULL,
  `tarea` varchar(100) NOT NULL,
  `horas_trabajadas` int(11) NOT NULL DEFAULT 0,
  `observaciones` text DEFAULT NULL,
  `precio_unitario` decimal(10,2) DEFAULT NULL,
  `cantidad` int(11) DEFAULT 1,
  `subtotal` decimal(10,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `servicio_terminado`
--

CREATE TABLE `servicio_terminado` (
  `id_servicio_terminado` int(11) NOT NULL,
  `id_orden_servicio` int(11) NOT NULL,
  `fecha_terminado` date NOT NULL,
  `observaciones` varchar(100) NOT NULL,
  `total` int(11) NOT NULL,
  `estado` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Volcado de datos para la tabla `servicio_terminado`
--

INSERT INTO `servicio_terminado` (`id_servicio_terminado`, `id_orden_servicio`, `fecha_terminado`, `observaciones`, `total`, `estado`) VALUES
(1, 1, '2026-01-18', 'asd', 65000, 'ENTREGADO');

--
-- Disparadores `servicio_terminado`
--
DELIMITER $$
CREATE TRIGGER `after_insert_servicio_terminado` AFTER INSERT ON `servicio_terminado` FOR EACH ROW BEGIN
    -- Restar insumos utilizados del stock
    UPDATE stock s
    INNER JOIN detalle_insumos_utilizados diu ON diu.id_articulo = s.id_articulo AND diu.id_deposito = s.id_deposito
    INNER JOIN insumos_utilizado iu ON iu.id_insumos_utilizado = diu.id_insumos_utilizados
    SET s.cantidad = s.cantidad - diu.cantidad
    WHERE iu.id_orden_servicio = NEW.id_orden_servicio AND iu.estado = 'ACTIVO';
END
$$
DELIMITER ;
DELIMITER $$
CREATE TRIGGER `after_update_servicio_terminado` AFTER UPDATE ON `servicio_terminado` FOR EACH ROW BEGIN
    IF NEW.estado = 'ANULADO' AND OLD.estado != 'ANULADO' THEN
        -- Sumar de vuelta los insumos utilizados al stock
        UPDATE stock s
        INNER JOIN detalle_insumos_utilizados diu ON diu.id_articulo = s.id_articulo AND diu.id_deposito = s.id_deposito
        INNER JOIN insumos_utilizado iu ON iu.id_insumos_utilizado = diu.id_insumos_utilizados
        SET s.cantidad = s.cantidad + diu.cantidad
        WHERE iu.id_orden_servicio = NEW.id_orden_servicio AND iu.estado = 'ACTIVO';
    END IF;
END
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `stock`
--

CREATE TABLE `stock` (
  `id_stock` int(11) NOT NULL,
  `id_articulo` int(11) NOT NULL,
  `id_deposito` int(11) NOT NULL,
  `cantidad` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `stock`
--

INSERT INTO `stock` (`id_stock`, `id_articulo`, `id_deposito`, `cantidad`) VALUES
(1, 5, 2, 0),
(2, 5, 3, 0),
(3, 5, 1, 0),
(4, 6, 1, -69),
(5, 6, 2, 0),
(6, 6, 3, 0),
(16, 10, 1, 11),
(17, 10, 2, 0),
(18, 10, 3, -2),
(19, 11, 2, 0),
(20, 11, 3, -1),
(21, 11, 1, -55);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `sucursales`
--

CREATE TABLE `sucursales` (
  `id_sucursal` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `estado` varchar(20) DEFAULT 'ACTIVO',
  `fecha_creacion` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Volcado de datos para la tabla `sucursales`
--

INSERT INTO `sucursales` (`id_sucursal`, `nombre`, `estado`, `fecha_creacion`) VALUES
(1, 'Sucursal Central', 'ACTIVO', '2025-11-09 19:23:09'),
(2, 'Sucursal Norte', 'ACTIVO', '2025-11-09 19:23:09'),
(3, 'Sucursal Sur', 'ACTIVO', '2025-11-09 19:23:09'),
(4, 'Sucursal Este', 'ACTIVO', '2025-11-09 19:23:09'),
(5, 'Sucursal Oeste', 'ACTIVO', '2025-11-09 19:23:09'),
(6, 'Sucursal Central', 'ACTIVO', '2025-11-09 19:25:11'),
(7, 'Sucursal Norte', 'ACTIVO', '2025-11-09 19:25:11'),
(8, 'Sucursal Sur', 'ACTIVO', '2025-11-09 19:25:11'),
(9, 'Sucursal Este', 'ACTIVO', '2025-11-09 19:25:11'),
(10, 'Sucursal Oeste', 'ACTIVO', '2025-11-09 19:25:11');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tecnico`
--

CREATE TABLE `tecnico` (
  `id_tecnico` int(11) NOT NULL,
  `nombre_tecnico` varchar(100) DEFAULT NULL,
  `cedula` varchar(45) DEFAULT NULL,
  `telefono` varchar(45) DEFAULT NULL,
  `estado` varchar(45) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `timbrado`
--

CREATE TABLE `timbrado` (
  `id_timbrado` int(11) NOT NULL,
  `nro_timbrado` int(11) DEFAULT 0,
  `nro_sucursal` varchar(3) DEFAULT NULL COMMENT '001,002,003',
  `nro_expedicion` varchar(3) DEFAULT NULL COMMENT '001,002,003',
  `nro_inicio` int(11) DEFAULT NULL,
  `nro_fin` int(11) DEFAULT NULL,
  `nro_actual` int(11) DEFAULT NULL,
  `fecha_emision` date DEFAULT NULL,
  `fecha_vencimiento` date DEFAULT NULL,
  `estado` varchar(50) DEFAULT NULL COMMENT 'ACTIVO, PENDIENTE, BAJA',
  `id_usuario` int(11) DEFAULT NULL,
  `tipo` varchar(50) DEFAULT NULL COMMENT 'FACTURA, NOTA CREDITO, NOTA DEBITO, REMISION'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `timbrado`
--

INSERT INTO `timbrado` (`id_timbrado`, `nro_timbrado`, `nro_sucursal`, `nro_expedicion`, `nro_inicio`, `nro_fin`, `nro_actual`, `fecha_emision`, `fecha_vencimiento`, `estado`, `id_usuario`, `tipo`) VALUES
(1, 12345678, '001', '002', 1, 1000, 19, '2026-01-27', '2026-07-10', 'ACTIVO', 1, 'FACTURA'),
(2, 1234563, '001', '002', 1, 1000, 1, '2026-01-29', '2026-08-01', 'ACTIVO', 1, 'NOTA CREDITO'),
(3, 12345653, '001', '002', 1, 10000, 1, '2026-01-29', '2026-05-02', 'ACTIVO', 1, 'NOTA DEBITO');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tipo_ajuste`
--

CREATE TABLE `tipo_ajuste` (
  `id_tipo_ajuste` int(11) NOT NULL,
  `descripcion` varchar(100) NOT NULL,
  `estado` enum('ACTIVO','INACTIVO') DEFAULT 'ACTIVO'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Volcado de datos para la tabla `tipo_ajuste`
--

INSERT INTO `tipo_ajuste` (`id_tipo_ajuste`, `descripcion`, `estado`) VALUES
(1, 'ENTRADA', 'ACTIVO'),
(2, 'SALIDA', 'ACTIVO');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tipo_pago`
--

CREATE TABLE `tipo_pago` (
  `id_tipo_pago` int(11) NOT NULL,
  `descripcion` varchar(100) DEFAULT NULL,
  `estado` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `tipo_pago`
--

INSERT INTO `tipo_pago` (`id_tipo_pago`, `descripcion`, `estado`) VALUES
(1, 'Efectivo', 'ACTIVO'),
(2, 'Tarjeta de Débito', 'ACTIVO'),
(3, 'Tarjeta de Crédito', 'ACTIVO'),
(4, 'Transferencia Bancaria', 'ACTIVO'),
(5, 'Billetera Electrónica', 'ACTIVO'),
(6, 'Cheque', 'ACTIVO'),
(7, 'Crédito Cliente', 'ACTIVO'),
(8, 'Pago Mixto', 'ACTIVO'),
(9, 'Depósito Bancario', 'ACTIVO'),
(10, 'Giro', 'ACTIVO'),
(11, 'Vale', 'ACTIVO'),
(12, 'Otro', 'ACTIVO');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tipo_reparacion`
--

CREATE TABLE `tipo_reparacion` (
  `id_tipo_reparacion` int(11) NOT NULL,
  `descripcion` varchar(50) NOT NULL,
  `estado` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Volcado de datos para la tabla `tipo_reparacion`
--

INSERT INTO `tipo_reparacion` (`id_tipo_reparacion`, `descripcion`, `estado`) VALUES
(1, 'Reparacion de celular', 1),
(2, 'Reparación de Hardware', 1),
(3, 'Reparación de Software', 1),
(4, 'Mantenimiento Preventivo', 1),
(5, 'Actualización de Firmware', 1),
(6, 'Reemplazo de Componentes', 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `unidad`
--

CREATE TABLE `unidad` (
  `id_unidad` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `estado` varchar(50) NOT NULL DEFAULT 'ACTIVO'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `unidad`
--

INSERT INTO `unidad` (`id_unidad`, `nombre`, `estado`) VALUES
(1, 'Unidad', 'ACTIVO'),
(2, 'Caja', 'ACTIVO'),
(3, 'Paquete', 'ACTIVO'),
(4, 'Kilogramo', 'ACTIVO');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuario`
--

CREATE TABLE `usuario` (
  `id_usuario` int(11) NOT NULL,
  `usuario` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `id_cargo` int(11) NOT NULL,
  `id_permiso` int(11) NOT NULL,
  `id_sucursal` int(11) DEFAULT NULL,
  `intentos` int(11) NOT NULL DEFAULT 0,
  `limite_intentos` int(11) NOT NULL DEFAULT 3,
  `estado` varchar(30) DEFAULT 'ACTIVO'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Volcado de datos para la tabla `usuario`
--

INSERT INTO `usuario` (`id_usuario`, `usuario`, `password`, `id_cargo`, `id_permiso`, `id_sucursal`, `intentos`, `limite_intentos`, `estado`) VALUES
(1, 'admin', '202cb962ac59075b964b07152d234b70', 1, 1, 1, 0, 3, 'ACTIVO'),
(2, 'jeferzon', '202cb962ac59075b964b07152d234b70', 2, 2, 1, 0, 3, 'ACTIVO'),
(4, 'cajero', '202cb962ac59075b964b07152d234b70', 2, 3, 1, 0, 3, 'ACTIVO'),
(5, 'recepcion', '202cb962ac59075b964b07152d234b70', 2, 4, 1, 0, 3, 'ACTIVO'),
(6, 'ventas', '202cb962ac59075b964b07152d234b70', 2, 5, 1, 0, 3, 'ACTIVO'),
(7, 'servicio', '202cb962ac59075b964b07152d234b70', 2, 6, 1, 0, 3, 'ACTIVO'),
(8, 'compras', '202cb962ac59075b964b07152d234b70', 2, 7, 1, 0, 3, 'ACTIVO'),
(9, 'nuevo', '202cb962ac59075b964b07152d234b70', 1, 3, 2, 0, 3, 'ACTIVO');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `ajuste_stock_cabecera`
--
ALTER TABLE `ajuste_stock_cabecera`
  ADD PRIMARY KEY (`id_ajuste_cabecera`),
  ADD KEY `fk_ajuste_cabecera_deposito` (`id_deposito`),
  ADD KEY `fk_ajuste_cabecera_usuario` (`id_usuario`),
  ADD KEY `fk_ajuste_cabecera_tipo` (`id_tipo_ajuste`);

--
-- Indices de la tabla `ajuste_stock_detalle`
--
ALTER TABLE `ajuste_stock_detalle`
  ADD PRIMARY KEY (`id_detalle`),
  ADD KEY `fk_detalle_cabecera` (`id_ajuste_cabecera`),
  ADD KEY `fk_detalle_producto` (`id_producto`);

--
-- Indices de la tabla `arqueo_caja`
--
ALTER TABLE `arqueo_caja`
  ADD PRIMARY KEY (`id_arqueo`),
  ADD KEY `fk_arqueo_caja` (`id_apertura_cierre`);

--
-- Indices de la tabla `arqueo_caja_denominacion`
--
ALTER TABLE `arqueo_caja_denominacion`
  ADD PRIMARY KEY (`id_arqueo_denominacion`),
  ADD UNIQUE KEY `uk_arqueo_den` (`id_arqueo`,`id_denominacion`),
  ADD KEY `idx_arqueo_den_arqueo` (`id_arqueo`),
  ADD KEY `idx_arqueo_den_denom` (`id_denominacion`);

--
-- Indices de la tabla `articulo`
--
ALTER TABLE `articulo`
  ADD PRIMARY KEY (`id_articulo`),
  ADD KEY `fk_producto_tipo_producto` (`estado`),
  ADD KEY `id_marca` (`id_marca`),
  ADD KEY `id_modelo` (`id_modelo`),
  ADD KEY `id_categoria` (`id_categoria`),
  ADD KEY `id_unidad` (`id_unidad`);

--
-- Indices de la tabla `auditoria`
--
ALTER TABLE `auditoria`
  ADD PRIMARY KEY (`id_auditoria`);

--
-- Indices de la tabla `bancos`
--
ALTER TABLE `bancos`
  ADD PRIMARY KEY (`id_banco`);

--
-- Indices de la tabla `caja`
--
ALTER TABLE `caja`
  ADD PRIMARY KEY (`id_caja`) USING BTREE,
  ADD KEY `FK__sucursales` (`id_sucursal`) USING BTREE;

--
-- Indices de la tabla `caja_apertura_cierre`
--
ALTER TABLE `caja_apertura_cierre`
  ADD PRIMARY KEY (`id_apertura_cierre`);

--
-- Indices de la tabla `caja_denominacion`
--
ALTER TABLE `caja_denominacion`
  ADD PRIMARY KEY (`id_denominacion`),
  ADD UNIQUE KEY `uk_denominacion_valor_tipo` (`valor`,`tipo`);

--
-- Indices de la tabla `cargo`
--
ALTER TABLE `cargo`
  ADD PRIMARY KEY (`id_cargo`);

--
-- Indices de la tabla `categoria`
--
ALTER TABLE `categoria`
  ADD PRIMARY KEY (`id_categoria`);

--
-- Indices de la tabla `cliente`
--
ALTER TABLE `cliente`
  ADD PRIMARY KEY (`id_cliente`);

--
-- Indices de la tabla `cliente_equipo`
--
ALTER TABLE `cliente_equipo`
  ADD PRIMARY KEY (`id_cliente_equipo`);

--
-- Indices de la tabla `cobranzas`
--
ALTER TABLE `cobranzas`
  ADD PRIMARY KEY (`id_cobranza`),
  ADD KEY `fk_cobranza_caja` (`id_apertura_cierre`),
  ADD KEY `fk_cobranza_factura_cabecera` (`id_factura`);

--
-- Indices de la tabla `compra_cabecera`
--
ALTER TABLE `compra_cabecera`
  ADD PRIMARY KEY (`id_compra`);

--
-- Indices de la tabla `compra_detalle`
--
ALTER TABLE `compra_detalle`
  ADD PRIMARY KEY (`id_detalle`);

--
-- Indices de la tabla `cuenta_pagar_cabecera`
--
ALTER TABLE `cuenta_pagar_cabecera`
  ADD PRIMARY KEY (`id_cuenta_pagar`),
  ADD KEY `id_compra` (`id_compra`),
  ADD KEY `id_proveedor` (`id_proveedor`);

--
-- Indices de la tabla `cuenta_pagar_detalle`
--
ALTER TABLE `cuenta_pagar_detalle`
  ADD PRIMARY KEY (`id_detalle`),
  ADD KEY `id_cuenta_pagar` (`id_cuenta_pagar`);

--
-- Indices de la tabla `cuenta_recibir_cabecera`
--
ALTER TABLE `cuenta_recibir_cabecera`
  ADD PRIMARY KEY (`id_cuenta_recibir`),
  ADD KEY `id_factura_cabecera` (`id_factura_cabecera`);

--
-- Indices de la tabla `cuenta_recibir_detalle`
--
ALTER TABLE `cuenta_recibir_detalle`
  ADD PRIMARY KEY (`id_cuenta_recibir_detalle`),
  ADD KEY `id_cuenta_recibir` (`id_cuenta_recibir`);

--
-- Indices de la tabla `deposito`
--
ALTER TABLE `deposito`
  ADD PRIMARY KEY (`id_deposito`),
  ADD KEY `id_sucursal` (`id_sucursal`);

--
-- Indices de la tabla `detalle_diagnostico`
--
ALTER TABLE `detalle_diagnostico`
  ADD PRIMARY KEY (`id_detalle_diagnostico`);

--
-- Indices de la tabla `detalle_insumos_utilizados`
--
ALTER TABLE `detalle_insumos_utilizados`
  ADD PRIMARY KEY (`id_detalle_insumos_utilizados`);

--
-- Indices de la tabla `detalle_orden_servicio`
--
ALTER TABLE `detalle_orden_servicio`
  ADD PRIMARY KEY (`id_detalle_orden_servicio`);

--
-- Indices de la tabla `detalle_presupuesto_servicio`
--
ALTER TABLE `detalle_presupuesto_servicio`
  ADD PRIMARY KEY (`id_detalle_presupuesto_servicio`);

--
-- Indices de la tabla `detalle_recepcion`
--
ALTER TABLE `detalle_recepcion`
  ADD PRIMARY KEY (`id_detalle_recepcion`);

--
-- Indices de la tabla `detalle_reclamos`
--
ALTER TABLE `detalle_reclamos`
  ADD PRIMARY KEY (`id_detalle_reclamo`);

--
-- Indices de la tabla `detalle_servicio_terminado`
--
ALTER TABLE `detalle_servicio_terminado`
  ADD PRIMARY KEY (`id_detalle_servicio_terminado`);

--
-- Indices de la tabla `diagnostico`
--
ALTER TABLE `diagnostico`
  ADD PRIMARY KEY (`id_diagnostico`);

--
-- Indices de la tabla `empleado`
--
ALTER TABLE `empleado`
  ADD PRIMARY KEY (`id_empleado`);

--
-- Indices de la tabla `entrega_equipo`
--
ALTER TABLE `entrega_equipo`
  ADD PRIMARY KEY (`id_entrega_equipo`);

--
-- Indices de la tabla `equipo`
--
ALTER TABLE `equipo`
  ADD PRIMARY KEY (`id_equipo`),
  ADD KEY `fk_equipo_marca` (`id_marca`),
  ADD KEY `fk_equipo_modelo` (`id_modelo`);

--
-- Indices de la tabla `factura_cabecera`
--
ALTER TABLE `factura_cabecera`
  ADD PRIMARY KEY (`id_factura_cabecera`),
  ADD KEY `fk_factura_cabecera_cliente` (`id_cliente`),
  ADD KEY `id_deposito` (`id_deposito`),
  ADD KEY `FK_factura_cabecera_pedido_cliente` (`id_pedido`);

--
-- Indices de la tabla `factura_detalle`
--
ALTER TABLE `factura_detalle`
  ADD PRIMARY KEY (`id_factura_detalle`),
  ADD KEY `fk_factura_detalle_cabecera` (`id_factura_cabecera`),
  ADD KEY `fk_factura_detalle_producto` (`id_producto`);

--
-- Indices de la tabla `insumos_utilizado`
--
ALTER TABLE `insumos_utilizado`
  ADD PRIMARY KEY (`id_insumos_utilizado`);

--
-- Indices de la tabla `libro_compra`
--
ALTER TABLE `libro_compra`
  ADD PRIMARY KEY (`id_libro_compra`);

--
-- Indices de la tabla `libro_venta`
--
ALTER TABLE `libro_venta`
  ADD PRIMARY KEY (`id_libro_venta`),
  ADD KEY `id_factura_cabecera` (`id_factura_cabecera`);

--
-- Indices de la tabla `marca`
--
ALTER TABLE `marca`
  ADD PRIMARY KEY (`id_marca`);

--
-- Indices de la tabla `modelo`
--
ALTER TABLE `modelo`
  ADD PRIMARY KEY (`id_modelo`);

--
-- Indices de la tabla `nota_compra_cabecera`
--
ALTER TABLE `nota_compra_cabecera`
  ADD PRIMARY KEY (`id_nota_compra`);

--
-- Indices de la tabla `nota_compra_detalle`
--
ALTER TABLE `nota_compra_detalle`
  ADD PRIMARY KEY (`id_detalle_nota`);

--
-- Indices de la tabla `nota_venta_cabecera`
--
ALTER TABLE `nota_venta_cabecera`
  ADD PRIMARY KEY (`id_nota_venta`),
  ADD KEY `idx_nota_venta_factura` (`id_factura_cabecera`),
  ADD KEY `idx_nota_venta_deposito` (`id_deposito`);

--
-- Indices de la tabla `nota_venta_detalle`
--
ALTER TABLE `nota_venta_detalle`
  ADD PRIMARY KEY (`id_detalle_nota_venta`),
  ADD KEY `idx_nota_venta_detalle_cab` (`id_nota_venta`),
  ADD KEY `idx_nota_venta_detalle_producto` (`id_producto`);

--
-- Indices de la tabla `orden_compra_cabecera`
--
ALTER TABLE `orden_compra_cabecera`
  ADD PRIMARY KEY (`id_orden`),
  ADD KEY `id_deposito` (`id_deposito`);

--
-- Indices de la tabla `orden_compra_detalle`
--
ALTER TABLE `orden_compra_detalle`
  ADD PRIMARY KEY (`id_detalle_orden`);

--
-- Indices de la tabla `orden_servicio`
--
ALTER TABLE `orden_servicio`
  ADD PRIMARY KEY (`id_orden_servicio`);

--
-- Indices de la tabla `pedido_cliente`
--
ALTER TABLE `pedido_cliente`
  ADD PRIMARY KEY (`id_pedido`);

--
-- Indices de la tabla `pedido_cliente_detalle`
--
ALTER TABLE `pedido_cliente_detalle`
  ADD PRIMARY KEY (`id_detalle`),
  ADD KEY `fk_pedido_detalle` (`id_pedido`),
  ADD KEY `FK_pedido_cliente_detalle_articulo` (`id_articulo`);

--
-- Indices de la tabla `pedido_compra_cabecera`
--
ALTER TABLE `pedido_compra_cabecera`
  ADD PRIMARY KEY (`id_pedido_compra`),
  ADD KEY `fk_pedido_proveedor_cabecera_proveedor` (`id_proveedor`),
  ADD KEY `id_deposito` (`id_deposito`);

--
-- Indices de la tabla `pedido_compra_detalle`
--
ALTER TABLE `pedido_compra_detalle`
  ADD PRIMARY KEY (`id_detalle`),
  ADD KEY `fk_pedido_proveedor_detalle_cabecera` (`id_pedido_compra`),
  ADD KEY `fk_pedido_proveedor_detalle_producto` (`id_producto`);

--
-- Indices de la tabla `permiso`
--
ALTER TABLE `permiso`
  ADD PRIMARY KEY (`id_permiso`);

--
-- Indices de la tabla `persona`
--
ALTER TABLE `persona`
  ADD PRIMARY KEY (`id_persona`);

--
-- Indices de la tabla `plan_pago_cabecera`
--
ALTER TABLE `plan_pago_cabecera`
  ADD PRIMARY KEY (`id_plan`),
  ADD KEY `fk_plan_factura` (`id_factura_cabecera`);

--
-- Indices de la tabla `plan_pago_detalle`
--
ALTER TABLE `plan_pago_detalle`
  ADD PRIMARY KEY (`id_plan_detalle`),
  ADD KEY `fk_plan_detalle_cabecera` (`id_plan`);

--
-- Indices de la tabla `presupuesto_compra_cabecera`
--
ALTER TABLE `presupuesto_compra_cabecera`
  ADD PRIMARY KEY (`id_presupuesto_cabecera`),
  ADD KEY `id_deposito` (`id_deposito`);

--
-- Indices de la tabla `presupuesto_compra_detalle`
--
ALTER TABLE `presupuesto_compra_detalle`
  ADD PRIMARY KEY (`id_detalle`),
  ADD KEY `fk_detalle_presupuesto1` (`id_presupuesto`),
  ADD KEY `fk_detalle_producto1` (`id_producto`);

--
-- Indices de la tabla `presupuesto_servicio`
--
ALTER TABLE `presupuesto_servicio`
  ADD PRIMARY KEY (`id_presupuesto_servicio`);

--
-- Indices de la tabla `proveedor`
--
ALTER TABLE `proveedor`
  ADD PRIMARY KEY (`id_proveedor`);

--
-- Indices de la tabla `recaudaciones_depositar`
--
ALTER TABLE `recaudaciones_depositar`
  ADD PRIMARY KEY (`id_recaudacion`),
  ADD KEY `fk_recaudacion_caja` (`id_apertura_cierre`);

--
-- Indices de la tabla `recepcion_equipo`
--
ALTER TABLE `recepcion_equipo`
  ADD PRIMARY KEY (`id_recepcion`);

--
-- Indices de la tabla `reclamo`
--
ALTER TABLE `reclamo`
  ADD PRIMARY KEY (`id_reclamo`);

--
-- Indices de la tabla `remision_compra_cabecera`
--
ALTER TABLE `remision_compra_cabecera`
  ADD PRIMARY KEY (`id_remision`);

--
-- Indices de la tabla `remision_compra_detalle`
--
ALTER TABLE `remision_compra_detalle`
  ADD PRIMARY KEY (`id_remision_detalle`);

--
-- Indices de la tabla `reparacion`
--
ALTER TABLE `reparacion`
  ADD PRIMARY KEY (`id_reparacion`);

--
-- Indices de la tabla `repuesto`
--
ALTER TABLE `repuesto`
  ADD PRIMARY KEY (`id_repuesto`);

--
-- Indices de la tabla `rol`
--
ALTER TABLE `rol`
  ADD PRIMARY KEY (`id_rol`);

--
-- Indices de la tabla `servicio_cabecera`
--
ALTER TABLE `servicio_cabecera`
  ADD PRIMARY KEY (`id_servicio`),
  ADD KEY `fk_srv_presu` (`id_presupuesto`);

--
-- Indices de la tabla `servicio_detalle`
--
ALTER TABLE `servicio_detalle`
  ADD PRIMARY KEY (`id_detalle_srv`),
  ADD KEY `fk_det_srv` (`id_servicio`);

--
-- Indices de la tabla `servicio_terminado`
--
ALTER TABLE `servicio_terminado`
  ADD PRIMARY KEY (`id_servicio_terminado`);

--
-- Indices de la tabla `stock`
--
ALTER TABLE `stock`
  ADD PRIMARY KEY (`id_stock`),
  ADD UNIQUE KEY `unq_producto_deposito` (`id_articulo`,`id_deposito`),
  ADD KEY `id_producto` (`id_articulo`),
  ADD KEY `id_deposito` (`id_deposito`);

--
-- Indices de la tabla `sucursales`
--
ALTER TABLE `sucursales`
  ADD PRIMARY KEY (`id_sucursal`);

--
-- Indices de la tabla `tecnico`
--
ALTER TABLE `tecnico`
  ADD PRIMARY KEY (`id_tecnico`);

--
-- Indices de la tabla `timbrado`
--
ALTER TABLE `timbrado`
  ADD PRIMARY KEY (`id_timbrado`),
  ADD KEY `FK__usuario` (`id_usuario`);

--
-- Indices de la tabla `tipo_ajuste`
--
ALTER TABLE `tipo_ajuste`
  ADD PRIMARY KEY (`id_tipo_ajuste`);

--
-- Indices de la tabla `tipo_pago`
--
ALTER TABLE `tipo_pago`
  ADD PRIMARY KEY (`id_tipo_pago`);

--
-- Indices de la tabla `tipo_reparacion`
--
ALTER TABLE `tipo_reparacion`
  ADD PRIMARY KEY (`id_tipo_reparacion`);

--
-- Indices de la tabla `unidad`
--
ALTER TABLE `unidad`
  ADD PRIMARY KEY (`id_unidad`);

--
-- Indices de la tabla `usuario`
--
ALTER TABLE `usuario`
  ADD PRIMARY KEY (`id_usuario`),
  ADD KEY `id_sucursal` (`id_sucursal`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `ajuste_stock_cabecera`
--
ALTER TABLE `ajuste_stock_cabecera`
  MODIFY `id_ajuste_cabecera` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT de la tabla `ajuste_stock_detalle`
--
ALTER TABLE `ajuste_stock_detalle`
  MODIFY `id_detalle` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT de la tabla `arqueo_caja`
--
ALTER TABLE `arqueo_caja`
  MODIFY `id_arqueo` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de la tabla `arqueo_caja_denominacion`
--
ALTER TABLE `arqueo_caja_denominacion`
  MODIFY `id_arqueo_denominacion` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT de la tabla `articulo`
--
ALTER TABLE `articulo`
  MODIFY `id_articulo` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT de la tabla `auditoria`
--
ALTER TABLE `auditoria`
  MODIFY `id_auditoria` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `bancos`
--
ALTER TABLE `bancos`
  MODIFY `id_banco` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `caja`
--
ALTER TABLE `caja`
  MODIFY `id_caja` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de la tabla `caja_apertura_cierre`
--
ALTER TABLE `caja_apertura_cierre`
  MODIFY `id_apertura_cierre` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de la tabla `caja_denominacion`
--
ALTER TABLE `caja_denominacion`
  MODIFY `id_denominacion` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT de la tabla `cargo`
--
ALTER TABLE `cargo`
  MODIFY `id_cargo` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `categoria`
--
ALTER TABLE `categoria`
  MODIFY `id_categoria` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT de la tabla `cliente`
--
ALTER TABLE `cliente`
  MODIFY `id_cliente` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT de la tabla `cliente_equipo`
--
ALTER TABLE `cliente_equipo`
  MODIFY `id_cliente_equipo` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT de la tabla `cobranzas`
--
ALTER TABLE `cobranzas`
  MODIFY `id_cobranza` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT de la tabla `compra_cabecera`
--
ALTER TABLE `compra_cabecera`
  MODIFY `id_compra` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT de la tabla `compra_detalle`
--
ALTER TABLE `compra_detalle`
  MODIFY `id_detalle` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT de la tabla `cuenta_pagar_cabecera`
--
ALTER TABLE `cuenta_pagar_cabecera`
  MODIFY `id_cuenta_pagar` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de la tabla `cuenta_pagar_detalle`
--
ALTER TABLE `cuenta_pagar_detalle`
  MODIFY `id_detalle` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `cuenta_recibir_cabecera`
--
ALTER TABLE `cuenta_recibir_cabecera`
  MODIFY `id_cuenta_recibir` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de la tabla `cuenta_recibir_detalle`
--
ALTER TABLE `cuenta_recibir_detalle`
  MODIFY `id_cuenta_recibir_detalle` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT de la tabla `deposito`
--
ALTER TABLE `deposito`
  MODIFY `id_deposito` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `detalle_diagnostico`
--
ALTER TABLE `detalle_diagnostico`
  MODIFY `id_detalle_diagnostico` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de la tabla `detalle_insumos_utilizados`
--
ALTER TABLE `detalle_insumos_utilizados`
  MODIFY `id_detalle_insumos_utilizados` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de la tabla `detalle_orden_servicio`
--
ALTER TABLE `detalle_orden_servicio`
  MODIFY `id_detalle_orden_servicio` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de la tabla `detalle_presupuesto_servicio`
--
ALTER TABLE `detalle_presupuesto_servicio`
  MODIFY `id_detalle_presupuesto_servicio` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `detalle_recepcion`
--
ALTER TABLE `detalle_recepcion`
  MODIFY `id_detalle_recepcion` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `detalle_reclamos`
--
ALTER TABLE `detalle_reclamos`
  MODIFY `id_detalle_reclamo` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de la tabla `detalle_servicio_terminado`
--
ALTER TABLE `detalle_servicio_terminado`
  MODIFY `id_detalle_servicio_terminado` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `diagnostico`
--
ALTER TABLE `diagnostico`
  MODIFY `id_diagnostico` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de la tabla `empleado`
--
ALTER TABLE `empleado`
  MODIFY `id_empleado` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de la tabla `entrega_equipo`
--
ALTER TABLE `entrega_equipo`
  MODIFY `id_entrega_equipo` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT de la tabla `equipo`
--
ALTER TABLE `equipo`
  MODIFY `id_equipo` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT de la tabla `factura_cabecera`
--
ALTER TABLE `factura_cabecera`
  MODIFY `id_factura_cabecera` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT de la tabla `factura_detalle`
--
ALTER TABLE `factura_detalle`
  MODIFY `id_factura_detalle` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT de la tabla `insumos_utilizado`
--
ALTER TABLE `insumos_utilizado`
  MODIFY `id_insumos_utilizado` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de la tabla `libro_compra`
--
ALTER TABLE `libro_compra`
  MODIFY `id_libro_compra` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT de la tabla `libro_venta`
--
ALTER TABLE `libro_venta`
  MODIFY `id_libro_venta` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT de la tabla `marca`
--
ALTER TABLE `marca`
  MODIFY `id_marca` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT de la tabla `modelo`
--
ALTER TABLE `modelo`
  MODIFY `id_modelo` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT de la tabla `nota_compra_cabecera`
--
ALTER TABLE `nota_compra_cabecera`
  MODIFY `id_nota_compra` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de la tabla `nota_compra_detalle`
--
ALTER TABLE `nota_compra_detalle`
  MODIFY `id_detalle_nota` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de la tabla `nota_venta_cabecera`
--
ALTER TABLE `nota_venta_cabecera`
  MODIFY `id_nota_venta` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT de la tabla `nota_venta_detalle`
--
ALTER TABLE `nota_venta_detalle`
  MODIFY `id_detalle_nota_venta` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT de la tabla `orden_compra_cabecera`
--
ALTER TABLE `orden_compra_cabecera`
  MODIFY `id_orden` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de la tabla `orden_compra_detalle`
--
ALTER TABLE `orden_compra_detalle`
  MODIFY `id_detalle_orden` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT de la tabla `orden_servicio`
--
ALTER TABLE `orden_servicio`
  MODIFY `id_orden_servicio` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de la tabla `pedido_cliente`
--
ALTER TABLE `pedido_cliente`
  MODIFY `id_pedido` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT de la tabla `pedido_cliente_detalle`
--
ALTER TABLE `pedido_cliente_detalle`
  MODIFY `id_detalle` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT de la tabla `pedido_compra_cabecera`
--
ALTER TABLE `pedido_compra_cabecera`
  MODIFY `id_pedido_compra` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT de la tabla `pedido_compra_detalle`
--
ALTER TABLE `pedido_compra_detalle`
  MODIFY `id_detalle` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT de la tabla `permiso`
--
ALTER TABLE `permiso`
  MODIFY `id_permiso` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT de la tabla `persona`
--
ALTER TABLE `persona`
  MODIFY `id_persona` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT de la tabla `plan_pago_cabecera`
--
ALTER TABLE `plan_pago_cabecera`
  MODIFY `id_plan` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `plan_pago_detalle`
--
ALTER TABLE `plan_pago_detalle`
  MODIFY `id_plan_detalle` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `presupuesto_compra_cabecera`
--
ALTER TABLE `presupuesto_compra_cabecera`
  MODIFY `id_presupuesto_cabecera` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de la tabla `presupuesto_compra_detalle`
--
ALTER TABLE `presupuesto_compra_detalle`
  MODIFY `id_detalle` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT de la tabla `presupuesto_servicio`
--
ALTER TABLE `presupuesto_servicio`
  MODIFY `id_presupuesto_servicio` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de la tabla `proveedor`
--
ALTER TABLE `proveedor`
  MODIFY `id_proveedor` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de la tabla `recaudaciones_depositar`
--
ALTER TABLE `recaudaciones_depositar`
  MODIFY `id_recaudacion` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `recepcion_equipo`
--
ALTER TABLE `recepcion_equipo`
  MODIFY `id_recepcion` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de la tabla `reclamo`
--
ALTER TABLE `reclamo`
  MODIFY `id_reclamo` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de la tabla `remision_compra_cabecera`
--
ALTER TABLE `remision_compra_cabecera`
  MODIFY `id_remision` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de la tabla `remision_compra_detalle`
--
ALTER TABLE `remision_compra_detalle`
  MODIFY `id_remision_detalle` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de la tabla `reparacion`
--
ALTER TABLE `reparacion`
  MODIFY `id_reparacion` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT de la tabla `repuesto`
--
ALTER TABLE `repuesto`
  MODIFY `id_repuesto` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `rol`
--
ALTER TABLE `rol`
  MODIFY `id_rol` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de la tabla `servicio_cabecera`
--
ALTER TABLE `servicio_cabecera`
  MODIFY `id_servicio` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `servicio_detalle`
--
ALTER TABLE `servicio_detalle`
  MODIFY `id_detalle_srv` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `servicio_terminado`
--
ALTER TABLE `servicio_terminado`
  MODIFY `id_servicio_terminado` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de la tabla `stock`
--
ALTER TABLE `stock`
  MODIFY `id_stock` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT de la tabla `sucursales`
--
ALTER TABLE `sucursales`
  MODIFY `id_sucursal` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT de la tabla `tecnico`
--
ALTER TABLE `tecnico`
  MODIFY `id_tecnico` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `timbrado`
--
ALTER TABLE `timbrado`
  MODIFY `id_timbrado` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `tipo_ajuste`
--
ALTER TABLE `tipo_ajuste`
  MODIFY `id_tipo_ajuste` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT de la tabla `tipo_pago`
--
ALTER TABLE `tipo_pago`
  MODIFY `id_tipo_pago` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT de la tabla `tipo_reparacion`
--
ALTER TABLE `tipo_reparacion`
  MODIFY `id_tipo_reparacion` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT de la tabla `unidad`
--
ALTER TABLE `unidad`
  MODIFY `id_unidad` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de la tabla `usuario`
--
ALTER TABLE `usuario`
  MODIFY `id_usuario` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `ajuste_stock_cabecera`
--
ALTER TABLE `ajuste_stock_cabecera`
  ADD CONSTRAINT `fk_ajuste_cabecera_deposito` FOREIGN KEY (`id_deposito`) REFERENCES `deposito` (`id_deposito`),
  ADD CONSTRAINT `fk_ajuste_cabecera_tipo` FOREIGN KEY (`id_tipo_ajuste`) REFERENCES `tipo_ajuste` (`id_tipo_ajuste`),
  ADD CONSTRAINT `fk_ajuste_cabecera_usuario` FOREIGN KEY (`id_usuario`) REFERENCES `usuario` (`id_usuario`);

--
-- Filtros para la tabla `ajuste_stock_detalle`
--
ALTER TABLE `ajuste_stock_detalle`
  ADD CONSTRAINT `fk_detalle_cabecera` FOREIGN KEY (`id_ajuste_cabecera`) REFERENCES `ajuste_stock_cabecera` (`id_ajuste_cabecera`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_detalle_producto` FOREIGN KEY (`id_producto`) REFERENCES `articulo` (`id_articulo`);

--
-- Filtros para la tabla `arqueo_caja`
--
ALTER TABLE `arqueo_caja`
  ADD CONSTRAINT `fk_arqueo_caja` FOREIGN KEY (`id_apertura_cierre`) REFERENCES `caja_apertura_cierre` (`id_apertura_cierre`);

--
-- Filtros para la tabla `arqueo_caja_denominacion`
--
ALTER TABLE `arqueo_caja_denominacion`
  ADD CONSTRAINT `fk_arqueo_den_arqueo` FOREIGN KEY (`id_arqueo`) REFERENCES `arqueo_caja` (`id_arqueo`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_arqueo_den_denominacion` FOREIGN KEY (`id_denominacion`) REFERENCES `caja_denominacion` (`id_denominacion`);

--
-- Filtros para la tabla `caja`
--
ALTER TABLE `caja`
  ADD CONSTRAINT `FK__sucursales` FOREIGN KEY (`id_sucursal`) REFERENCES `sucursales` (`id_sucursal`) ON DELETE NO ACTION ON UPDATE NO ACTION;

--
-- Filtros para la tabla `cobranzas`
--
ALTER TABLE `cobranzas`
  ADD CONSTRAINT `fk_cobranza_caja` FOREIGN KEY (`id_apertura_cierre`) REFERENCES `caja_apertura_cierre` (`id_apertura_cierre`),
  ADD CONSTRAINT `fk_cobranza_factura_cabecera` FOREIGN KEY (`id_factura`) REFERENCES `factura_cabecera` (`id_factura_cabecera`) ON DELETE NO ACTION ON UPDATE CASCADE;

--
-- Filtros para la tabla `cuenta_pagar_cabecera`
--
ALTER TABLE `cuenta_pagar_cabecera`
  ADD CONSTRAINT `fk_cuenta_pagar_cabecera_compra` FOREIGN KEY (`id_compra`) REFERENCES `compra_cabecera` (`id_compra`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_cuenta_pagar_cabecera_proveedor` FOREIGN KEY (`id_proveedor`) REFERENCES `proveedor` (`id_proveedor`);

--
-- Filtros para la tabla `cuenta_pagar_detalle`
--
ALTER TABLE `cuenta_pagar_detalle`
  ADD CONSTRAINT `fk_cuenta_pagar_detalle_cabecera` FOREIGN KEY (`id_cuenta_pagar`) REFERENCES `cuenta_pagar_cabecera` (`id_cuenta_pagar`) ON DELETE CASCADE;

--
-- Filtros para la tabla `cuenta_recibir_detalle`
--
ALTER TABLE `cuenta_recibir_detalle`
  ADD CONSTRAINT `fk_cuenta_recibir_detalle_cabecera` FOREIGN KEY (`id_cuenta_recibir`) REFERENCES `cuenta_recibir_cabecera` (`id_cuenta_recibir`) ON DELETE CASCADE;

--
-- Filtros para la tabla `deposito`
--
ALTER TABLE `deposito`
  ADD CONSTRAINT `deposito_ibfk_1` FOREIGN KEY (`id_sucursal`) REFERENCES `sucursales` (`id_sucursal`);

--
-- Filtros para la tabla `equipo`
--
ALTER TABLE `equipo`
  ADD CONSTRAINT `fk_equipo_marca` FOREIGN KEY (`id_marca`) REFERENCES `marca` (`id_marca`),
  ADD CONSTRAINT `fk_equipo_modelo` FOREIGN KEY (`id_modelo`) REFERENCES `modelo` (`id_modelo`);

--
-- Filtros para la tabla `factura_cabecera`
--
ALTER TABLE `factura_cabecera`
  ADD CONSTRAINT `FK_factura_cabecera_pedido_cliente` FOREIGN KEY (`id_pedido`) REFERENCES `pedido_cliente` (`id_pedido`) ON DELETE NO ACTION ON UPDATE NO ACTION,
  ADD CONSTRAINT `fk_factura_deposito` FOREIGN KEY (`id_deposito`) REFERENCES `deposito` (`id_deposito`) ON DELETE SET NULL;

--
-- Filtros para la tabla `libro_venta`
--
ALTER TABLE `libro_venta`
  ADD CONSTRAINT `libro_venta_ibfk_1` FOREIGN KEY (`id_factura_cabecera`) REFERENCES `factura_cabecera` (`id_factura_cabecera`);

--
-- Filtros para la tabla `nota_venta_cabecera`
--
ALTER TABLE `nota_venta_cabecera`
  ADD CONSTRAINT `fk_nota_venta_deposito` FOREIGN KEY (`id_deposito`) REFERENCES `deposito` (`id_deposito`) ON DELETE NO ACTION ON UPDATE NO ACTION,
  ADD CONSTRAINT `fk_nota_venta_factura_cabecera` FOREIGN KEY (`id_factura_cabecera`) REFERENCES `factura_cabecera` (`id_factura_cabecera`) ON DELETE NO ACTION ON UPDATE NO ACTION;

--
-- Filtros para la tabla `nota_venta_detalle`
--
ALTER TABLE `nota_venta_detalle`
  ADD CONSTRAINT `fk_nota_venta_detalle_articulo` FOREIGN KEY (`id_producto`) REFERENCES `articulo` (`id_articulo`) ON DELETE NO ACTION ON UPDATE NO ACTION,
  ADD CONSTRAINT `fk_nota_venta_detalle_cabecera` FOREIGN KEY (`id_nota_venta`) REFERENCES `nota_venta_cabecera` (`id_nota_venta`) ON DELETE CASCADE ON UPDATE NO ACTION;

--
-- Filtros para la tabla `pedido_cliente_detalle`
--
ALTER TABLE `pedido_cliente_detalle`
  ADD CONSTRAINT `FK_pedido_cliente_detalle_articulo` FOREIGN KEY (`id_articulo`) REFERENCES `articulo` (`id_articulo`) ON DELETE NO ACTION ON UPDATE NO ACTION,
  ADD CONSTRAINT `fk_pedido_detalle` FOREIGN KEY (`id_pedido`) REFERENCES `pedido_cliente` (`id_pedido`) ON DELETE CASCADE;

--
-- Filtros para la tabla `pedido_compra_cabecera`
--
ALTER TABLE `pedido_compra_cabecera`
  ADD CONSTRAINT `fk_pedido_proveedor_cabecera_deposito` FOREIGN KEY (`id_deposito`) REFERENCES `deposito` (`id_deposito`);

--
-- Filtros para la tabla `presupuesto_compra_cabecera`
--
ALTER TABLE `presupuesto_compra_cabecera`
  ADD CONSTRAINT `fk_presupuesto_cabecera_deposito` FOREIGN KEY (`id_deposito`) REFERENCES `deposito` (`id_deposito`);

--
-- Filtros para la tabla `recaudaciones_depositar`
--
ALTER TABLE `recaudaciones_depositar`
  ADD CONSTRAINT `fk_recaudacion_caja` FOREIGN KEY (`id_apertura_cierre`) REFERENCES `caja_apertura_cierre` (`id_apertura_cierre`);

--
-- Filtros para la tabla `stock`
--
ALTER TABLE `stock`
  ADD CONSTRAINT `fk_stock_deposito` FOREIGN KEY (`id_deposito`) REFERENCES `deposito` (`id_deposito`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_stock_producto` FOREIGN KEY (`id_articulo`) REFERENCES `articulo` (`id_articulo`) ON DELETE CASCADE;

--
-- Filtros para la tabla `timbrado`
--
ALTER TABLE `timbrado`
  ADD CONSTRAINT `FK__usuario` FOREIGN KEY (`id_usuario`) REFERENCES `usuario` (`id_usuario`) ON DELETE NO ACTION ON UPDATE NO ACTION;

--
-- Filtros para la tabla `usuario`
--
ALTER TABLE `usuario`
  ADD CONSTRAINT `usuario_ibfk_1` FOREIGN KEY (`id_sucursal`) REFERENCES `sucursales` (`id_sucursal`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
