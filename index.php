<?php
/**
 * Controlador frontal: toda petición entra por aquí.
 * Formato de URL:  index.php?c=<controlador>&a=<acción>
 * Ejemplo:         index.php?c=jugadores&a=editar&id=12345678-5
 */
declare(strict_types=1);

require __DIR__ . '/core/bootstrap.php';

// Lista blanca de controladores (nadie puede invocar clases arbitrarias)
$rutas = [
    'auth'      => AuthController::class,
    'dashboard' => DashboardController::class,
    'jugadores' => JugadoresController::class,
    'perfil'    => PerfilController::class,
    'trabajadores' => TrabajadoresController::class,
    'directiva'    => DirectivaController::class,
    'asociaciones' => AsociacionesController::class,
    'simpatizantes' => SimpatizantesController::class,
    'clientes'     => ClientesController::class,
    'productos'    => ProductosController::class,
    'calendario'   => CalendarioController::class,
    'asistencias'  => AsistenciasController::class,
    'planilla'     => PlanillaController::class,
    'usuarios'     => UsuariosController::class,
    'ventas'       => VentasController::class,
    'donaciones'   => DonacionesController::class,
    'pagos'        => PagosController::class,
    'tesoreria'    => TesoreriaController::class,
    'informes'     => InformesController::class,
];

$c = $_GET['c'] ?? (Auth::check() ? 'dashboard' : 'auth');
$a = $_GET['a'] ?? ($c === 'auth' ? 'login' : 'index');

if (!is_string($c) || !is_string($a) || !isset($rutas[$c]) || !preg_match('/^[a-z_]+$/', $a)) {
    http_response_code(404);
    $ctl = new DashboardController();
    $ctl->notFound();
    exit;
}

$ctl = new $rutas[$c]();
$metodo = 'action_' . $a;   // solo se pueden invocar métodos con este prefijo
if (!method_exists($ctl, $metodo)) {
    http_response_code(404);
    $ctl->notFound();
    exit;
}
$ctl->$metodo();
