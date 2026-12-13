<?php
/** Protección CSRF: cada formulario POST lleva un token que solo conoce tu sesión. */
declare(strict_types=1);

final class Csrf
{
    public static function token(): string
    {
        if (empty($_SESSION['csrf'])) {
            $_SESSION['csrf'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf'];
    }

    public static function field(): string
    {
        return '<input type="hidden" name="_csrf" value="' . e(self::token()) . '">';
    }

    public static function verify(): void
    {
        $sent = $_POST['_csrf'] ?? '';
        if (!is_string($sent) || !hash_equals(self::token(), $sent)) {
            http_response_code(419);
            echo '<h1>Sesión expirada o formulario no válido</h1><p><a href="' . e(url()) . '">Volver al inicio</a></p>';
            exit;
        }
    }
}
