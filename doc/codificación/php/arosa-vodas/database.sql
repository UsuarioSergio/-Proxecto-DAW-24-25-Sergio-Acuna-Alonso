CREATE DATABASE IF NOT EXISTS arosa_vodas CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE arosa_vodas;

CREATE TABLE Usuario (
    id_usuario INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    telefono VARCHAR(20) NOT NULL,
    password VARCHAR(255) NOT NULL,
    fecha_boda DATE NULL,
    fecha_registro TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE Cliente (
    id_cliente INT AUTO_INCREMENT PRIMARY KEY,
    nombre_comercial VARCHAR(150) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    telefono VARCHAR(20) NOT NULL,
    password VARCHAR(255) NOT NULL,
    descripcion TEXT NULL,
    ubicacion VARCHAR(100) DEFAULT 'O Salnés / Ría de Arousa',
    fecha_registro TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE TipoSuscripcion (
    id_tipo INT AUTO_INCREMENT PRIMARY KEY,
    nombre_plan VARCHAR(50) NOT NULL,
    precio_mensual DECIMAL(10, 2) NOT NULL,
    max_fotos INT NOT NULL,
    max_videos INT NOT NULL,
    destacado BOOLEAN DEFAULT FALSE
);

INSERT INTO TipoSuscripcion (id_tipo, nombre_plan, precio_mensual, max_fotos, max_videos, destacado) VALUES
(1, 'Plan Básico', 0.00, 5, 1, FALSE),
(2, 'Plan Profesional', 19.99, 20, 3, TRUE);

CREATE TABLE Suscripcion (
    id_suscripcion INT AUTO_INCREMENT PRIMARY KEY,
    id_cliente INT NOT NULL,
    id_tipo INT NOT NULL,
    fecha_inicio DATE NOT NULL,
    fecha_fin DATE NOT NULL,
    estado ENUM('activa', 'caducada', 'cancelada') DEFAULT 'activa',
    FOREIGN KEY (id_cliente) REFERENCES Cliente(id_cliente) ON DELETE CASCADE,
    FOREIGN KEY (id_tipo) REFERENCES TipoSuscripcion(id_tipo)
);

CREATE TABLE Productos (
    id_producto INT AUTO_INCREMENT PRIMARY KEY,
    nombre_categoria VARCHAR(100) NOT NULL,
    slug VARCHAR(50) NOT NULL UNIQUE
);

INSERT INTO Productos (id_producto, nombre_categoria, slug) VALUES
(1, 'Fotografía e Vídeo', 'fotografia'),
(2, 'Pazos e Espazos', 'pazos'),
(3, 'Catering e Banquetes', 'catering'),
(4, 'Música e Animación', 'musica');

CREATE TABLE Servicios (
    id_servicio INT AUTO_INCREMENT PRIMARY KEY,
    id_cliente INT NOT NULL,
    id_producto INT NOT NULL,
    titulo VARCHAR(150) NOT NULL,
    descripcion TEXT NOT NULL,
    precio DECIMAL(10, 2) NOT NULL,
    creado_en TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_cliente) REFERENCES Cliente(id_cliente) ON DELETE CASCADE,
    FOREIGN KEY (id_producto) REFERENCES Productos(id_producto)
);

CREATE TABLE Multimedia (
    id_media INT AUTO_INCREMENT PRIMARY KEY,
    id_servicio INT NOT NULL,
    tipo ENUM('imagen', 'video') DEFAULT 'imagen',
    url_archivo VARCHAR(255) NOT NULL,
    es_portada BOOLEAN DEFAULT TRUE,
    FOREIGN KEY (id_servicio) REFERENCES Servicios(id_servicio) ON DELETE CASCADE
);

CREATE TABLE Resenas (
    id_resena INT AUTO_INCREMENT PRIMARY KEY,
    id_usuario INT NOT NULL,
    id_servicio INT NOT NULL,
    puntuacion TINYINT NOT NULL CHECK (puntuacion BETWEEN 1 AND 5),
    comentario TEXT NOT NULL,
    fecha TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_usuario) REFERENCES Usuario(id_usuario) ON DELETE CASCADE,
    FOREIGN KEY (id_servicio) REFERENCES Servicios(id_servicio) ON DELETE CASCADE
);

-- Cliente provedor inicial (contrasinal de proba: 123456)
INSERT INTO Cliente (id_cliente, nombre_comercial, email, telefono, password, descripcion, ubicacion) VALUES
(
    1,
    'Pazo da Ría Arousa',
    'contacto@pazodaria.gal',
    '986000111',
    '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi',
    'Espazo señorial con xardíns centenarios e vistas á ría para vodas de día e de noite.',
    'Cambados / Ría de Arousa'
);

-- Subscrición activa (Plan Profesional) para o cliente inicial
INSERT INTO Suscripcion (id_cliente, id_tipo, fecha_inicio, fecha_fin, estado) VALUES
(1, 2, CURDATE(), DATE_ADD(CURDATE(), INTERVAL 1 MONTH), 'activa');

-- Servizo inicial na categoría 2 (Pazos e Espazos)
INSERT INTO Servicios (id_servicio, id_cliente, id_producto, titulo, descripcion, precio) VALUES
(
    1,
    1,
    2,
    'Celebración Completa en Xardíns e Salón Principal',
    'Inclúe uso exclusivo dos xardíns para cóctel, salón acristalado con capacidade para 180 convidados e espazo exterior para cerimonia civil.',
    4500.00
);

-- Imaxe de portada inicial para o servizo
INSERT INTO Multimedia (id_servicio, tipo, url_archivo, es_portada) VALUES
(
    1,
    'imagen',
    'https://hips.hearstapps.com/hmg-prod/images/nh-collection-real-casino-madrid-meeting-room-salon-real-banquet-set-up-691330396effc.jpg',
    TRUE
);

-- Usuario parella inicial (contrasinal de proba: 123456) e reseña de exemplo
INSERT INTO Usuario (id_usuario, nombre, email, telefono, password, fecha_boda) VALUES
(
    1,
    'Sofía e Mateo',
    'sofia.mateo@exemplo.gal',
    '600111222',
    '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi',
    '2026-09-12'
);

INSERT INTO Resenas (id_usuario, id_servicio, puntuacion, comentario) VALUES
(
    1,
    1,
    5,
    'Un lugar espectacular. Os xardíns ao atardecer quedaron incribles nas fotos e o trato foi moi bo.'
);