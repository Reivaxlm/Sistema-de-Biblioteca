-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 30-04-2023 a las 16:39:01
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
-- Base de datos: `inmueble`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `ventas`
--

CREATE TABLE `ventas` (
  `fecha` varchar(10) NOT NULL,
  `num_orden` int(11) NOT NULL,
  `product_vend` varchar(300) NOT NULL,
  `cantidad` int(11) NOT NULL,
  `precio` int(11) NOT NULL,
  `metodo_pago` varchar(300) NOT NULL,
  `cliente` varchar(300) NOT NULL,
  `descuento` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_spanish2_ci;

--
-- Volcado de datos para la tabla `ventas`
--

INSERT INTO `ventas` (`fecha`, `num_orden`, `product_vend`, `cantidad`, `precio`, `metodo_pago`, `cliente`, `descuento`) VALUES
('20/02/2020', 567890, 'Mesa', 1, 206, 'TDC', 'Alvaro Comas', 20),
('11/11/2021', 789012, 'Cama', 3, 473, 'TDC', 'Rachid Benito', 15),
('29/07/2020', 872345, 'Sofá', 2, 100, 'Efectivo', 'Julian Ribes', 10),
('04/10/2021', 912345, 'Silla', 20, 232, 'TB', 'Alejandro Segui', 0),
('22/09/2020', 123456, 'Armario', 3, 513, 'Efectivo', 'Gaizka Hinojosa',5),
('14/08/2023', 345678, 'Escritorio', 1, 161, 'Efectivo', 'Sebastian Guisado',15),
('16/05/2021', 901234, 'Estantería', 2, 238, 'TDC', 'Arantza R.',15),
('08/06/2022', 234567, 'Cortina', 5, 99, 'TDC', 'Jimena Pastor',10),
('23/12/2020', 456789, 'Cuadro', 7, 980, 'TB', 'Omar Seoane',50),
('27/02/2023', 678901, 'Espejo', 2, 90, 'TB', 'Carmen Alba',0),
('17/06/2022', 890123, 'Alfombra', 6, 42, 'PMO', 'Jana Rico',30),
('06/09/2021', 456123, 'Aparador', 1, 370, 'PMO', 'Estrella Pavon',5),
('30/04/2020', 789456, 'Plancha', 1, 47, 'PMO', 'Karina Ferrer',5),
('27/04/2023', 234890, 'Candelabro', 1, 150, 'TB', 'Eva Gimeno',5),
('10/07/2022', 567012, 'Chimenea', 1, 30, 'TDC', 'Emiliana Laguna',5),
('01/12/2021', 901345, 'Televisor', 4, 460, 'Efectivo', 'Blanca Alves',30),
('07/02/2020', 123678, 'Teléfono', 4, 95, 'TB', 'Mohammed Diez',15),
('24/03/2021', 345012, 'Ordenador', 2, 288, 'TDC', 'Eladio Barros',20),
('19/05/2022', 678234, 'Cocina', 1, 194, 'Efectivo', 'Raúl Bellido',0),
('09/12/2023', 890567, 'Refrigerador', 1, 453, 'PMO', 'Cesareo Carranza',0),
('08/08/2023', 901678, 'Horno', 3, 312, 'Efectivo', 'Eva Arcos',0),
('26/01/2022', 345789, 'Microondas', 1, 300, 'TDC', 'Andreu Quiles',0),
('18/04/2021', 234456, 'Lavadora', 1, 440, 'PMO', 'Pedro Calatayud',0),
('25/10/2021', 678789, 'Secadora', 5, 607, 'TB', 'Paco Orozco',50),
('12/03/2020', 123234, 'Aspiradora', 1, 45, 'TDC', 'Aziz Valcarcel',10),
('13/11/2020', 890345, 'Calefacción', 3, 60, 'PMO', 'Abdelkader Araujo',10),
('21/01/2021', 567456, 'Ventilador', 3, 51, 'Efectivo', 'Oscar Contreras',15),
('28/06/2022', 901789, 'Silla', 30, 580, 'Efectivo', 'Maria Toledo',30),
('31/08/2023', 234012, 'Cama', 5, 630, 'PMO', 'Kevin Oliver',30),
('02/05/2023', 648512, 'Escritorio', 4, 629, 'TDC', 'Pedro Balaguer',15),
('15/12/2022', 789123, 'Cortina', 3, 120, 'TB', 'Elsa Vallejo',0),
('03/09/2021', 456234, 'Espejo', 4, 153, 'PMO', 'Bouchra Hidalgo',15),
('05/07/2020', 890678, 'Plancha', 2, 85, 'TDC', 'Fco Vico',15),
('26/02/2023', 123901, 'Chimenea', 2, 64, 'TB', 'Malika Reig',0),
('09/02/2022', 345567, 'Ordenador', 6, 540, 'Efectivo', 'Laura Suarez',50),
('18/12/2021', 678890, 'Microondas', 7, 900, 'TB', 'Eneko Labrador',50),
('19/09/2020', 901012, 'Ventilador', 9, 189, 'TDC', 'Ignacio Macia',30),
('29/08/2023', 234345, 'Cocina', 1, 194, 'PMO', 'Socorro Martos',0),
('08/02/2022', 567789, 'Mesa', 6, 480, 'Efectivo', 'Brigida Cerdan',20),
('30/01/2021', 789234, 'Teléfono', 6, 612, 'TDC', 'Emilia Tello',15);

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `ventas`
--
ALTER TABLE `ventas`
  ADD PRIMARY KEY (`num_orden`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
