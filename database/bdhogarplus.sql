-- ============================================================
-- HOGARPLUS - Base de datos (HT02)
-- Sistema web para la gestion de cobros de alquileres
-- Ejecutar en phpMyAdmin (XAMPP) o con: mysql -u root < bdhogarplus.sql
-- ============================================================
--
-- Equivalencia con el sistema anterior (bdsistemax):
--   usuario      -> usuario      (niveles: PROPIETARIO, ENCARGADO, INQUILINO)
--   productos    -> unidad       (cuarto, departamento o tienda que se alquila)
--   clientes     -> inquilino
--   venta        -> pago         (cobro del alquiler)
--   detalleventa -> detallepago
--
-- Usuarios de prueba (datos ficticios, solo para desarrollo):
--   nick: PROPIETARIO   contrasena: Hogar2026   nivel: PROPIETARIO
--   nick: ENCARGADO     contrasena: Hogar2026   nivel: ENCARGADO
--   nick: INQUILINO     contrasena: Hogar2026   nivel: INQUILINO
-- Las contrasenas se guardan con password_hash() (bcrypt). Si una cuenta antigua
-- todavia tiene SHA1, se convierte sola a bcrypt al iniciar sesion.
-- ============================================================

DROP DATABASE IF EXISTS bdhogarplus;
CREATE DATABASE bdhogarplus CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE bdhogarplus;

-- ------------------------------------------------------------
-- usuario: acceso al sistema
-- ------------------------------------------------------------
CREATE TABLE usuario (
  idUsuario INT NOT NULL AUTO_INCREMENT,
  nick      VARCHAR(15)  NOT NULL,
  nombre    VARCHAR(100) NOT NULL,
  pass      VARCHAR(255) NOT NULL,
  correo    VARCHAR(100) DEFAULT NULL,
  nivel     VARCHAR(20)  NOT NULL,
  bloqueo   INT          NOT NULL DEFAULT 1,
  foto      VARCHAR(150) NOT NULL DEFAULT 'foto_perfil/perfil.png',
  PRIMARY KEY (idUsuario),
  UNIQUE KEY uk_usuario_nick (nick)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ------------------------------------------------------------
-- unidad: cuarto, departamento o tienda de un inmueble
-- precio = monto del alquiler mensual
-- ------------------------------------------------------------
CREATE TABLE unidad (
  idUnidad  INT NOT NULL AUTO_INCREMENT,
  Nombre    VARCHAR(100)  NOT NULL,
  Inmueble  VARCHAR(150)  NOT NULL,
  Estado    VARCHAR(45)   NOT NULL,
  precio    DECIMAL(10,2) NOT NULL DEFAULT 0,
  PRIMARY KEY (idUnidad),
  UNIQUE KEY uk_unidad_inmueble (Nombre, Inmueble)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;


-- ------------------------------------------------------------
-- inquilino: persona que alquila
-- idEncargado = usuario (PROPIETARIO o ENCARGADO) que lo registro
-- idUsuario   = cuenta de acceso del inquilino (nivel INQUILINO), opcional
-- bloqueo     = se calcula con la fecha de ingreso (ver bloque_automatico.php)
-- ------------------------------------------------------------
CREATE TABLE inquilino (
  idInquilino  INT NOT NULL AUTO_INCREMENT,
  Nombre       VARCHAR(100) NOT NULL,
  Apellido     VARCHAR(100) DEFAULT NULL,
  dni          VARCHAR(8)   DEFAULT NULL,
  fechaIngreso DATE         NOT NULL,
  Celular      VARCHAR(15)  DEFAULT NULL,
  idEncargado  INT          DEFAULT NULL,
  idUsuario    INT          DEFAULT NULL,
  bloqueo      INT          NOT NULL DEFAULT 0,
  PRIMARY KEY (idInquilino),
  UNIQUE KEY uk_inquilino_dni (dni),
  UNIQUE KEY uk_inquilino_usuario (idUsuario),
  CONSTRAINT fk_inquilino_encargado FOREIGN KEY (idEncargado) REFERENCES usuario (idUsuario) ON DELETE SET NULL,
  CONSTRAINT fk_inquilino_usuario   FOREIGN KEY (idUsuario)   REFERENCES usuario (idUsuario) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ------------------------------------------------------------
-- pago: cabecera del cobro del alquiler
-- ------------------------------------------------------------
CREATE TABLE pago (
  idPago      INT NOT NULL AUTO_INCREMENT,
  fechaPago   DATE          NOT NULL,
  Descripcion VARCHAR(200)  NOT NULL,
  IdInquilino INT           NOT NULL,
  medioPago   VARCHAR(20)   DEFAULT NULL,
  total       DECIMAL(10,2) NOT NULL DEFAULT 0,
  PRIMARY KEY (idPago),
  KEY fk_pago_inquilino (IdInquilino),
  CONSTRAINT fk_pago_inquilino FOREIGN KEY (IdInquilino) REFERENCES inquilino (idInquilino)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ------------------------------------------------------------
-- detallepago: detalle de cada cobro (unidad y meses pagados)
-- Se borra junto con su pago.
-- ------------------------------------------------------------
CREATE TABLE detallepago (
  idDetallePago INT NOT NULL AUTO_INCREMENT,
  IdPago        INT           NOT NULL,
  IdUnidad      INT           NOT NULL,
  meses         INT           NOT NULL DEFAULT 1,
  precio        DECIMAL(10,2) NOT NULL DEFAULT 0,
  subtotal      DECIMAL(10,2) NOT NULL DEFAULT 0,
  PRIMARY KEY (idDetallePago),
  KEY fk_detalle_pago (IdPago),
  KEY fk_detalle_unidad (IdUnidad),
  CONSTRAINT fk_detalle_pago   FOREIGN KEY (IdPago)   REFERENCES pago (idPago) ON DELETE CASCADE,
  CONSTRAINT fk_detalle_unidad FOREIGN KEY (IdUnidad) REFERENCES unidad (idUnidad)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================================
-- Datos de prueba (ficticios)
-- ============================================================
INSERT INTO usuario (nick, nombre, pass, correo, nivel, bloqueo, foto) VALUES
('PROPIETARIO', 'PROPIETARIO DE PRUEBA', '$2y$10$EosdhcUOeYlET/kJtYF/d.esnBv0i.8wdtIZNXJ7sK.mBJr/saUlO', 'propietario@hogarplus.test', 'PROPIETARIO', 1, 'foto_perfil/perfil.png'),
('ENCARGADO',   'ENCARGADO DE PRUEBA',   '$2y$10$EosdhcUOeYlET/kJtYF/d.esnBv0i.8wdtIZNXJ7sK.mBJr/saUlO', 'encargado@hogarplus.test',   'ENCARGADO',   1, 'foto_perfil/perfil.png'),
('INQUILINO',   'INQUILINO DE PRUEBA',   '$2y$10$EosdhcUOeYlET/kJtYF/d.esnBv0i.8wdtIZNXJ7sK.mBJr/saUlO', 'inquilino@hogarplus.test',   'INQUILINO',   1, 'foto_perfil/perfil.png');

INSERT INTO unidad (Nombre, Inmueble, Estado, precio) VALUES
('CUARTO 101',       'EDIFICIO DE PRUEBA - AV. EJEMPLO 100', 'OCUPADO', 350.00),
('DEPARTAMENTO 201', 'EDIFICIO DE PRUEBA - AV. EJEMPLO 100', 'OCUPADO', 900.00),
('TIENDA 1',         'EDIFICIO DE PRUEBA - AV. EJEMPLO 100', 'LIBRE',   1200.00);

-- INQUILINO UNO tiene la cuenta de acceso "INQUILINO" (idUsuario 3).
INSERT INTO inquilino (Nombre, Apellido, dni, fechaIngreso, Celular, idEncargado, idUsuario, bloqueo) VALUES
('INQUILINO', 'UNO', '00000001', '2026-03-01', '900000001', 1, 3,    0),
('INQUILINO', 'DOS', '00000002', '2026-06-15', '900000002', 2, NULL, 0);

INSERT INTO pago (fechaPago, Descripcion, IdInquilino, medioPago, total) VALUES
('2026-11-05', 'CUARTO 101 - 1 MES',       1, 'EFECTIVO',      350.00),
('2026-11-15', 'DEPARTAMENTO 201 - 1 MES', 2, 'TRANSFERENCIA', 900.00);

INSERT INTO detallepago (IdPago, IdUnidad, meses, precio, subtotal) VALUES
(1, 1, 1, 350.00, 350.00),
(2, 2, 1, 900.00, 900.00);
