<?php
/** Función principal del negocio: registrar ventas (de principio a fin) de forma atómica. */
declare(strict_types=1);

final class VentasController extends Controller
{
    protected string $modulo = 'ventas';

    public function action_index(): void
    {
        $this->authorize('ver');
        $q = trim((string)($_GET['q'] ?? ''));
        $r = Venta::lista((int)($_GET['p'] ?? 1), (int)cfg('app', 'per_page'), $q);
        $this->view('ventas/index', ['titulo' => 'Ventas', 'q' => $q] + $r);
    }

    public function action_ver(): void
    {
        $this->authorize('ver');
        $v = Venta::buscar((int)($_GET['id'] ?? 0));
        if (!$v) { flash('danger', 'La venta no existe.'); $this->redirect('ventas'); }
        $this->view('ventas/ver', ['titulo' => 'Venta #' . $v['id_venta'], 'v' => $v, 'items' => Venta::items((int)$v['id_venta'])]);
    }

    public function action_crear(): void
    {
        $this->authorize('crear');
        $datos = ['rut_cliente' => '', 'rut_trabajador' => '', 'fecha' => date('Y-m-d')];
        $filas = [['id_producto' => '', 'cantidad' => '1']];
        $errores = [];

        if ($this->isPost()) {
            $this->requirePost();
            foreach ($datos as $k => $_) { $datos[$k] = trim((string)($_POST[$k] ?? '')); }
            $ids = (array)($_POST['id_producto'] ?? []); $cants = (array)($_POST['cantidad'] ?? []);
            $filas = []; $items = [];
            foreach ($ids as $i => $idp) {
                $idp = (string)$idp; $cant = (string)($cants[$i] ?? '');
                $filas[] = ['id_producto' => $idp, 'cantidad' => $cant];
                if ($idp === '') { continue; }
                if (!ctype_digit($idp) || !ctype_digit($cant) || (int)$cant < 1 || (int)$cant > 1000) {
                    $errores['items'] = 'Revisa las cantidades: deben ser enteros entre 1 y 1000.'; continue;
                }
                $items[(int)$idp] = ($items[(int)$idp] ?? 0) + (int)$cant;   // une productos repetidos
            }
            if (!$items && !isset($errores['items'])) { $errores['items'] = 'Agrega al menos un producto.'; }
            if (!$filas) { $filas = [['id_producto' => '', 'cantidad' => '1']]; }
            if (!Rut::valido($datos['rut_cliente'])) { $errores['rut_cliente'] = 'Elige un cliente.'; }
            if (!Rut::valido($datos['rut_trabajador'])) { $errores['rut_trabajador'] = 'Elige el vendedor.'; }
            $f = DateTime::createFromFormat('Y-m-d', $datos['fecha']);
            if (!$f || $f->format('Y-m-d') !== $datos['fecha'] || $datos['fecha'] > date('Y-m-d')) { $errores['fecha'] = 'Ingresa una fecha válida (no futura).'; }

            if (!$errores) {
                try {
                    $id = Venta::crear($datos['rut_cliente'], $datos['rut_trabajador'], $datos['fecha'], $items);
                    flash('success', "Venta #$id registrada. El stock, el total y la tesorería se actualizaron automáticamente.");
                    $this->redirect('ventas', 'ver', ['id' => $id]);
                } catch (PDOException $e) {
                    $errores['_general'] = DbError::mensaje($e);
                }
            }
        }
        $this->view('ventas/form', [
            'titulo' => 'Nueva venta', 'datos' => $datos, 'filas' => $filas, 'errores' => $errores,
            'clientes' => Database::all("SELECT rut_cliente, CONCAT(nombre_cliente,' ',apellido_cliente) AS n FROM clientes ORDER BY n"),
            'vendedores' => Database::all("SELECT t.rut_trabajador, t.nombre_trabajador AS n,
                   (SELECT GROUP_CONCAT(DISTINCT a.fecha) FROM asistencia_trabajadores a WHERE a.rut_trabajador = t.rut_trabajador AND a.tipo_actividad = 'Venta') AS fechas
              FROM trabajadores t WHERE t.departamento = 'Ventas' ORDER BY n"),
            'productos' => Database::all('SELECT id_producto, nombre, precio, stock, imagen FROM productos ORDER BY nombre'),
        ]);
    }

    public function action_eliminar(): void
    {
        $this->authorize('eliminar');
        $this->requirePost();
        $id = (int)($_POST['id'] ?? 0);
        try {
            Database::exec('DELETE FROM ventas WHERE id_venta = ?', [$id]) > 0
                ? flash('success', "Venta #$id anulada: el stock se devolvió y el ingreso se retiró de la tesorería.")
                : flash('warning', 'La venta no existe.');
        } catch (PDOException $e) {
            flash('danger', DbError::mensaje($e));
        }
        $this->redirect('ventas');
    }
}
