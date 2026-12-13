<?php
/**
 * Controlador CRUD genérico. Cada módulo (trabajadores, productos, …) es una clase
 * pequeña que solo DESCRIBE sus datos en definicion(); el listado, los formularios,
 * la validación, los permisos y el borrado seguro se heredan de aquí.
 *
 * Claves de definicion():
 *  tabla, pk, pk_rut(bool), singular, plural, genero('o'|'a'), orden, base(SQL opcional con JOIN),
 *  buscar[columnas], filtros[col=>[label,opciones]], titulo(col), badge(col), columnas[[key,label,fmt]],
 *  campos[nombre=>[label,tipo,...]]  (tipos: rut texto email telefono fecha entero select bool)
 */
declare(strict_types=1);

abstract class CrudController extends Controller
{
    abstract protected function definicion(): array;

    /** Definición con las opciones de los select ya resueltas desde la base. */
    private function def(): array
    {
        $d = $this->definicion();
        foreach ($d['campos'] as $k => $c) {
            if (isset($c['sql'])) { $d['campos'][$k]['opciones'] = CrudModel::opcionesSql($c['sql']); }
        }
        foreach ($d['filtros'] ?? [] as $k => $f) {
            if (isset($f['sql'])) { $d['filtros'][$k]['opciones'] = CrudModel::opcionesSql($f['sql']); }
        }
        return $d;
    }

    public function action_index(): void
    {
        $this->authorize('ver');
        $d = $this->def();
        $q = trim((string)($_GET['q'] ?? ''));
        $filtros = [];
        foreach (array_keys($d['filtros'] ?? []) as $col) { $filtros[$col] = (string)($_GET['f_' . $col] ?? ''); }

        $r = CrudModel::paginar($d, $q, $filtros, (int)($_GET['p'] ?? 1), (int)cfg('app', 'per_page'));
        $this->view('crud/index', ['titulo' => $d['plural'], 'd' => $d, 'q' => $q, 'filtros' => $filtros, 'modulo' => $this->modulo] + $r);
    }

    public function action_crear(): void
    {
        $this->authorize('crear');
        $d = $this->def();
        $datos = []; $errores = [];
        foreach ($d['campos'] as $k => $c) { if (isset($c['defecto'])) { $datos[$k] = $c['defecto']; } }

        if ($this->isPost()) {
            $this->requirePost();
            [$datos, $errores] = CrudValidator::validar($d['campos'], $_POST, false);
            $nuevas = $this->subirImagenes($d, $datos, $errores, null);
            if (!$errores) {
                try {
                    CrudModel::insertar($d, $datos);
                    flash('success', ucfirst($d['singular']) . ' ' . ($d['genero'] === 'a' ? 'agregada' : 'agregado') . ' correctamente.');
                    $this->redirect($this->modulo);
                } catch (PDOException $e) {
                    Upload::borrar($nuevas);
                    $errores['_general'] = DbError::mensaje($e);
                }
            } else { Upload::borrar($nuevas); }
        }
        $this->view('crud/form', ['titulo' => ($d['genero'] === 'a' ? 'Nueva ' : 'Nuevo ') . $d['singular'], 'd' => $d, 'modo' => 'crear',
            'datos' => $datos, 'errores' => $errores, 'modulo' => $this->modulo, 'id' => '']);
    }

    public function action_editar(): void
    {
        $this->authorize('editar');
        $d = $this->def();
        $id = $this->idDeUrl($d);
        $actual = CrudModel::buscar($d, $id);
        if (!$actual) { flash('danger', ucfirst($d['singular']) . ' no existe.'); $this->redirect($this->modulo); }

        $datos = $actual; $errores = [];
        if ($this->isPost()) {
            $this->requirePost();
            [$post, $errores] = CrudValidator::validar($d['campos'], $_POST, true);
            $datos = $post + $actual;
            $nuevas = $this->subirImagenes($d, $post, $errores, $actual);
            $datos = $post + $actual;
            if (!$errores) {
                try {
                    CrudModel::actualizar($d, $id, $post);
                    foreach ($nuevas as $k => $ruta) { Upload::borrar([$actual[$k] ?? null]); }
                    flash('success', ucfirst($d['singular']) . ' ' . ($d['genero'] === 'a' ? 'actualizada' : 'actualizado') . ' correctamente.');
                    $this->redirect($this->modulo);
                } catch (PDOException $e) {
                    Upload::borrar($nuevas);
                    $errores['_general'] = DbError::mensaje($e);
                }
            } else { Upload::borrar($nuevas); }
        }
        $this->view('crud/form', ['titulo' => 'Editar ' . $d['singular'], 'd' => $d, 'modo' => 'editar',
            'datos' => $datos, 'errores' => $errores, 'modulo' => $this->modulo, 'id' => $id]);
    }

    public function action_eliminar(): void
    {
        $this->authorize('eliminar');
        $this->requirePost();
        $d = $this->def();
        $id = (string)($_POST['id'] ?? '');
        if (!empty($d['pk_rut'])) { $id = Rut::limpiar($id); }
        $antes = CrudModel::buscar($d, $id);
        try {
            $ok = CrudModel::eliminar($d, $id);
            if ($ok && $antes) {
                foreach ($d['campos'] as $k => $c) { if ($c['tipo'] === 'imagen') { Upload::borrar([$antes[$k] ?? null]); } }
            }
            $ok
                ? flash('success', ucfirst($d['singular']) . ' ' . ($d['genero'] === 'a' ? 'eliminada' : 'eliminado') . ' correctamente.')
                : flash('warning', ucfirst($d['singular']) . ' no existe.');
        } catch (PDOException $e) {
            flash('danger', DbError::mensaje($e));
        }
        $this->redirect($this->modulo);
    }

    /**
     * Guarda las imágenes subidas en los campos tipo 'imagen'. Devuelve [campo => ruta] de lo nuevo
     * (para borrarlo si algo falla después). Si no se sube archivo, se conserva la imagen actual.
     */
    private function subirImagenes(array $d, array &$datos, array &$errores, ?array $actual): array
    {
        $nuevas = [];
        foreach ($d['campos'] as $k => $c) {
            if ($c['tipo'] !== 'imagen') { continue; }
            $f = $_FILES[$k] ?? null;
            if (!$f || ($f['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) { continue; }
            $res = Upload::imagen($f, $c['carpeta']);
            if (isset($res['error'])) { $errores[$k] = $res['error']; continue; }
            $datos[$k] = $res['ruta']; $nuevas[$k] = $res['ruta'];
        }
        return $nuevas;
    }

    private function idDeUrl(array $d): string
    {
        $id = (string)($_GET['id'] ?? '');
        return !empty($d['pk_rut']) ? Rut::limpiar($id) : $id;
    }
}
