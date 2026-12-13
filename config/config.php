<?php
/**
 * Configuración general. Para cambiar la clave de MySQL u otros valores en TU
 * computador, copia config.local.php.example como config.local.php y edítalo
 * (ese archivo no se sube a GitHub).
 */
declare(strict_types=1);

$cfg = [
    'db' => [
        'host'    => 'localhost',
        'name'    => 'cd_trapiche',
        'user'    => 'root',
        'pass'    => '',          // XAMPP trae root sin clave
        'charset' => 'utf8mb4',
    ],
    'app' => [
        'name'            => 'Club Deportivo Trapiche',
        'session_timeout' => 1800, // segundos de inactividad (30 min)
        'max_intentos'    => 5,    // intentos fallidos antes de bloquear la cuenta
        'bloqueo_min'     => 5,    // minutos de bloqueo
        'per_page'        => 10,   // filas por página en los listados
        'debug'           => false // true muestra el detalle de los errores (solo para desarrollo)
    ],
];

$local = __DIR__ . '/config.local.php';
if (is_file($local)) {
    $cfg = array_replace_recursive($cfg, require $local);
}
return $cfg;
