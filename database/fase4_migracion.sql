-- Fase 4: imagen de producto (se guarda el archivo en uploads/ y aquí solo la ruta)
USE cd_trapiche;
ALTER TABLE productos ADD COLUMN IF NOT EXISTS imagen VARCHAR(120) NULL AFTER precio;
