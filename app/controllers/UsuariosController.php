<?php
/** Gestión de usuarios del sistema (solo Presidente). Un usuario por integrante de la directiva; el rol sale de su cargo. */
declare(strict_types=1);

final class UsuariosController extends Controller
{
    protected string $modulo = 'usuarios';
    private const ROLES = ['Presidente' => 'presidente', 'Tesorero' => 'tesorero', 'Secretaria' => 'secretaria'];

    public function action_index(): void
    {
        $this->authorize('ver');
        $filas = Database::all(
            "SELECT d.rut_directiva, d.nombre_directiva, d.cargo, d.estado AS dir_activa,
                    u.id_usuario, u.username, u.rol, u.activo, u.ultimo_acceso, u.bloqueado_hasta
               FROM directiva d LEFT JOIN usuarios u ON u.rut_directiva = d.rut_directiva
              ORDER BY u.id_usuario IS NULL, d.nombre_directiva");
        $this->view('usuarios/index', ['titulo' => 'Usuarios', 'filas' => $filas, 'yo' => Auth::user()['id'], 'roles' => self::ROLES]);
    }

    public function action_crear(): void
    {
        $this->authorize('crear');
        $elegibles = Database::all(
            "SELECT d.rut_directiva, d.nombre_directiva, d.cargo FROM directiva d
              WHERE d.estado = 1 AND d.cargo IN ('Presidente','Tesorero','Secretaria')
                AND NOT EXISTS (SELECT 1 FROM usuarios u WHERE u.rut_directiva = d.rut_directiva) ORDER BY d.nombre_directiva");
        $datos = ['rut_directiva' => '', 'username' => '', 'clave' => ''];
        $errores = [];
        if ($this->isPost()) {
            $this->requirePost();
            $datos['rut_directiva'] = trim((string)($_POST['rut_directiva'] ?? ''));
            $datos['username'] = strtolower(trim((string)($_POST['username'] ?? '')));
            $clave = (string)($_POST['clave'] ?? '');
            $dir = null;
            foreach ($elegibles as $e) { if ($e['rut_directiva'] === $datos['rut_directiva']) { $dir = $e; } }
            if (!$dir) { $errores['rut_directiva'] = 'Elige un integrante de la lista.'; }
            if (!preg_match('/^[a-z0-9._-]{4,30}$/', $datos['username'])) {
                $errores['username'] = 'Usa de 4 a 30 caracteres: letras minúsculas, números, punto, guion o guion bajo.';
            } elseif (Database::value('SELECT COUNT(*) FROM usuarios WHERE username = ?', [$datos['username']])) {
                $errores['username'] = 'Ese nombre de usuario ya existe.';
            }
            $generada = false;
            if ($clave === '') { $clave = self::generarClave(); $generada = true; }
            else { foreach (Auth::validarClaveNueva($clave, $clave) as $m) { $errores['clave'] = $m; } }
            if (!$errores) {
                try {
                    Database::exec('INSERT INTO usuarios (username, password_hash, rut_directiva, rol, activo) VALUES (?,?,?,?,1)',
                        [$datos['username'], password_hash($clave, PASSWORD_DEFAULT), $dir['rut_directiva'], self::ROLES[$dir['cargo']]]);
                    flash('success', 'Usuario «' . $datos['username'] . '» creado con rol ' . self::ROLES[$dir['cargo']] . '.'
                        . ($generada ? ' Clave inicial: ' . $clave . ' (anótala ahora: no se vuelve a mostrar).' : ''));
                    $this->redirect('usuarios');
                } catch (PDOException $e) { $errores['_general'] = DbError::mensaje($e); }
            }
        }
        $this->view('usuarios/crear', ['titulo' => 'Nuevo usuario', 'elegibles' => $elegibles, 'datos' => $datos, 'errores' => $errores]);
    }

    /** Restablece la clave con una nueva generada (se muestra una sola vez). */
    public function action_clave(): void
    {
        $this->authorize('editar'); $this->requirePost();
        $u = $this->usuario();
        $clave = self::generarClave();
        Database::exec('UPDATE usuarios SET password_hash = ?, intentos_fallidos = 0, bloqueado_hasta = NULL WHERE id_usuario = ?',
            [password_hash($clave, PASSWORD_DEFAULT), $u['id_usuario']]);
        flash('success', 'Nueva clave de «' . $u['username'] . '»: ' . $clave . ' (anótala ahora: no se vuelve a mostrar).');
        $this->redirect('usuarios');
    }

    public function action_estado(): void
    {
        $this->authorize('editar'); $this->requirePost();
        $u = $this->usuario();
        if ((int)$u['id_usuario'] === Auth::user()['id']) { flash('warning', 'No puedes desactivar tu propio usuario.'); $this->redirect('usuarios'); }
        $nuevo = (int)$u['activo'] ? 0 : 1;
        try {
            Database::exec('UPDATE usuarios SET activo = ? WHERE id_usuario = ?', [$nuevo, $u['id_usuario']]);
            flash('success', 'Usuario «' . $u['username'] . '» ' . ($nuevo ? 'activado' : 'desactivado') . '.');
        } catch (PDOException $e) { flash('danger', DbError::mensaje($e)); }
        $this->redirect('usuarios');
    }

    public function action_desbloquear(): void
    {
        $this->authorize('editar'); $this->requirePost();
        $u = $this->usuario();
        Database::exec('UPDATE usuarios SET intentos_fallidos = 0, bloqueado_hasta = NULL WHERE id_usuario = ?', [$u['id_usuario']]);
        flash('success', 'Usuario «' . $u['username'] . '» desbloqueado.');
        $this->redirect('usuarios');
    }

    private function usuario(): array
    {
        $u = Database::one('SELECT * FROM usuarios WHERE id_usuario = ?', [(int)($_POST['id'] ?? 0)]);
        if (!$u) { flash('danger', 'El usuario no existe.'); $this->redirect('usuarios'); }
        return $u;
    }

    private static function generarClave(): string
    {
        $a = 'abcdefghjkmnpqrstuvwxyzABCDEFGHJKLMNPQRSTUVWXYZ'; $n = '23456789';
        $c = [$a[random_int(0, strlen($a) - 1)], $n[random_int(0, 7)]];
        for ($i = 0; $i < 10; $i++) { $s = $a . $n; $c[] = $s[random_int(0, strlen($s) - 1)]; }
        for ($i = count($c) - 1; $i > 0; $i--) { $j = random_int(0, $i); [$c[$i], $c[$j]] = [$c[$j], $c[$i]]; }
        return implode('', $c);
    }
}
