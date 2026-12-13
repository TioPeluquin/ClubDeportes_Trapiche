-- =====================================================================
-- CD TRAPICHE · FASE 1 · MIGRACION: BASE DE DATOS BLINDADA
-- Se aplica SOBRE tu base cd_trapiche actual (la del dump original).
-- No borra datos. Se puede ejecutar mas de una vez sin romperse.
-- Motor: MariaDB 10.5+ (XAMPP). Cotejamiento: utf8mb4.
-- =====================================================================
SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

-- ---------------------------------------------------------------------
-- 0. CORRECCION DE DATOS: el jugador Ignacio Castillo tenia fecha de
--    nacimiento 0000-00-00 (invalida). Se deja un valor provisional;
--    corrigelo desde el CRUD con tu fecha real.
-- ---------------------------------------------------------------------
UPDATE jugadores SET fecha_nacimiento = '2000-01-01'
 WHERE fecha_nacimiento = '0000-00-00';

-- ---------------------------------------------------------------------
-- 1. TIPOS, VALORES POR DEFECTO Y CAMPOS DEMASIADO CORTOS
-- ---------------------------------------------------------------------
ALTER TABLE jugadores      MODIFY localidad VARCHAR(40) NOT NULL;
ALTER TABLE clientes       MODIFY nombre_cliente VARCHAR(40) NOT NULL;
ALTER TABLE simpatizantes  MODIFY nombre_simpatizante VARCHAR(40) NOT NULL;
ALTER TABLE directiva      MODIFY estado TINYINT(1) NOT NULL DEFAULT 1;
ALTER TABLE ventas_productos MODIFY precio_unitario INT(11) NOT NULL DEFAULT 0;

-- ---------------------------------------------------------------------
-- 2. UNICIDAD: lo que no debe repetirse
-- ---------------------------------------------------------------------
ALTER TABLE directiva            ADD UNIQUE KEY IF NOT EXISTS uq_directiva_correo (correo);
ALTER TABLE trabajadores         ADD UNIQUE KEY IF NOT EXISTS uq_trabajadores_correo (correo);
ALTER TABLE asociacion_deportiva ADD UNIQUE KEY IF NOT EXISTS uq_asociacion_siglas (siglas);
ALTER TABLE asociacion_deportiva ADD UNIQUE KEY IF NOT EXISTS uq_asociacion_correo (correo);
ALTER TABLE simpatizantes        ADD UNIQUE KEY IF NOT EXISTS uq_simpatizantes_correo (correo);
ALTER TABLE productos            ADD UNIQUE KEY IF NOT EXISTS uq_productos_nombre (nombre);
ALTER TABLE calendario_actividades ADD UNIQUE KEY IF NOT EXISTS uq_calendario_actividad (fecha, tipo_actividad, id_asociacion);
ALTER TABLE asistencia_jugadores   ADD UNIQUE KEY IF NOT EXISTS uq_asist_jug (rut_jugador, id_actividad);
ALTER TABLE asistencia_trabajadores ADD UNIQUE KEY IF NOT EXISTS uq_asist_trab (rut_trabajador, id_actividad);
ALTER TABLE ventas_productos     ADD UNIQUE KEY IF NOT EXISTS uq_detalle_producto (id_venta, id_producto);
ALTER TABLE movimientos_tesoreria ADD UNIQUE KEY IF NOT EXISTS uq_mov_venta (id_venta);
ALTER TABLE movimientos_tesoreria ADD UNIQUE KEY IF NOT EXISTS uq_mov_donacion (id_donacion);
ALTER TABLE movimientos_tesoreria ADD UNIQUE KEY IF NOT EXISTS uq_mov_pago (id_pago);

-- ---------------------------------------------------------------------
-- 3. RESTRICCIONES CHECK: reglas de dominio que el motor hace cumplir
-- ---------------------------------------------------------------------
ALTER TABLE jugadores
  ADD CONSTRAINT IF NOT EXISTS ck_jug_rut      CHECK (rut_jugador REGEXP '^[0-9]{7,8}-[0-9Kk]$'),
  ADD CONSTRAINT IF NOT EXISTS ck_jug_contrato CHECK (contrato IN ('Pagado','No pagado','Invitado')),
  ADD CONSTRAINT IF NOT EXISTS ck_jug_posicion CHECK (posicion IN ('Arquero','Defensa','Mediocampista','Delantero')),
  ADD CONSTRAINT IF NOT EXISTS ck_jug_altura   CHECK (altura BETWEEN 1.00 AND 2.50),
  ADD CONSTRAINT IF NOT EXISTS ck_jug_peso     CHECK (peso BETWEEN 30 AND 200),
  ADD CONSTRAINT IF NOT EXISTS ck_jug_tel      CHECK (n_telefono IS NULL OR n_telefono REGEXP '^\\+?[0-9]{8,14}$');

ALTER TABLE trabajadores
  ADD CONSTRAINT IF NOT EXISTS ck_trab_rut      CHECK (rut_trabajador REGEXP '^[0-9]{7,8}-[0-9Kk]$'),
  ADD CONSTRAINT IF NOT EXISTS ck_trab_contrato CHECK (tipo_contrato IN ('Indefinido','Plazo fijo','Honorarios')),
  ADD CONSTRAINT IF NOT EXISTS ck_trab_correo   CHECK (correo REGEXP '^[^@ ]+@[^@ ]+\\.[^@ ]+$');

ALTER TABLE directiva
  ADD CONSTRAINT IF NOT EXISTS ck_dir_rut    CHECK (rut_directiva REGEXP '^[0-9]{7,8}-[0-9Kk]$'),
  ADD CONSTRAINT IF NOT EXISTS ck_dir_cargo  CHECK (cargo IN ('Presidente','Vicepresidente','Tesorero','Secretaria','Director')),
  ADD CONSTRAINT IF NOT EXISTS ck_dir_estado CHECK (estado IN (0,1)),
  ADD CONSTRAINT IF NOT EXISTS ck_dir_correo CHECK (correo REGEXP '^[^@ ]+@[^@ ]+\\.[^@ ]+$');

ALTER TABLE clientes
  ADD CONSTRAINT IF NOT EXISTS ck_cli_rut     CHECK (rut_cliente REGEXP '^[0-9]{7,8}-[0-9Kk]$'),
  ADD CONSTRAINT IF NOT EXISTS ck_cli_tel     CHECK (n_telefono REGEXP '^\\+?[0-9]{8,14}$'),
  ADD CONSTRAINT IF NOT EXISTS ck_cli_compras CHECK (cant_compras >= 0);

ALTER TABLE simpatizantes
  ADD CONSTRAINT IF NOT EXISTS ck_simp_correo CHECK (correo IS NULL OR correo REGEXP '^[^@ ]+@[^@ ]+\\.[^@ ]+$'),
  ADD CONSTRAINT IF NOT EXISTS ck_simp_tel    CHECK (n_telefono REGEXP '^\\+?[0-9]{8,14}$'),
  ADD CONSTRAINT IF NOT EXISTS ck_simp_don    CHECK (cant_donaciones >= 0);

ALTER TABLE asociacion_deportiva
  ADD CONSTRAINT IF NOT EXISTS ck_aso_correo CHECK (correo REGEXP '^[^@ ]+@[^@ ]+\\.[^@ ]+$'),
  ADD CONSTRAINT IF NOT EXISTS ck_aso_tel    CHECK (n_telefono REGEXP '^\\+?[0-9]{8,14}$'),
  ADD CONSTRAINT IF NOT EXISTS ck_aso_malla  CHECK (malla_enviada IN (0,1));

ALTER TABLE calendario_actividades
  ADD CONSTRAINT IF NOT EXISTS ck_cal_tipo CHECK (tipo_actividad IN ('Partido','Venta','Rifa'));

ALTER TABLE productos
  ADD CONSTRAINT IF NOT EXISTS ck_prod_stock  CHECK (stock >= 0),
  ADD CONSTRAINT IF NOT EXISTS ck_prod_precio CHECK (precio > 0);

ALTER TABLE ventas
  ADD CONSTRAINT IF NOT EXISTS ck_vta_total CHECK (total >= 0);

ALTER TABLE ventas_productos
  ADD CONSTRAINT IF NOT EXISTS ck_det_cant   CHECK (cantidad > 0),
  ADD CONSTRAINT IF NOT EXISTS ck_det_precio CHECK (precio_unitario >= 0);

ALTER TABLE donaciones
  ADD CONSTRAINT IF NOT EXISTS ck_don_monto CHECK (monto > 0);

ALTER TABLE pago_sueldos
  ADD CONSTRAINT IF NOT EXISTS ck_pago_monto  CHECK (monto_total > 0),
  ADD CONSTRAINT IF NOT EXISTS ck_pago_estado CHECK (estado IN ('pendiente','pagado','anulado')),
  -- se paga a UN jugador o a UN trabajador, nunca a ambos ni a ninguno
  ADD CONSTRAINT IF NOT EXISTS ck_pago_benef  CHECK ((rut_jugador IS NULL) <> (rut_trabajador IS NULL));

ALTER TABLE movimientos_tesoreria
  ADD CONSTRAINT IF NOT EXISTS ck_mov_tipo   CHECK (tipo IN ('ingreso','egreso')),
  ADD CONSTRAINT IF NOT EXISTS ck_mov_monto  CHECK (monto > 0),
  -- como maximo un origen (venta, donacion o pago) y coherente con el tipo
  ADD CONSTRAINT IF NOT EXISTS ck_mov_origen CHECK (
        ((id_venta IS NOT NULL) + (id_donacion IS NOT NULL) + (id_pago IS NOT NULL)) <= 1
    AND (id_pago IS NULL OR tipo = 'egreso')
    AND ((id_venta IS NULL AND id_donacion IS NULL) OR tipo = 'ingreso'));

-- ---------------------------------------------------------------------
-- 4. CLAVES FORANEAS: se recrean con reglas explicitas
--    UPDATE CASCADE (si cambia una clave, se propaga) y
--    DELETE RESTRICT (no se puede borrar lo que esta en uso).
--    Excepcion: las columnas usadas en un CHECK (pagos y movimientos)
--    usan UPDATE RESTRICT, porque MariaDB no permite CASCADE ahi.
-- ---------------------------------------------------------------------
ALTER TABLE asistencia_jugadores DROP FOREIGN KEY IF EXISTS fk_asist_jug_actividad;
ALTER TABLE asistencia_jugadores ADD CONSTRAINT fk_asist_jug_actividad FOREIGN KEY (id_actividad) REFERENCES calendario_actividades (id_actividad) ON UPDATE CASCADE ON DELETE RESTRICT;
ALTER TABLE asistencia_jugadores DROP FOREIGN KEY IF EXISTS fk_asist_jug_jugador;
ALTER TABLE asistencia_jugadores ADD CONSTRAINT fk_asist_jug_jugador FOREIGN KEY (rut_jugador) REFERENCES jugadores (rut_jugador) ON UPDATE CASCADE ON DELETE RESTRICT;
ALTER TABLE asistencia_trabajadores DROP FOREIGN KEY IF EXISTS fk_asist_trab_actividad;
ALTER TABLE asistencia_trabajadores ADD CONSTRAINT fk_asist_trab_actividad FOREIGN KEY (id_actividad) REFERENCES calendario_actividades (id_actividad) ON UPDATE CASCADE ON DELETE RESTRICT;
ALTER TABLE asistencia_trabajadores DROP FOREIGN KEY IF EXISTS fk_asist_trab_trabajador;
ALTER TABLE asistencia_trabajadores ADD CONSTRAINT fk_asist_trab_trabajador FOREIGN KEY (rut_trabajador) REFERENCES trabajadores (rut_trabajador) ON UPDATE CASCADE ON DELETE RESTRICT;
ALTER TABLE calendario_actividades DROP FOREIGN KEY IF EXISTS fk_calendario_asociacion;
ALTER TABLE calendario_actividades ADD CONSTRAINT fk_calendario_asociacion FOREIGN KEY (id_asociacion) REFERENCES asociacion_deportiva (id_asociacion) ON UPDATE CASCADE ON DELETE RESTRICT;
ALTER TABLE donaciones DROP FOREIGN KEY IF EXISTS fk_donaciones_actividad;
ALTER TABLE donaciones ADD CONSTRAINT fk_donaciones_actividad FOREIGN KEY (id_actividad) REFERENCES calendario_actividades (id_actividad) ON UPDATE CASCADE ON DELETE RESTRICT;
ALTER TABLE donaciones DROP FOREIGN KEY IF EXISTS fk_donaciones_simpatizante;
ALTER TABLE donaciones ADD CONSTRAINT fk_donaciones_simpatizante FOREIGN KEY (id_simpatizante) REFERENCES simpatizantes (id_simpatizante) ON UPDATE CASCADE ON DELETE RESTRICT;
ALTER TABLE movimientos_tesoreria DROP FOREIGN KEY IF EXISTS fk_mov_directiva;
ALTER TABLE movimientos_tesoreria ADD CONSTRAINT fk_mov_directiva FOREIGN KEY (rut_directiva) REFERENCES directiva (rut_directiva) ON UPDATE CASCADE ON DELETE RESTRICT;
ALTER TABLE movimientos_tesoreria DROP FOREIGN KEY IF EXISTS fk_mov_donacion;
ALTER TABLE movimientos_tesoreria ADD CONSTRAINT fk_mov_donacion FOREIGN KEY (id_donacion) REFERENCES donaciones (id_donacion) ON UPDATE RESTRICT ON DELETE RESTRICT;
ALTER TABLE movimientos_tesoreria DROP FOREIGN KEY IF EXISTS fk_mov_pago;
ALTER TABLE movimientos_tesoreria ADD CONSTRAINT fk_mov_pago FOREIGN KEY (id_pago) REFERENCES pago_sueldos (id_pago) ON UPDATE RESTRICT ON DELETE RESTRICT;
ALTER TABLE movimientos_tesoreria DROP FOREIGN KEY IF EXISTS fk_mov_venta;
ALTER TABLE movimientos_tesoreria ADD CONSTRAINT fk_mov_venta FOREIGN KEY (id_venta) REFERENCES ventas (id_venta) ON UPDATE RESTRICT ON DELETE RESTRICT;
ALTER TABLE pago_sueldos DROP FOREIGN KEY IF EXISTS fk_pago_directiva;
ALTER TABLE pago_sueldos ADD CONSTRAINT fk_pago_directiva FOREIGN KEY (rut_directiva) REFERENCES directiva (rut_directiva) ON UPDATE CASCADE ON DELETE RESTRICT;
ALTER TABLE pago_sueldos DROP FOREIGN KEY IF EXISTS fk_pago_jugador;
ALTER TABLE pago_sueldos ADD CONSTRAINT fk_pago_jugador FOREIGN KEY (rut_jugador) REFERENCES jugadores (rut_jugador) ON UPDATE RESTRICT ON DELETE RESTRICT;
ALTER TABLE pago_sueldos DROP FOREIGN KEY IF EXISTS fk_pago_trabajador;
ALTER TABLE pago_sueldos ADD CONSTRAINT fk_pago_trabajador FOREIGN KEY (rut_trabajador) REFERENCES trabajadores (rut_trabajador) ON UPDATE RESTRICT ON DELETE RESTRICT;
ALTER TABLE ventas DROP FOREIGN KEY IF EXISTS fk_ventas_cliente;
ALTER TABLE ventas ADD CONSTRAINT fk_ventas_cliente FOREIGN KEY (rut_cliente) REFERENCES clientes (rut_cliente) ON UPDATE CASCADE ON DELETE RESTRICT;
ALTER TABLE ventas DROP FOREIGN KEY IF EXISTS fk_ventas_trabajador;
ALTER TABLE ventas ADD CONSTRAINT fk_ventas_trabajador FOREIGN KEY (rut_trabajador) REFERENCES trabajadores (rut_trabajador) ON UPDATE CASCADE ON DELETE RESTRICT;
ALTER TABLE ventas_productos DROP FOREIGN KEY IF EXISTS fk_detalle_producto;
ALTER TABLE ventas_productos ADD CONSTRAINT fk_detalle_producto FOREIGN KEY (id_producto) REFERENCES productos (id_producto) ON UPDATE CASCADE ON DELETE RESTRICT;
ALTER TABLE ventas_productos DROP FOREIGN KEY IF EXISTS fk_detalle_venta;
ALTER TABLE ventas_productos ADD CONSTRAINT fk_detalle_venta FOREIGN KEY (id_venta) REFERENCES ventas (id_venta) ON UPDATE CASCADE ON DELETE CASCADE;

SET FOREIGN_KEY_CHECKS = 1;
-- ---------------------------------------------------------------------
-- 5. TABLAS NUEVAS: usuarios (login) y auditoria (bitacora)
-- ---------------------------------------------------------------------
SET NAMES utf8mb4;
CREATE TABLE IF NOT EXISTS usuarios (
  id_usuario        INT(11)      NOT NULL AUTO_INCREMENT,
  username          VARCHAR(30)  NOT NULL,
  password_hash     VARCHAR(255) NOT NULL,
  rut_directiva     VARCHAR(10)  NOT NULL,
  rol               ENUM('presidente','tesorero','secretaria') NOT NULL,
  activo            TINYINT(1)   NOT NULL DEFAULT 1,
  intentos_fallidos TINYINT(3)   NOT NULL DEFAULT 0,
  bloqueado_hasta   DATETIME     NULL,
  ultimo_acceso     DATETIME     NULL,
  creado_en         DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id_usuario),
  UNIQUE KEY uq_usuarios_username (username),
  UNIQUE KEY uq_usuarios_directiva (rut_directiva),
  CONSTRAINT ck_usr_username CHECK (username REGEXP '^[a-z0-9._-]{4,30}$'),
  -- impide guardar una clave en texto plano: un hash bcrypt/argon2 mide 60+ caracteres
  CONSTRAINT ck_usr_hash     CHECK (CHAR_LENGTH(password_hash) >= 60),
  CONSTRAINT ck_usr_activo   CHECK (activo IN (0,1)),
  CONSTRAINT fk_usr_directiva FOREIGN KEY (rut_directiva) REFERENCES directiva (rut_directiva)
    ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE IF NOT EXISTS auditoria (
  id_auditoria  BIGINT(20)   NOT NULL AUTO_INCREMENT,
  tabla         VARCHAR(40)  NOT NULL,
  operacion     ENUM('INSERT','UPDATE','DELETE') NOT NULL,
  clave         VARCHAR(60)  NOT NULL,
  datos_antes   LONGTEXT     NULL,
  datos_despues LONGTEXT     NULL,
  usuario       VARCHAR(80)  NOT NULL,
  fecha_hora    DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id_auditoria),
  KEY idx_aud_tabla (tabla, fecha_hora),
  KEY idx_aud_usuario (usuario),
  CONSTRAINT ck_aud_antes   CHECK (datos_antes   IS NULL OR JSON_VALID(datos_antes)),
  CONSTRAINT ck_aud_despues CHECK (datos_despues IS NULL OR JSON_VALID(datos_despues))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

DELIMITER //

-- ---------------------------------------------------------------------
-- 6. FUNCIONES
-- ---------------------------------------------------------------------
DROP FUNCTION IF EXISTS fn_rut_valido//
CREATE FUNCTION fn_rut_valido(p_rut VARCHAR(12)) RETURNS TINYINT(1)
DETERMINISTIC
BEGIN
  -- Valida formato 12345678-9 y el digito verificador (modulo 11)
  DECLARE v_num VARCHAR(8);
  DECLARE v_dv  CHAR(1);
  DECLARE i INT; DECLARE s INT DEFAULT 0; DECLARE m INT DEFAULT 2; DECLARE r INT;
  IF p_rut IS NULL OR p_rut NOT REGEXP '^[0-9]{7,8}-[0-9Kk]$' THEN RETURN 0; END IF;
  SET v_num = SUBSTRING_INDEX(p_rut, '-', 1);
  SET v_dv  = UPPER(SUBSTRING_INDEX(p_rut, '-', -1));
  SET i = CHAR_LENGTH(v_num);
  WHILE i > 0 DO
    SET s = s + CAST(SUBSTRING(v_num, i, 1) AS UNSIGNED) * m;
    SET m = IF(m = 7, 2, m + 1);
    SET i = i - 1;
  END WHILE;
  SET r = 11 - (s MOD 11);
  RETURN v_dv = IF(r = 11, '0', IF(r = 10, 'K', CAST(r AS CHAR)));
END//

DROP FUNCTION IF EXISTS fn_saldo_tesoreria//
CREATE FUNCTION fn_saldo_tesoreria() RETURNS INT
READS SQL DATA
BEGIN
  DECLARE v_saldo INT;
  SELECT COALESCE(SUM(IF(tipo = 'ingreso', monto, -monto)), 0) INTO v_saldo FROM movimientos_tesoreria;
  RETURN v_saldo;
END//

DROP FUNCTION IF EXISTS fn_tesorero_activo//
CREATE FUNCTION fn_tesorero_activo() RETURNS VARCHAR(10)
READS SQL DATA
BEGIN
  -- Los movimientos automaticos se registran a nombre del Tesorero vigente
  DECLARE v_rut VARCHAR(10);
  SELECT rut_directiva INTO v_rut FROM directiva
   WHERE cargo = 'Tesorero' AND estado = 1 ORDER BY rut_directiva LIMIT 1;
  IF v_rut IS NULL THEN
    SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'No hay un Tesorero activo en la directiva para registrar el movimiento.';
  END IF;
  RETURN v_rut;
END//

-- ---------------------------------------------------------------------
-- 7. TRIGGERS DE VALIDACION (antes de insertar / actualizar)
-- ---------------------------------------------------------------------

DROP TRIGGER IF EXISTS trg_jugadores_bi//
CREATE TRIGGER trg_jugadores_bi BEFORE INSERT ON jugadores FOR EACH ROW
BEGIN
  SET NEW.rut_jugador = UPPER(TRIM(NEW.rut_jugador));
  IF fn_rut_valido(NEW.rut_jugador) = 0 THEN
    SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'RUT invalido: use el formato 12345678-9 con digito verificador correcto (jugador).';
  END IF;
  SET NEW.nombre_jugador = TRIM(NEW.nombre_jugador);
  IF CHAR_LENGTH(NEW.nombre_jugador) < 3 THEN SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'El nombre del jugador debe tener al menos 3 caracteres.'; END IF;
  IF NEW.fecha_nacimiento < '1950-01-01' OR NEW.fecha_nacimiento > CURDATE() THEN
    SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Fecha de nacimiento del jugador invalida.';
  END IF;
END//

DROP TRIGGER IF EXISTS trg_jugadores_bu//
CREATE TRIGGER trg_jugadores_bu BEFORE UPDATE ON jugadores FOR EACH ROW
BEGIN
  SET NEW.rut_jugador = UPPER(TRIM(NEW.rut_jugador));
  IF fn_rut_valido(NEW.rut_jugador) = 0 THEN
    SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'RUT invalido: use el formato 12345678-9 con digito verificador correcto (jugador).';
  END IF;
  SET NEW.nombre_jugador = TRIM(NEW.nombre_jugador);
  IF CHAR_LENGTH(NEW.nombre_jugador) < 3 THEN SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'El nombre del jugador debe tener al menos 3 caracteres.'; END IF;
  IF NEW.fecha_nacimiento < '1950-01-01' OR NEW.fecha_nacimiento > CURDATE() THEN
    SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Fecha de nacimiento del jugador invalida.';
  END IF;
END//

DROP TRIGGER IF EXISTS trg_trabajadores_bi//
CREATE TRIGGER trg_trabajadores_bi BEFORE INSERT ON trabajadores FOR EACH ROW
BEGIN
  SET NEW.rut_trabajador = UPPER(TRIM(NEW.rut_trabajador));
  IF fn_rut_valido(NEW.rut_trabajador) = 0 THEN
    SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'RUT invalido: use el formato 12345678-9 con digito verificador correcto (trabajador).';
  END IF;
  SET NEW.nombre_trabajador = TRIM(NEW.nombre_trabajador);
  SET NEW.correo = LOWER(TRIM(NEW.correo));
  IF CHAR_LENGTH(NEW.nombre_trabajador) < 3 THEN SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'El nombre del trabajador debe tener al menos 3 caracteres.'; END IF;
  IF NEW.fecha_nacimiento < '1950-01-01' OR TIMESTAMPDIFF(YEAR, NEW.fecha_nacimiento, CURDATE()) < 18 THEN
    SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'El trabajador debe ser mayor de 18 anos y la fecha de nacimiento valida.';
  END IF;
END//

DROP TRIGGER IF EXISTS trg_trabajadores_bu//
CREATE TRIGGER trg_trabajadores_bu BEFORE UPDATE ON trabajadores FOR EACH ROW
BEGIN
  SET NEW.rut_trabajador = UPPER(TRIM(NEW.rut_trabajador));
  IF fn_rut_valido(NEW.rut_trabajador) = 0 THEN
    SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'RUT invalido: use el formato 12345678-9 con digito verificador correcto (trabajador).';
  END IF;
  SET NEW.nombre_trabajador = TRIM(NEW.nombre_trabajador);
  SET NEW.correo = LOWER(TRIM(NEW.correo));
  IF CHAR_LENGTH(NEW.nombre_trabajador) < 3 THEN SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'El nombre del trabajador debe tener al menos 3 caracteres.'; END IF;
  IF NEW.fecha_nacimiento < '1950-01-01' OR TIMESTAMPDIFF(YEAR, NEW.fecha_nacimiento, CURDATE()) < 18 THEN
    SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'El trabajador debe ser mayor de 18 anos y la fecha de nacimiento valida.';
  END IF;
END//

DROP TRIGGER IF EXISTS trg_directiva_bi//
CREATE TRIGGER trg_directiva_bi BEFORE INSERT ON directiva FOR EACH ROW
BEGIN
  SET NEW.rut_directiva = UPPER(TRIM(NEW.rut_directiva));
  IF fn_rut_valido(NEW.rut_directiva) = 0 THEN
    SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'RUT invalido: use el formato 12345678-9 con digito verificador correcto (directiva).';
  END IF;
  SET NEW.nombre_directiva = TRIM(NEW.nombre_directiva);
  SET NEW.correo = LOWER(TRIM(NEW.correo));
  IF CHAR_LENGTH(NEW.nombre_directiva) < 3 THEN SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'El nombre del integrante debe tener al menos 3 caracteres.'; END IF;
  IF NEW.estado = 1 AND NEW.cargo <> 'Director' AND EXISTS
     (SELECT 1 FROM directiva WHERE estado = 1 AND cargo = NEW.cargo) THEN
    SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Ya existe un integrante activo con ese cargo. Desactive al anterior primero.';
  END IF;
END//

DROP TRIGGER IF EXISTS trg_directiva_bu//
CREATE TRIGGER trg_directiva_bu BEFORE UPDATE ON directiva FOR EACH ROW
BEGIN
  SET NEW.rut_directiva = UPPER(TRIM(NEW.rut_directiva));
  IF fn_rut_valido(NEW.rut_directiva) = 0 THEN
    SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'RUT invalido: use el formato 12345678-9 con digito verificador correcto (directiva).';
  END IF;
  SET NEW.nombre_directiva = TRIM(NEW.nombre_directiva);
  SET NEW.correo = LOWER(TRIM(NEW.correo));
  IF CHAR_LENGTH(NEW.nombre_directiva) < 3 THEN SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'El nombre del integrante debe tener al menos 3 caracteres.'; END IF;
  IF NEW.estado = 1 AND NEW.cargo <> 'Director' AND EXISTS
     (SELECT 1 FROM directiva WHERE estado = 1 AND cargo = NEW.cargo AND rut_directiva <> OLD.rut_directiva) THEN
    SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Ya existe un integrante activo con ese cargo. Desactive al anterior primero.';
  END IF;
END//

DROP TRIGGER IF EXISTS trg_directiva_au//
CREATE TRIGGER trg_directiva_au AFTER UPDATE ON directiva FOR EACH ROW
BEGIN
  -- Si se desactiva a un integrante, su usuario de login queda inactivo
  IF NEW.estado = 0 AND OLD.estado = 1 THEN
    UPDATE usuarios SET activo = 0 WHERE rut_directiva = NEW.rut_directiva;
  END IF;
END//

DROP TRIGGER IF EXISTS trg_clientes_bi//
CREATE TRIGGER trg_clientes_bi BEFORE INSERT ON clientes FOR EACH ROW
BEGIN
  SET NEW.rut_cliente = UPPER(TRIM(NEW.rut_cliente));
  IF fn_rut_valido(NEW.rut_cliente) = 0 THEN
    SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'RUT invalido: use el formato 12345678-9 con digito verificador correcto (cliente).';
  END IF;
  SET NEW.nombre_cliente = TRIM(NEW.nombre_cliente);
  SET NEW.apellido_cliente = TRIM(NEW.apellido_cliente);
  SET NEW.cant_compras = 0;
END//

DROP TRIGGER IF EXISTS trg_clientes_bu//
CREATE TRIGGER trg_clientes_bu BEFORE UPDATE ON clientes FOR EACH ROW
BEGIN
  SET NEW.rut_cliente = UPPER(TRIM(NEW.rut_cliente));
  IF fn_rut_valido(NEW.rut_cliente) = 0 THEN
    SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'RUT invalido: use el formato 12345678-9 con digito verificador correcto (cliente).';
  END IF;
  SET NEW.nombre_cliente = TRIM(NEW.nombre_cliente);
  SET NEW.apellido_cliente = TRIM(NEW.apellido_cliente);
  -- campo derivado: el motor lo recalcula, nadie puede fijarlo a mano
  SET NEW.cant_compras = (SELECT COUNT(*) FROM ventas WHERE rut_cliente = OLD.rut_cliente);
END//

DROP TRIGGER IF EXISTS trg_simpatizantes_bi//
CREATE TRIGGER trg_simpatizantes_bi BEFORE INSERT ON simpatizantes FOR EACH ROW
BEGIN
  SET NEW.nombre_simpatizante = TRIM(NEW.nombre_simpatizante);
  SET NEW.apellido_simpatizante = TRIM(NEW.apellido_simpatizante);
  SET NEW.correo = NULLIF(LOWER(TRIM(NEW.correo)), '');
  SET NEW.cant_donaciones = 0;
  IF NEW.fecha_creacion IS NULL THEN SET NEW.fecha_creacion = CURDATE(); END IF;
END//

DROP TRIGGER IF EXISTS trg_simpatizantes_bu//
CREATE TRIGGER trg_simpatizantes_bu BEFORE UPDATE ON simpatizantes FOR EACH ROW
BEGIN
  SET NEW.nombre_simpatizante = TRIM(NEW.nombre_simpatizante);
  SET NEW.apellido_simpatizante = TRIM(NEW.apellido_simpatizante);
  SET NEW.correo = NULLIF(LOWER(TRIM(NEW.correo)), '');
  SET NEW.cant_donaciones = (SELECT COUNT(*) FROM donaciones WHERE id_simpatizante = OLD.id_simpatizante);
END//

DROP TRIGGER IF EXISTS trg_productos_bi//
CREATE TRIGGER trg_productos_bi BEFORE INSERT ON productos FOR EACH ROW
BEGIN
  SET NEW.nombre = TRIM(NEW.nombre);
END//

DROP TRIGGER IF EXISTS trg_productos_bu//
CREATE TRIGGER trg_productos_bu BEFORE UPDATE ON productos FOR EACH ROW
BEGIN
  SET NEW.nombre = TRIM(NEW.nombre);
END//

DROP TRIGGER IF EXISTS trg_asociacion_bi//
CREATE TRIGGER trg_asociacion_bi BEFORE INSERT ON asociacion_deportiva FOR EACH ROW
BEGIN
  SET NEW.siglas = UPPER(TRIM(NEW.siglas));
  SET NEW.correo = LOWER(TRIM(NEW.correo));
END//

DROP TRIGGER IF EXISTS trg_asociacion_bu//
CREATE TRIGGER trg_asociacion_bu BEFORE UPDATE ON asociacion_deportiva FOR EACH ROW
BEGIN
  SET NEW.siglas = UPPER(TRIM(NEW.siglas));
  SET NEW.correo = LOWER(TRIM(NEW.correo));
END//

DROP TRIGGER IF EXISTS trg_calendario_bu//
CREATE TRIGGER trg_calendario_bu BEFORE UPDATE ON calendario_actividades FOR EACH ROW
BEGIN
  IF NEW.tipo_actividad <> 'Partido' AND EXISTS
     (SELECT 1 FROM asistencia_jugadores WHERE id_actividad = OLD.id_actividad) THEN
    SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'La actividad tiene asistencia de jugadores: solo puede ser un Partido.';
  END IF;
END//

DROP TRIGGER IF EXISTS trg_calendario_au//
CREATE TRIGGER trg_calendario_au AFTER UPDATE ON calendario_actividades FOR EACH ROW
BEGIN
  -- las asistencias copian fecha y tipo de la actividad: se mantienen sincronizadas
  IF NEW.fecha <> OLD.fecha OR NEW.tipo_actividad <> OLD.tipo_actividad THEN
    UPDATE asistencia_jugadores    SET fecha = NEW.fecha, tipo_actividad = NEW.tipo_actividad WHERE id_actividad = NEW.id_actividad;
    UPDATE asistencia_trabajadores SET fecha = NEW.fecha, tipo_actividad = NEW.tipo_actividad WHERE id_actividad = NEW.id_actividad;
  END IF;
END//

DROP TRIGGER IF EXISTS trg_asist_jug_bi//
CREATE TRIGGER trg_asist_jug_bi BEFORE INSERT ON asistencia_jugadores FOR EACH ROW
BEGIN
  DECLARE v_fecha DATE; DECLARE v_tipo VARCHAR(30);
  SELECT fecha, tipo_actividad INTO v_fecha, v_tipo FROM calendario_actividades WHERE id_actividad = NEW.id_actividad;
  IF v_tipo IS NULL THEN SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'La actividad indicada no existe.'; END IF;
  IF v_tipo <> 'Partido' THEN SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Los jugadores solo registran asistencia en actividades de tipo Partido.'; END IF;
  SET NEW.fecha = v_fecha; SET NEW.tipo_actividad = v_tipo;
END//

DROP TRIGGER IF EXISTS trg_asist_jug_bu//
CREATE TRIGGER trg_asist_jug_bu BEFORE UPDATE ON asistencia_jugadores FOR EACH ROW
BEGIN
  DECLARE v_fecha DATE; DECLARE v_tipo VARCHAR(30);
  SELECT fecha, tipo_actividad INTO v_fecha, v_tipo FROM calendario_actividades WHERE id_actividad = NEW.id_actividad;
  IF v_tipo IS NULL THEN SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'La actividad indicada no existe.'; END IF;
  IF v_tipo <> 'Partido' THEN SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Los jugadores solo registran asistencia en actividades de tipo Partido.'; END IF;
  SET NEW.fecha = v_fecha; SET NEW.tipo_actividad = v_tipo;
END//

DROP TRIGGER IF EXISTS trg_asist_trab_bi//
CREATE TRIGGER trg_asist_trab_bi BEFORE INSERT ON asistencia_trabajadores FOR EACH ROW
BEGIN
  DECLARE v_fecha DATE; DECLARE v_tipo VARCHAR(30);
  SELECT fecha, tipo_actividad INTO v_fecha, v_tipo FROM calendario_actividades WHERE id_actividad = NEW.id_actividad;
  IF v_tipo IS NULL THEN SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'La actividad indicada no existe.'; END IF;
  SET NEW.fecha = v_fecha; SET NEW.tipo_actividad = v_tipo;
END//

DROP TRIGGER IF EXISTS trg_asist_trab_bu//
CREATE TRIGGER trg_asist_trab_bu BEFORE UPDATE ON asistencia_trabajadores FOR EACH ROW
BEGIN
  DECLARE v_fecha DATE; DECLARE v_tipo VARCHAR(30);
  SELECT fecha, tipo_actividad INTO v_fecha, v_tipo FROM calendario_actividades WHERE id_actividad = NEW.id_actividad;
  IF v_tipo IS NULL THEN SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'La actividad indicada no existe.'; END IF;
  SET NEW.fecha = v_fecha; SET NEW.tipo_actividad = v_tipo;
END//

DROP TRIGGER IF EXISTS trg_usuarios_bi//
CREATE TRIGGER trg_usuarios_bi BEFORE INSERT ON usuarios FOR EACH ROW
BEGIN
  DECLARE v_cargo VARCHAR(15); DECLARE v_estado TINYINT;
  SET NEW.username = LOWER(TRIM(NEW.username));
  SELECT cargo, estado INTO v_cargo, v_estado FROM directiva WHERE rut_directiva = NEW.rut_directiva;
  IF v_cargo IS NULL THEN SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'El integrante de la directiva no existe.'; END IF;
  IF NEW.activo = 1 AND v_estado = 0 THEN SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'No se puede activar el usuario de un integrante inactivo de la directiva.'; END IF;
  IF NOT ((NEW.rol = 'presidente' AND v_cargo = 'Presidente') OR (NEW.rol = 'tesorero' AND v_cargo = 'Tesorero')
          OR (NEW.rol = 'secretaria' AND v_cargo = 'Secretaria')) THEN
    SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'El rol del usuario debe coincidir con su cargo en la directiva (Presidente, Tesorero o Secretaria).';
  END IF;
END//

DROP TRIGGER IF EXISTS trg_usuarios_bu//
CREATE TRIGGER trg_usuarios_bu BEFORE UPDATE ON usuarios FOR EACH ROW
BEGIN
  DECLARE v_cargo VARCHAR(15); DECLARE v_estado TINYINT;
  SET NEW.username = LOWER(TRIM(NEW.username));
  SELECT cargo, estado INTO v_cargo, v_estado FROM directiva WHERE rut_directiva = NEW.rut_directiva;
  IF v_cargo IS NULL THEN SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'El integrante de la directiva no existe.'; END IF;
  IF NEW.activo = 1 AND v_estado = 0 THEN SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'No se puede activar el usuario de un integrante inactivo de la directiva.'; END IF;
  IF NOT ((NEW.rol = 'presidente' AND v_cargo = 'Presidente') OR (NEW.rol = 'tesorero' AND v_cargo = 'Tesorero')
          OR (NEW.rol = 'secretaria' AND v_cargo = 'Secretaria')) THEN
    SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'El rol del usuario debe coincidir con su cargo en la directiva (Presidente, Tesorero o Secretaria).';
  END IF;
END//

-- ---------------------------------------------------------------------
-- 8. DONACIONES: fecha valida, contador del simpatizante y asiento
--    automatico en tesoreria (ingreso).
--    Nota: @cd_sync es una marca interna que permite al propio motor
--    escribir movimientos "derivados"; nadie mas puede tocarlos.
-- ---------------------------------------------------------------------

DROP TRIGGER IF EXISTS trg_donaciones_bi//
CREATE TRIGGER trg_donaciones_bi BEFORE INSERT ON donaciones FOR EACH ROW
BEGIN
  DECLARE v_fecha_act DATE;
  IF NEW.fecha > CURDATE() THEN SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'La fecha de la donacion no puede ser futura.'; END IF;
  IF NEW.id_actividad IS NOT NULL THEN
    SELECT fecha INTO v_fecha_act FROM calendario_actividades WHERE id_actividad = NEW.id_actividad;
    IF v_fecha_act IS NULL OR v_fecha_act <> NEW.fecha THEN
      SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'La fecha de la donacion debe coincidir con la fecha de la actividad asociada.';
    END IF;
  END IF;
END//

DROP TRIGGER IF EXISTS trg_donaciones_bu//
CREATE TRIGGER trg_donaciones_bu BEFORE UPDATE ON donaciones FOR EACH ROW
BEGIN
  DECLARE v_fecha_act DATE;
  IF NEW.fecha > CURDATE() THEN SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'La fecha de la donacion no puede ser futura.'; END IF;
  IF NEW.id_actividad IS NOT NULL THEN
    SELECT fecha INTO v_fecha_act FROM calendario_actividades WHERE id_actividad = NEW.id_actividad;
    IF v_fecha_act IS NULL OR v_fecha_act <> NEW.fecha THEN
      SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'La fecha de la donacion debe coincidir con la fecha de la actividad asociada.';
    END IF;
  END IF;
END//

DROP TRIGGER IF EXISTS trg_donaciones_ai//
CREATE TRIGGER trg_donaciones_ai AFTER INSERT ON donaciones FOR EACH ROW
BEGIN
  DECLARE EXIT HANDLER FOR SQLEXCEPTION BEGIN SET @cd_sync = NULL; RESIGNAL; END;
  SET @cd_sync = 1;
  INSERT INTO movimientos_tesoreria (tipo, monto, fecha, rut_directiva, id_donacion)
  VALUES ('ingreso', NEW.monto, NEW.fecha, fn_tesorero_activo(), NEW.id_donacion);
  SET @cd_sync = NULL;
  UPDATE simpatizantes SET cant_donaciones = 0 WHERE id_simpatizante = NEW.id_simpatizante;
END//

DROP TRIGGER IF EXISTS trg_donaciones_au//
CREATE TRIGGER trg_donaciones_au AFTER UPDATE ON donaciones FOR EACH ROW
BEGIN
  DECLARE EXIT HANDLER FOR SQLEXCEPTION BEGIN SET @cd_sync = NULL; RESIGNAL; END;
  SET @cd_sync = 1;
  UPDATE movimientos_tesoreria SET monto = NEW.monto, fecha = NEW.fecha WHERE id_donacion = NEW.id_donacion;
  SET @cd_sync = NULL;
  UPDATE simpatizantes SET cant_donaciones = 0 WHERE id_simpatizante = NEW.id_simpatizante;
  IF OLD.id_simpatizante <> NEW.id_simpatizante THEN
    UPDATE simpatizantes SET cant_donaciones = 0 WHERE id_simpatizante = OLD.id_simpatizante;
  END IF;
END//

DROP TRIGGER IF EXISTS trg_donaciones_bd//
CREATE TRIGGER trg_donaciones_bd BEFORE DELETE ON donaciones FOR EACH ROW
BEGIN
  DECLARE EXIT HANDLER FOR SQLEXCEPTION BEGIN SET @cd_sync = NULL; RESIGNAL; END;
  SET @cd_sync = 1;
  DELETE FROM movimientos_tesoreria WHERE id_donacion = OLD.id_donacion;
  SET @cd_sync = NULL;
END//

DROP TRIGGER IF EXISTS trg_donaciones_ad//
CREATE TRIGGER trg_donaciones_ad AFTER DELETE ON donaciones FOR EACH ROW
BEGIN
  UPDATE simpatizantes SET cant_donaciones = 0 WHERE id_simpatizante = OLD.id_simpatizante;
END//

-- ---------------------------------------------------------------------
-- 9. VENTAS Y DETALLE: total, stock, contador del cliente y asiento
--    automatico en tesoreria (ingreso).
-- ---------------------------------------------------------------------

DROP TRIGGER IF EXISTS trg_ventas_bi//
CREATE TRIGGER trg_ventas_bi BEFORE INSERT ON ventas FOR EACH ROW
BEGIN
  DECLARE v_dep VARCHAR(15);
  SET NEW.total = 0;
  IF NEW.fecha > CURDATE() THEN SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'La fecha de la venta no puede ser futura.'; END IF;
  SELECT departamento INTO v_dep FROM trabajadores WHERE rut_trabajador = NEW.rut_trabajador;
  IF v_dep IS NULL OR v_dep <> 'Ventas' THEN
    SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Solo los trabajadores del departamento Ventas pueden registrar ventas.';
  END IF;
  IF NOT EXISTS (SELECT 1 FROM asistencia_trabajadores
                  WHERE rut_trabajador = NEW.rut_trabajador AND fecha = NEW.fecha AND tipo_actividad = 'Venta') THEN
    SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'El trabajador no esta registrado en una actividad de Venta en esa fecha (registre primero su asistencia).';
  END IF;
END//

DROP TRIGGER IF EXISTS trg_ventas_bu//
CREATE TRIGGER trg_ventas_bu BEFORE UPDATE ON ventas FOR EACH ROW
BEGIN
  DECLARE v_dep VARCHAR(15);
  -- el total siempre se calcula desde el detalle; no se puede fijar a mano
  SET NEW.total = (SELECT COALESCE(SUM(precio_unitario * cantidad), 0) FROM ventas_productos WHERE id_venta = OLD.id_venta);
  IF NEW.fecha <> OLD.fecha OR NEW.rut_trabajador <> OLD.rut_trabajador THEN
  IF NEW.fecha > CURDATE() THEN SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'La fecha de la venta no puede ser futura.'; END IF;
  SELECT departamento INTO v_dep FROM trabajadores WHERE rut_trabajador = NEW.rut_trabajador;
  IF v_dep IS NULL OR v_dep <> 'Ventas' THEN
    SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Solo los trabajadores del departamento Ventas pueden registrar ventas.';
  END IF;
  IF NOT EXISTS (SELECT 1 FROM asistencia_trabajadores
                  WHERE rut_trabajador = NEW.rut_trabajador AND fecha = NEW.fecha AND tipo_actividad = 'Venta') THEN
    SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'El trabajador no esta registrado en una actividad de Venta en esa fecha (registre primero su asistencia).';
  END IF;
  END IF;
END//

DROP TRIGGER IF EXISTS trg_ventas_ai//
CREATE TRIGGER trg_ventas_ai AFTER INSERT ON ventas FOR EACH ROW
BEGIN
  UPDATE clientes SET cant_compras = 0 WHERE rut_cliente = NEW.rut_cliente;
END//

DROP TRIGGER IF EXISTS trg_ventas_au//
CREATE TRIGGER trg_ventas_au AFTER UPDATE ON ventas FOR EACH ROW
BEGIN
  DECLARE EXIT HANDLER FOR SQLEXCEPTION BEGIN SET @cd_sync = NULL; RESIGNAL; END;
  IF NEW.rut_cliente <> OLD.rut_cliente THEN
    UPDATE clientes SET cant_compras = 0 WHERE rut_cliente IN (NEW.rut_cliente, OLD.rut_cliente);
  END IF;
  IF NEW.total <> OLD.total OR NEW.fecha <> OLD.fecha THEN
    SET @cd_sync = 1;
    IF NEW.total = 0 THEN
      DELETE FROM movimientos_tesoreria WHERE id_venta = NEW.id_venta;
    ELSEIF EXISTS (SELECT 1 FROM movimientos_tesoreria WHERE id_venta = NEW.id_venta) THEN
      UPDATE movimientos_tesoreria SET monto = NEW.total, fecha = NEW.fecha WHERE id_venta = NEW.id_venta;
    ELSE
      INSERT INTO movimientos_tesoreria (tipo, monto, fecha, rut_directiva, id_venta)
      VALUES ('ingreso', NEW.total, NEW.fecha, fn_tesorero_activo(), NEW.id_venta);
    END IF;
    SET @cd_sync = NULL;
  END IF;
END//

DROP TRIGGER IF EXISTS trg_ventas_bd//
CREATE TRIGGER trg_ventas_bd BEFORE DELETE ON ventas FOR EACH ROW
BEGIN
  DECLARE EXIT HANDLER FOR SQLEXCEPTION BEGIN SET @cd_sync = NULL; RESIGNAL; END;
  -- Los borrados en cascada NO activan triggers: por eso se devuelve el stock
  -- y se retira el asiento de tesoreria aqui, antes de borrar el detalle.
  UPDATE productos p JOIN ventas_productos d ON d.id_producto = p.id_producto
     SET p.stock = p.stock + d.cantidad
   WHERE d.id_venta = OLD.id_venta;
  SET @cd_sync = 1;
  DELETE FROM movimientos_tesoreria WHERE id_venta = OLD.id_venta;
  SET @cd_sync = NULL;
END//

DROP TRIGGER IF EXISTS trg_ventas_ad//
CREATE TRIGGER trg_ventas_ad AFTER DELETE ON ventas FOR EACH ROW
BEGIN
  UPDATE clientes SET cant_compras = 0 WHERE rut_cliente = OLD.rut_cliente;
END//

DROP TRIGGER IF EXISTS trg_detalle_bi//
CREATE TRIGGER trg_detalle_bi BEFORE INSERT ON ventas_productos FOR EACH ROW
BEGIN
  DECLARE v_precio INT; DECLARE v_stock INT; DECLARE v_nombre VARCHAR(50);
  SELECT precio, stock, nombre INTO v_precio, v_stock, v_nombre FROM productos WHERE id_producto = NEW.id_producto;
  IF v_precio IS NULL THEN SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'El producto indicado no existe.'; END IF;
  IF NEW.cantidad <= 0 THEN SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'La cantidad debe ser mayor que cero.'; END IF;
  IF v_stock < NEW.cantidad THEN
    SET @m = CONCAT('Stock insuficiente de "', v_nombre, '": quedan ', v_stock, ' y se piden ', NEW.cantidad, '.');
    SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = @m;
  END IF;
  -- el precio sale SIEMPRE del producto (nadie puede inventar un precio)
  SET NEW.precio_unitario = v_precio;
END//

DROP TRIGGER IF EXISTS trg_detalle_bu//
CREATE TRIGGER trg_detalle_bu BEFORE UPDATE ON ventas_productos FOR EACH ROW
BEGIN
  DECLARE v_precio INT; DECLARE v_stock INT; DECLARE v_nombre VARCHAR(50);
  IF NEW.id_venta <> OLD.id_venta THEN SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Una linea de detalle no puede cambiar de venta.'; END IF;
  IF NEW.cantidad <= 0 THEN SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'La cantidad debe ser mayor que cero.'; END IF;
  SELECT precio, stock, nombre INTO v_precio, v_stock, v_nombre FROM productos WHERE id_producto = NEW.id_producto;
  IF v_precio IS NULL THEN SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'El producto indicado no existe.'; END IF;
  IF NEW.id_producto = OLD.id_producto THEN
    SET NEW.precio_unitario = OLD.precio_unitario;   -- el precio historico no se altera
    SET v_stock = v_stock + OLD.cantidad;            -- lo ya reservado vuelve a estar disponible
  ELSE
    SET NEW.precio_unitario = v_precio;
  END IF;
  IF v_stock < NEW.cantidad THEN
    SET @m = CONCAT('Stock insuficiente de "', v_nombre, '": disponibles ', v_stock, ' y se piden ', NEW.cantidad, '.');
    SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = @m;
  END IF;
END//

DROP TRIGGER IF EXISTS trg_detalle_ai//
CREATE TRIGGER trg_detalle_ai AFTER INSERT ON ventas_productos FOR EACH ROW
BEGIN
  UPDATE productos SET stock = stock - NEW.cantidad WHERE id_producto = NEW.id_producto;
  UPDATE ventas SET total = 0 WHERE id_venta = NEW.id_venta;   -- el trigger de ventas recalcula el total
END//

DROP TRIGGER IF EXISTS trg_detalle_au//
CREATE TRIGGER trg_detalle_au AFTER UPDATE ON ventas_productos FOR EACH ROW
BEGIN
  UPDATE productos SET stock = stock + OLD.cantidad WHERE id_producto = OLD.id_producto;
  UPDATE productos SET stock = stock - NEW.cantidad WHERE id_producto = NEW.id_producto;
  UPDATE ventas SET total = 0 WHERE id_venta = NEW.id_venta;
END//

DROP TRIGGER IF EXISTS trg_detalle_ad//
CREATE TRIGGER trg_detalle_ad AFTER DELETE ON ventas_productos FOR EACH ROW
BEGIN
  UPDATE productos SET stock = stock + OLD.cantidad WHERE id_producto = OLD.id_producto;
  UPDATE ventas SET total = 0 WHERE id_venta = OLD.id_venta;
END//

-- ---------------------------------------------------------------------
-- 10. PAGO DE SUELDOS: reglas del pago y asiento automatico (egreso)
-- ---------------------------------------------------------------------

DROP TRIGGER IF EXISTS trg_pago_bi//
CREATE TRIGGER trg_pago_bi BEFORE INSERT ON pago_sueldos FOR EACH ROW
BEGIN
  DECLARE v_contrato VARCHAR(10);
  IF NOT EXISTS (SELECT 1 FROM directiva WHERE rut_directiva = NEW.rut_directiva AND estado = 1) THEN
    SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'El integrante de la directiva que autoriza el pago no esta activo.';
  END IF;
  IF NEW.rut_jugador IS NOT NULL THEN
    SELECT contrato INTO v_contrato FROM jugadores WHERE rut_jugador = NEW.rut_jugador;
    IF v_contrato IS NULL OR v_contrato <> 'Pagado' THEN
      SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Solo se puede pagar a jugadores con contrato Pagado.';
    END IF;
  END IF;
  IF NEW.estado = 'pagado' AND NEW.fecha > CURDATE() THEN
    SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'No se puede registrar como pagado un pago con fecha futura.';
  END IF;
  IF NEW.estado <> 'anulado' AND EXISTS (
       SELECT 1 FROM pago_sueldos p
        WHERE p.estado <> 'anulado' AND p.id_pago <> IFNULL(NEW.id_pago, 0)
          AND DATE_FORMAT(p.fecha, '%Y-%m') = DATE_FORMAT(NEW.fecha, '%Y-%m')
          AND ((NEW.rut_jugador IS NOT NULL AND p.rut_jugador = NEW.rut_jugador)
            OR (NEW.rut_trabajador IS NOT NULL AND p.rut_trabajador = NEW.rut_trabajador))) THEN
    SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Esa persona ya tiene un pago registrado en ese mes.';
  END IF;
END//

DROP TRIGGER IF EXISTS trg_pago_bu//
CREATE TRIGGER trg_pago_bu BEFORE UPDATE ON pago_sueldos FOR EACH ROW
BEGIN
  DECLARE v_contrato VARCHAR(10);
  IF OLD.estado <> 'pendiente' THEN
    SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Un pago ya pagado o anulado no puede modificarse.';
  END IF;
  IF NOT EXISTS (SELECT 1 FROM directiva WHERE rut_directiva = NEW.rut_directiva AND estado = 1) THEN
    SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'El integrante de la directiva que autoriza el pago no esta activo.';
  END IF;
  IF NEW.rut_jugador IS NOT NULL THEN
    SELECT contrato INTO v_contrato FROM jugadores WHERE rut_jugador = NEW.rut_jugador;
    IF v_contrato IS NULL OR v_contrato <> 'Pagado' THEN
      SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Solo se puede pagar a jugadores con contrato Pagado.';
    END IF;
  END IF;
  IF NEW.estado = 'pagado' AND NEW.fecha > CURDATE() THEN
    SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'No se puede registrar como pagado un pago con fecha futura.';
  END IF;
  IF NEW.estado <> 'anulado' AND EXISTS (
       SELECT 1 FROM pago_sueldos p
        WHERE p.estado <> 'anulado' AND p.id_pago <> IFNULL(NEW.id_pago, 0)
          AND DATE_FORMAT(p.fecha, '%Y-%m') = DATE_FORMAT(NEW.fecha, '%Y-%m')
          AND ((NEW.rut_jugador IS NOT NULL AND p.rut_jugador = NEW.rut_jugador)
            OR (NEW.rut_trabajador IS NOT NULL AND p.rut_trabajador = NEW.rut_trabajador))) THEN
    SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Esa persona ya tiene un pago registrado en ese mes.';
  END IF;
END//

DROP TRIGGER IF EXISTS trg_pago_bd//
CREATE TRIGGER trg_pago_bd BEFORE DELETE ON pago_sueldos FOR EACH ROW
BEGIN
  IF OLD.estado = 'pagado' THEN SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'No se puede eliminar un pago ya realizado; debe quedar en el historial.'; END IF;
END//

DROP TRIGGER IF EXISTS trg_pago_ai//
CREATE TRIGGER trg_pago_ai AFTER INSERT ON pago_sueldos FOR EACH ROW
BEGIN
  DECLARE EXIT HANDLER FOR SQLEXCEPTION BEGIN SET @cd_sync = NULL; RESIGNAL; END;
  IF NEW.estado = 'pagado' THEN
    SET @cd_sync = 1;
    INSERT INTO movimientos_tesoreria (tipo, monto, fecha, rut_directiva, id_pago)
    VALUES ('egreso', NEW.monto_total, NEW.fecha, fn_tesorero_activo(), NEW.id_pago);
    SET @cd_sync = NULL;
  END IF;
END//

DROP TRIGGER IF EXISTS trg_pago_au//
CREATE TRIGGER trg_pago_au AFTER UPDATE ON pago_sueldos FOR EACH ROW
BEGIN
  DECLARE EXIT HANDLER FOR SQLEXCEPTION BEGIN SET @cd_sync = NULL; RESIGNAL; END;
  IF OLD.estado = 'pendiente' AND NEW.estado = 'pagado' THEN
    SET @cd_sync = 1;
    INSERT INTO movimientos_tesoreria (tipo, monto, fecha, rut_directiva, id_pago)
    VALUES ('egreso', NEW.monto_total, NEW.fecha, fn_tesorero_activo(), NEW.id_pago);
    SET @cd_sync = NULL;
  END IF;
END//

-- ---------------------------------------------------------------------
-- 11. TESORERIA: el libro de movimientos se protege solo
--     - los asientos automaticos (venta/donacion/pago) no se tocan a mano
--     - el saldo nunca puede quedar negativo
-- ---------------------------------------------------------------------

DROP TRIGGER IF EXISTS trg_mov_bi//
CREATE TRIGGER trg_mov_bi BEFORE INSERT ON movimientos_tesoreria FOR EACH ROW
BEGIN
  IF NEW.fecha > CURDATE() THEN SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'La fecha del movimiento no puede ser futura.'; END IF;
  IF NOT EXISTS (SELECT 1 FROM directiva WHERE rut_directiva = NEW.rut_directiva AND estado = 1) THEN
    SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'El integrante de la directiva que registra el movimiento no esta activo.';
  END IF;
  IF NEW.tipo = 'egreso' AND fn_saldo_tesoreria() < NEW.monto THEN
    SET @m = CONCAT('Saldo insuficiente en tesoreria: saldo actual ', fn_saldo_tesoreria(), ' y el egreso es de ', NEW.monto, '.');
    SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = @m;
  END IF;
END//

DROP TRIGGER IF EXISTS trg_mov_bu//
CREATE TRIGGER trg_mov_bu BEFORE UPDATE ON movimientos_tesoreria FOR EACH ROW
BEGIN
  IF NEW.fecha > CURDATE() THEN SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'La fecha del movimiento no puede ser futura.'; END IF;
  IF NOT EXISTS (SELECT 1 FROM directiva WHERE rut_directiva = NEW.rut_directiva AND estado = 1) THEN
    SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'El integrante de la directiva que registra el movimiento no esta activo.';
  END IF;
  IF @cd_sync IS NULL AND (OLD.id_venta IS NOT NULL OR OLD.id_donacion IS NOT NULL OR OLD.id_pago IS NOT NULL) THEN
    SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Este movimiento lo genera el sistema; modifique el documento de origen (venta, donacion o pago).';
  END IF;
  IF @cd_sync IS NULL AND ((NEW.id_venta <=> OLD.id_venta) = 0 OR (NEW.id_donacion <=> OLD.id_donacion) = 0 OR (NEW.id_pago <=> OLD.id_pago) = 0) THEN
    SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'No se puede asignar un movimiento manual a una venta, donacion o pago.';
  END IF;
  IF fn_saldo_tesoreria() - IF(OLD.tipo = 'ingreso', OLD.monto, -OLD.monto) + IF(NEW.tipo = 'ingreso', NEW.monto, -NEW.monto) < 0 THEN
    SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'La modificacion dejaria el saldo de tesoreria en negativo.';
  END IF;
END//

DROP TRIGGER IF EXISTS trg_mov_bd//
CREATE TRIGGER trg_mov_bd BEFORE DELETE ON movimientos_tesoreria FOR EACH ROW
BEGIN
  IF @cd_sync IS NULL AND (OLD.id_venta IS NOT NULL OR OLD.id_donacion IS NOT NULL OR OLD.id_pago IS NOT NULL) THEN
    SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Este movimiento lo genera el sistema; elimine o anule el documento de origen.';
  END IF;
  IF OLD.tipo = 'ingreso' AND fn_saldo_tesoreria() - OLD.monto < 0 THEN
    SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Eliminar este ingreso dejaria el saldo de tesoreria en negativo.';
  END IF;
END//

-- ---------------------------------------------------------------------
-- 12. AUDITORIA: cada INSERT / UPDATE / DELETE queda registrado
--     (quien, cuando, valores antes y despues). La bitacora es de solo
--     escritura: no se puede editar ni borrar.
-- ---------------------------------------------------------------------

DROP TRIGGER IF EXISTS trg_auditoria_bu//
CREATE TRIGGER trg_auditoria_bu BEFORE UPDATE ON auditoria FOR EACH ROW
BEGIN
SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'La bitacora de auditoria no se puede modificar.';
END//

DROP TRIGGER IF EXISTS trg_auditoria_bd//
CREATE TRIGGER trg_auditoria_bd BEFORE DELETE ON auditoria FOR EACH ROW
BEGIN
SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'La bitacora de auditoria no se puede borrar.';
END//

DROP TRIGGER IF EXISTS trg_aud_asistencia_jugadores_ai//
CREATE TRIGGER trg_aud_asistencia_jugadores_ai AFTER INSERT ON asistencia_jugadores FOR EACH ROW
BEGIN
  INSERT INTO auditoria (tabla, operacion, clave, datos_despues, usuario)
  VALUES ('asistencia_jugadores', 'INSERT', NEW.id_jugador_asist, JSON_OBJECT('id_jugador_asist', NEW.id_jugador_asist, 'fecha', NEW.fecha, 'tipo_actividad', NEW.tipo_actividad, 'rut_jugador', NEW.rut_jugador, 'id_actividad', NEW.id_actividad), COALESCE(@app_usuario, CURRENT_USER()));
END//

DROP TRIGGER IF EXISTS trg_aud_asistencia_jugadores_au//
CREATE TRIGGER trg_aud_asistencia_jugadores_au AFTER UPDATE ON asistencia_jugadores FOR EACH ROW
BEGIN
  IF NOT (OLD.id_jugador_asist <=> NEW.id_jugador_asist AND OLD.fecha <=> NEW.fecha AND OLD.tipo_actividad <=> NEW.tipo_actividad AND OLD.rut_jugador <=> NEW.rut_jugador AND OLD.id_actividad <=> NEW.id_actividad) THEN
    INSERT INTO auditoria (tabla, operacion, clave, datos_antes, datos_despues, usuario)
    VALUES ('asistencia_jugadores', 'UPDATE', NEW.id_jugador_asist, JSON_OBJECT('id_jugador_asist', OLD.id_jugador_asist, 'fecha', OLD.fecha, 'tipo_actividad', OLD.tipo_actividad, 'rut_jugador', OLD.rut_jugador, 'id_actividad', OLD.id_actividad), JSON_OBJECT('id_jugador_asist', NEW.id_jugador_asist, 'fecha', NEW.fecha, 'tipo_actividad', NEW.tipo_actividad, 'rut_jugador', NEW.rut_jugador, 'id_actividad', NEW.id_actividad), COALESCE(@app_usuario, CURRENT_USER()));
  END IF;
END//

DROP TRIGGER IF EXISTS trg_aud_asistencia_jugadores_ad//
CREATE TRIGGER trg_aud_asistencia_jugadores_ad AFTER DELETE ON asistencia_jugadores FOR EACH ROW
BEGIN
  INSERT INTO auditoria (tabla, operacion, clave, datos_antes, usuario)
  VALUES ('asistencia_jugadores', 'DELETE', OLD.id_jugador_asist, JSON_OBJECT('id_jugador_asist', OLD.id_jugador_asist, 'fecha', OLD.fecha, 'tipo_actividad', OLD.tipo_actividad, 'rut_jugador', OLD.rut_jugador, 'id_actividad', OLD.id_actividad), COALESCE(@app_usuario, CURRENT_USER()));
END//

DROP TRIGGER IF EXISTS trg_aud_asistencia_trabajadores_ai//
CREATE TRIGGER trg_aud_asistencia_trabajadores_ai AFTER INSERT ON asistencia_trabajadores FOR EACH ROW
BEGIN
  INSERT INTO auditoria (tabla, operacion, clave, datos_despues, usuario)
  VALUES ('asistencia_trabajadores', 'INSERT', NEW.id_trabajador_asist, JSON_OBJECT('id_trabajador_asist', NEW.id_trabajador_asist, 'fecha', NEW.fecha, 'tipo_actividad', NEW.tipo_actividad, 'id_actividad', NEW.id_actividad, 'rut_trabajador', NEW.rut_trabajador), COALESCE(@app_usuario, CURRENT_USER()));
END//

DROP TRIGGER IF EXISTS trg_aud_asistencia_trabajadores_au//
CREATE TRIGGER trg_aud_asistencia_trabajadores_au AFTER UPDATE ON asistencia_trabajadores FOR EACH ROW
BEGIN
  IF NOT (OLD.id_trabajador_asist <=> NEW.id_trabajador_asist AND OLD.fecha <=> NEW.fecha AND OLD.tipo_actividad <=> NEW.tipo_actividad AND OLD.id_actividad <=> NEW.id_actividad AND OLD.rut_trabajador <=> NEW.rut_trabajador) THEN
    INSERT INTO auditoria (tabla, operacion, clave, datos_antes, datos_despues, usuario)
    VALUES ('asistencia_trabajadores', 'UPDATE', NEW.id_trabajador_asist, JSON_OBJECT('id_trabajador_asist', OLD.id_trabajador_asist, 'fecha', OLD.fecha, 'tipo_actividad', OLD.tipo_actividad, 'id_actividad', OLD.id_actividad, 'rut_trabajador', OLD.rut_trabajador), JSON_OBJECT('id_trabajador_asist', NEW.id_trabajador_asist, 'fecha', NEW.fecha, 'tipo_actividad', NEW.tipo_actividad, 'id_actividad', NEW.id_actividad, 'rut_trabajador', NEW.rut_trabajador), COALESCE(@app_usuario, CURRENT_USER()));
  END IF;
END//

DROP TRIGGER IF EXISTS trg_aud_asistencia_trabajadores_ad//
CREATE TRIGGER trg_aud_asistencia_trabajadores_ad AFTER DELETE ON asistencia_trabajadores FOR EACH ROW
BEGIN
  INSERT INTO auditoria (tabla, operacion, clave, datos_antes, usuario)
  VALUES ('asistencia_trabajadores', 'DELETE', OLD.id_trabajador_asist, JSON_OBJECT('id_trabajador_asist', OLD.id_trabajador_asist, 'fecha', OLD.fecha, 'tipo_actividad', OLD.tipo_actividad, 'id_actividad', OLD.id_actividad, 'rut_trabajador', OLD.rut_trabajador), COALESCE(@app_usuario, CURRENT_USER()));
END//

DROP TRIGGER IF EXISTS trg_aud_asociacion_deportiva_ai//
CREATE TRIGGER trg_aud_asociacion_deportiva_ai AFTER INSERT ON asociacion_deportiva FOR EACH ROW
BEGIN
  INSERT INTO auditoria (tabla, operacion, clave, datos_despues, usuario)
  VALUES ('asociacion_deportiva', 'INSERT', NEW.id_asociacion, JSON_OBJECT('id_asociacion', NEW.id_asociacion, 'siglas', NEW.siglas, 'correo', NEW.correo, 'n_telefono', NEW.n_telefono, 'fecha_inicio', NEW.fecha_inicio, 'malla_enviada', NEW.malla_enviada), COALESCE(@app_usuario, CURRENT_USER()));
END//

DROP TRIGGER IF EXISTS trg_aud_asociacion_deportiva_au//
CREATE TRIGGER trg_aud_asociacion_deportiva_au AFTER UPDATE ON asociacion_deportiva FOR EACH ROW
BEGIN
  IF NOT (OLD.id_asociacion <=> NEW.id_asociacion AND OLD.siglas <=> NEW.siglas AND OLD.correo <=> NEW.correo AND OLD.n_telefono <=> NEW.n_telefono AND OLD.fecha_inicio <=> NEW.fecha_inicio AND OLD.malla_enviada <=> NEW.malla_enviada) THEN
    INSERT INTO auditoria (tabla, operacion, clave, datos_antes, datos_despues, usuario)
    VALUES ('asociacion_deportiva', 'UPDATE', NEW.id_asociacion, JSON_OBJECT('id_asociacion', OLD.id_asociacion, 'siglas', OLD.siglas, 'correo', OLD.correo, 'n_telefono', OLD.n_telefono, 'fecha_inicio', OLD.fecha_inicio, 'malla_enviada', OLD.malla_enviada), JSON_OBJECT('id_asociacion', NEW.id_asociacion, 'siglas', NEW.siglas, 'correo', NEW.correo, 'n_telefono', NEW.n_telefono, 'fecha_inicio', NEW.fecha_inicio, 'malla_enviada', NEW.malla_enviada), COALESCE(@app_usuario, CURRENT_USER()));
  END IF;
END//

DROP TRIGGER IF EXISTS trg_aud_asociacion_deportiva_ad//
CREATE TRIGGER trg_aud_asociacion_deportiva_ad AFTER DELETE ON asociacion_deportiva FOR EACH ROW
BEGIN
  INSERT INTO auditoria (tabla, operacion, clave, datos_antes, usuario)
  VALUES ('asociacion_deportiva', 'DELETE', OLD.id_asociacion, JSON_OBJECT('id_asociacion', OLD.id_asociacion, 'siglas', OLD.siglas, 'correo', OLD.correo, 'n_telefono', OLD.n_telefono, 'fecha_inicio', OLD.fecha_inicio, 'malla_enviada', OLD.malla_enviada), COALESCE(@app_usuario, CURRENT_USER()));
END//

DROP TRIGGER IF EXISTS trg_aud_calendario_actividades_ai//
CREATE TRIGGER trg_aud_calendario_actividades_ai AFTER INSERT ON calendario_actividades FOR EACH ROW
BEGIN
  INSERT INTO auditoria (tabla, operacion, clave, datos_despues, usuario)
  VALUES ('calendario_actividades', 'INSERT', NEW.id_actividad, JSON_OBJECT('id_actividad', NEW.id_actividad, 'fecha', NEW.fecha, 'tipo_actividad', NEW.tipo_actividad, 'id_asociacion', NEW.id_asociacion), COALESCE(@app_usuario, CURRENT_USER()));
END//

DROP TRIGGER IF EXISTS trg_aud_calendario_actividades_au//
CREATE TRIGGER trg_aud_calendario_actividades_au AFTER UPDATE ON calendario_actividades FOR EACH ROW
BEGIN
  IF NOT (OLD.id_actividad <=> NEW.id_actividad AND OLD.fecha <=> NEW.fecha AND OLD.tipo_actividad <=> NEW.tipo_actividad AND OLD.id_asociacion <=> NEW.id_asociacion) THEN
    INSERT INTO auditoria (tabla, operacion, clave, datos_antes, datos_despues, usuario)
    VALUES ('calendario_actividades', 'UPDATE', NEW.id_actividad, JSON_OBJECT('id_actividad', OLD.id_actividad, 'fecha', OLD.fecha, 'tipo_actividad', OLD.tipo_actividad, 'id_asociacion', OLD.id_asociacion), JSON_OBJECT('id_actividad', NEW.id_actividad, 'fecha', NEW.fecha, 'tipo_actividad', NEW.tipo_actividad, 'id_asociacion', NEW.id_asociacion), COALESCE(@app_usuario, CURRENT_USER()));
  END IF;
END//

DROP TRIGGER IF EXISTS trg_aud_calendario_actividades_ad//
CREATE TRIGGER trg_aud_calendario_actividades_ad AFTER DELETE ON calendario_actividades FOR EACH ROW
BEGIN
  INSERT INTO auditoria (tabla, operacion, clave, datos_antes, usuario)
  VALUES ('calendario_actividades', 'DELETE', OLD.id_actividad, JSON_OBJECT('id_actividad', OLD.id_actividad, 'fecha', OLD.fecha, 'tipo_actividad', OLD.tipo_actividad, 'id_asociacion', OLD.id_asociacion), COALESCE(@app_usuario, CURRENT_USER()));
END//

DROP TRIGGER IF EXISTS trg_aud_clientes_ai//
CREATE TRIGGER trg_aud_clientes_ai AFTER INSERT ON clientes FOR EACH ROW
BEGIN
  INSERT INTO auditoria (tabla, operacion, clave, datos_despues, usuario)
  VALUES ('clientes', 'INSERT', NEW.rut_cliente, JSON_OBJECT('rut_cliente', NEW.rut_cliente, 'nombre_cliente', NEW.nombre_cliente, 'apellido_cliente', NEW.apellido_cliente, 'direccion', NEW.direccion, 'n_telefono', NEW.n_telefono, 'cant_compras', NEW.cant_compras), COALESCE(@app_usuario, CURRENT_USER()));
END//

DROP TRIGGER IF EXISTS trg_aud_clientes_au//
CREATE TRIGGER trg_aud_clientes_au AFTER UPDATE ON clientes FOR EACH ROW
BEGIN
  IF NOT (OLD.rut_cliente <=> NEW.rut_cliente AND OLD.nombre_cliente <=> NEW.nombre_cliente AND OLD.apellido_cliente <=> NEW.apellido_cliente AND OLD.direccion <=> NEW.direccion AND OLD.n_telefono <=> NEW.n_telefono AND OLD.cant_compras <=> NEW.cant_compras) THEN
    INSERT INTO auditoria (tabla, operacion, clave, datos_antes, datos_despues, usuario)
    VALUES ('clientes', 'UPDATE', NEW.rut_cliente, JSON_OBJECT('rut_cliente', OLD.rut_cliente, 'nombre_cliente', OLD.nombre_cliente, 'apellido_cliente', OLD.apellido_cliente, 'direccion', OLD.direccion, 'n_telefono', OLD.n_telefono, 'cant_compras', OLD.cant_compras), JSON_OBJECT('rut_cliente', NEW.rut_cliente, 'nombre_cliente', NEW.nombre_cliente, 'apellido_cliente', NEW.apellido_cliente, 'direccion', NEW.direccion, 'n_telefono', NEW.n_telefono, 'cant_compras', NEW.cant_compras), COALESCE(@app_usuario, CURRENT_USER()));
  END IF;
END//

DROP TRIGGER IF EXISTS trg_aud_clientes_ad//
CREATE TRIGGER trg_aud_clientes_ad AFTER DELETE ON clientes FOR EACH ROW
BEGIN
  INSERT INTO auditoria (tabla, operacion, clave, datos_antes, usuario)
  VALUES ('clientes', 'DELETE', OLD.rut_cliente, JSON_OBJECT('rut_cliente', OLD.rut_cliente, 'nombre_cliente', OLD.nombre_cliente, 'apellido_cliente', OLD.apellido_cliente, 'direccion', OLD.direccion, 'n_telefono', OLD.n_telefono, 'cant_compras', OLD.cant_compras), COALESCE(@app_usuario, CURRENT_USER()));
END//

DROP TRIGGER IF EXISTS trg_aud_directiva_ai//
CREATE TRIGGER trg_aud_directiva_ai AFTER INSERT ON directiva FOR EACH ROW
BEGIN
  INSERT INTO auditoria (tabla, operacion, clave, datos_despues, usuario)
  VALUES ('directiva', 'INSERT', NEW.rut_directiva, JSON_OBJECT('rut_directiva', NEW.rut_directiva, 'nombre_directiva', NEW.nombre_directiva, 'cargo', NEW.cargo, 'correo', NEW.correo, 'estado', NEW.estado), COALESCE(@app_usuario, CURRENT_USER()));
END//

DROP TRIGGER IF EXISTS trg_aud_directiva_au//
CREATE TRIGGER trg_aud_directiva_au AFTER UPDATE ON directiva FOR EACH ROW
BEGIN
  IF NOT (OLD.rut_directiva <=> NEW.rut_directiva AND OLD.nombre_directiva <=> NEW.nombre_directiva AND OLD.cargo <=> NEW.cargo AND OLD.correo <=> NEW.correo AND OLD.estado <=> NEW.estado) THEN
    INSERT INTO auditoria (tabla, operacion, clave, datos_antes, datos_despues, usuario)
    VALUES ('directiva', 'UPDATE', NEW.rut_directiva, JSON_OBJECT('rut_directiva', OLD.rut_directiva, 'nombre_directiva', OLD.nombre_directiva, 'cargo', OLD.cargo, 'correo', OLD.correo, 'estado', OLD.estado), JSON_OBJECT('rut_directiva', NEW.rut_directiva, 'nombre_directiva', NEW.nombre_directiva, 'cargo', NEW.cargo, 'correo', NEW.correo, 'estado', NEW.estado), COALESCE(@app_usuario, CURRENT_USER()));
  END IF;
END//

DROP TRIGGER IF EXISTS trg_aud_directiva_ad//
CREATE TRIGGER trg_aud_directiva_ad AFTER DELETE ON directiva FOR EACH ROW
BEGIN
  INSERT INTO auditoria (tabla, operacion, clave, datos_antes, usuario)
  VALUES ('directiva', 'DELETE', OLD.rut_directiva, JSON_OBJECT('rut_directiva', OLD.rut_directiva, 'nombre_directiva', OLD.nombre_directiva, 'cargo', OLD.cargo, 'correo', OLD.correo, 'estado', OLD.estado), COALESCE(@app_usuario, CURRENT_USER()));
END//

DROP TRIGGER IF EXISTS trg_aud_donaciones_ai//
CREATE TRIGGER trg_aud_donaciones_ai AFTER INSERT ON donaciones FOR EACH ROW
BEGIN
  INSERT INTO auditoria (tabla, operacion, clave, datos_despues, usuario)
  VALUES ('donaciones', 'INSERT', NEW.id_donacion, JSON_OBJECT('id_donacion', NEW.id_donacion, 'monto', NEW.monto, 'fecha', NEW.fecha, 'id_simpatizante', NEW.id_simpatizante, 'id_actividad', NEW.id_actividad), COALESCE(@app_usuario, CURRENT_USER()));
END//

DROP TRIGGER IF EXISTS trg_aud_donaciones_au//
CREATE TRIGGER trg_aud_donaciones_au AFTER UPDATE ON donaciones FOR EACH ROW
BEGIN
  IF NOT (OLD.id_donacion <=> NEW.id_donacion AND OLD.monto <=> NEW.monto AND OLD.fecha <=> NEW.fecha AND OLD.id_simpatizante <=> NEW.id_simpatizante AND OLD.id_actividad <=> NEW.id_actividad) THEN
    INSERT INTO auditoria (tabla, operacion, clave, datos_antes, datos_despues, usuario)
    VALUES ('donaciones', 'UPDATE', NEW.id_donacion, JSON_OBJECT('id_donacion', OLD.id_donacion, 'monto', OLD.monto, 'fecha', OLD.fecha, 'id_simpatizante', OLD.id_simpatizante, 'id_actividad', OLD.id_actividad), JSON_OBJECT('id_donacion', NEW.id_donacion, 'monto', NEW.monto, 'fecha', NEW.fecha, 'id_simpatizante', NEW.id_simpatizante, 'id_actividad', NEW.id_actividad), COALESCE(@app_usuario, CURRENT_USER()));
  END IF;
END//

DROP TRIGGER IF EXISTS trg_aud_donaciones_ad//
CREATE TRIGGER trg_aud_donaciones_ad AFTER DELETE ON donaciones FOR EACH ROW
BEGIN
  INSERT INTO auditoria (tabla, operacion, clave, datos_antes, usuario)
  VALUES ('donaciones', 'DELETE', OLD.id_donacion, JSON_OBJECT('id_donacion', OLD.id_donacion, 'monto', OLD.monto, 'fecha', OLD.fecha, 'id_simpatizante', OLD.id_simpatizante, 'id_actividad', OLD.id_actividad), COALESCE(@app_usuario, CURRENT_USER()));
END//

DROP TRIGGER IF EXISTS trg_aud_jugadores_ai//
CREATE TRIGGER trg_aud_jugadores_ai AFTER INSERT ON jugadores FOR EACH ROW
BEGIN
  INSERT INTO auditoria (tabla, operacion, clave, datos_despues, usuario)
  VALUES ('jugadores', 'INSERT', NEW.rut_jugador, JSON_OBJECT('rut_jugador', NEW.rut_jugador, 'nombre_jugador', NEW.nombre_jugador, 'fecha_nacimiento', NEW.fecha_nacimiento, 'contrato', NEW.contrato, 'posicion', NEW.posicion, 'localidad', NEW.localidad, 'altura', NEW.altura, 'peso', NEW.peso, 'n_telefono', NEW.n_telefono), COALESCE(@app_usuario, CURRENT_USER()));
END//

DROP TRIGGER IF EXISTS trg_aud_jugadores_au//
CREATE TRIGGER trg_aud_jugadores_au AFTER UPDATE ON jugadores FOR EACH ROW
BEGIN
  IF NOT (OLD.rut_jugador <=> NEW.rut_jugador AND OLD.nombre_jugador <=> NEW.nombre_jugador AND OLD.fecha_nacimiento <=> NEW.fecha_nacimiento AND OLD.contrato <=> NEW.contrato AND OLD.posicion <=> NEW.posicion AND OLD.localidad <=> NEW.localidad AND OLD.altura <=> NEW.altura AND OLD.peso <=> NEW.peso AND OLD.n_telefono <=> NEW.n_telefono) THEN
    INSERT INTO auditoria (tabla, operacion, clave, datos_antes, datos_despues, usuario)
    VALUES ('jugadores', 'UPDATE', NEW.rut_jugador, JSON_OBJECT('rut_jugador', OLD.rut_jugador, 'nombre_jugador', OLD.nombre_jugador, 'fecha_nacimiento', OLD.fecha_nacimiento, 'contrato', OLD.contrato, 'posicion', OLD.posicion, 'localidad', OLD.localidad, 'altura', OLD.altura, 'peso', OLD.peso, 'n_telefono', OLD.n_telefono), JSON_OBJECT('rut_jugador', NEW.rut_jugador, 'nombre_jugador', NEW.nombre_jugador, 'fecha_nacimiento', NEW.fecha_nacimiento, 'contrato', NEW.contrato, 'posicion', NEW.posicion, 'localidad', NEW.localidad, 'altura', NEW.altura, 'peso', NEW.peso, 'n_telefono', NEW.n_telefono), COALESCE(@app_usuario, CURRENT_USER()));
  END IF;
END//

DROP TRIGGER IF EXISTS trg_aud_jugadores_ad//
CREATE TRIGGER trg_aud_jugadores_ad AFTER DELETE ON jugadores FOR EACH ROW
BEGIN
  INSERT INTO auditoria (tabla, operacion, clave, datos_antes, usuario)
  VALUES ('jugadores', 'DELETE', OLD.rut_jugador, JSON_OBJECT('rut_jugador', OLD.rut_jugador, 'nombre_jugador', OLD.nombre_jugador, 'fecha_nacimiento', OLD.fecha_nacimiento, 'contrato', OLD.contrato, 'posicion', OLD.posicion, 'localidad', OLD.localidad, 'altura', OLD.altura, 'peso', OLD.peso, 'n_telefono', OLD.n_telefono), COALESCE(@app_usuario, CURRENT_USER()));
END//

DROP TRIGGER IF EXISTS trg_aud_movimientos_tesoreria_ai//
CREATE TRIGGER trg_aud_movimientos_tesoreria_ai AFTER INSERT ON movimientos_tesoreria FOR EACH ROW
BEGIN
  INSERT INTO auditoria (tabla, operacion, clave, datos_despues, usuario)
  VALUES ('movimientos_tesoreria', 'INSERT', NEW.id_movimiento, JSON_OBJECT('id_movimiento', NEW.id_movimiento, 'tipo', NEW.tipo, 'monto', NEW.monto, 'fecha', NEW.fecha, 'rut_directiva', NEW.rut_directiva, 'id_venta', NEW.id_venta, 'id_donacion', NEW.id_donacion, 'id_pago', NEW.id_pago), COALESCE(@app_usuario, CURRENT_USER()));
END//

DROP TRIGGER IF EXISTS trg_aud_movimientos_tesoreria_au//
CREATE TRIGGER trg_aud_movimientos_tesoreria_au AFTER UPDATE ON movimientos_tesoreria FOR EACH ROW
BEGIN
  IF NOT (OLD.id_movimiento <=> NEW.id_movimiento AND OLD.tipo <=> NEW.tipo AND OLD.monto <=> NEW.monto AND OLD.fecha <=> NEW.fecha AND OLD.rut_directiva <=> NEW.rut_directiva AND OLD.id_venta <=> NEW.id_venta AND OLD.id_donacion <=> NEW.id_donacion AND OLD.id_pago <=> NEW.id_pago) THEN
    INSERT INTO auditoria (tabla, operacion, clave, datos_antes, datos_despues, usuario)
    VALUES ('movimientos_tesoreria', 'UPDATE', NEW.id_movimiento, JSON_OBJECT('id_movimiento', OLD.id_movimiento, 'tipo', OLD.tipo, 'monto', OLD.monto, 'fecha', OLD.fecha, 'rut_directiva', OLD.rut_directiva, 'id_venta', OLD.id_venta, 'id_donacion', OLD.id_donacion, 'id_pago', OLD.id_pago), JSON_OBJECT('id_movimiento', NEW.id_movimiento, 'tipo', NEW.tipo, 'monto', NEW.monto, 'fecha', NEW.fecha, 'rut_directiva', NEW.rut_directiva, 'id_venta', NEW.id_venta, 'id_donacion', NEW.id_donacion, 'id_pago', NEW.id_pago), COALESCE(@app_usuario, CURRENT_USER()));
  END IF;
END//

DROP TRIGGER IF EXISTS trg_aud_movimientos_tesoreria_ad//
CREATE TRIGGER trg_aud_movimientos_tesoreria_ad AFTER DELETE ON movimientos_tesoreria FOR EACH ROW
BEGIN
  INSERT INTO auditoria (tabla, operacion, clave, datos_antes, usuario)
  VALUES ('movimientos_tesoreria', 'DELETE', OLD.id_movimiento, JSON_OBJECT('id_movimiento', OLD.id_movimiento, 'tipo', OLD.tipo, 'monto', OLD.monto, 'fecha', OLD.fecha, 'rut_directiva', OLD.rut_directiva, 'id_venta', OLD.id_venta, 'id_donacion', OLD.id_donacion, 'id_pago', OLD.id_pago), COALESCE(@app_usuario, CURRENT_USER()));
END//

DROP TRIGGER IF EXISTS trg_aud_pago_sueldos_ai//
CREATE TRIGGER trg_aud_pago_sueldos_ai AFTER INSERT ON pago_sueldos FOR EACH ROW
BEGIN
  INSERT INTO auditoria (tabla, operacion, clave, datos_despues, usuario)
  VALUES ('pago_sueldos', 'INSERT', NEW.id_pago, JSON_OBJECT('id_pago', NEW.id_pago, 'fecha', NEW.fecha, 'monto_total', NEW.monto_total, 'estado', NEW.estado, 'rut_directiva', NEW.rut_directiva, 'rut_jugador', NEW.rut_jugador, 'rut_trabajador', NEW.rut_trabajador), COALESCE(@app_usuario, CURRENT_USER()));
END//

DROP TRIGGER IF EXISTS trg_aud_pago_sueldos_au//
CREATE TRIGGER trg_aud_pago_sueldos_au AFTER UPDATE ON pago_sueldos FOR EACH ROW
BEGIN
  IF NOT (OLD.id_pago <=> NEW.id_pago AND OLD.fecha <=> NEW.fecha AND OLD.monto_total <=> NEW.monto_total AND OLD.estado <=> NEW.estado AND OLD.rut_directiva <=> NEW.rut_directiva AND OLD.rut_jugador <=> NEW.rut_jugador AND OLD.rut_trabajador <=> NEW.rut_trabajador) THEN
    INSERT INTO auditoria (tabla, operacion, clave, datos_antes, datos_despues, usuario)
    VALUES ('pago_sueldos', 'UPDATE', NEW.id_pago, JSON_OBJECT('id_pago', OLD.id_pago, 'fecha', OLD.fecha, 'monto_total', OLD.monto_total, 'estado', OLD.estado, 'rut_directiva', OLD.rut_directiva, 'rut_jugador', OLD.rut_jugador, 'rut_trabajador', OLD.rut_trabajador), JSON_OBJECT('id_pago', NEW.id_pago, 'fecha', NEW.fecha, 'monto_total', NEW.monto_total, 'estado', NEW.estado, 'rut_directiva', NEW.rut_directiva, 'rut_jugador', NEW.rut_jugador, 'rut_trabajador', NEW.rut_trabajador), COALESCE(@app_usuario, CURRENT_USER()));
  END IF;
END//

DROP TRIGGER IF EXISTS trg_aud_pago_sueldos_ad//
CREATE TRIGGER trg_aud_pago_sueldos_ad AFTER DELETE ON pago_sueldos FOR EACH ROW
BEGIN
  INSERT INTO auditoria (tabla, operacion, clave, datos_antes, usuario)
  VALUES ('pago_sueldos', 'DELETE', OLD.id_pago, JSON_OBJECT('id_pago', OLD.id_pago, 'fecha', OLD.fecha, 'monto_total', OLD.monto_total, 'estado', OLD.estado, 'rut_directiva', OLD.rut_directiva, 'rut_jugador', OLD.rut_jugador, 'rut_trabajador', OLD.rut_trabajador), COALESCE(@app_usuario, CURRENT_USER()));
END//

DROP TRIGGER IF EXISTS trg_aud_productos_ai//
CREATE TRIGGER trg_aud_productos_ai AFTER INSERT ON productos FOR EACH ROW
BEGIN
  INSERT INTO auditoria (tabla, operacion, clave, datos_despues, usuario)
  VALUES ('productos', 'INSERT', NEW.id_producto, JSON_OBJECT('id_producto', NEW.id_producto, 'nombre', NEW.nombre, 'stock', NEW.stock, 'precio', NEW.precio), COALESCE(@app_usuario, CURRENT_USER()));
END//

DROP TRIGGER IF EXISTS trg_aud_productos_au//
CREATE TRIGGER trg_aud_productos_au AFTER UPDATE ON productos FOR EACH ROW
BEGIN
  IF NOT (OLD.id_producto <=> NEW.id_producto AND OLD.nombre <=> NEW.nombre AND OLD.stock <=> NEW.stock AND OLD.precio <=> NEW.precio) THEN
    INSERT INTO auditoria (tabla, operacion, clave, datos_antes, datos_despues, usuario)
    VALUES ('productos', 'UPDATE', NEW.id_producto, JSON_OBJECT('id_producto', OLD.id_producto, 'nombre', OLD.nombre, 'stock', OLD.stock, 'precio', OLD.precio), JSON_OBJECT('id_producto', NEW.id_producto, 'nombre', NEW.nombre, 'stock', NEW.stock, 'precio', NEW.precio), COALESCE(@app_usuario, CURRENT_USER()));
  END IF;
END//

DROP TRIGGER IF EXISTS trg_aud_productos_ad//
CREATE TRIGGER trg_aud_productos_ad AFTER DELETE ON productos FOR EACH ROW
BEGIN
  INSERT INTO auditoria (tabla, operacion, clave, datos_antes, usuario)
  VALUES ('productos', 'DELETE', OLD.id_producto, JSON_OBJECT('id_producto', OLD.id_producto, 'nombre', OLD.nombre, 'stock', OLD.stock, 'precio', OLD.precio), COALESCE(@app_usuario, CURRENT_USER()));
END//

DROP TRIGGER IF EXISTS trg_aud_simpatizantes_ai//
CREATE TRIGGER trg_aud_simpatizantes_ai AFTER INSERT ON simpatizantes FOR EACH ROW
BEGIN
  INSERT INTO auditoria (tabla, operacion, clave, datos_despues, usuario)
  VALUES ('simpatizantes', 'INSERT', NEW.id_simpatizante, JSON_OBJECT('id_simpatizante', NEW.id_simpatizante, 'nombre_simpatizante', NEW.nombre_simpatizante, 'apellido_simpatizante', NEW.apellido_simpatizante, 'correo', NEW.correo, 'n_telefono', NEW.n_telefono, 'fecha_creacion', NEW.fecha_creacion, 'cant_donaciones', NEW.cant_donaciones), COALESCE(@app_usuario, CURRENT_USER()));
END//

DROP TRIGGER IF EXISTS trg_aud_simpatizantes_au//
CREATE TRIGGER trg_aud_simpatizantes_au AFTER UPDATE ON simpatizantes FOR EACH ROW
BEGIN
  IF NOT (OLD.id_simpatizante <=> NEW.id_simpatizante AND OLD.nombre_simpatizante <=> NEW.nombre_simpatizante AND OLD.apellido_simpatizante <=> NEW.apellido_simpatizante AND OLD.correo <=> NEW.correo AND OLD.n_telefono <=> NEW.n_telefono AND OLD.fecha_creacion <=> NEW.fecha_creacion AND OLD.cant_donaciones <=> NEW.cant_donaciones) THEN
    INSERT INTO auditoria (tabla, operacion, clave, datos_antes, datos_despues, usuario)
    VALUES ('simpatizantes', 'UPDATE', NEW.id_simpatizante, JSON_OBJECT('id_simpatizante', OLD.id_simpatizante, 'nombre_simpatizante', OLD.nombre_simpatizante, 'apellido_simpatizante', OLD.apellido_simpatizante, 'correo', OLD.correo, 'n_telefono', OLD.n_telefono, 'fecha_creacion', OLD.fecha_creacion, 'cant_donaciones', OLD.cant_donaciones), JSON_OBJECT('id_simpatizante', NEW.id_simpatizante, 'nombre_simpatizante', NEW.nombre_simpatizante, 'apellido_simpatizante', NEW.apellido_simpatizante, 'correo', NEW.correo, 'n_telefono', NEW.n_telefono, 'fecha_creacion', NEW.fecha_creacion, 'cant_donaciones', NEW.cant_donaciones), COALESCE(@app_usuario, CURRENT_USER()));
  END IF;
END//

DROP TRIGGER IF EXISTS trg_aud_simpatizantes_ad//
CREATE TRIGGER trg_aud_simpatizantes_ad AFTER DELETE ON simpatizantes FOR EACH ROW
BEGIN
  INSERT INTO auditoria (tabla, operacion, clave, datos_antes, usuario)
  VALUES ('simpatizantes', 'DELETE', OLD.id_simpatizante, JSON_OBJECT('id_simpatizante', OLD.id_simpatizante, 'nombre_simpatizante', OLD.nombre_simpatizante, 'apellido_simpatizante', OLD.apellido_simpatizante, 'correo', OLD.correo, 'n_telefono', OLD.n_telefono, 'fecha_creacion', OLD.fecha_creacion, 'cant_donaciones', OLD.cant_donaciones), COALESCE(@app_usuario, CURRENT_USER()));
END//

DROP TRIGGER IF EXISTS trg_aud_trabajadores_ai//
CREATE TRIGGER trg_aud_trabajadores_ai AFTER INSERT ON trabajadores FOR EACH ROW
BEGIN
  INSERT INTO auditoria (tabla, operacion, clave, datos_despues, usuario)
  VALUES ('trabajadores', 'INSERT', NEW.rut_trabajador, JSON_OBJECT('rut_trabajador', NEW.rut_trabajador, 'nombre_trabajador', NEW.nombre_trabajador, 'tipo_contrato', NEW.tipo_contrato, 'correo', NEW.correo, 'fecha_nacimiento', NEW.fecha_nacimiento, 'departamento', NEW.departamento), COALESCE(@app_usuario, CURRENT_USER()));
END//

DROP TRIGGER IF EXISTS trg_aud_trabajadores_au//
CREATE TRIGGER trg_aud_trabajadores_au AFTER UPDATE ON trabajadores FOR EACH ROW
BEGIN
  IF NOT (OLD.rut_trabajador <=> NEW.rut_trabajador AND OLD.nombre_trabajador <=> NEW.nombre_trabajador AND OLD.tipo_contrato <=> NEW.tipo_contrato AND OLD.correo <=> NEW.correo AND OLD.fecha_nacimiento <=> NEW.fecha_nacimiento AND OLD.departamento <=> NEW.departamento) THEN
    INSERT INTO auditoria (tabla, operacion, clave, datos_antes, datos_despues, usuario)
    VALUES ('trabajadores', 'UPDATE', NEW.rut_trabajador, JSON_OBJECT('rut_trabajador', OLD.rut_trabajador, 'nombre_trabajador', OLD.nombre_trabajador, 'tipo_contrato', OLD.tipo_contrato, 'correo', OLD.correo, 'fecha_nacimiento', OLD.fecha_nacimiento, 'departamento', OLD.departamento), JSON_OBJECT('rut_trabajador', NEW.rut_trabajador, 'nombre_trabajador', NEW.nombre_trabajador, 'tipo_contrato', NEW.tipo_contrato, 'correo', NEW.correo, 'fecha_nacimiento', NEW.fecha_nacimiento, 'departamento', NEW.departamento), COALESCE(@app_usuario, CURRENT_USER()));
  END IF;
END//

DROP TRIGGER IF EXISTS trg_aud_trabajadores_ad//
CREATE TRIGGER trg_aud_trabajadores_ad AFTER DELETE ON trabajadores FOR EACH ROW
BEGIN
  INSERT INTO auditoria (tabla, operacion, clave, datos_antes, usuario)
  VALUES ('trabajadores', 'DELETE', OLD.rut_trabajador, JSON_OBJECT('rut_trabajador', OLD.rut_trabajador, 'nombre_trabajador', OLD.nombre_trabajador, 'tipo_contrato', OLD.tipo_contrato, 'correo', OLD.correo, 'fecha_nacimiento', OLD.fecha_nacimiento, 'departamento', OLD.departamento), COALESCE(@app_usuario, CURRENT_USER()));
END//

DROP TRIGGER IF EXISTS trg_aud_ventas_ai//
CREATE TRIGGER trg_aud_ventas_ai AFTER INSERT ON ventas FOR EACH ROW
BEGIN
  INSERT INTO auditoria (tabla, operacion, clave, datos_despues, usuario)
  VALUES ('ventas', 'INSERT', NEW.id_venta, JSON_OBJECT('id_venta', NEW.id_venta, 'rut_cliente', NEW.rut_cliente, 'rut_trabajador', NEW.rut_trabajador, 'fecha', NEW.fecha, 'total', NEW.total), COALESCE(@app_usuario, CURRENT_USER()));
END//

DROP TRIGGER IF EXISTS trg_aud_ventas_au//
CREATE TRIGGER trg_aud_ventas_au AFTER UPDATE ON ventas FOR EACH ROW
BEGIN
  IF NOT (OLD.id_venta <=> NEW.id_venta AND OLD.rut_cliente <=> NEW.rut_cliente AND OLD.rut_trabajador <=> NEW.rut_trabajador AND OLD.fecha <=> NEW.fecha AND OLD.total <=> NEW.total) THEN
    INSERT INTO auditoria (tabla, operacion, clave, datos_antes, datos_despues, usuario)
    VALUES ('ventas', 'UPDATE', NEW.id_venta, JSON_OBJECT('id_venta', OLD.id_venta, 'rut_cliente', OLD.rut_cliente, 'rut_trabajador', OLD.rut_trabajador, 'fecha', OLD.fecha, 'total', OLD.total), JSON_OBJECT('id_venta', NEW.id_venta, 'rut_cliente', NEW.rut_cliente, 'rut_trabajador', NEW.rut_trabajador, 'fecha', NEW.fecha, 'total', NEW.total), COALESCE(@app_usuario, CURRENT_USER()));
  END IF;
END//

DROP TRIGGER IF EXISTS trg_aud_ventas_ad//
CREATE TRIGGER trg_aud_ventas_ad AFTER DELETE ON ventas FOR EACH ROW
BEGIN
  INSERT INTO auditoria (tabla, operacion, clave, datos_antes, usuario)
  VALUES ('ventas', 'DELETE', OLD.id_venta, JSON_OBJECT('id_venta', OLD.id_venta, 'rut_cliente', OLD.rut_cliente, 'rut_trabajador', OLD.rut_trabajador, 'fecha', OLD.fecha, 'total', OLD.total), COALESCE(@app_usuario, CURRENT_USER()));
END//

DROP TRIGGER IF EXISTS trg_aud_ventas_productos_ai//
CREATE TRIGGER trg_aud_ventas_productos_ai AFTER INSERT ON ventas_productos FOR EACH ROW
BEGIN
  INSERT INTO auditoria (tabla, operacion, clave, datos_despues, usuario)
  VALUES ('ventas_productos', 'INSERT', NEW.id_detalle, JSON_OBJECT('id_detalle', NEW.id_detalle, 'id_venta', NEW.id_venta, 'id_producto', NEW.id_producto, 'precio_unitario', NEW.precio_unitario, 'cantidad', NEW.cantidad), COALESCE(@app_usuario, CURRENT_USER()));
END//

DROP TRIGGER IF EXISTS trg_aud_ventas_productos_au//
CREATE TRIGGER trg_aud_ventas_productos_au AFTER UPDATE ON ventas_productos FOR EACH ROW
BEGIN
  IF NOT (OLD.id_detalle <=> NEW.id_detalle AND OLD.id_venta <=> NEW.id_venta AND OLD.id_producto <=> NEW.id_producto AND OLD.precio_unitario <=> NEW.precio_unitario AND OLD.cantidad <=> NEW.cantidad) THEN
    INSERT INTO auditoria (tabla, operacion, clave, datos_antes, datos_despues, usuario)
    VALUES ('ventas_productos', 'UPDATE', NEW.id_detalle, JSON_OBJECT('id_detalle', OLD.id_detalle, 'id_venta', OLD.id_venta, 'id_producto', OLD.id_producto, 'precio_unitario', OLD.precio_unitario, 'cantidad', OLD.cantidad), JSON_OBJECT('id_detalle', NEW.id_detalle, 'id_venta', NEW.id_venta, 'id_producto', NEW.id_producto, 'precio_unitario', NEW.precio_unitario, 'cantidad', NEW.cantidad), COALESCE(@app_usuario, CURRENT_USER()));
  END IF;
END//

DROP TRIGGER IF EXISTS trg_aud_ventas_productos_ad//
CREATE TRIGGER trg_aud_ventas_productos_ad AFTER DELETE ON ventas_productos FOR EACH ROW
BEGIN
  INSERT INTO auditoria (tabla, operacion, clave, datos_antes, usuario)
  VALUES ('ventas_productos', 'DELETE', OLD.id_detalle, JSON_OBJECT('id_detalle', OLD.id_detalle, 'id_venta', OLD.id_venta, 'id_producto', OLD.id_producto, 'precio_unitario', OLD.precio_unitario, 'cantidad', OLD.cantidad), COALESCE(@app_usuario, CURRENT_USER()));
END//

-- ---------------------------------------------------------------------
-- 13. PROCEDIMIENTOS ALMACENADOS: operaciones de negocio completas
--     (la aplicacion PHP los llama dentro de una transaccion)
-- ---------------------------------------------------------------------
DROP PROCEDURE IF EXISTS sp_crear_venta//
CREATE PROCEDURE sp_crear_venta(IN p_cliente VARCHAR(10), IN p_trabajador VARCHAR(10), IN p_fecha DATE, OUT p_id_venta INT)
BEGIN
  INSERT INTO ventas (rut_cliente, rut_trabajador, fecha, total) VALUES (p_cliente, p_trabajador, p_fecha, 0);
  SET p_id_venta = LAST_INSERT_ID();
END//

DROP PROCEDURE IF EXISTS sp_agregar_item_venta//
CREATE PROCEDURE sp_agregar_item_venta(IN p_id_venta INT, IN p_id_producto INT, IN p_cantidad INT)
BEGIN
  -- si el producto ya esta en la venta, suma la cantidad; si no, crea la linea
  IF EXISTS (SELECT 1 FROM ventas_productos WHERE id_venta = p_id_venta AND id_producto = p_id_producto) THEN
    UPDATE ventas_productos SET cantidad = cantidad + p_cantidad
     WHERE id_venta = p_id_venta AND id_producto = p_id_producto;
  ELSE
    INSERT INTO ventas_productos (id_venta, id_producto, precio_unitario, cantidad)
    VALUES (p_id_venta, p_id_producto, 0, p_cantidad);
  END IF;
END//

DROP PROCEDURE IF EXISTS sp_pagar_sueldo//
CREATE PROCEDURE sp_pagar_sueldo(IN p_id_pago INT)
BEGIN
  UPDATE pago_sueldos SET estado = 'pagado' WHERE id_pago = p_id_pago AND estado = 'pendiente';
  IF ROW_COUNT() = 0 THEN
    SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'El pago no existe o no esta pendiente.';
  END IF;
END//

DROP PROCEDURE IF EXISTS sp_anular_pago//
CREATE PROCEDURE sp_anular_pago(IN p_id_pago INT)
BEGIN
  UPDATE pago_sueldos SET estado = 'anulado' WHERE id_pago = p_id_pago AND estado = 'pendiente';
  IF ROW_COUNT() = 0 THEN
    SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'El pago no existe o no esta pendiente (un pago realizado no se anula).';
  END IF;
END//

DELIMITER ;

-- ---------------------------------------------------------------------
-- 14. VISTAS: consultas listas para informes (Fase 5)
-- ---------------------------------------------------------------------
CREATE OR REPLACE VIEW v_saldo_tesoreria AS
SELECT COALESCE(SUM(IF(tipo = 'ingreso', monto, 0)), 0) AS total_ingresos,
       COALESCE(SUM(IF(tipo = 'egreso',  monto, 0)), 0) AS total_egresos,
       COALESCE(SUM(IF(tipo = 'ingreso', monto, -monto)), 0) AS saldo
  FROM movimientos_tesoreria;

CREATE OR REPLACE VIEW v_tesoreria_mensual AS
SELECT DATE_FORMAT(fecha, '%Y-%m') AS mes,
       SUM(IF(tipo = 'ingreso', monto, 0)) AS ingresos,
       SUM(IF(tipo = 'egreso',  monto, 0)) AS egresos,
       SUM(IF(tipo = 'ingreso', monto, -monto)) AS resultado
  FROM movimientos_tesoreria
 GROUP BY DATE_FORMAT(fecha, '%Y-%m');

CREATE OR REPLACE VIEW v_ventas_detalle AS
SELECT v.id_venta, v.fecha, CONCAT(c.nombre_cliente, ' ', c.apellido_cliente) AS cliente,
       t.nombre_trabajador AS vendedor, p.nombre AS producto,
       d.cantidad, d.precio_unitario, d.cantidad * d.precio_unitario AS subtotal, v.total
  FROM ventas v
  JOIN clientes c ON c.rut_cliente = v.rut_cliente
  JOIN trabajadores t ON t.rut_trabajador = v.rut_trabajador
  JOIN ventas_productos d ON d.id_venta = v.id_venta
  JOIN productos p ON p.id_producto = d.id_producto;

CREATE OR REPLACE VIEW v_ventas_por_producto AS
SELECT p.id_producto, p.nombre, COALESCE(SUM(d.cantidad), 0) AS unidades_vendidas,
       COALESCE(SUM(d.cantidad * d.precio_unitario), 0) AS ingresos, p.stock
  FROM productos p LEFT JOIN ventas_productos d ON d.id_producto = p.id_producto
 GROUP BY p.id_producto, p.nombre, p.stock;

CREATE OR REPLACE VIEW v_productos_bajo_stock AS
SELECT id_producto, nombre, stock, precio FROM productos WHERE stock <= 30;

CREATE OR REPLACE VIEW v_ranking_donantes AS
SELECT s.id_simpatizante, CONCAT(s.nombre_simpatizante, ' ', s.apellido_simpatizante) AS simpatizante,
       COUNT(d.id_donacion) AS donaciones, COALESCE(SUM(d.monto), 0) AS monto_total
  FROM simpatizantes s LEFT JOIN donaciones d ON d.id_simpatizante = s.id_simpatizante
 GROUP BY s.id_simpatizante, s.nombre_simpatizante, s.apellido_simpatizante;

CREATE OR REPLACE VIEW v_asistencia_jugadores AS
SELECT j.rut_jugador, j.nombre_jugador, j.posicion,
       COUNT(a.id_jugador_asist) AS partidos_asistidos,
       (SELECT COUNT(*) FROM calendario_actividades WHERE tipo_actividad = 'Partido' AND fecha <= CURDATE()) AS partidos_jugados,
       ROUND(100 * COUNT(a.id_jugador_asist) /
         NULLIF((SELECT COUNT(*) FROM calendario_actividades WHERE tipo_actividad = 'Partido' AND fecha <= CURDATE()), 0), 1) AS porcentaje
  FROM jugadores j LEFT JOIN asistencia_jugadores a ON a.rut_jugador = j.rut_jugador
 GROUP BY j.rut_jugador, j.nombre_jugador, j.posicion;

CREATE OR REPLACE VIEW v_nomina AS
SELECT p.id_pago, p.fecha, p.estado, p.monto_total,
       IF(p.rut_jugador IS NOT NULL, 'Jugador', 'Trabajador') AS tipo_beneficiario,
       COALESCE(j.nombre_jugador, t.nombre_trabajador) AS beneficiario,
       COALESCE(p.rut_jugador, p.rut_trabajador) AS rut_beneficiario,
       d.nombre_directiva AS autorizado_por
  FROM pago_sueldos p
  LEFT JOIN jugadores j ON j.rut_jugador = p.rut_jugador
  LEFT JOIN trabajadores t ON t.rut_trabajador = p.rut_trabajador
  JOIN directiva d ON d.rut_directiva = p.rut_directiva;

CREATE OR REPLACE VIEW v_calendario_proximo AS
SELECT c.id_actividad, c.fecha, c.tipo_actividad, a.siglas AS asociacion
  FROM calendario_actividades c JOIN asociacion_deportiva a ON a.id_asociacion = c.id_asociacion
 WHERE c.fecha >= CURDATE();

CREATE OR REPLACE VIEW v_actividad_reciente AS
SELECT id_auditoria, fecha_hora, usuario, tabla, operacion, clave FROM auditoria
 ORDER BY id_auditoria DESC LIMIT 200;

-- ---------------------------------------------------------------------
-- 15. USUARIOS INICIALES (uno por cargo). Las claves NO estan en el codigo:
--     solo se guarda su hash bcrypt. Cambialas desde el sistema.
-- ---------------------------------------------------------------------
INSERT INTO usuarios (username, password_hash, rut_directiva, rol)
SELECT 'presidente', '$2y$10$Uk4tPAtYJOuiLorLs17lS.XXZsGvLNyop0KIKc2AkgLo0F7.vwsm2', '9123456-4', 'presidente'
 WHERE NOT EXISTS (SELECT 1 FROM usuarios WHERE rut_directiva = '9123456-4');

INSERT INTO usuarios (username, password_hash, rut_directiva, rol)
SELECT 'tesorero', '$2y$10$0fRmz2c4/e2XuZ9iUt5ZTeiPStQYALCVWeEX9OAKxrui9Ha0/MUK2', '11345678-7', 'tesorero'
 WHERE NOT EXISTS (SELECT 1 FROM usuarios WHERE rut_directiva = '11345678-7');

INSERT INTO usuarios (username, password_hash, rut_directiva, rol)
SELECT 'secretaria', '$2y$10$Ogha.Kha4Jj6SHLKlilUEuJIPzam/Oztk3DRJSzwUjndpDnOKj3R6', '12456789-0', 'secretaria'
 WHERE NOT EXISTS (SELECT 1 FROM usuarios WHERE rut_directiva = '12456789-0');

