# Fase 1 · Base de datos blindada (CD Trapiche)

Objetivo: que la base `cd_trapiche` **se defienda sola**. Aunque alguien se salte la aplicación
PHP (phpMyAdmin, otro programa, un error nuestro), el motor rechaza todo dato que rompa las reglas del club.

## Cómo instalarla en XAMPP

1. Inicia **Apache** y **MySQL** en XAMPP.
2. Si aún no tienes la base: en phpMyAdmin crea `cd_trapiche` e importa `cd_trapiche.sql` (el dump original de la raíz).
3. Selecciona `cd_trapiche` e **importa `database/fase1_migracion.sql`**. No borra datos y se puede ejecutar más de una vez.
4. Para comprobar que funciona, importa **`database/fase1_pruebas.sql`**. Muestra una tabla con cada intento de romper la base y su resultado (`OK` = la base se defendió). Cada prueba se deshace sola, tus datos no cambian.

Por consola: `mysql -u root cd_trapiche < database/fase1_migracion.sql`

## Qué se agregó, por capas

| Capa | Qué hace | Ejemplo |
|---|---|---|
| **UNIQUE** | Impide repetidos | Dos productos con el mismo nombre; la misma asistencia dos veces |
| **CHECK** | Valores válidos por columna | Altura entre 1.00 y 2.50 m; posición solo Arquero/Defensa/Mediocampista/Delantero; monto > 0 |
| **Claves foráneas** | No se borra lo que está en uso (`ON DELETE RESTRICT`) y los cambios de clave se propagan (`ON UPDATE CASCADE`) | No se puede borrar un jugador con asistencias o pagos |
| **Funciones** | `fn_rut_valido` (dígito verificador módulo 11), `fn_saldo_tesoreria`, `fn_tesorero_activo` | RUT `12345678-9` se rechaza; `12345678-5` se acepta |
| **Triggers de validación** | Reglas que un CHECK no puede expresar | Un trabajador debe ser mayor de 18 años; no hay dos presidentes activos |
| **Triggers de cálculo** | La base mantiene sola los datos derivados | Total de la venta, stock, contador de compras/donaciones |
| **Triggers de tesorería** | Cada venta, donación y pago genera su asiento en `movimientos_tesoreria` | El saldo nunca queda negativo; los asientos automáticos no se editan a mano |
| **Auditoría** | Tabla `auditoria`: quién, cuándo, valor antes y después de cada cambio. De solo escritura | Nadie puede borrar el rastro |
| **Procedimientos** | `sp_crear_venta`, `sp_agregar_item_venta`, `sp_pagar_sueldo`, `sp_anular_pago` | La app PHP los llamará en la Fase 4 |
| **Vistas** | Consultas listas para informes: saldo, ventas por producto, ranking de donantes, asistencia, nómina… | `SELECT * FROM v_saldo_tesoreria;` |
| **Usuarios** | Tabla `usuarios` con claves guardadas como hash bcrypt y rol ligado al cargo | La Secretaria no puede tener rol de Tesorero |

## Reglas de negocio que ahora cumple el motor

- **Ventas:** solo vende un trabajador del departamento *Ventas* que tenga asistencia registrada en una actividad de tipo *Venta* ese día. El precio sale siempre del producto (nadie lo inventa) y se guarda como histórico. Vender más que el stock se rechaza.
- **Al borrar una venta** se devuelve el stock, se descuenta la compra al cliente y se retira el ingreso de tesorería.
- **Pagos:** solo a jugadores con contrato *Pagado*; a un jugador **o** a un trabajador (nunca ambos); un pago por persona al mes; lo ya pagado no se modifica ni se borra; pagar genera el egreso y exige saldo suficiente.
- **Asistencia:** los jugadores solo asisten a *Partidos*; la fecha y el tipo se copian de la actividad, no se digitan.
- **Directiva:** un solo integrante activo por cargo (excepto *Director*). Si se desactiva a alguien, su usuario queda bloqueado.
- **Donaciones:** su fecha debe coincidir con la actividad asociada y generan un ingreso.

## Decisiones que puedes cambiar

- La regla "el vendedor debe tener asistencia ese día" sale de cómo están tus datos. Si el profesor no la pide, se puede quitar del trigger `trg_ventas_bi`.
- Las posiciones se limitaron a las 4 que ya usabas. En la Fase 2 el formulario será una lista desplegable.
- A *Ignacio Castillo* se le puso la fecha provisional `2000-01-01` (tenía `0000-00-00`, inválida). Corrígela desde el CRUD. Su altura figura como 1.00 m; revísala.

## Usuarios iniciales

`presidente`, `tesorero`, `secretaria`. Las claves **no están en el repositorio** (solo su hash). Cámbialas en la Fase 2.

## Cómo defenderlo en la presentación

1. Abre phpMyAdmin y muestra una de las pruebas fallando a propósito, por ejemplo:
   `INSERT INTO jugadores ... '12345678-9' ...` → *RUT inválido*.
2. Registra una venta con `CALL sp_crear_venta(...)` y `CALL sp_agregar_item_venta(...)`, y muestra cómo cambian solos el total, el stock, el contador del cliente y la tesorería.
3. Ejecuta `fase1_pruebas.sql` y muestra la tabla final con todo en `OK`.
4. Muestra `SELECT * FROM auditoria ORDER BY id_auditoria DESC;`.
