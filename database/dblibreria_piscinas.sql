-- ============================================================
-- PoolManager - Base de datos dblibreria (piscinas inflables)
-- Mantiene la estructura de las tablas del esquema proporcionado
-- (publicadores, tiendas, titulos) con datos de ejemplo del negocio.
-- Importar dentro de una base de datos YA creada (phpMyAdmin > Importar).
-- ============================================================
SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

DROP TABLE IF EXISTS `titulos`;
DROP TABLE IF EXISTS `tiendas`;
DROP TABLE IF EXISTS `publicadores`;

-- Fabricantes (en la interfaz: Fabricante)
CREATE TABLE `publicadores` (
  `id_pub` varchar(4) NOT NULL,
  `nombre_pub` varchar(30) NOT NULL,
  `ciudad` varchar(15) NOT NULL,
  `estado` varchar(2) NOT NULL,
  PRIMARY KEY (`id_pub`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Tiendas / puntos de venta
CREATE TABLE `tiendas` (
  `id_tienda` varchar(4) NOT NULL,
  `nombre_tienda` varchar(40) NOT NULL,
  `direcc_tienda` varchar(40) NOT NULL,
  `ciudad` varchar(15) NOT NULL,
  `estado` varchar(2) NOT NULL,
  `pais` varchar(3) NOT NULL,
  `cod_postal` varchar(5) NOT NULL,
  `terminos` varchar(6) NOT NULL,
  PRIMARY KEY (`id_tienda`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Títulos (en la interfaz: piscinas y accesorios)
CREATE TABLE `titulos` (
  `id_titulo` varchar(6) NOT NULL,
  `titulo` varchar(60) NOT NULL,
  `tipo` varchar(15) NOT NULL,
  `id_pub` varchar(4) NOT NULL,
  `precio` double DEFAULT NULL,
  `avance` double DEFAULT NULL,
  `total_ventas` int(11) DEFAULT NULL,
  `notas` varchar(255) NOT NULL,
  `fecha_pub` datetime NOT NULL,
  `contrato` varchar(1) NOT NULL,
  PRIMARY KEY (`id_titulo`),
  KEY `id_pub` (`id_pub`),
  CONSTRAINT `fk_titulos_publicadores` FOREIGN KEY (`id_pub`) REFERENCES `publicadores` (`id_pub`)
    ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;


INSERT INTO `publicadores` (`id_pub`,`nombre_pub`,`ciudad`,`estado`) VALUES
('0101', 'AquaFun Inflables', 'Miami', 'FL'),
('0202', 'SplashKing', 'CDMX', 'DF'),
('0303', 'BlueWave Toys', 'Lima', 'LI'),
('0404', 'TropiPool', 'San José', 'SJ'),
('0505', 'Wavy Kids', 'Madrid', 'MD');

INSERT INTO `tiendas` (`id_tienda`,`nombre_tienda`,`direcc_tienda`,`ciudad`,`estado`,`pais`,`cod_postal`,`terminos`) VALUES
('1001', 'AquaMarket Centro', 'Av. Principal 120', 'Miami', 'FL', 'USA', '33101', 'Net 30'),
('1002', 'Splash Hogar Plaza', 'Calle Reforma 450', 'CDMX', 'DF', 'MEX', '06600', 'Net 30'),
('1003', 'Piscinas del Sol', 'Jr. Los Olivos 89', 'Lima', 'LI', 'PER', '15001', 'Net 60'),
('1004', 'Verano Express', 'Paseo Colón 310', 'San José', 'SJ', 'CRI', '10101', 'Net 15'),
('1005', 'Isla Inflable Store', 'Calle Alcalá 72', 'Madrid', 'MD', 'ESP', '28001', 'Net 60'),
('1006', 'Jardín y Piscina Outlet', '6a Avenida 15-20', 'Guatemala', 'GU', 'GTM', '01001', 'Net 30'),
('1007', 'Mundo Splash Kids', 'Av. Brickell 905', 'Miami', 'FL', 'USA', '33131', 'Net 90');

INSERT INTO `titulos` (`id_titulo`,`titulo`,`tipo`,`id_pub`,`precio`,`avance`,`total_ventas`,`notas`,`fecha_pub`,`contrato`) VALUES
('PI1001', 'Piscina Familiar Rectangular 3m x 1.8m', 'rectangular', '0101', 129.99, 78.00, 245, 'Paredes reforzadas de 3 cámaras, válvula de drenaje y capacidad para 4 adultos.', '2025-02-10 00:00:00', '1'),
('PI1002', 'Piscina Redonda Clásica 2.4m', 'redonda', '0202', 79.90, 45.50, 312, 'Diámetro de 2.4 m con fondo de PVC reforzado, ideal para el jardín.', '2025-02-10 00:00:00', '1'),
('PI1003', 'Piscina Infantil Delfines 1.5m', 'infantil', '0303', 34.50, 18.00, 528, 'Diseño de delfines con 2 cámaras de aire, para niños de 3 a 8 años.', '2025-03-01 00:00:00', '1'),
('PI1004', 'Piscina Infantil con Aspersor Arcoíris', 'infantil', '0303', 42.00, 23.00, 401, 'Incluye arco aspersor de agua y base antideslizante.', '2025-03-01 00:00:00', '1'),
('PI1005', 'Piscina Familiar con Toldo Solar 2.6m', 'con_toldo', '0101', 99.00, 56.00, 198, 'Toldo desmontable con protección UV 50+ para días soleados.', '2025-04-05 00:00:00', '1'),
('PI1006', 'Piscina con Tobogán Selva', 'con_tobogan', '0404', 119.90, 70.00, 167, 'Centro de juegos acuático con tobogán, aros y zona de chapoteo.', '2025-04-20 00:00:00', '1'),
('PI1007', 'Piscina Redonda Gigante 3.66m', 'redonda', '0202', 189.00, 112.00, 96, 'Aro superior inflable, capacidad de 5,000 litros y cobertor incluido.', '2025-05-12 00:00:00', '1'),
('PI1008', 'Piscina Rectangular Pro 4.5m', 'rectangular', '0101', 259.00, 160.00, 64, 'Estructura de alta resistencia con bomba filtro incluida.', '2025-05-12 00:00:00', '1'),
('PI1009', 'Piscina Bebé Cojín Suave 0.9m', 'infantil', '0505', 19.99, 9.50, 640, 'Base acolchada y válvulas de seguridad, para bebés de 1 a 3 años.', '2025-06-02 00:00:00', '1'),
('PI1010', 'Piscina Familiar Oval 2.9m', 'familiar', '0404', 109.50, 64.00, 143, 'Forma ovalada con asientos integrados para toda la familia.', '2025-06-18 00:00:00', '1'),
('PI1011', 'Piscina Isla Tropical con Palmera 1.8m', 'con_toldo', '0202', 58.00, 33.00, 0, 'Palmera inflable con sombra y portavasos. Producto agotado en bodega.', '2025-09-15 00:00:00', '0'),
('AC2001', 'Inflador Eléctrico Doble Acción', 'accesorio', '0505', 24.90, 12.00, 380, 'Infla y desinfla, incluye 3 boquillas intercambiables.', '2025-02-20 00:00:00', '1'),
('AC2002', 'Kit de Parches y Reparación de Vinilo', 'accesorio', '0505', 6.50, 2.10, 720, 'Parches autoadhesivos y pegamento para reparar pinchazos.', '2025-02-20 00:00:00', '1'),
('AC2003', 'Cobertor Protector para Piscina 3m', 'accesorio', '0404', 27.90, 14.00, 210, 'Cobertor resistente a rayos UV, evita hojas y suciedad.', '2025-07-01 00:00:00', '1');

SET FOREIGN_KEY_CHECKS = 1;
