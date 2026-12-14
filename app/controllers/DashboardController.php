<?php
declare(strict_types=1);

final class DashboardController extends Controller
{
    protected string $modulo = 'dashboard';

    public function action_index(): void
    {
        $this->authorize('ver');
        $d = ['titulo' => 'Inicio'];

        if (Auth::can('tesoreria', 'ver')) {
            $d['saldo']    = Database::one('SELECT * FROM v_saldo_tesoreria');
            $d['pendientes'] = Database::one("SELECT COUNT(*) AS n, COALESCE(SUM(monto_total),0) AS total FROM pago_sueldos WHERE estado = 'pendiente'");
            $d['ventas']   = Database::one('SELECT COUNT(*) AS n, COALESCE(SUM(total),0) AS total FROM ventas');
            $d['stock']    = Database::all('SELECT * FROM v_productos_bajo_stock ORDER BY stock');
            $d['movs']     = Database::all('SELECT * FROM movimientos_tesoreria ORDER BY fecha DESC, id_movimiento DESC LIMIT 5');
        }
        $d['plantel']    = Database::all('SELECT nombre_jugador, posicion, contrato FROM jugadores ORDER BY nombre_jugador');
        $d['jugadores']  = Database::one("SELECT COUNT(*) AS n, SUM(contrato='Pagado') AS pagados FROM jugadores");
        $d['proximas']   = Database::all('SELECT * FROM v_calendario_proximo ORDER BY fecha LIMIT 5');
        $this->view('dashboard/index', $d);
    }

    public function notFound(): void
    {
        $this->view('errors/404', ['titulo' => 'No encontrado'], Auth::check() ? 'main' : 'auth');
    }
}
