-- ============================================================
-- HOGARPLUS - Migracion a la version 2 (conserva los datos)
-- Solo para bases creadas con la version anterior de bdhogarplus.sql.
-- Una instalacion nueva debe usar directamente bdhogarplus.sql.
--
-- Cambios:
--   * usuario.pass admite hashes bcrypt (password_hash).
--   * inquilino.fechaIngreso y pago.fechaPago pasan de texto a DATE.
--   * inquilino.encargado (nombre en texto) se reemplaza por
--     inquilino.idEncargado -> usuario.idUsuario.
--   * inquilino.idUsuario: cuenta de acceso (nivel INQUILINO) del inquilino.
--   * DNI unico.
--   * Al borrar un pago se borran sus detalles (ON DELETE CASCADE).
-- ============================================================
USE bdhogarplus;

ALTER TABLE usuario MODIFY pass VARCHAR(255) NOT NULL;

-- ---------- inquilino ----------
UPDATE inquilino
   SET fechaIngreso = DATE_FORMAT(STR_TO_DATE(fechaIngreso, '%d/%m/%Y'), '%Y-%m-%d')
 WHERE fechaIngreso LIKE '%/%/%';
ALTER TABLE inquilino MODIFY fechaIngreso DATE NOT NULL;

ALTER TABLE inquilino
  ADD COLUMN idEncargado INT NULL AFTER Celular,
  ADD COLUMN idUsuario   INT NULL AFTER idEncargado;

UPDATE inquilino i
  JOIN usuario u ON u.nombre = i.encargado
   SET i.idEncargado = u.idUsuario;

ALTER TABLE inquilino
  DROP COLUMN encargado,
  ADD UNIQUE KEY uk_inquilino_dni (dni),
  ADD UNIQUE KEY uk_inquilino_usuario (idUsuario),
  ADD CONSTRAINT fk_inquilino_encargado FOREIGN KEY (idEncargado) REFERENCES usuario (idUsuario) ON DELETE SET NULL,
  ADD CONSTRAINT fk_inquilino_usuario   FOREIGN KEY (idUsuario)   REFERENCES usuario (idUsuario) ON DELETE SET NULL;

-- Vincular la cuenta de prueba INQUILINO con el inquilino de prueba "INQUILINO UNO".
UPDATE inquilino i
  JOIN usuario u ON u.nick = 'INQUILINO'
   SET i.idUsuario = u.idUsuario
 WHERE i.dni = '00000001' AND i.idUsuario IS NULL;

-- ---------- pago ----------
UPDATE pago
   SET fechaPago = DATE_FORMAT(STR_TO_DATE(fechaPago, '%d/%m/%Y'), '%Y-%m-%d')
 WHERE fechaPago LIKE '%/%/%';
ALTER TABLE pago MODIFY fechaPago DATE NOT NULL;

-- ---------- detallepago ----------
ALTER TABLE detallepago DROP FOREIGN KEY fk_detalle_pago;
ALTER TABLE detallepago
  ADD CONSTRAINT fk_detalle_pago FOREIGN KEY (IdPago) REFERENCES pago (idPago) ON DELETE CASCADE;
