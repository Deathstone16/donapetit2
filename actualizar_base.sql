-- Cambios sobre la base original. Se puede ejecutar mas de una vez.
USE donappetit;

ALTER TABLE direcciones
  ADD COLUMN IF NOT EXISTS piso          VARCHAR(10)  NOT NULL DEFAULT '',
  ADD COLUMN IF NOT EXISTS departamento  VARCHAR(10)  NOT NULL DEFAULT '',
  ADD COLUMN IF NOT EXISTS entre_calles  VARCHAR(100) NOT NULL DEFAULT '',
  ADD COLUMN IF NOT EXISTS ciudad        VARCHAR(50)  NOT NULL DEFAULT '',
  ADD COLUMN IF NOT EXISTS provincia     VARCHAR(50)  NOT NULL DEFAULT '',
  ADD COLUMN IF NOT EXISTS codigo_postal VARCHAR(10)  NOT NULL DEFAULT '';

ALTER TABLE productos
  CHANGE COLUMN IF EXISTS comentario descripcion VARCHAR(255) NOT NULL COMMENT 'Marca, empaque, etc.';

ALTER TABLE stock_productos
  CHANGE COLUMN IF EXISTS comentarios descripcion VARCHAR(255) NOT NULL DEFAULT '';

ALTER TABLE stock_productos
  ADD COLUMN IF NOT EXISTS fecha_vencimiento DATE NULL,
  ADD COLUMN IF NOT EXISTS descripcion VARCHAR(255) NOT NULL DEFAULT '';

ALTER TABLE codigo_verificacion
  ADD COLUMN IF NOT EXISTS codigo   VARCHAR(255) NOT NULL DEFAULT '',
  ADD COLUMN IF NOT EXISTS intentos TINYINT NOT NULL DEFAULT 0;

ALTER TABLE receptor ADD COLUMN IF NOT EXISTS radio_km DECIMAL(4,1) NULL;

CREATE TABLE IF NOT EXISTS notificaciones (
  id_notificacion INT(11) NOT NULL AUTO_INCREMENT,
  id_usuario      INT(11) NOT NULL,
  id_donante      INT(11) NOT NULL,
  mensaje         VARCHAR(255) NOT NULL,
  leida           TINYINT(1) NOT NULL DEFAULT 0,
  create_at       DATETIME NOT NULL,
  PRIMARY KEY (id_notificacion),
  CONSTRAINT fk_notif_usuario FOREIGN KEY (id_usuario) REFERENCES usuarios(id_usuario) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE IF NOT EXISTS configuracion (
  clave VARCHAR(50)  NOT NULL PRIMARY KEY,
  valor VARCHAR(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT IGNORE INTO configuracion (clave, valor) VALUES ('radio_km', '5');
