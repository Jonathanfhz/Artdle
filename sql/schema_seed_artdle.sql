    -- Crear BD
CREATE DATABASE IF NOT EXISTS artdle CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE artdle;

-- Tabla estilos
DROP TABLE IF EXISTS estilos;
CREATE TABLE estilos (
  id_estilo INT AUTO_INCREMENT PRIMARY KEY,
  nombre VARCHAR(100) NOT NULL,
  periodo VARCHAR(50),
  descripcion TEXT
) ENGINE=InnoDB;

-- Tabla artistas
DROP TABLE IF EXISTS artistas;
CREATE TABLE artistas (
  id_artista INT AUTO_INCREMENT PRIMARY KEY,
  nombre VARCHAR(120) NOT NULL,
  lugar_nacimiento VARCHAR(120),
  anio_nacimiento INT,
  nacionalidad VARCHAR(80),
  estilo_principal VARCHAR(120),
  biografia TEXT,
  imagen_url VARCHAR(255)
) ENGINE=InnoDB;

-- Tabla obras
DROP TABLE IF EXISTS obras;
CREATE TABLE obras (
  id_obra INT AUTO_INCREMENT PRIMARY KEY,
  titulo VARCHAR(150) NOT NULL,
  anio INT,
  artista_id INT NOT NULL,
  estilo_id INT NOT NULL,
  museo VARCHAR(150),
  licencia VARCHAR(120),
  imagen_url VARCHAR(255),
  CONSTRAINT fk_obras_artista FOREIGN KEY (artista_id) REFERENCES artistas(id_artista),
  CONSTRAINT fk_obras_estilo  FOREIGN KEY (estilo_id)  REFERENCES estilos(id_estilo)
) ENGINE=InnoDB;

-- Reto diario persistido
DROP TABLE IF EXISTS retos_diarios;
CREATE TABLE retos_diarios (
  id_reto INT AUTO_INCREMENT PRIMARY KEY,
  fecha DATE UNIQUE,
  id_obra INT,
  id_artista INT,
  CONSTRAINT fk_reto_obra FOREIGN KEY (id_obra) REFERENCES obras(id_obra),
  CONSTRAINT fk_reto_artista FOREIGN KEY (id_artista) REFERENCES artistas(id_artista)
) ENGINE=InnoDB;

-- ======================================================
-- ESTILOS ARTÍSTICOS
-- ======================================================
INSERT INTO estilos (nombre, periodo, descripcion) VALUES
('Renacimiento', 's. XV–XVI', 'Equilibrio, perspectiva, armonía y retorno a la antigüedad clásica.'),
('Barroco', 's. XVII', 'Dramatismo, teatralidad y contraste de luces; busca conmover al espectador.'),
('Surrealismo', 's. XX', 'Exploración del subconsciente, los sueños y lo irracional mediante imágenes simbólicas.');

-- ======================================================
-- ARTISTAS
-- ======================================================
INSERT INTO artistas (nombre, lugar_nacimiento, anio_nacimiento, nacionalidad, estilo_principal, biografia, imagen_url) VALUES
('Leonardo da Vinci', 'Vinci (Italia)', 1452, 'Italiana', 'Renacimiento', 'Pintor, inventor y científico del Alto Renacimiento, autor de La Última Cena y La Gioconda.', 'assets/img/leonardo.jpg'),
('Rembrandt van Rijn', 'Leiden (Países Bajos)', 1606, 'Neerlandesa', 'Barroco', 'Maestro del claroscuro y uno de los grandes pintores del Siglo de Oro neerlandés.', 'assets/img/rembrandt.jpg'),
('Salvador Dalí', 'Figueres (España)', 1904, 'Española', 'Surrealismo', 'Pintor surrealista conocido por su imaginación desbordante y su estilo onírico.', 'assets/img/dali.jpg'),
('Michelangelo Merisi da Caravaggio', 'Milán (Italia)', 1571, 'Italiana', 'Barroco', 'Pintor italiano precursor del Barroco, célebre por su dramatismo y uso del claroscuro.', 'assets/img/caravaggio.jpg');

-- ======================================================
-- OBRAS DE ARTE
-- ======================================================
INSERT INTO obras (titulo, anio, artista_id, estilo_id, museo, licencia, imagen_url) VALUES
('La Última Cena', 1498, 1, 1, 'Convento de Santa Maria delle Grazie (Milán)', 'Dominio público', 'assets/img/ultima_cena.jpg'),
('La Resurrección de Lázaro', 1630, 2, 2, 'Museo del Hermitage (San Petersburgo)', 'Dominio público', 'assets/img/resurreccion_lazaro.jpg'),
('Cristo de San Juan de la Cruz', 1951, 3, 3, 'Kelvingrove Art Gallery (Glasgow)', 'Dominio público', 'assets/img/cristo_sanjuan.jpg'),
('La Crucifixión de San Pedro', 1601, 4, 2, 'Santa María del Popolo (Roma)', 'Dominio público', 'assets/img/crucifixion_pedro.jpg');
