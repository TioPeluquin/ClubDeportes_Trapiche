-- Fase 5: contraseña temporal de un solo uso.
-- Ejecutar DESPUÉS de fase1_migracion.sql y fase4_migracion.sql. Es idempotente.
ALTER TABLE usuarios ADD COLUMN IF NOT EXISTS debe_cambiar_clave TINYINT(1) NOT NULL DEFAULT 0 AFTER activo;
