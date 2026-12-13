<?php
declare(strict_types=1);

final class JugadoresController extends Controller
{
    protected string $modulo = 'jugadores';

    /** Listado con búsqueda, filtros y paginación. */
    public function action_index(): void
    {
        $this->authorize('ver');
        $q        = trim((string)($_GET['q'] ?? ''));
        $contrato = (string)($_GET['contrato'] ?? '');
        $posicion = (string)($_GET['posicion'] ?? '');
        $pagina   = (int)($_GET['p'] ?? 1);

        $r = Jugador::paginar($q, $contrato, $posicion, $pagina, (int)cfg('app', 'per_page'));
        $this->view('jugadores/index', [
            'titulo' => 'Jugadores', 'q' => $q, 'contrato' => $contrato, 'posicion' => $posicion,
        ] + $r);
    }

    /** Ficha del jugador (asistencia y pagos). */
    public function action_ver(): void
    {
        $this->authorize('ver');
        $j = Jugador::buscar(Rut::limpiar((string)($_GET['id'] ?? '')));
        if (!$j) { flash('danger', 'El jugador no existe.'); $this->redirect('jugadores'); }
        $this->view('jugadores/ver', [
            'titulo'     => $j['nombre_jugador'],
            'j'          => $j,
            'asistencia' => Jugador::asistencia($j['rut_jugador']),
            'pagos'      => Auth::can('pagos', 'ver') ? Jugador::pagos($j['rut_jugador']) : null,
        ]);
    }

    /** Formulario vacío + guardado (CREATE). */
    public function action_crear(): void
    {
        $this->authorize('crear');
        $datos = []; $errores = [];
        if ($this->isPost()) {
            $this->requirePost();
            [$datos, $errores] = JugadorValidator::validar($_POST, false);
            if (!$errores) {
                try {
                    Jugador::crear($datos);
                    flash('success', 'Jugador «' . $datos['nombre_jugador'] . '» agregado correctamente.');
                    $this->redirect('jugadores');
                } catch (PDOException $e) {
                    $errores['_general'] = DbError::mensaje($e);
                }
            }
        }
        $this->view('jugadores/form', ['titulo' => 'Nuevo jugador', 'modo' => 'crear', 'd' => $datos, 'errores' => $errores]);
    }

    /** Formulario con datos + guardado (UPDATE). */
    public function action_editar(): void
    {
        $this->authorize('editar');
        $rut = Rut::limpiar((string)($_GET['id'] ?? ''));
        $actual = Jugador::buscar($rut);
        if (!$actual) { flash('danger', 'El jugador no existe.'); $this->redirect('jugadores'); }

        $datos = $actual; $errores = [];
        if ($this->isPost()) {
            $this->requirePost();
            $_POST['rut_jugador'] = $rut;                   // el RUT no se puede cambiar
            [$datos, $errores] = JugadorValidator::validar($_POST, true);
            if (!$errores) {
                try {
                    Jugador::actualizar($rut, $datos);
                    flash('success', 'Jugador «' . $datos['nombre_jugador'] . '» actualizado correctamente.');
                    $this->redirect('jugadores');
                } catch (PDOException $e) {
                    $errores['_general'] = DbError::mensaje($e);
                }
            }
        }
        $this->view('jugadores/form', ['titulo' => 'Editar jugador', 'modo' => 'editar', 'd' => $datos, 'errores' => $errores]);
    }

    /** DELETE: solo por POST con token CSRF. */
    public function action_eliminar(): void
    {
        $this->authorize('eliminar');
        $this->requirePost();
        $rut = Rut::limpiar((string)($_POST['rut_jugador'] ?? ''));
        try {
            Jugador::eliminar($rut)
                ? flash('success', 'Jugador eliminado correctamente.')
                : flash('warning', 'El jugador no existe.');
        } catch (PDOException $e) {
            flash('danger', DbError::mensaje($e));
        }
        $this->redirect('jugadores');
    }
}
