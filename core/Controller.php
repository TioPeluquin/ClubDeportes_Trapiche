<?php
/** Controlador base: vistas, redirecciones, permisos y verificación CSRF. */
declare(strict_types=1);

abstract class Controller
{
    /** Nombre del módulo en config/permisos.php (lo define cada controlador). */
    protected string $modulo = '';

    protected function requireLogin(): array
    {
        $u = Auth::user();
        if (!$u) { $this->redirect('auth', 'login'); }
        if (!empty($u['cambiar']) && !($this instanceof PerfilController)) {
            flash('warning', 'Estás usando una clave temporal. Crea tu propia clave para continuar.');
            $this->redirect('perfil', 'clave');
        }
        return $u;
    }

    /** Exige sesión iniciada y permiso para la acción; si no, muestra error 403. */
    protected function authorize(string $accion): array
    {
        $u = $this->requireLogin();
        if (!Auth::can($this->modulo, $accion)) {
            http_response_code(403);
            $this->view('errors/403', ['titulo' => 'Sin permiso']);
            exit;
        }
        return $u;
    }

    /** Solo acepta POST con token CSRF válido. */
    protected function requirePost(): void
    {
        if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
            http_response_code(405);
            exit('Método no permitido');
        }
        Csrf::verify();
    }

    protected function isPost(): bool { return ($_SERVER['REQUEST_METHOD'] ?? '') === 'POST'; }

    protected function redirect(string $c, string $a = 'index', array $q = []): never
    {
        header('Location: ' . url($c, $a, $q));
        exit;
    }

    protected function view(string $vista, array $datos = [], string $layout = 'main'): void
    {
        extract($datos, EXTR_SKIP);
        $user = Auth::user();
        ob_start();
        require ROOT . "/app/views/$vista.php";
        $contenido = ob_get_clean();
        require ROOT . "/app/views/layout/$layout.php";
    }
}
