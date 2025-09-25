-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 26-09-2025 a las 01:34:50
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
-- Base de datos: `real_madrid_db`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `categorias_jugadores`
--

CREATE TABLE `categorias_jugadores` (
  `id` int(11) NOT NULL,
  `nombre` varchar(50) NOT NULL,
  `descripcion` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `categorias_jugadores`
--

INSERT INTO `categorias_jugadores` (`id`, `nombre`, `descripcion`) VALUES
(1, 'Porteros', 'Jugadores responsables de defender la portería'),
(2, 'Defensas', 'Jugadores encargados de detener los ataques rivales'),
(3, 'Centrocampistas', 'Jugadores que conectan defensa y ataque'),
(4, 'Delanteros', 'Jugadores encargados de marcar goles');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `hitos_historicos`
--

CREATE TABLE `hitos_historicos` (
  `id` int(11) NOT NULL,
  `año` int(11) NOT NULL,
  `titulo` varchar(255) NOT NULL,
  `descripcion` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `hitos_historicos`
--

INSERT INTO `hitos_historicos` (`id`, `año`, `titulo`, `descripcion`, `created_at`) VALUES
(1, 1902, 'Fundación', 'El club es fundado por Julián Palacios y los hermanos Juan y Carlos Padrós. El primer partido oficial se juega contra el FC Barcelona en 1902.', '2025-09-06 20:04:22'),
(2, 1920, 'Título de Real', 'El rey Alfonso XIII concede el título de \"Real\" al club, que pasa a llamarse Real Madrid Club de Fútbol.', '2025-09-06 20:04:22'),
(3, 1947, 'Estadio Chamartín', 'Se inaugura el Nuevo Estadio Chamartín, que luego sería rebautizado como Estadio Santiago Bernabéu en honor a su presidente.', '2025-09-06 20:04:22'),
(4, 1955, 'Primera Copa de Europa', 'El Real Madrid domina Europa con Di Stéfano, Puskás y Gento, ganando las primeras cinco ediciones de la Copa de Europa.', '2025-09-06 20:04:22'),
(5, 1966, 'Sexta Copa de Europa', 'El \"Madrid de los Yé-yé\" gana la sexta Copa de Europa en Bruselas contra el Partizan de Belgrado.', '2025-09-06 20:04:22'),
(6, 1998, 'Séptima Copa de Europa', 'Tras 32 años de sequía, el Real Madrid gana su séptima Copa de Europa con una victoria 1-0 sobre la Juventus.', '2025-09-06 20:04:22'),
(7, 2000, 'Era Galáctica', 'Florentino Pérez inicia la era Galáctica con fichajes como Figo, Zidane, Ronaldo y Beckham.', '2025-09-06 20:04:22'),
(8, 2014, 'La Décima', 'Con Cristiano Ronaldo como estrella, el Madrid gana su décima Champions League después de 12 años.', '2025-09-06 20:04:22'),
(9, 2022, '14ª Champions', 'El Real Madrid gana su 14ª Copa de Europa en París contra el Liverpool, completando una remontada histórica en la competición.', '2025-09-06 20:04:22'),
(10, 2024, '15ª Champions League', 'El Real Madrid gana su 15ª Copa de Europa en Wembley contra el Borussia Dortmund, consolidando su dominio absoluto en la competición.', '2025-09-06 20:04:22'),
(12, 2024, 'El 18 de diciembre de 2024', 'El Real Madrid se proclamó campeón del mundo por novena ocasión en su historia. Nuestro equipo levantó la Copa Intercontinental tras derrotar 3-0 al Pachuca en el estadio de Lusail (Catar).', '2025-09-09 15:52:01');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `jugadores`
--

CREATE TABLE `jugadores` (
  `id` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `posicion` varchar(50) NOT NULL,
  `categoria_id` int(11) NOT NULL,
  `imagen_url` varchar(255) DEFAULT NULL,
  `descripcion` text DEFAULT NULL,
  `es_juvenil` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `jugadores`
--

INSERT INTO `jugadores` (`id`, `nombre`, `posicion`, `categoria_id`, `imagen_url`, `descripcion`, `es_juvenil`, `created_at`) VALUES
(1, 'Thibaut Courtois', 'Portero', 1, NULL, 'Portero titular belga, experto en paradas difíciles', 0, '2025-09-06 21:36:34'),
(2, 'Andriy Lunin', 'Portero', 1, NULL, 'Portero ucraniano, suplente de calidad', 0, '2025-09-06 21:36:34'),
(3, 'Fran González', 'Portero', 1, NULL, 'Promesa de la cantera', 1, '2025-09-06 21:36:34'),
(4, 'Javier Navarro', 'Portero', 1, NULL, 'Joven portero de la cantera', 1, '2025-09-06 21:36:34'),
(5, 'Dani Carvajal', 'Lateral Derecho', 2, NULL, 'Capitán y lateral derecho titular', 0, '2025-09-06 21:36:34'),
(6, 'Éder Militão', 'Defensa Central', 2, NULL, 'Defensa central brasileño, rápido y fuerte', 0, '2025-09-06 21:36:34'),
(7, 'David Alaba', 'Defensa Central', 2, NULL, 'Defensa austriaco, versátil y con gran salida de balón', 0, '2025-09-06 21:36:34'),
(8, 'Trent Alexander-Arnold', 'Lateral Derecho', 2, NULL, 'Lateral inglés, excelente en el pase y centros', 0, '2025-09-06 21:36:34'),
(9, 'Raúl Asencio', 'Defensa', 2, NULL, 'Joven defensa de la cantera', 1, '2025-09-06 21:36:34'),
(10, 'Álvaro Carreras', 'Lateral Izquierdo', 2, NULL, 'Joven lateral de la cantera', 1, '2025-09-06 21:36:34'),
(11, 'Fran García', 'Lateral Izquierdo', 2, NULL, 'Lateral izquierdo español, rápido y ofensivo', 0, '2025-09-06 21:36:34'),
(12, 'Antonio Rüdiger', 'Defensa Central', 2, NULL, 'Defensa central alemán, físico y intenso', 0, '2025-09-06 21:36:34'),
(13, 'Ferland Mendy', 'Lateral Izquierdo', 2, NULL, 'Lateral izquierdo francés, rápido y buen defensor', 0, '2025-09-06 21:36:34'),
(14, 'Dean Huijsen', 'Defensa Central', 2, NULL, 'Joven defensa central, prometedor', 0, '2025-09-06 21:36:34'),
(15, 'Diego Aguado', 'Defensa', 2, NULL, 'Joven defensa de la cantera', 1, '2025-09-06 21:36:34'),
(16, 'Jesús Fortea', 'Defensa', 2, NULL, 'Joven defensa de la cantera', 1, '2025-09-06 21:36:34'),
(17, 'David Jiménez', 'Defensa', 2, NULL, 'Joven defensa de la cantera', 1, '2025-09-06 21:36:34'),
(18, 'Joan Martínez', 'Defensa', 2, NULL, 'Joven defensa de la cantera', 1, '2025-09-06 21:36:34'),
(19, 'Víctor Valdepeñas', 'Defensa', 2, NULL, 'Joven defensa de la cantera', 1, '2025-09-06 21:36:34'),
(20, 'Jude Bellingham', 'Mediocentro', 3, NULL, 'Mediocentro inglés, llegada al área y gol', 0, '2025-09-06 21:36:34'),
(21, 'Eduardo Camavinga', 'Mediocentro', 3, NULL, 'Mediocentro francés, versátil y técnico', 0, '2025-09-06 21:36:34'),
(22, 'Federico Valverde', 'Mediocentro', 3, NULL, 'Mediocentro uruguayo, potencia y llegada', 0, '2025-09-06 21:36:34'),
(23, 'Aurélien Tchouaméni', 'Pivote', 3, NULL, 'Pivote francés, recuperación y pase', 0, '2025-09-06 21:36:34'),
(24, 'Arda Güler', 'Mediocentro Ofensivo', 3, NULL, 'Mediocentro ofensivo turco, gran técnica', 0, '2025-09-06 21:36:34'),
(25, 'Dani Ceballos', 'Mediocentro', 3, NULL, 'Mediocentro español, buena técnica y pase', 0, '2025-09-06 21:36:34'),
(26, 'Jorge Cestero', 'Centrocampista', 3, NULL, 'Joven mediocentro de la cantera', 1, '2025-09-06 21:36:34'),
(27, 'Pol Fortuny', 'Centrocampista', 3, NULL, 'Joven mediocentro de la cantera', 1, '2025-09-06 21:36:34'),
(28, 'Manuel Ángel', 'Centrocampista', 3, NULL, 'Joven mediocentro de la cantera', 1, '2025-09-06 21:36:34'),
(29, 'César Palacios', 'Centrocampista', 3, NULL, 'Joven mediocentro de la cantera', 1, '2025-09-06 21:36:34'),
(30, 'Cristian Perea', 'Centrocampista', 3, NULL, 'Joven mediocentro de la cantera', 1, '2025-09-06 21:36:34'),
(31, 'Hugo De Llanos', 'Centrocampista', 3, NULL, 'Joven mediocentro de la cantera', 1, '2025-09-06 21:36:34'),
(32, 'Thiago Pitarch', 'Centrocampista', 3, NULL, 'Joven mediocentro de la cantera', 1, '2025-09-06 21:36:34'),
(33, 'Vinícius Júnior', 'Extremo Izquierdo', 4, NULL, 'Extremo brasileño, dribling y desequilibrio', 0, '2025-09-06 21:36:34'),
(34, 'Endrick', 'Delantero Centro', 4, NULL, 'Joven delantero brasileño, gran proyección', 0, '2025-09-06 21:36:34'),
(35, 'Kylian Mbappé', 'Delantero', 4, NULL, 'Delantero francés, velocidad y definición', 0, '2025-09-06 21:36:34'),
(36, 'Rodrygo', 'Extremo Derecho', 4, NULL, 'Extremo brasileño, técnica y gol', 0, '2025-09-06 21:36:34'),
(37, 'Gonzalo García Torres', 'Delantero', 4, NULL, 'Delantero español, olfato goleador', 0, '2025-09-06 21:36:34'),
(38, 'Brahim Díaz', 'Mediapunta', 4, NULL, 'Mediapunta español, técnica y desmarques', 0, '2025-09-06 21:36:34'),
(39, 'Franco Mastantuono', 'Delantero', 4, NULL, 'Joven delantero, recién llegado', 1, '2025-09-06 21:36:34');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `jugadores_destacados`
--

CREATE TABLE `jugadores_destacados` (
  `id` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `posicion` varchar(50) NOT NULL,
  `imagen_url` varchar(255) DEFAULT NULL,
  `estadisticas` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `jugadores_destacados`
--

INSERT INTO `jugadores_destacados` (`id`, `nombre`, `posicion`, `imagen_url`, `estadisticas`, `created_at`) VALUES
(7, 'Vinícius Jr.', 'Extremo Izquierdo', 'https://tmssl.akamaized.net//images/foto/galerie/vinicius-junior-real-madrid-2024-2025-1728562846-150927.jpg', 'Velocidad excepcional<br>Regate y creatividad<br>Goleador decisivo', '2025-09-06 20:50:25'),
(8, 'Jude Bellingham', 'Centrocampista', 'https://assets.goal.com/images/v3/bltfeb3b770ddfe0ee5/GOAL - Blank WEB - Facebook - 2024-12-02T132540.158.png', 'Liderazgo y visión<br>Llegada al área<br>Versatilidad táctica', '2025-09-06 20:50:25'),
(9, 'Kylian Mbappé', 'Delantero', 'https://static.foxdeportes.com/2025/06/17/kylian_renovado_9_42_15_297.jpg', 'Velocidad impresionante<br>Definición letal<br>Estrella mundial', '2025-09-06 20:50:25'),
(10, 'Thibaut Courtois', 'Portero', 'https://static.foxdeportes.com/2024/11/14/2024-10-22T182003Z_1010925410_UP1EKAM1EXD2B_RTRMADP_3_SOCCER-CHAMPIONS-RMA-BVB-REPORT_10_47_14_694.JPG', 'Reflejos extraordinarios<br>Paradas decisivas<br>Liderazgo defensivo', '2025-09-06 20:50:25'),
(17, 'Arda Güler', 'Mediocampista', 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcR9GD4T64YoR7KbUJmqjexJGvjo4yBhxkehfwzWuGbp8FdMOdVXG3MhNljhCDeGktul7Ig', 'mediocampista ofensivo turco de gran calidad técnica<br> destacando por su zurda fina<br> regate<br> visión de juego y habilidad para el último pase', '2025-09-06 22:22:17'),
(18, 'Federico Valverde ', 'Mediocampista', 'https://e00-elmundo.uecdn.es/assets/multimedia/imagenes/2022/05/26/16535787531972.jpg', 'Mentalidad<br>Coraje<br>Ganas de ganar todo', '2025-09-06 22:29:05'),
(19, ' Dani Carvajal ', 'Lateral Derecho', 'https://media.gettyimages.com/id/2220532040/fr/photo/palm-beach-gardens-florida-dani-carvajal-of-real-madrid-c-f-poses-for-a-portrait-during-the.jpg?s=612x612&w=gi&k=20&c=-p3bQQSu-efwMdRlvMmGFWbyq6EGzThgUMpS4aQqqgA=', '', '2025-09-08 00:29:18'),
(21, 'Franco Mastantuono', 'Delantero', '', '', '2025-09-09 12:56:39'),
(22, 'Álvaro Carreras', 'Lateral Izquierdo ', 'https://www.aficioncentral.com/media/cache/lg/uploads/futbol-internacional/2025/julio/realmadrid-alvaro-carreras-presentacion.jpg.webp', '', '2025-09-09 12:59:42'),
(23, 'Rodrygo Silva de Goes', 'Delantero', 'https://s1.dmcdn.net/v/XYVIq1eOW9O_UO8kU/x240', '', '2025-09-09 13:03:18'),
(24, 'Dean Donny Huijsen', 'Defensor Central ', 'https://futbolete.com/wp-content/uploads/2025/06/real-madrid-fichaje-dean-huijsen-defensor-mas-caro-historia-1024x576.jpg', '', '2025-09-09 13:09:07');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `jugadores_historicos`
--

CREATE TABLE `jugadores_historicos` (
  `id` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `epoca` varchar(50) NOT NULL,
  `imagen_url` varchar(255) DEFAULT NULL,
  `logros` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `jugadores_historicos`
--

INSERT INTO `jugadores_historicos` (`id`, `nombre`, `epoca`, `imagen_url`, `logros`, `created_at`) VALUES
(1, 'Alfredo Di Stéfano', '1953-1964', 'https://www.eluniverso.com/resizer/v2/3V2XKWQ24JAVVIVBMPF7DEEGQM.jpg', '5 Copas de Europa consecutivas<br>8 Ligas españolas<br>Considerado el mejor jugador de la historia del club', '2025-09-06 20:04:22'),
(2, 'Ferenc Puskás', '1958-1966', 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTsmmxytSqnBn94bpeyk7_4YRomTVGFSeF1OQ&s', '3 Copas de Europa<br>5 Ligas españolas<br>242 goles en 262 partidos', '2025-09-06 20:04:22'),
(3, 'Francisco Gento', '1953-1971', 'https://resizer.glanacion.com/resizer/v2/paco-gento-con-sus-seis-copas-de-YIQDHNQUCRCKDPZ5QJUI2J5LZU.jpg', '6 Copas de Europa (récord)<br>12 Ligas españolas<br>Jugador con más títulos del club', '2025-09-06 20:04:22'),
(4, 'Zinedine Zidane', '2001-2006', 'https://a2.espncdn.com/combiner/i?img=/photo/2020/0512/r698073_1296x729_16-9.jpg', 'Balón de Oro 1998<br>Mejor jugador del mundo en 2003<br>Gol de volea en la final de 2002', '2025-09-06 20:04:22'),
(5, 'Cristiano Ronaldo', '2009-2018', 'https://futbolete.com/wp-content/uploads/2025/02/real-madrid-cristiano-ronaldo-razon-salida.jpg', '4 Champions League<br>450 goles en 438 partidos<br>Máximo goleador histórico del club', '2025-09-06 20:04:22'),
(6, 'Raúl González', '1994-2010', 'https://thehardtackle.com/wp-content/uploads/2010/10/raul_gonzalez_blanco_2.jpg', '3 Champions League<br>6 Ligas españolas<br>323 goles (segundo máximo goleador)', '2025-09-06 20:04:22'),
(8, 'Luka Modrid ', '2012-2025', '', 'Ganador del balón de oro 2018 y el máximo ganador del Real Madrid ', '2025-09-25 23:20:18');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `trofeos`
--

CREATE TABLE `trofeos` (
  `id` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `cantidad` int(11) NOT NULL,
  `imagen_url` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `trofeos`
--

INSERT INTO `trofeos` (`id`, `nombre`, `cantidad`, `imagen_url`, `created_at`) VALUES
(1, 'Champions League', 15, 'https://play-lh.googleusercontent.com/ooU8J7xSqaECp3m4VilRRR_klMvC0tFyYLlpfOVobBYFwOet3qYY5b1xWYuhOEwXYQ', '2025-09-06 20:04:22'),
(2, 'La Liga', 36, 'https://logoeps.com/wp-content/uploads/2014/09/la-liga-vector-logo.png', '2025-09-06 20:04:22'),
(3, 'Copa del Rey', 20, 'https://logoeps.com/wp-content/uploads/2014/09/copa-del-rey-vector-logo.png', '2025-09-06 20:04:22'),
(4, 'Supercopa de España', 12, 'https://logoeps.com/wp-content/uploads/2013/03/spanish-super-cup-vector-logo.png', '2025-09-06 20:04:22'),
(5, 'Copa Mundial de Clubes', 5, 'https://logoeps.com/wp-content/uploads/2013/03/fifa-club-world-cup-vector-logo.png', '2025-09-06 20:04:22'),
(6, 'Supercopa de Europa', 5, 'https://logoeps.com/wp-content/uploads/2013/03/uefa-super-cup-vector-logo.png', '2025-09-06 20:04:22');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `categorias_jugadores`
--
ALTER TABLE `categorias_jugadores`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `hitos_historicos`
--
ALTER TABLE `hitos_historicos`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `jugadores`
--
ALTER TABLE `jugadores`
  ADD PRIMARY KEY (`id`),
  ADD KEY `categoria_id` (`categoria_id`);

--
-- Indices de la tabla `jugadores_destacados`
--
ALTER TABLE `jugadores_destacados`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `jugadores_historicos`
--
ALTER TABLE `jugadores_historicos`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `trofeos`
--
ALTER TABLE `trofeos`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `categorias_jugadores`
--
ALTER TABLE `categorias_jugadores`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de la tabla `hitos_historicos`
--
ALTER TABLE `hitos_historicos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT de la tabla `jugadores`
--
ALTER TABLE `jugadores`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=40;

--
-- AUTO_INCREMENT de la tabla `jugadores_destacados`
--
ALTER TABLE `jugadores_destacados`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT de la tabla `jugadores_historicos`
--
ALTER TABLE `jugadores_historicos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT de la tabla `trofeos`
--
ALTER TABLE `trofeos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `jugadores`
--
ALTER TABLE `jugadores`
  ADD CONSTRAINT `jugadores_ibfk_1` FOREIGN KEY (`categoria_id`) REFERENCES `categorias_jugadores` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
