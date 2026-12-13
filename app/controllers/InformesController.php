<?php
/** Informes: consultas sobre las vistas de la base de datos. */
declare(strict_types=1);

final class InformesController extends Controller
{
    protected string $modulo = 'informes';

    public function action_index(): void
    {
        $this->authorize('ver');
        $this->view('informes/index', [
            'titulo' => 'Informes',
            'ventas' => Database::all('SELECT * FROM v_ventas_por_producto ORDER BY ingresos DESC'),
            'bajo' => Database::all('SELECT * FROM v_productos_bajo_stock ORDER BY stock'),
            'donantes' => Database::all('SELECT * FROM v_ranking_donantes ORDER BY monto_total DESC LIMIT 10'),
            'asist' => Database::all('SELECT * FROM v_asistencia_jugadores ORDER BY porcentaje DESC'),
            'proximas' => Database::all('SELECT * FROM v_calendario_proximo LIMIT 10'),
        ]);
    }
}
