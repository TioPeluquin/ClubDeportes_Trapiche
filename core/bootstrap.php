<?php
/**
 * Arranque de la aplicación: configuración, autocarga de clases, sesión segura
 * y funciones de ayuda usadas por las vistas.
 */
declare(strict_types=1);

define('ROOT', dirname(__DIR__));
$GLOBALS['CFG'] = require ROOT . '/config/config.php';
$GLOBALS['PERMISOS'] = require ROOT . '/config/permisos.php';
date_default_timezone_set('America/Santiago');

ini_set('display_errors', $GLOBALS['CFG']['app']['debug'] ? '1' : '0');
error_reporting(E_ALL);

// Autocarga: busca la clase en estas carpetas
spl_autoload_register(function (string $class): void {
    foreach (['core', 'app/models', 'app/controllers', 'app/validators'] as $dir) {
        $file = ROOT . "/$dir/$class.php";
        if (is_file($file)) { require $file; return; }
    }
});

// Cabeceras de seguridad
header('X-Frame-Options: DENY');
header('X-Content-Type-Options: nosniff');
header('Referrer-Policy: same-origin');
header('Content-Type: text/html; charset=utf-8');

// Sesión
session_name('CDTSESS');
session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax', 'path' => '/']);
session_start();

/* ---------- Funciones de ayuda ---------- */

function cfg(string $grupo, string $clave) { return $GLOBALS['CFG'][$grupo][$clave] ?? null; }

/** Escapa texto para HTML (evita XSS). Úsala SIEMPRE al imprimir datos. */
function e($v): string { return htmlspecialchars((string)($v ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }

/** Carpeta base de la aplicación en la URL (funciona en cualquier carpeta de htdocs). */
function base_url(): string
{
    $dir = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/')), '/');
    return $dir;
}
function asset(string $path): string
{
    // ?v=fecha-del-archivo: el navegador descarga el CSS/JS de nuevo cada vez que cambia
    $file = ROOT . '/assets/' . ltrim($path, '/');
    $v = is_file($file) ? '?v=' . filemtime($file) : '';
    return base_url() . '/assets/' . ltrim($path, '/') . $v;
}

/** Construye una URL de la aplicación: url('jugadores','editar',['id'=>'1-9']) */
function url(string $c = 'dashboard', string $a = 'index', array $q = []): string
{
    $params = ['c' => $c];
    if ($a !== 'index') { $params['a'] = $a; }
    return base_url() . '/index.php?' . http_build_query($params + $q);
}

function flash(string $tipo, string $msg): void { $_SESSION['flash'][] = [$tipo, $msg]; }
function flashes(): array { $f = $_SESSION['flash'] ?? []; unset($_SESSION['flash']); return $f; }

function fdate(?string $d): string { return $d ? date('d-m-Y', strtotime($d)) : '—'; }
function clp($n): string { return '$' . number_format((float)$n, 0, ',', '.'); }
function old(array $data, string $k, $default = '') { return $data[$k] ?? $default; }
