

CREATE DATABASE IF NOT EXISTS hotel_reservas
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE hotel_reservas;

-- ── Roles ───────────
CREATE TABLE IF NOT EXISTS roles (
    id   INT         NOT NULL AUTO_INCREMENT,
    name VARCHAR(50) NOT NULL,
    PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT IGNORE INTO roles (id, name)
VALUES (1,'Administrador'), (2,'Cliente');

-- ── Tipos de documento ───
CREATE TABLE IF NOT EXISTS documentos (
    id     INT          NOT NULL AUTO_INCREMENT,
    nombre VARCHAR(100) NOT NULL,
    PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT IGNORE INTO documentos (id, nombre)
VALUES
    (1, 'Cédula de Ciudadanía'),
    (2, 'Tarjeta de Identidad'),
    (3, 'Cédula de Extranjería'),
    (4, 'Pasaporte'),
    (5, 'Visa');

-- ── Usuarios ─────────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS usuarios (
    id               INT          NOT NULL AUTO_INCREMENT,
    document_type_id INT,
    document_number  BIGINT       UNIQUE,
    name             VARCHAR(100),
    last_name        VARCHAR(100),
    phone            VARCHAR(20),
    email            VARCHAR(100) UNIQUE,
    password         VARCHAR(255),
    role_id          INT          DEFAULT 1,
    created_at       TIMESTAMP    DEFAULT CURRENT_TIMESTAMP,
    updated_at       TIMESTAMP    DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    CONSTRAINT fk_documento FOREIGN KEY (document_type_id) REFERENCES documentos(id),
    FOREIGN KEY (role_id) REFERENCES roles(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ── Tipos de habitación ──────────────────────────────────────
-- Cada tipo tiene un nombre y precio base
CREATE TABLE IF NOT EXISTS tipos_habitacion (
    id          INT           NOT NULL AUTO_INCREMENT,
    nombre      VARCHAR(100)  NOT NULL,
    descripcion VARCHAR(255),
    precio_base DECIMAL(10,2) NOT NULL DEFAULT 0,
    PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT IGNORE INTO tipos_habitacion (id, nombre, descripcion, precio_base) VALUES
    (1, 'Económica',    'Habitación básica y cómoda, ideal para viajeros con presupuesto ajustado',  80000),
    (2, 'Estándar',     'Habitación de clase media con amenidades completas',                        150000),
    (3, 'Superior',     'Habitación superior con mejor vista y comodidades adicionales',             220000),
    (4, 'Suite',        'Suite de lujo con sala de estar y vistas privilegiadas',                   350000),
    (5, 'Presidencial', 'La experiencia más exclusiva del hotel, con todos los lujos disponibles',  500000);

-- ── Rooms (habitaciones físicas por piso) ────────────────────
-- El piso determina la categoría: piso 1 = más económico, piso 5 = más exclusivo
-- En cada piso hay habitaciones de diferentes tipos, pero predomina el tipo del piso
CREATE TABLE IF NOT EXISTS rooms (
    id               INT          NOT NULL AUTO_INCREMENT,
    number           VARCHAR(10)  NOT NULL UNIQUE,   -- ej: 101, 102, 201...
    floor            TINYINT      NOT NULL,           -- 1 al 5
    type_room_id     INT          NOT NULL,
    status           ENUM('active','maintenance','occupied') NOT NULL DEFAULT 'active',
    PRIMARY KEY (id),
    FOREIGN KEY (type_room_id) REFERENCES tipos_habitacion(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- PISO 1: mayoría Económica, algunas Estándar
INSERT IGNORE INTO rooms (id, number, floor, type_room_id, status) VALUES
    (1,  '101', 1, 1, 'active'),
    (2,  '102', 1, 1, 'active'),
    (3,  '103', 1, 1, 'active'),
    (4,  '104', 1, 2, 'active'),
    (5,  '105', 1, 2, 'active');

-- PISO 2: mayoría Estándar, algunas Económica y Superior
INSERT IGNORE INTO rooms (id, number, floor, type_room_id, status) VALUES
    (6,  '201', 2, 1, 'active'),
    (7,  '202', 2, 2, 'active'),
    (8,  '203', 2, 2, 'active'),
    (9,  '204', 2, 2, 'active'),
    (10, '205', 2, 3, 'active');

-- PISO 3: mayoría Superior, algunas Estándar y Suite
INSERT IGNORE INTO rooms (id, number, floor, type_room_id, status) VALUES
    (11, '301', 3, 2, 'active'),
    (12, '302', 3, 3, 'active'),
    (13, '303', 3, 3, 'active'),
    (14, '304', 3, 3, 'active'),
    (15, '305', 3, 4, 'active');

-- PISO 4: mayoría Suite, algunas Superior y Presidencial
INSERT IGNORE INTO rooms (id, number, floor, type_room_id, status) VALUES
    (16, '401', 4, 3, 'active'),
    (17, '402', 4, 4, 'active'),
    (18, '403', 4, 4, 'active'),
    (19, '404', 4, 4, 'active'),
    (20, '405', 4, 5, 'active');

-- PISO 5: todas Presidencial y Suite de primer nivel
INSERT IGNORE INTO rooms (id, number, floor, type_room_id, status) VALUES
    (21, '501', 5, 4, 'active'),
    (22, '502', 5, 5, 'active'),
    (23, '503', 5, 5, 'active'),
    (24, '504', 5, 5, 'active'),
    (25, '505', 5, 5, 'active');

-- ── Reservas ─────────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS reservas (
    id                    INT           NOT NULL AUTO_INCREMENT,
    user_id               INT           NOT NULL,
    habitacion_id         INT           NOT NULL,
    fecha_entrada         DATE          NOT NULL,
    fecha_salida          DATE          NOT NULL,
    numero_personas       INT           NOT NULL DEFAULT 1,
    comida                VARCHAR(80)   NOT NULL DEFAULT 'Todo incluido',
    servicios_adicionales VARCHAR(120)  NOT NULL DEFAULT 'Estacionamiento',
    precio                DECIMAL(10,2) NOT NULL DEFAULT 0,
    metodo_pago           VARCHAR(50)   NOT NULL DEFAULT 'Tarjeta de crédito',
    created_at            TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    FOREIGN KEY (user_id)       REFERENCES usuarios(id),
    FOREIGN KEY (habitacion_id) REFERENCES rooms(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Usuario admin de prueba (contrasena: Admin123456!)
-- Hash generado con: password_hash('Admin123456!', PASSWORD_BCRYPT, ['cost' => 12])
INSERT IGNORE INTO usuarios (id, document_type_id, document_number, name, last_name, phone, email, password, role_id)
VALUES (1, 1, 1000000000, 'Admin', 'Hotel', '3001234567', 'admin@hotel.com', '$2y$12$0krCGWGJeKSv2YbFZ6QYmuvD.4uOQvu/fz2qj1cI1SPRYTBpMaHMe', 1);
