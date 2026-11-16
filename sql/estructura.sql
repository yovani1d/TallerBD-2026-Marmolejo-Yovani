CREATE DATABASE IF NOT EXISTS prestamos_tecnologicos
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE prestamos_tecnologicos;

CREATE TABLE usuarios_sistema (
id_usuario INT AUTO_INCREMENT PRIMARY KEY,
nombre VARCHAR(100) NOT NULL,
username VARCHAR(50) NOT NULL UNIQUE,
password_hash VARCHAR(255) NOT NULL,
rol ENUM('admin', 'consulta') NOT NULL DEFAULT 'consulta',
activo TINYINT(1) NOT NULL DEFAULT 1,
fecha_registro DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE solicitantes (
id_solicitante INT AUTO_INCREMENT PRIMARY KEY,
num_empleado VARCHAR(30) NOT NULL UNIQUE,
nombre_completo VARCHAR(120) NOT NULL,
departamento VARCHAR(100) NOT NULL,
activo TINYINT(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB;


CREATE TABLE categorias (
id_categoria INT AUTO_INCREMENT PRIMARY KEY,
nombre VARCHAR(60) NOT NULL UNIQUE,
descripcion VARCHAR(200) NULL
) ENGINE=InnoDB;

CREATE TABLE equipos (
id_equipo INT AUTO_INCREMENT PRIMARY KEY,
codigo_inventario VARCHAR(50) NOT NULL UNIQUE,
descripcion VARCHAR(150) NOT NULL,
marca_modelo VARCHAR(100) NOT NULL,
id_categoria INT NOT NULL,
estado ENUM('disponible', 'prestado', 'mantenimiento', 'baja') NOT NULL DEFAULT 'disponible',
fecha_alta DATE NOT NULL DEFAULT (CURRENT_DATE),
   CONSTRAINT fk_equipos_categoria
   FOREIGN KEY (id_categoria) REFERENCES categorias(id_categoria)
   ON UPDATE CASCADE
ON DELETE RESTRICT
) ENGINE=InnoDB;

CREATE TABLE prestamos (
id_prestamo INT AUTO_INCREMENT PRIMARY KEY,
id_equipo INT NOT NULL,
id_solicitante INT NOT NULL,
id_usuario_entrega INT NOT NULL,
fecha_prestamo DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
fecha_devolucion_prevista DATETIME NOT NULL,
fecha_devolucion_real DATETIME NULL,
condicion_devolucion ENUM('buena', 'con_falla') NULL,
observaciones TEXT NULL,
   CONSTRAINT fk_prestamos_equipo
   FOREIGN KEY (id_equipo) REFERENCES equipos(id_equipo)
ON UPDATE CASCADE
   ON DELETE RESTRICT,
  CONSTRAINT fk_prestamos_solicitante
   FOREIGN KEY (id_solicitante) REFERENCES solicitantes(id_solicitante)
   ON UPDATE CASCADE
  ON DELETE RESTRICT,
   CONSTRAINT fk_prestamos_usuario
   FOREIGN KEY (id_usuario_entrega) REFERENCES usuarios_sistema(id_usuario)
  ON UPDATE CASCADE
   ON DELETE RESTRICT
) ENGINE=InnoDB;
