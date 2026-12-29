-- =====================================================================
-- Bar Stock · 01 · Creación de la base de datos y las tablas
-- MySQL / MariaDB
-- Ejecutar antes que 02_datos_prueba.sql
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
