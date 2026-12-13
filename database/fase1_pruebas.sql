-- =====================================================================
-- CD TRAPICHE · FASE 1 · PRUEBAS DE DEFENSA DE LA BASE DE DATOS
-- Intenta romper la base con datos invalidos y comprueba que el motor
-- los rechaza. CADA PRUEBA SE DESHACE (ROLLBACK): no altera tus datos.
-- Uso: seleccionar la base cd_trapiche e importar este archivo
-- (phpMyAdmin > Importar) o:  mysql -u root cd_trapiche < pruebas_fase1.sql
-- Resultado: tabla final con OK / FALLA por cada caso.
-- =====================================================================
SET NAMES utf8mb4;
DROP TEMPORARY TABLE IF EXISTS t_resultados;
CREATE TEMPORARY TABLE t_resultados (
  n INT AUTO_INCREMENT PRIMARY KEY, caso VARCHAR(150), esperado VARCHAR(8),
  obtenido VARCHAR(8), veredicto VARCHAR(5), detalle TEXT
) DEFAULT CHARSET=utf8mb4;

DELIMITER //
DROP PROCEDURE IF EXISTS t_run//
CREATE PROCEDURE t_run(IN p_caso VARCHAR(150), IN p_esperado VARCHAR(8),
                       IN p_s1 TEXT, IN p_s2 TEXT, IN p_s3 TEXT, IN p_chk TEXT, IN p_val VARCHAR(100))
BEGIN
  DECLARE v_msg TEXT DEFAULT NULL;
  DECLARE v_obt VARCHAR(8) DEFAULT 'ACEPTA';
  DECLARE v_det TEXT DEFAULT NULL;
  DECLARE v_ok  TINYINT DEFAULT 1;
  DECLARE CONTINUE HANDLER FOR SQLEXCEPTION
  BEGIN
    GET DIAGNOSTICS CONDITION 1 v_msg = MESSAGE_TEXT;
    SET v_obt = 'RECHAZA';
  END;
  SET @id = NULL; SET @cd_sync = NULL; SET @app_usuario = NULL;
  START TRANSACTION;
  SET @s = p_s1; PREPARE st FROM @s; EXECUTE st; DEALLOCATE PREPARE st;
  IF v_obt = 'ACEPTA' AND p_s2 IS NOT NULL THEN SET @s = p_s2; PREPARE st FROM @s; EXECUTE st; DEALLOCATE PREPARE st; END IF;
  IF v_obt = 'ACEPTA' AND p_s3 IS NOT NULL THEN SET @s = p_s3; PREPARE st FROM @s; EXECUTE st; DEALLOCATE PREPARE st; END IF;
  SET v_det = v_msg;
  IF v_obt = 'ACEPTA' AND p_chk IS NOT NULL THEN
    SET @c = NULL; SET @s = CONCAT(p_chk, ' INTO @c');
    PREPARE st FROM @s; EXECUTE st; DEALLOCATE PREPARE st;
    SET v_det = CONCAT('valor obtenido = ', IFNULL(@c, 'NULL'), ' (esperado ', p_val, ')');
    IF IFNULL(CAST(@c AS CHAR), '') <> p_val THEN SET v_ok = 0; END IF;
  END IF;
  ROLLBACK;
  SET @cd_sync = NULL; SET @app_usuario = NULL;
  INSERT INTO t_resultados (caso, esperado, obtenido, veredicto, detalle)
  VALUES (p_caso, p_esperado, v_obt, IF(v_obt = p_esperado AND v_ok = 1, 'OK', 'FALLA'), v_det);
END//
DELIMITER ;

CALL t_run('RUT con digito verificador falso', 'RECHAZA', 'INSERT INTO jugadores (rut_jugador,nombre_jugador,fecha_nacimiento,contrato,posicion,localidad,altura,peso,n_telefono) VALUES (''12345678-9'',''Prueba Uno'',''2001-01-01'',''Pagado'',''Defensa'',''La Serena'',1.80,75,''+56911112222'')', NULL, NULL, NULL, NULL);
CALL t_run('RUT con formato incorrecto (sin guion)', 'RECHAZA', 'INSERT INTO jugadores (rut_jugador,nombre_jugador,fecha_nacimiento,contrato,posicion,localidad,altura,peso,n_telefono) VALUES (''123456785'',''Prueba Uno'',''2001-01-01'',''Pagado'',''Defensa'',''La Serena'',1.80,75,''+56911112222'')', NULL, NULL, NULL, NULL);
CALL t_run('Jugador valido se acepta', 'ACEPTA', 'INSERT INTO jugadores (rut_jugador,nombre_jugador,fecha_nacimiento,contrato,posicion,localidad,altura,peso,n_telefono) VALUES (''12345678-5'',''Prueba Uno'',''2001-01-01'',''Pagado'',''Defensa'',''La Serena'',1.80,75,''+56911112222'')', NULL, NULL, NULL, NULL);
CALL t_run('Jugador con RUT repetido', 'RECHAZA', 'INSERT INTO jugadores (rut_jugador,nombre_jugador,fecha_nacimiento,contrato,posicion,localidad,altura,peso,n_telefono) VALUES (''19876543-0'',''Otro Nombre'',''2001-01-01'',''Pagado'',''Defensa'',''La Serena'',1.80,75,''+56911112222'')', NULL, NULL, NULL, NULL);
CALL t_run('Altura imposible (3.5 m)', 'RECHAZA', 'INSERT INTO jugadores (rut_jugador,nombre_jugador,fecha_nacimiento,contrato,posicion,localidad,altura,peso,n_telefono) VALUES (''12345678-5'',''Prueba Uno'',''2001-01-01'',''Pagado'',''Defensa'',''La Serena'',3.50,75,''+56911112222'')', NULL, NULL, NULL, NULL);
CALL t_run('Peso imposible (10 kg)', 'RECHAZA', 'INSERT INTO jugadores (rut_jugador,nombre_jugador,fecha_nacimiento,contrato,posicion,localidad,altura,peso,n_telefono) VALUES (''12345678-5'',''Prueba Uno'',''2001-01-01'',''Pagado'',''Defensa'',''La Serena'',1.80,10,''+56911112222'')', NULL, NULL, NULL, NULL);
CALL t_run('Posicion fuera de catalogo', 'RECHAZA', 'INSERT INTO jugadores (rut_jugador,nombre_jugador,fecha_nacimiento,contrato,posicion,localidad,altura,peso,n_telefono) VALUES (''12345678-5'',''Prueba Uno'',''2001-01-01'',''Pagado'',''Portero'',''La Serena'',1.80,75,''+56911112222'')', NULL, NULL, NULL, NULL);
CALL t_run('Tipo de contrato fuera de catalogo', 'RECHAZA', 'INSERT INTO jugadores (rut_jugador,nombre_jugador,fecha_nacimiento,contrato,posicion,localidad,altura,peso,n_telefono) VALUES (''12345678-5'',''Prueba Uno'',''2001-01-01'',''Becado'',''Defensa'',''La Serena'',1.80,75,''+56911112222'')', NULL, NULL, NULL, NULL);
CALL t_run('Fecha de nacimiento futura', 'RECHAZA', 'INSERT INTO jugadores (rut_jugador,nombre_jugador,fecha_nacimiento,contrato,posicion,localidad,altura,peso,n_telefono) VALUES (''12345678-5'',''Prueba Uno'',''2999-01-01'',''Pagado'',''Defensa'',''La Serena'',1.80,75,''+56911112222'')', NULL, NULL, NULL, NULL);
CALL t_run('Telefono con letras', 'RECHAZA', 'INSERT INTO jugadores (rut_jugador,nombre_jugador,fecha_nacimiento,contrato,posicion,localidad,altura,peso,n_telefono) VALUES (''12345678-5'',''Prueba Uno'',''2001-01-01'',''Pagado'',''Defensa'',''La Serena'',1.80,75,''abc'')', NULL, NULL, NULL, NULL);
CALL t_run('Nombre demasiado corto', 'RECHAZA', 'INSERT INTO jugadores (rut_jugador,nombre_jugador,fecha_nacimiento,contrato,posicion,localidad,altura,peso,n_telefono) VALUES (''12345678-5'',''Ab'',''2001-01-01'',''Pagado'',''Defensa'',''La Serena'',1.80,75,''+56911112222'')', NULL, NULL, NULL, NULL);
CALL t_run('No se puede borrar un jugador con asistencias o pagos', 'RECHAZA', 'DELETE FROM jugadores WHERE rut_jugador=''19876543-0''', NULL, NULL, NULL, NULL);
CALL t_run('Se puede borrar un jugador sin registros asociados', 'ACEPTA', 'DELETE FROM jugadores WHERE rut_jugador=''20399652-7''', NULL, NULL, NULL, NULL);
CALL t_run('Cambiar el RUT de un jugador se propaga a sus asistencias', 'ACEPTA', 'UPDATE jugadores SET rut_jugador=''12345678-5'' WHERE rut_jugador=''21034567-1''', NULL, NULL, 'SELECT COUNT(*) FROM asistencia_jugadores WHERE rut_jugador=''12345678-5''', '1');
CALL t_run('No se puede cambiar el RUT de quien tiene pagos', 'RECHAZA', 'UPDATE jugadores SET rut_jugador=''12345678-5'' WHERE rut_jugador=''19876543-0''', NULL, NULL, NULL, NULL);
CALL t_run('Trabajador menor de 18 anos', 'RECHAZA', 'INSERT INTO trabajadores (rut_trabajador,nombre_trabajador,tipo_contrato,correo,fecha_nacimiento,departamento) VALUES (''12345678-5'',''Prueba Dos'',''Indefinido'',''p2@cdtrapiche.cl'',CURDATE() - INTERVAL 16 YEAR,''Ventas'')', NULL, NULL, NULL, NULL);
CALL t_run('Correo de trabajador sin arroba', 'RECHAZA', 'INSERT INTO trabajadores (rut_trabajador,nombre_trabajador,tipo_contrato,correo,fecha_nacimiento,departamento) VALUES (''12345678-5'',''Prueba Dos'',''Indefinido'',''correo-malo'',''1990-01-01'',''Ventas'')', NULL, NULL, NULL, NULL);
CALL t_run('Correo de trabajador repetido', 'RECHAZA', 'INSERT INTO trabajadores (rut_trabajador,nombre_trabajador,tipo_contrato,correo,fecha_nacimiento,departamento) VALUES (''12345678-5'',''Prueba Dos'',''Indefinido'',''crojas@cdtrapiche.cl'',''1990-01-01'',''Ventas'')', NULL, NULL, NULL, NULL);
CALL t_run('Tipo de contrato de trabajador invalido', 'RECHAZA', 'INSERT INTO trabajadores (rut_trabajador,nombre_trabajador,tipo_contrato,correo,fecha_nacimiento,departamento) VALUES (''12345678-5'',''Prueba Dos'',''Pirata'',''p2@cdtrapiche.cl'',''1990-01-01'',''Ventas'')', NULL, NULL, NULL, NULL);
CALL t_run('Trabajador valido se acepta', 'ACEPTA', 'INSERT INTO trabajadores (rut_trabajador,nombre_trabajador,tipo_contrato,correo,fecha_nacimiento,departamento) VALUES (''12345678-5'',''Prueba Dos'',''Indefinido'',''P2@cdtrapiche.cl'',''1990-01-01'',''Ventas'')', NULL, NULL, 'SELECT correo FROM trabajadores WHERE rut_trabajador=''12345678-5''', 'p2@cdtrapiche.cl');
CALL t_run('Segundo Presidente activo', 'RECHAZA', 'INSERT INTO directiva (rut_directiva,nombre_directiva,cargo,correo,estado) VALUES (''12345678-5'',''Otro Presidente'',''Presidente'',''otro@cdtrapiche.cl'',1)', NULL, NULL, NULL, NULL);
CALL t_run('Segundo Presidente pero inactivo se acepta', 'ACEPTA', 'INSERT INTO directiva (rut_directiva,nombre_directiva,cargo,correo,estado) VALUES (''12345678-5'',''Ex Presidente'',''Presidente'',''ex@cdtrapiche.cl'',0)', NULL, NULL, NULL, NULL);
CALL t_run('Cargo fuera de catalogo', 'RECHAZA', 'INSERT INTO directiva (rut_directiva,nombre_directiva,cargo,correo,estado) VALUES (''12345678-5'',''Prueba'',''Barrendero'',''x@cdtrapiche.cl'',1)', NULL, NULL, NULL, NULL);
CALL t_run('Correo de directiva repetido', 'RECHAZA', 'INSERT INTO directiva (rut_directiva,nombre_directiva,cargo,correo,estado) VALUES (''12345678-5'',''Prueba'',''Director'',''presidencia@cdtrapiche.cl'',1)', NULL, NULL, NULL, NULL);
CALL t_run('Desactivar a un integrante bloquea su usuario', 'ACEPTA', 'UPDATE directiva SET estado=0 WHERE rut_directiva=''12456789-0''', NULL, NULL, 'SELECT activo FROM usuarios WHERE rol=''secretaria''', '0');
CALL t_run('No se puede reactivar el usuario de un integrante inactivo', 'RECHAZA', 'UPDATE directiva SET estado=0 WHERE rut_directiva=''12456789-0''', 'UPDATE usuarios SET activo=1 WHERE rol=''secretaria''', NULL, NULL, NULL);
CALL t_run('Usuario con clave en texto plano', 'RECHAZA', 'DELETE FROM usuarios WHERE rol=''secretaria''', 'INSERT INTO usuarios (username,password_hash,rut_directiva,rol) VALUES (''nuevo'',''clave123'',''12456789-0'',''secretaria'')', NULL, NULL, NULL);
CALL t_run('Rol que no coincide con el cargo', 'RECHAZA', 'INSERT INTO usuarios (username,password_hash,rut_directiva,rol) VALUES (''nuevo'',''xxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxx'',''10234567-3'',''tesorero'')', NULL, NULL, NULL, NULL);
CALL t_run('Un integrante no puede tener dos usuarios', 'RECHAZA', 'INSERT INTO usuarios (username,password_hash,rut_directiva,rol) VALUES (''otro'',''xxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxx'',''9123456-4'',''presidente'')', NULL, NULL, NULL, NULL);
CALL t_run('Stock negativo', 'RECHAZA', 'UPDATE productos SET stock=-1 WHERE id_producto=1', NULL, NULL, NULL, NULL);
CALL t_run('Precio cero', 'RECHAZA', 'UPDATE productos SET precio=0 WHERE id_producto=1', NULL, NULL, NULL, NULL);
CALL t_run('Nombre de producto repetido', 'RECHAZA', 'INSERT INTO productos (nombre,stock,precio) VALUES (''Completo'',10,1000)', NULL, NULL, NULL, NULL);
CALL t_run('No se puede borrar un producto ya vendido', 'RECHAZA', 'DELETE FROM productos WHERE id_producto=1', NULL, NULL, NULL, NULL);
CALL t_run('No se puede borrar un cliente con compras', 'RECHAZA', 'DELETE FROM clientes WHERE rut_cliente=''16789012-1''', NULL, NULL, NULL, NULL);
CALL t_run('No se puede borrar una asociacion con actividades', 'RECHAZA', 'DELETE FROM asociacion_deportiva WHERE id_asociacion=2', NULL, NULL, NULL, NULL);
CALL t_run('No se puede borrar un simpatizante con donaciones', 'RECHAZA', 'DELETE FROM simpatizantes WHERE id_simpatizante=1', NULL, NULL, NULL, NULL);
CALL t_run('Contador de compras del cliente no se fija a mano', 'ACEPTA', 'UPDATE clientes SET cant_compras=99 WHERE rut_cliente=''16789012-1''', NULL, NULL, 'SELECT cant_compras FROM clientes WHERE rut_cliente=''16789012-1''', '2');
CALL t_run('Contador de donaciones no se fija a mano', 'ACEPTA', 'UPDATE simpatizantes SET cant_donaciones=99 WHERE id_simpatizante=2', NULL, NULL, 'SELECT cant_donaciones FROM simpatizantes WHERE id_simpatizante=2', '1');
CALL t_run('Asociacion con siglas repetidas', 'RECHAZA', 'INSERT INTO asociacion_deportiva (siglas,correo,n_telefono) VALUES (''anfa'',''nuevo@x.cl'',''+56911112222'')', NULL, NULL, NULL, NULL);
CALL t_run('Actividad duplicada (misma fecha, tipo y asociacion)', 'RECHAZA', 'INSERT INTO calendario_actividades (fecha,tipo_actividad,id_asociacion) VALUES (''2026-11-08'',''Partido'',2)', NULL, NULL, NULL, NULL);
CALL t_run('Tipo de actividad fuera de catalogo', 'RECHAZA', 'INSERT INTO calendario_actividades (fecha,tipo_actividad,id_asociacion) VALUES (''2026-12-20'',''Fiesta'',2)', NULL, NULL, NULL, NULL);
CALL t_run('Asistencia de jugador a una actividad que no es partido', 'RECHAZA', 'INSERT INTO asistencia_jugadores (fecha,tipo_actividad,rut_jugador,id_actividad) VALUES (''2026-11-08'',''Partido'',''19876543-0'',2)', NULL, NULL, NULL, NULL);
CALL t_run('Asistencia duplicada del mismo jugador al mismo partido', 'RECHAZA', 'INSERT INTO asistencia_jugadores (fecha,tipo_actividad,rut_jugador,id_actividad) VALUES (''2026-11-08'',''Partido'',''19876543-0'',1)', NULL, NULL, NULL, NULL);
CALL t_run('Asistencia copia la fecha de la actividad (aunque se envie otra)', 'ACEPTA', 'INSERT INTO asistencia_jugadores (fecha,tipo_actividad,rut_jugador,id_actividad) VALUES (''2000-01-01'',''Venta'',''19876543-0'',9)', NULL, NULL, 'SELECT CONCAT(fecha,'' '',tipo_actividad) FROM asistencia_jugadores WHERE rut_jugador=''19876543-0'' AND id_actividad=9', '2026-12-06 Partido');
CALL t_run('No se puede cambiar a no-Partido una actividad con asistencia de jugadores', 'RECHAZA', 'UPDATE calendario_actividades SET tipo_actividad=''Venta'' WHERE id_actividad=1', NULL, NULL, NULL, NULL);
CALL t_run('Cambiar la fecha de una actividad actualiza sus asistencias', 'ACEPTA', 'UPDATE calendario_actividades SET fecha=''2026-11-09'' WHERE id_actividad=1', NULL, NULL, 'SELECT COUNT(*) FROM asistencia_jugadores WHERE id_actividad=1 AND fecha=''2026-11-09''', '5');
CALL t_run('Venta completa con 2 bebidas se acepta', 'ACEPTA', 'CALL sp_crear_venta(''16789012-1'',''15234567-4'',''2026-11-22'',@id)', 'CALL sp_agregar_item_venta(@id,1,2)', NULL, NULL, NULL);
CALL t_run('  ... el total se calcula solo (2 x 1200)', 'ACEPTA', 'CALL sp_crear_venta(''16789012-1'',''15234567-4'',''2026-11-22'',@id)', 'CALL sp_agregar_item_venta(@id,1,2)', NULL, 'SELECT total FROM ventas WHERE id_venta=@id', '2400');
CALL t_run('  ... descuenta el stock (120 -> 118)', 'ACEPTA', 'CALL sp_crear_venta(''16789012-1'',''15234567-4'',''2026-11-22'',@id)', 'CALL sp_agregar_item_venta(@id,1,2)', NULL, 'SELECT stock FROM productos WHERE id_producto=1', '118');
CALL t_run('  ... suma una compra al cliente (2 -> 3)', 'ACEPTA', 'CALL sp_crear_venta(''16789012-1'',''15234567-4'',''2026-11-22'',@id)', 'CALL sp_agregar_item_venta(@id,1,2)', NULL, 'SELECT cant_compras FROM clientes WHERE rut_cliente=''16789012-1''', '3');
CALL t_run('  ... registra el ingreso en tesoreria', 'ACEPTA', 'CALL sp_crear_venta(''16789012-1'',''15234567-4'',''2026-11-22'',@id)', 'CALL sp_agregar_item_venta(@id,1,2)', NULL, 'SELECT monto FROM movimientos_tesoreria WHERE id_venta=@id', '2400');
CALL t_run('  ... el saldo de tesoreria sube', 'ACEPTA', 'CALL sp_crear_venta(''16789012-1'',''15234567-4'',''2026-11-22'',@id)', 'CALL sp_agregar_item_venta(@id,1,2)', NULL, 'SELECT fn_saldo_tesoreria()', '698600');
CALL t_run('Eliminar la venta devuelve el stock', 'ACEPTA', 'CALL sp_crear_venta(''16789012-1'',''15234567-4'',''2026-11-22'',@id)', 'CALL sp_agregar_item_venta(@id,1,2)', 'DELETE FROM ventas WHERE id_venta=@id', 'SELECT stock FROM productos WHERE id_producto=1', '120');
CALL t_run('Eliminar la venta retira el ingreso de tesoreria', 'ACEPTA', 'CALL sp_crear_venta(''16789012-1'',''15234567-4'',''2026-11-22'',@id)', 'CALL sp_agregar_item_venta(@id,1,2)', 'DELETE FROM ventas WHERE id_venta=@id', 'SELECT fn_saldo_tesoreria()', '696200');
CALL t_run('Eliminar la venta descuenta la compra del cliente', 'ACEPTA', 'CALL sp_crear_venta(''16789012-1'',''15234567-4'',''2026-11-22'',@id)', 'CALL sp_agregar_item_venta(@id,1,2)', 'DELETE FROM ventas WHERE id_venta=@id', 'SELECT cant_compras FROM clientes WHERE rut_cliente=''16789012-1''', '2');
CALL t_run('Vender mas que el stock disponible', 'RECHAZA', 'CALL sp_crear_venta(''16789012-1'',''15234567-4'',''2026-11-22'',@id)', 'CALL sp_agregar_item_venta(@id,3,26)', NULL, NULL, NULL);
CALL t_run('Vendedor que no es del departamento Ventas', 'RECHAZA', 'CALL sp_crear_venta(''16789012-1'',''17456789-1'',''2026-11-08'',@id)', NULL, NULL, NULL, NULL);
CALL t_run('Vendedor sin asistencia registrada ese dia', 'RECHAZA', 'CALL sp_crear_venta(''16789012-1'',''15234567-4'',''2026-12-01'',@id)', NULL, NULL, NULL, NULL);
CALL t_run('Venta con fecha futura', 'RECHAZA', 'CALL sp_crear_venta(''16789012-1'',''15234567-4'',''2999-01-01'',@id)', NULL, NULL, NULL, NULL);
CALL t_run('Cantidad cero en el detalle', 'RECHAZA', 'INSERT INTO ventas_productos (id_venta,id_producto,precio_unitario,cantidad) VALUES (1,6,1500,0)', NULL, NULL, NULL, NULL);
CALL t_run('Producto repetido en la misma venta', 'RECHAZA', 'INSERT INTO ventas_productos (id_venta,id_producto,precio_unitario,cantidad) VALUES (1,1,1200,1)', NULL, NULL, NULL, NULL);
CALL t_run('Total de la venta no se puede fijar a mano', 'ACEPTA', 'UPDATE ventas SET total=999999 WHERE id_venta=1', NULL, NULL, 'SELECT total FROM ventas WHERE id_venta=1', '4400');
CALL t_run('Precio enviado por el cliente se ignora (usa el del producto)', 'ACEPTA', 'INSERT INTO ventas_productos (id_venta,id_producto,precio_unitario,cantidad) VALUES (1,3,1,1)', NULL, NULL, 'SELECT precio_unitario FROM ventas_productos WHERE id_venta=1 AND id_producto=3', '18000');
CALL t_run('Precio historico de una venta no se puede alterar', 'ACEPTA', 'UPDATE ventas_productos SET precio_unitario=1 WHERE id_detalle=1', NULL, NULL, 'SELECT precio_unitario FROM ventas_productos WHERE id_detalle=1', '1200');
CALL t_run('Subir el precio de un producto no cambia ventas pasadas', 'ACEPTA', 'UPDATE productos SET precio=5000 WHERE id_producto=1', NULL, NULL, 'SELECT total FROM ventas WHERE id_venta=1', '4400');
CALL t_run('Donacion valida se acepta', 'ACEPTA', 'INSERT INTO donaciones (monto,fecha,id_simpatizante,id_actividad) VALUES (7000,''2026-11-29'',2,7)', NULL, NULL, NULL, NULL);
CALL t_run('  ... genera el ingreso en tesoreria', 'ACEPTA', 'INSERT INTO donaciones (monto,fecha,id_simpatizante,id_actividad) VALUES (7000,''2026-11-29'',2,7)', NULL, NULL, 'SELECT monto FROM movimientos_tesoreria WHERE id_donacion=(SELECT MAX(id_donacion) FROM donaciones)', '7000');
CALL t_run('  ... suma una donacion al simpatizante (1 -> 2)', 'ACEPTA', 'INSERT INTO donaciones (monto,fecha,id_simpatizante,id_actividad) VALUES (7000,''2026-11-29'',2,7)', NULL, NULL, 'SELECT cant_donaciones FROM simpatizantes WHERE id_simpatizante=2', '2');
CALL t_run('Donacion con monto cero', 'RECHAZA', 'INSERT INTO donaciones (monto,fecha,id_simpatizante,id_actividad) VALUES (0,''2026-11-29'',2,7)', NULL, NULL, NULL, NULL);
CALL t_run('Donacion con fecha futura', 'RECHAZA', 'INSERT INTO donaciones (monto,fecha,id_simpatizante,id_actividad) VALUES (5000,''2999-01-01'',2,NULL)', NULL, NULL, NULL, NULL);
CALL t_run('Donacion con fecha distinta a la de su actividad', 'RECHAZA', 'INSERT INTO donaciones (monto,fecha,id_simpatizante,id_actividad) VALUES (5000,''2026-11-20'',2,7)', NULL, NULL, NULL, NULL);
CALL t_run('Eliminar una donacion retira su ingreso', 'ACEPTA', 'DELETE FROM donaciones WHERE id_donacion=1', NULL, NULL, 'SELECT fn_saldo_tesoreria()', '691200');
CALL t_run('Editar el monto de una donacion corrige tesoreria', 'ACEPTA', 'UPDATE donaciones SET monto=6000 WHERE id_donacion=1', NULL, NULL, 'SELECT monto FROM movimientos_tesoreria WHERE id_donacion=1', '6000');
CALL t_run('Editar a mano un movimiento generado por el sistema', 'RECHAZA', 'UPDATE movimientos_tesoreria SET monto=1 WHERE id_movimiento=1', NULL, NULL, NULL, NULL);
CALL t_run('Borrar a mano un movimiento generado por el sistema', 'RECHAZA', 'DELETE FROM movimientos_tesoreria WHERE id_movimiento=1', NULL, NULL, NULL, NULL);
CALL t_run('Egreso mayor que el saldo disponible', 'RECHAZA', 'INSERT INTO movimientos_tesoreria (tipo,monto,fecha,rut_directiva,id_venta,id_donacion,id_pago) VALUES (''egreso'',99999999,''2026-12-01'',''11345678-7'',NULL,NULL,NULL)', NULL, NULL, NULL, NULL);
CALL t_run('Movimiento manual valido se acepta', 'ACEPTA', 'INSERT INTO movimientos_tesoreria (tipo,monto,fecha,rut_directiva,id_venta,id_donacion,id_pago) VALUES (''ingreso'',1000,''2026-12-01'',''11345678-7'',NULL,NULL,NULL)', NULL, NULL, NULL, NULL);
CALL t_run('Movimiento con fecha futura', 'RECHAZA', 'INSERT INTO movimientos_tesoreria (tipo,monto,fecha,rut_directiva,id_venta,id_donacion,id_pago) VALUES (''ingreso'',1000,''2999-01-01'',''11345678-7'',NULL,NULL,NULL)', NULL, NULL, NULL, NULL);
CALL t_run('Movimiento registrado por un directivo inactivo', 'RECHAZA', 'INSERT INTO movimientos_tesoreria (tipo,monto,fecha,rut_directiva,id_venta,id_donacion,id_pago) VALUES (''ingreso'',1000,''2026-12-01'',''13567890-2'',NULL,NULL,NULL)', NULL, NULL, NULL, NULL);
CALL t_run('Ingreso asociado a un pago (tipo incoherente)', 'RECHAZA', 'INSERT INTO movimientos_tesoreria (tipo,monto,fecha,rut_directiva,id_venta,id_donacion,id_pago) VALUES (''ingreso'',1000,''2026-12-01'',''11345678-7'',NULL,NULL,2)', NULL, NULL, NULL, NULL);
CALL t_run('No se puede borrar un ingreso si deja el saldo negativo', 'RECHAZA', 'INSERT INTO movimientos_tesoreria (tipo,monto,fecha,rut_directiva,id_venta,id_donacion,id_pago) VALUES (''egreso'',696200,''2026-12-01'',''11345678-7'',NULL,NULL,NULL)', 'DELETE FROM movimientos_tesoreria WHERE id_movimiento=18', NULL, NULL, NULL);
CALL t_run('Pagar un sueldo pendiente se acepta', 'ACEPTA', 'CALL sp_pagar_sueldo(6)', NULL, NULL, NULL, NULL);
CALL t_run('  ... genera el egreso en tesoreria', 'ACEPTA', 'CALL sp_pagar_sueldo(6)', NULL, NULL, 'SELECT fn_saldo_tesoreria()', '196200');
CALL t_run('Pagar dos veces el mismo sueldo', 'RECHAZA', 'CALL sp_pagar_sueldo(6)', 'CALL sp_pagar_sueldo(6)', NULL, NULL, NULL);
CALL t_run('Modificar un pago ya pagado', 'RECHAZA', 'UPDATE pago_sueldos SET monto_total=1 WHERE id_pago=1', NULL, NULL, NULL, NULL);
CALL t_run('Eliminar un pago ya pagado', 'RECHAZA', 'DELETE FROM pago_sueldos WHERE id_pago=1', NULL, NULL, NULL, NULL);
CALL t_run('Anular un pago pendiente se acepta', 'ACEPTA', 'CALL sp_anular_pago(6)', NULL, NULL, NULL, NULL);
CALL t_run('Anular un pago ya realizado', 'RECHAZA', 'CALL sp_anular_pago(1)', NULL, NULL, NULL, NULL);
CALL t_run('Pago a jugador sin contrato Pagado', 'RECHAZA', 'INSERT INTO pago_sueldos (fecha,monto_total,estado,rut_directiva,rut_jugador,rut_trabajador) VALUES (''2026-12-05'',100000,''pendiente'',''9123456-4'',''21034567-1'',NULL)', NULL, NULL, NULL, NULL);
CALL t_run('Pago a un jugador y un trabajador a la vez', 'RECHAZA', 'INSERT INTO pago_sueldos (fecha,monto_total,estado,rut_directiva,rut_jugador,rut_trabajador) VALUES (''2026-12-05'',100000,''pendiente'',''9123456-4'',''19876543-0'',''15234567-4'')', NULL, NULL, NULL, NULL);
CALL t_run('Pago sin beneficiario', 'RECHAZA', 'INSERT INTO pago_sueldos (fecha,monto_total,estado,rut_directiva,rut_jugador,rut_trabajador) VALUES (''2026-12-05'',100000,''pendiente'',''9123456-4'',NULL,NULL)', NULL, NULL, NULL, NULL);
CALL t_run('Segundo pago a la misma persona en el mismo mes', 'RECHAZA', 'INSERT INTO pago_sueldos (fecha,monto_total,estado,rut_directiva,rut_jugador,rut_trabajador) VALUES (''2026-11-15'',100000,''pendiente'',''9123456-4'',''19876543-0'',NULL)', NULL, NULL, NULL, NULL);
CALL t_run('Pago autorizado por un directivo inactivo', 'RECHAZA', 'INSERT INTO pago_sueldos (fecha,monto_total,estado,rut_directiva,rut_jugador,rut_trabajador) VALUES (''2026-12-05'',100000,''pendiente'',''13567890-2'',NULL,''14678901-3'')', NULL, NULL, NULL, NULL);
CALL t_run('Pago ya realizado por un monto mayor al saldo', 'RECHAZA', 'INSERT INTO pago_sueldos (fecha,monto_total,estado,rut_directiva,rut_jugador,rut_trabajador) VALUES (''2026-12-05'',5000000,''pagado'',''9123456-4'',NULL,''14678901-3'')', NULL, NULL, NULL, NULL);
CALL t_run('Pago pendiente nuevo se acepta', 'ACEPTA', 'INSERT INTO pago_sueldos (fecha,monto_total,estado,rut_directiva,rut_jugador,rut_trabajador) VALUES (''2026-12-05'',400000,''pendiente'',''9123456-4'',NULL,''14678901-3'')', NULL, NULL, NULL, NULL);
CALL t_run('Cada cambio queda en la bitacora de auditoria', 'ACEPTA', 'SET @app_usuario=''tesorero''', 'UPDATE productos SET precio=1300 WHERE id_producto=1', NULL, 'SELECT COUNT(*) FROM auditoria WHERE usuario=''tesorero'' AND tabla=''productos''', '1');
CALL t_run('La bitacora guarda el valor anterior y el nuevo', 'ACEPTA', 'SET @app_usuario=''tesorero''', 'UPDATE productos SET precio=1300 WHERE id_producto=1', NULL, 'SELECT CONCAT(JSON_VALUE(datos_antes,''$.precio''),''>'',JSON_VALUE(datos_despues,''$.precio'')) FROM auditoria WHERE usuario=''tesorero''', '1200>1300');
CALL t_run('La bitacora no se puede editar', 'RECHAZA', 'UPDATE productos SET precio=1300 WHERE id_producto=1', 'UPDATE auditoria SET usuario=''otro'' WHERE tabla=''productos''', NULL, NULL, NULL);
CALL t_run('La bitacora no se puede borrar', 'RECHAZA', 'UPDATE productos SET precio=1300 WHERE id_producto=1', 'DELETE FROM auditoria', NULL, NULL, NULL);
CALL t_run('fn_rut_valido acepta un RUT correcto', 'ACEPTA', 'DO 1', NULL, NULL, 'SELECT fn_rut_valido(''12345678-5'')', '1');
CALL t_run('fn_rut_valido rechaza un digito incorrecto', 'ACEPTA', 'DO 1', NULL, NULL, 'SELECT fn_rut_valido(''12345678-9'')', '0');
CALL t_run('fn_rut_valido entiende el digito K', 'ACEPTA', 'DO 1', NULL, NULL, 'SELECT fn_rut_valido(''10000013-K'')', '1');

SELECT n AS '#', caso AS 'Prueba', esperado AS 'Esperado', obtenido AS 'Obtenido', veredicto AS 'Resultado', LEFT(detalle, 110) AS 'Detalle (mensaje del motor)'
  FROM t_resultados ORDER BY n;
SELECT SUM(veredicto = 'OK') AS pruebas_ok, SUM(veredicto = 'FALLA') AS pruebas_con_falla, COUNT(*) AS total FROM t_resultados;
DROP PROCEDURE IF EXISTS t_run;

