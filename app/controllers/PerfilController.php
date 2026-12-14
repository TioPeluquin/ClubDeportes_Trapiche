<?php
declare(strict_types=1);

/** Perfil del usuario: cambio de clave. */
final class PerfilController extends Controller
{
    public function action_clave(): void
    {
        $u = $this->requireLogin();
        $errores = [];
        if ($this->isPost()) {
            $this->requirePost();
            $actual = (string)($_POST['actual'] ?? '');
            $nueva  = (string)($_POST['nueva'] ?? '');
            $conf   = (string)($_POST['confirma'] ?? '');

            $fila = Database::one('SELECT password_hash FROM usuarios WHERE id_usuario = ?', [$u['id']]);
            if (!$fila || !password_verify($actual, $fila['password_hash'])) {
                $errores[] = 'La clave actual no es correcta.';
            }
            $errores = array_merge($errores, Auth::validarClaveNueva($nueva, $conf));
            if ($nueva === $actual) { $errores[] = 'La clave nueva debe ser distinta de la actual.'; }

            if (!$errores) {
                try {
                    Database::exec('UPDATE usuarios SET password_hash = ?, debe_cambiar_clave = 0 WHERE id_usuario = ?',
                        [password_hash($nueva, PASSWORD_DEFAULT), $u['id']]);
                    session_regenerate_id(true);
                    $_SESSION['user']['cambiar'] = false;
                    flash('success', 'Clave actualizada correctamente.');
                    $this->redirect('dashboard');
                } catch (PDOException $e) {
                    $errores[] = DbError::mensaje($e);
                }
            }
        }
        $this->view('perfil/clave', ['titulo' => 'Cambiar clave', 'errores' => $errores, 'temporal' => !empty($u['cambiar'])]);
    }
}
