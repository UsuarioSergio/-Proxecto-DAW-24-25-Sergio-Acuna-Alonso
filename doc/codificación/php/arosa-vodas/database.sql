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
    ubicacion VARCHAR(100) DEFAULT 'O SalnÃ©s / RÃ­a de Arousa',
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
(1, 'Plan BÃ¡sico', 0.00, 5, 1, FALSE),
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
(1, 'FotografÃ­a e VÃ­deo', 'fotografia'),
(2, 'Pazos e Espazos', 'pazos'),
(3, 'Catering e Banquetes', 'catering'),
(4, 'MÃºsica e AnimaciÃ³n', 'musica');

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