<?php
/**
 * Autenticación y autorización.
 * - Claves guardadas con password_hash (bcrypt); nunca en texto plano.
 * - Bloqueo temporal tras varios intentos fallidos.
 * - Cierre de sesión por inactividad.
 * - Permisos por rol según config/permisos.php.
 */
declare(strict_types=1);

final class Auth
{
    // Hash falso: se compara igual aunque el usuario no exista, para que
    // el tiempo de respuesta no revele qué usuarios existen.
    private const DUMMY = '$2y$10$zDNvcuvc/4phZGKn8wjJM.shdXeuabF7DFlcC3hDiC6CFvQFODZAS';

    /** Intenta iniciar sesión. Devuelve null si va bien o un mensaje de error. */
    public static function attempt(string $username, string $password): ?string
    {
        $username = strtolower(trim($username));
        $u = Database::one(
            'SELECT u.*, d.nombre_directiva, d.cargo, d.estado AS directiva_activa
               FROM usuarios u JOIN directiva d ON d.rut_directiva = u.rut_directiva
              WHERE u.username = ?', [$username]);

        if (!$u) {
            password_verify($password, self::DUMMY);
            return 'Usuario o clave incorrectos.';
        }
        if (!empty($u['bloqueado_hasta']) && strtotime($u['bloqueado_hasta']) > time()) {
            $min = (int)ceil((strtotime($u['bloqueado_hasta']) - time()) / 60);
            return "Cuenta bloqueada por demasiados intentos. Intenta de nuevo en $min minuto(s).";
        }
        if (!password_verify($password, $u['password_hash'])) {
            $intentos = (int)$u['intentos_fallidos'] + 1;
            if ($intentos >= (int)cfg('app', 'max_intentos')) {
                Database::exec('UPDATE usuarios SET intentos_fallidos = 0, bloqueado_hasta = DATE_ADD(NOW(), INTERVAL ? MINUTE) WHERE id_usuario = ?',
                    [(int)cfg('app', 'bloqueo_min'), $u['id_usuario']]);
                return 'Demasiados intentos fallidos: la cuenta quedó bloqueada ' . cfg('app', 'bloqueo_min') . ' minutos.';
            }
            Database::exec('UPDATE usuarios SET intentos_fallidos = ? WHERE id_usuario = ?', [$intentos, $u['id_usuario']]);
            return 'Usuario o clave incorrectos.';
        }
        if (!(int)$u['activo'] || !(int)$u['directiva_activa']) {
            return 'Tu usuario está desactivado. Habla con el Presidente.';
        }

        if (password_needs_rehash($u['password_hash'], PASSWORD_DEFAULT)) {
            Database::exec('UPDATE usuarios SET password_hash = ? WHERE id_usuario = ?',
                [password_hash($password, PASSWORD_DEFAULT), $u['id_usuario']]);
        }
        Database::exec('UPDATE usuarios SET intentos_fallidos = 0, bloqueado_hasta = NULL, ultimo_acceso = NOW() WHERE id_usuario = ?', [$u['id_usuario']]);

        session_regenerate_id(true);   // evita fijación de sesión
        $_SESSION['user'] = [
            'id'       => (int)$u['id_usuario'],
            'username' => $u['username'],
            'rol'      => $u['rol'],
            'nombre'   => $u['nombre_directiva'],
            'cargo'    => $u['cargo'],
            'cambiar'  => (int)($u['debe_cambiar_clave'] ?? 0) === 1,
        ];
        $_SESSION['last'] = time();
        return null;
    }

    public static function logout(): void
    {
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $p = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000, $p['path'], $p['domain'] ?? '', (bool)$p['secure'], (bool)$p['httponly']);
        }
        session_destroy();
        session_start();
        session_regenerate_id(true);
    }

    /** Devuelve el usuario en sesión o null (cierra la sesión si estuvo inactiva). */
    public static function user(): ?array
    {
        if (empty($_SESSION['user'])) { return null; }
        if (time() - (int)($_SESSION['last'] ?? 0) > (int)cfg('app', 'session_timeout')) {
            self::logout();
            flash('warning', 'Tu sesión expiró por inactividad. Ingresa de nuevo.');
            return null;
        }
        $_SESSION['last'] = time();
        return $_SESSION['user'];
    }

    public static function check(): bool { return self::user() !== null; }

    public static function can(string $modulo, string $accion): bool
    {
        $u = self::user();
        if (!$u) { return false; }
        $acciones = $GLOBALS['PERMISOS'][$modulo]['roles'][$u['rol']] ?? [];
        return in_array($accion, $acciones, true);
    }

    /** Módulos que el usuario puede ver, para armar el menú. */
    public static function menu(): array
    {
        $u = self::user();
        $out = [];
        foreach ($GLOBALS['PERMISOS'] as $mod => $def) {
            if ($u && isset($def['roles'][$u['rol']])) {
                $out[$mod] = $def + ['listo' => class_exists(ucfirst($mod) . 'Controller')];
            }
        }
        return $out;
    }

    /** Validación de claves nuevas. Devuelve lista de errores. */
    public static function validarClaveNueva(string $nueva, string $confirma): array
    {
        $err = [];
        if (strlen($nueva) < 10)                         { $err[] = 'La clave nueva debe tener al menos 10 caracteres.'; }
        if (!preg_match('/[A-Za-z]/', $nueva) || !preg_match('/\d/', $nueva)) { $err[] = 'Debe incluir letras y números.'; }
        if ($nueva !== $confirma)                        { $err[] = 'La confirmación no coincide.'; }
        return $err;
    }
}
