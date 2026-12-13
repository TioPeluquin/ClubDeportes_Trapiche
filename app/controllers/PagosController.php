<?php
/**
 * Pago de sueldos. Flujo: se registra un pago PENDIENTE → se paga (sp_pagar_sueldo) o se anula (sp_anular_pago).
 * Al pagar, un trigger crea el egreso en tesorería (y rechaza si no hay saldo).
 */
declare(strict_types=1);

final class PagosController extends Controller
{
    protected string $modulo = 'pagos';
    private const ESTADOS = ['pendiente' => 'Pendiente', 'pagado' => 'Pagado', 'anulado' => 'Anulado'];

    public function action_index(): void
    {
        $this->authorize('ver');
        $estado = (string)($_GET['estado'] ?? '');
        $w = ''; $params = [];
        if (isset(self::ESTADOS[$estado])) { $w = 'WHERE estado = ?'; $params[] = $estado; }
        $filas = Database::all("SELECT * FROM v_nomina $w ORDER BY fecha DESC, id_pago DESC LIMIT 200", $params);
        $this->view('pagos/index', ['titulo' => 'Pago de sueldos', 'filas' => $filas, 'estado' => $estado, 'estados' => self::ESTADOS]);
    }

    public function action_crear(): void
    {
        $this->authorize('crear');
        $datos = ['tipo' => 'jugador', 'beneficiario' => '', 'monto_total' => '', 'fecha' => date('Y-m-d')];
        $errores = [];
        if ($this->isPost()) {
            $this->requirePost();
            foreach ($datos as $k => $_) { $datos[$k] = trim((string)($_POST[$k] ?? '')); }
            if (!in_array($datos['tipo'], ['jugador', 'trabajador'], true)) { $datos['tipo'] = 'jugador'; }
            $rut = Rut::limpiar($datos['beneficiario']);
            if (!Rut::valido($rut)) { $errores['beneficiario'] = 'Elige a quién se le paga.'; }
            if (!ctype_digit($datos['monto_total']) || (int)$datos['monto_total'] < 1 || (int)$datos['monto_total'] > 20000000) { $errores['monto_total'] = 'El monto debe ser un entero entre $1 y $20.000.000.'; }
            $f = DateTime::createFromFormat('Y-m-d', $datos['fecha']);
            if (!$f || $f->format('Y-m-d') !== $datos['fecha'] || $datos['fecha'] > date('Y-m-d')) { $errores['fecha'] = 'Ingresa una fecha válida (no futura).'; }
            if (!$errores) {
                $autoriza = (string)Database::value('SELECT rut_directiva FROM usuarios WHERE id_usuario = ?', [Auth::user()['id']]);
                $col = $datos['tipo'] === 'jugador' ? 'rut_jugador' : 'rut_trabajador';
                try {
                    Database::exec("INSERT INTO pago_sueldos (fecha, monto_total, estado, rut_directiva, $col) VALUES (?, ?, 'pendiente', ?, ?)",
                        [$datos['fecha'], (int)$datos['monto_total'], $autoriza, $rut]);
                    flash('success', 'Pago registrado como pendiente. Falta confirmarlo con «Pagar».');
                    $this->redirect('pagos');
                } catch (PDOException $e) { $errores['_general'] = DbError::mensaje($e); }
            }
        }
        $this->view('pagos/form', [
            'titulo' => 'Nuevo pago', 'datos' => $datos, 'errores' => $errores,
            'jugadores' => Database::all("SELECT rut_jugador AS rut, nombre_jugador AS n FROM jugadores WHERE contrato = 'Pagado' ORDER BY n"),
            'trabajadores' => Database::all('SELECT rut_trabajador AS rut, nombre_trabajador AS n FROM trabajadores ORDER BY n'),
        ]);
    }

    public function action_pagar(): void  { $this->cambiar('editar', 'sp_pagar_sueldo', 'Pago realizado: el egreso quedó registrado en la tesorería.'); }
    public function action_anular(): void { $this->cambiar('editar', 'sp_anular_pago', 'Pago anulado.'); }

    private function cambiar(string $permiso, string $procedimiento, string $ok): void
    {
        $this->authorize($permiso);
        $this->requirePost();
        try {
            $st = Database::pdo()->prepare("CALL $procedimiento(?)");   // el nombre sale de una constante, no del usuario
            $st->execute([(int)($_POST['id'] ?? 0)]);
            $st->closeCursor();
            flash('success', $ok);
        } catch (PDOException $e) {
            flash('danger', DbError::mensaje($e));
        }
        $this->redirect('pagos');
    }

    public function action_eliminar(): void
    {
        $this->authorize('eliminar');
        $this->requirePost();
        try {
            Database::exec('DELETE FROM pago_sueldos WHERE id_pago = ?', [(int)($_POST['id'] ?? 0)]) > 0
                ? flash('success', 'Pago eliminado.') : flash('warning', 'El pago no existe.');
        } catch (PDOException $e) { flash('danger', DbError::mensaje($e)); }
        $this->redirect('pagos');
    }
}
