-- =====================================================================
-- Bar Stock · script de creación de la base de datos y datos de prueba
-- MySQL / MariaDB. Equivale a: php artisan migrate:fresh --seed
-- Usuario de prueba: encargado@bar.test / barcopas
-- =====================================================================

DROP DATABASE IF EXISTS bar_stock;
CREATE DATABASE bar_stock CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE bar_stock;

CREATE TABLE users (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL UNIQUE,
    email_verified_at TIMESTAMP NULL,
    password VARCHAR(255) NOT NULL,
    remember_token VARCHAR(100) NULL,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL
) ENGINE=InnoDB;

CREATE TABLE categorias (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(50) NOT NULL UNIQUE,
    descripcion VARCHAR(255) NULL,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL
) ENGINE=InnoDB;

-- Relación 1:N: una categoría tiene muchos productos.
-- ON DELETE RESTRICT: no se puede borrar una categoría con productos.
CREATE TABLE productos (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    categoria_id BIGINT UNSIGNED NOT NULL,
    precio DECIMAL(8,2) NOT NULL,
    stock INT UNSIGNED NOT NULL DEFAULT 0,
    stock_minimo INT UNSIGNED NOT NULL DEFAULT 0,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    CONSTRAINT productos_categoria_id_foreign
        FOREIGN KEY (categoria_id) REFERENCES categorias (id) ON DELETE RESTRICT
) ENGINE=InnoDB;

CREATE TABLE cocteles (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL UNIQUE,
    precio DECIMAL(6,2) NOT NULL,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL
) ENGINE=InnoDB;

-- Relación N:M: tabla pivote con un dato propio (cantidad_ml).
-- Al borrar un cóctel se borra su receta (CASCADE);
-- un producto usado en algún cóctel no se puede borrar (RESTRICT).
CREATE TABLE coctel_producto (
    coctel_id BIGINT UNSIGNED NOT NULL,
    producto_id BIGINT UNSIGNED NOT NULL,
    cantidad_ml SMALLINT UNSIGNED NOT NULL,
    PRIMARY KEY (coctel_id, producto_id),
    CONSTRAINT coctel_producto_coctel_id_foreign
        FOREIGN KEY (coctel_id) REFERENCES cocteles (id) ON DELETE CASCADE,
    CONSTRAINT coctel_producto_producto_id_foreign
        FOREIGN KEY (producto_id) REFERENCES productos (id) ON DELETE RESTRICT
) ENGINE=InnoDB;

-- ------------------------- Datos de prueba ---------------------------

INSERT INTO users (id, name, email, password, created_at, updated_at) VALUES
(1, 'Encargado', 'encargado@bar.test', '$2y$12$1S5Kfrnwn/t/cpbM5XoGaefXPiDIPeEO5a7symRS0BgHnYiu/ccdO', NOW(), NOW());

INSERT INTO categorias (id, nombre, descripcion, created_at, updated_at) VALUES
(1, 'Ginebras', 'Ginebras para gin tonic y combinados', NOW(), NOW()),
(2, 'Rones', 'Rones blancos y añejos', NOW(), NOW()),
(3, 'Vodkas', NULL, NOW(), NOW()),
(4, 'Whiskies', 'Whisky escocés, bourbon y Tennessee', NOW(), NOW()),
(5, 'Tequilas', NULL, NOW(), NOW()),
(6, 'Licores', 'Licores y cremas', NOW(), NOW()),
(7, 'Refrescos y tónicas', 'Mezcladores: tónicas, colas, ginger beer, soda', NOW(), NOW()),
(8, 'Cervezas', 'Botellines y tercios', NOW(), NOW()),
(9, 'Zumos y siropes', 'Ingredientes para coctelería', NOW(), NOW());

INSERT INTO productos (id, nombre, categoria_id, precio, stock, stock_minimo, created_at, updated_at) VALUES
(1, 'Tanqueray London Dry', 1, 18.50, 6, 3, NOW(), NOW()),
(2, 'Hendrick''s', 1, 29.90, 2, 2, NOW(), NOW()),
(3, 'Bombay Sapphire', 1, 19.75, 5, 3, NOW(), NOW()),
(4, 'Puerto de Indias Fresa', 1, 16.40, 4, 2, NOW(), NOW()),
(5, 'Seagram''s', 1, 15.20, 8, 4, NOW(), NOW()),
(6, 'Barceló Añejo', 2, 14.90, 7, 3, NOW(), NOW()),
(7, 'Brugal Añejo', 2, 15.50, 1, 3, NOW(), NOW()),
(8, 'Bacardí Carta Blanca', 2, 13.80, 6, 3, NOW(), NOW()),
(9, 'Havana Club 7 años', 2, 21.00, 3, 2, NOW(), NOW()),
(10, 'Absolut', 3, 15.90, 5, 2, NOW(), NOW()),
(11, 'Smirnoff', 3, 13.50, 4, 2, NOW(), NOW()),
(12, 'Grey Goose', 3, 34.00, 1, 1, NOW(), NOW()),
(13, 'J&B', 4, 14.20, 6, 3, NOW(), NOW()),
(14, 'Ballantine''s', 4, 14.60, 5, 3, NOW(), NOW()),
(15, 'Jack Daniel''s', 4, 22.90, 2, 2, NOW(), NOW()),
(16, 'José Cuervo Especial', 5, 17.30, 3, 2, NOW(), NOW()),
(17, 'Cointreau', 6, 19.90, 2, 1, NOW(), NOW()),
(18, 'Licor 43', 6, 16.80, 3, 2, NOW(), NOW()),
(19, 'Baileys', 6, 14.50, 0, 2, NOW(), NOW()),
(20, 'Jägermeister', 6, 17.60, 4, 2, NOW(), NOW()),
(21, 'Tónica Schweppes', 7, 0.65, 96, 48, NOW(), NOW()),
(22, 'Tónica Fever-Tree', 7, 1.10, 40, 24, NOW(), NOW()),
(23, 'Coca-Cola', 7, 0.70, 72, 48, NOW(), NOW()),
(24, 'Coca-Cola Zero', 7, 0.70, 30, 24, NOW(), NOW()),
(25, 'Ginger beer', 7, 1.05, 12, 12, NOW(), NOW()),
(26, 'Agua con gas', 7, 0.45, 24, 12, NOW(), NOW()),
(27, 'Mahou 5 Estrellas (tercio)', 8, 0.80, 120, 48, NOW(), NOW()),
(28, 'Estrella Galicia (tercio)', 8, 0.85, 60, 48, NOW(), NOW()),
(29, 'Zumo de lima (1 L)', 9, 4.20, 6, 2, NOW(), NOW()),
(30, 'Zumo de naranja (1 L)', 9, 2.10, 4, 3, NOW(), NOW()),
(31, 'Sirope de azúcar (70 cl)', 9, 5.50, 3, 1, NOW(), NOW());

INSERT INTO cocteles (id, nombre, precio, created_at, updated_at) VALUES
(1, 'Gin tonic', 9.00, NOW(), NOW()),
(2, 'Cuba libre', 8.00, NOW(), NOW()),
(3, 'Mojito', 9.50, NOW(), NOW()),
(4, 'Margarita', 10.00, NOW(), NOW()),
(5, 'Moscow mule', 9.50, NOW(), NOW()),
(6, 'Destornillador', 8.00, NOW(), NOW());

INSERT INTO coctel_producto (coctel_id, producto_id, cantidad_ml) VALUES
(1, 1, 50),
(1, 21, 200),
(2, 6, 50),
(2, 23, 200),
(3, 8, 50),
(3, 29, 30),
(3, 31, 20),
(3, 26, 60),
(4, 16, 50),
(4, 17, 25),
(4, 29, 25),
(5, 10, 50),
(5, 25, 150),
(5, 29, 10),
(6, 11, 50),
(6, 30, 150);
