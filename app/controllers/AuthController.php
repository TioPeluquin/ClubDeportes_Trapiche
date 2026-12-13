<?php
declare(strict_types=1);

final class AuthController extends Controller
{
    public function action_login(): void
    {
        if (Auth::check()) { $this->redirect('dashboard'); }
        $error = null; $username = '';
        if ($this->isPost()) {
            $this->requirePost();
            $username = (string)($_POST['username'] ?? '');
            $error = Auth::attempt($username, (string)($_POST['password'] ?? ''));
            if ($error === null) {
                flash('success', 'Bienvenido/a, ' . $_SESSION['user']['nombre'] . '.');
                $this->redirect('dashboard');
            }
        }
        $this->view('auth/login', ['titulo' => 'Ingresar', 'error' => $error, 'username' => $username], 'auth');
    }

    public function action_logout(): void
    {
        $this->requirePost();
        Auth::logout();
        flash('success', 'Sesión cerrada.');
        $this->redirect('auth', 'login');
    }
}
