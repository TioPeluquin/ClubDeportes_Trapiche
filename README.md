# Club Deportivo Trapiche · Sistema de gestión

Taller integrador de Bases de Datos. Aplicación web en **PHP 8 + MySQL/MariaDB (XAMPP)** con base de datos blindada,
login por roles y CRUD con diseño responsive (Bootstrap 5, funciona en celular).

## Instalación en XAMPP

1. Copia esta carpeta dentro de `C:\xampp\htdocs\` (por ejemplo `C:\xampp\htdocs\ClubDeportes_Trapiche`).
2. Abre el **Panel de XAMPP** y arranca **Apache** y **MySQL**.
3. En `http://localhost/phpmyadmin` crea la base `cd_trapiche` (cotejamiento `utf8mb4_general_ci`) y, con ella seleccionada, **importa en este orden**:
   1. `cd_trapiche.sql` (tablas y datos originales)
   2. `database/fase1_migracion.sql` (reglas, triggers, auditoría, vistas, usuarios)
   3. `database/fase4_migracion.sql` (columna de imagen de productos)
4. Abre `http://localhost/ClubDeportes_Trapiche/` e ingresa.

Si tu MySQL tiene clave, copia `config/config.local.php.example` como `config/config.local.php` y ajústala.
Opcional: importa `database/fase1_pruebas.sql` para ver la base defendiéndose (todo debe salir `OK`).

## Usuarios

| Usuario | Rol | Puede |
|---|---|---|
| `presidente` | Presidente | Todo |
| `tesorero` | Tesorero | Ventas, tesorería, pagos, clientes, productos |
| `secretaria` | Secretaria | Jugadores, trabajadores, calendario, asociaciones, simpatizantes |

Las claves iniciales no están en el repositorio (solo su hash). Cámbialas desde el menú superior → **Cambiar clave**.

## Cómo está organizado (MVC)

```
index.php              Controlador frontal: toda petición entra aquí (?c=controlador&a=accion)
config/                Configuración y matriz de permisos por rol (permisos.php)
core/                  Núcleo: Database (PDO), Auth, Csrf, Controller base, DbError, Rut
app/models/            Modelos: consultas SQL de cada entidad
app/controllers/       Controladores: reciben la petición, validan y deciden la vista
app/validators/        Validación de formularios (mensaje claro por campo)
app/views/             Vistas HTML (layout con menú + una carpeta por módulo)
assets/                Bootstrap local (funciona sin internet) y estilos propios
database/              Migración de la Fase 1, pruebas y documentación de la base
```

Flujo de una petición: `index.php` → `Controlador` → `Validator` → `Modelo` → **base de datos** → `Vista`.

## Seguridad incluida

- Claves con `password_hash` (bcrypt); bloqueo de 5 minutos tras 5 intentos fallidos; cierre de sesión por inactividad (30 min).
- Consultas **preparadas** (sin inyección SQL) y salida escapada con `e()` (sin XSS).
- Token **CSRF** en todos los formularios POST; eliminar y cerrar sesión solo funcionan por POST.
- Permisos por rol revisados en el servidor en cada acción, no solo ocultando botones.
- Doble validación: PHP muestra errores amigables y la base de datos (Fase 1) rechaza lo inválido aunque se salten la app.
- Cada cambio queda en la tabla `auditoria` con el **usuario real** que lo hizo.
- Carpetas internas protegidas con `.htaccess`.

## Cumplimiento de la pauta del Taller Integrador

| Requisito | Dónde está |
|---|---|
| ≥ 6 interfaces con diseño consistente (Bootstrap) | Inicio, jugadores, trabajadores, directiva, asociaciones, calendario, asistencias, simpatizantes, clientes, productos, ventas, donaciones, pagos, tesorería, informes |
| CRUD completo | Todos los mantenedores (`core/Crud*.php`) y jugadores |
| Función principal del negocio | **Ventas**: `VentasController` + `Venta::crear()` (transacción: cliente + vendedor + varios productos → stock, total y tesorería se actualizan solos) |
| Carga y visualización de imagen | Foto de producto: `core/Upload.php`, ruta guardada en `productos.imagen`, archivo en `uploads/productos/` |
| Login / cierre de sesión | `AuthController` + `core/Auth.php` (bcrypt, bloqueo por intentos) |
| ≥ 2 roles con permisos | Presidente, Tesorero y Secretaria (`config/permisos.php`, validado en el servidor) |
| Hash seguro de claves | `password_hash()` (bcrypt) |
| ≥ 4 triggers (2 con inserción/actualización en otra tabla, 2 con IF/CASE) | `database/fase1_migracion.sql`: p. ej. `trg_detalle_*` (stock y total de la venta), `trg_ventas_ai` y `trg_donaciones_ai` (movimiento de tesorería), movimientos de tesorería automáticos, validaciones de RUT/edad/cargo |
| ≥ 3 procedimientos llamados desde PHP | `sp_crear_venta`, `sp_agregar_item_venta` (`app/models/Venta.php`), `sp_pagar_sueldo`, `sp_anular_pago` (`PagosController`) |

## CRUD genérico (Fase 3)

Los 7 mantenedores (trabajadores, directiva, asociaciones, simpatizantes, clientes, productos y calendario) comparten un mismo motor:

- `core/CrudController.php`: listar, crear, editar y eliminar (con permisos, CSRF y mensajes).
- `core/CrudValidator.php`: valida según la definición de campos del módulo.
- `core/CrudModel.php`: consultas preparadas, búsqueda, filtros y paginación.
- `app/views/crud/`: listado (tabla en PC, tarjetas en celular) y formulario.
- Cada módulo (`app/controllers/*Controller.php`) solo **describe** sus campos; para agregar uno nuevo basta con una clase pequeña.

## Avance por fases

- [x] **Fase 1** · Base de datos blindada (`database/README_FASE1.md`)
- [x] **Fase 2** · Arquitectura MVC, login y roles, panel, CRUD de jugadores, cambio de clave
- [x] **Fase 3** · CRUD de trabajadores, directiva, asociaciones, simpatizantes, clientes, productos y calendario
- [x] **Fase 4** · Ventas con detalle, donaciones, pagos, asistencias, tesorería, informes e imagen de producto
- [ ] **Fase 5** · Pulido y documentación final (informe en Word)


## Novedades (fase 5)
- **Usuarios** (solo Presidente): crear usuario para un integrante de la directiva (el rol sale del cargo), restablecer clave, activar/desactivar y desbloquear.
- **Planilla de asistencia**: se elige la actividad del calendario y se marca de una vez quién asistió (jugadores en Partidos; trabajadores en cualquier actividad).
- **Venta**: el formulario solo ofrece vendedores con asistencia de tipo Venta en la fecha elegida (la regla también la exige el trigger `trg_ventas_bi`).
- **Clave temporal de un solo uso**: al crear un usuario o al darle una clave temporal, el Presidente recibe una clave que sirve una vez; en el primer ingreso el sistema obliga a crear una clave propia. Requiere importar `database/fase5_migracion.sql`.
