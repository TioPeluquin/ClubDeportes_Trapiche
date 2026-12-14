<?php
/**
 * Planilla de asistencia: se elige una actividad del calendario y se marca de una vez quién asistió
 * (jugadores en partidos; trabajadores en cualquier actividad, p. ej. el vendedor en una Venta).
 */
declare(strict_types=1);

final class PlanillaController extends Controller
{
    protected string $modulo = 'planilla';

    private function tipo(): string
    {
        $t = (string)($_REQUEST['tipo'] ?? 'jugadores');
        $u = Auth::user();
        if ($u && $u['rol'] === 'tesorero') { return 'trabajadores'; }   // el tesorero solo registra vendedores
        return $t === 'trabajadores' ? 'trabajadores' : 'jugadores';
    }

    private function actividades(string $tipo): array
    {
        $w = $tipo === 'jugadores' ? "WHERE c.tipo_actividad = 'Partido'" : '';
        return Database::all("SELECT c.id_actividad, c.fecha, c.tipo_actividad, a.siglas FROM calendario_actividades c
                               JOIN asociacion_deportiva a ON a.id_asociacion = c.id_asociacion $w ORDER BY c.fecha DESC, c.id_actividad DESC");
    }

    public function action_index(): void
    {
        $this->authorize('ver');
        $tipo = $this->tipo();
        $acts = $this->actividades($tipo);
        $id = (int)($_GET['id_actividad'] ?? 0);
        if (!$id && $acts) {   // por defecto: la actividad más cercana a hoy
            $hoy = date('Y-m-d'); $mejor = null;
            foreach ($acts as $a) { if ($mejor === null || abs(strtotime($a['fecha']) - strtotime($hoy)) < abs(strtotime($mejor['fecha']) - strtotime($hoy))) { $mejor = $a; } }
            $id = (int)$mejor['id_actividad'];
        }
        $act = null; foreach ($acts as $a) { if ((int)$a['id_actividad'] === $id) { $act = $a; } }
        $plantel = []; $marcados = [];
        if ($act) {
            [$tabla, $col] = $tipo === 'jugadores' ? ['asistencia_jugadores', 'rut_jugador'] : ['asistencia_trabajadores', 'rut_trabajador'];
            $plantel = $tipo === 'jugadores'
                ? Database::all('SELECT rut_jugador AS rut, nombre_jugador AS nombre, posicion AS detalle FROM jugadores ORDER BY FIELD(posicion,"Arquero","Defensa","Mediocampista","Delantero"), nombre_jugador')
                : Database::all('SELECT rut_trabajador AS rut, nombre_trabajador AS nombre, departamento AS detalle FROM trabajadores ORDER BY departamento = "Ventas" DESC, nombre_trabajador');
            $marcados = array_column(Database::all("SELECT $col AS rut FROM $tabla WHERE id_actividad = ?", [$id]), 'rut');
        }
        $this->view('planilla/index', ['titulo' => 'Planilla de asistencia', 'tipo' => $tipo, 'acts' => $acts, 'act' => $act,
            'plantel' => $plantel, 'marcados' => $marcados, 'puedeJug' => Auth::user()['rol'] !== 'tesorero']);
    }

    public function action_guardar(): void
    {
        $this->authorize('editar'); $this->requirePost();
        $tipo = $this->tipo(); $id = (int)($_POST['id_actividad'] ?? 0);
        $act = null; foreach ($this->actividades($tipo) as $a) { if ((int)$a['id_actividad'] === $id) { $act = $a; } }
        if (!$act) { flash('danger', 'Elige una actividad válida.'); $this->redirect('planilla', 'index', ['tipo' => $tipo]); }

        [$tabla, $col, $tab] = $tipo === 'jugadores' ? ['asistencia_jugadores', 'rut_jugador', 'jugadores'] : ['asistencia_trabajadores', 'rut_trabajador', 'trabajadores'];
        $validos = array_column(Database::all($tipo === 'jugadores' ? 'SELECT rut_jugador r FROM jugadores' : 'SELECT rut_trabajador r FROM trabajadores'), 'r');
        $nuevos = array_values(array_intersect($validos, array_map('strval', (array)($_POST['asiste'] ?? []))));
        $antes  = array_column(Database::all("SELECT $col AS r FROM $tabla WHERE id_actividad = ?", [$id]), 'r');
        $quitar = array_diff($antes, $nuevos); $agregar = array_diff($nuevos, $antes);

        $pdo = Database::pdo();
        try {
            $pdo->beginTransaction();
            foreach ($quitar as $r) {
                if ($tipo === 'trabajadores' && $act['tipo_actividad'] === 'Venta'
                    && Database::value('SELECT COUNT(*) FROM ventas WHERE rut_trabajador = ? AND fecha = ?', [$r, $act['fecha']])) {
                    throw new RuntimeException('No se puede quitar la asistencia de un vendedor que ya registró ventas ese día.');
                }
                Database::exec("DELETE FROM $tabla WHERE $col = ? AND id_actividad = ?", [$r, $id]);
            }
            foreach ($agregar as $r) { Database::exec("INSERT INTO $tabla ($col, id_actividad) VALUES (?, ?)", [$r, $id]); }
            $pdo->commit();
            flash('success', 'Asistencia guardada: ' . count($nuevos) . ' presente(s), ' . count($agregar) . ' agregado(s), ' . count($quitar) . ' quitado(s).');
        } catch (PDOException $e) {
            if ($pdo->inTransaction()) { $pdo->rollBack(); }
            flash('danger', DbError::mensaje($e));
        } catch (RuntimeException $e) {
            if ($pdo->inTransaction()) { $pdo->rollBack(); }
            flash('danger', $e->getMessage());
        }
        $this->redirect('planilla', 'index', ['tipo' => $tipo, 'id_actividad' => $id]);
    }
}
