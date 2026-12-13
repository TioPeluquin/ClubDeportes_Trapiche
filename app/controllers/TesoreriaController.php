<?php
/** Tesorería: saldo, resumen mensual y movimientos (solo lectura: los movimientos los generan los triggers). */
declare(strict_types=1);

final class TesoreriaController extends Controller
{
    protected string $modulo = 'tesoreria';

    public function action_index(): void
    {
        $this->authorize('ver');
        $tipo = (string)($_GET['tipo'] ?? '');
        $w = in_array($tipo, ['ingreso', 'egreso'], true) ? 'WHERE m.tipo = ?' : '';
        $params = $w ? [$tipo] : [];
        $this->view('tesoreria/index', [
            'titulo' => 'Tesorería', 'tipo' => $tipo,
            'saldo' => Database::one('SELECT * FROM v_saldo_tesoreria'),
            'meses' => Database::all('SELECT * FROM v_tesoreria_mensual ORDER BY mes DESC LIMIT 12'),
            'movs' => Database::all("SELECT m.*, CASE WHEN m.id_venta IS NOT NULL THEN CONCAT('Venta #', m.id_venta)
                                                    WHEN m.id_donacion IS NOT NULL THEN CONCAT('Donación #', m.id_donacion)
                                                    WHEN m.id_pago IS NOT NULL THEN CONCAT('Pago de sueldo #', m.id_pago) ELSE 'Manual' END AS origen
                                       FROM movimientos_tesoreria m $w ORDER BY m.fecha DESC, m.id_movimiento DESC LIMIT 60", $params),
        ]);
    }
}
