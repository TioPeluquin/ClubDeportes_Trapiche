<?php
/**
 * Modelo de ventas. La lógica pesada vive en la base de datos:
 *  - sp_crear_venta       crea la cabecera validando cliente, vendedor y asistencia
 *  - sp_agregar_item_venta agrega cada producto (precio, stock y total los calculan los triggers)
 * Aquí solo se orquestan las llamadas dentro de UNA transacción: o se guarda todo o nada.
 */
declare(strict_types=1);

final class Venta
{
    /** @param array<int,int> $items [id_producto => cantidad] */
    public static function crear(string $cliente, string $vendedor, string $fecha, array $items): int
    {
        $pdo = Database::pdo();
        $pdo->beginTransaction();
        try {
            $st = $pdo->prepare('CALL sp_crear_venta(?, ?, ?, @id_venta)');
            $st->execute([$cliente, $vendedor, $fecha]);
            $st->closeCursor();
            $id = (int)$pdo->query('SELECT @id_venta')->fetchColumn();

            foreach ($items as $idProducto => $cantidad) {
                $st = $pdo->prepare('CALL sp_agregar_item_venta(?, ?, ?)');
                $st->execute([$id, $idProducto, $cantidad]);
                $st->closeCursor();
            }
            $pdo->commit();
            return $id;
        } catch (Throwable $e) {
            if ($pdo->inTransaction()) { $pdo->rollBack(); }
            throw $e;
        }
    }

    public static function lista(int $pagina, int $porPagina, string $q): array
    {
        $params = []; $w = '';
        if ($q !== '') {
            $w = "WHERE (c.nombre_cliente LIKE ? OR c.apellido_cliente LIKE ? OR v.rut_cliente LIKE ? OR t.nombre_trabajador LIKE ? OR v.id_venta = ?)";
            $like = '%' . addcslashes($q, '%_\\') . '%';
            $params = [$like, $like, $like, $like, ctype_digit($q) ? (int)$q : 0];
        }
        $base = "FROM ventas v JOIN clientes c ON c.rut_cliente = v.rut_cliente JOIN trabajadores t ON t.rut_trabajador = v.rut_trabajador $w";
        $total = (int)Database::value("SELECT COUNT(*) $base", $params);
        $paginas = max(1, (int)ceil($total / $porPagina));
        $pagina = min(max(1, $pagina), $paginas);
        $st = Database::pdo()->prepare("SELECT v.*, CONCAT(c.nombre_cliente,' ',c.apellido_cliente) AS cliente, t.nombre_trabajador AS vendedor,
                (SELECT COALESCE(SUM(cantidad),0) FROM ventas_productos d WHERE d.id_venta = v.id_venta) AS unidades
                $base ORDER BY v.fecha DESC, v.id_venta DESC LIMIT ? OFFSET ?");
        $i = 1; foreach ($params as $p) { $st->bindValue($i++, $p); }
        $st->bindValue($i++, $porPagina, PDO::PARAM_INT);
        $st->bindValue($i, ($pagina - 1) * $porPagina, PDO::PARAM_INT);
        $st->execute();
        return ['filas' => $st->fetchAll(), 'total' => $total, 'pagina' => $pagina, 'paginas' => $paginas];
    }

    public static function buscar(int $id): ?array
    {
        return Database::one("SELECT v.*, CONCAT(c.nombre_cliente,' ',c.apellido_cliente) AS cliente, t.nombre_trabajador AS vendedor
            FROM ventas v JOIN clientes c ON c.rut_cliente = v.rut_cliente JOIN trabajadores t ON t.rut_trabajador = v.rut_trabajador
            WHERE v.id_venta = ?", [$id]);
    }

    public static function items(int $id): array
    {
        return Database::all("SELECT d.*, p.nombre, p.imagen, d.precio_unitario * d.cantidad AS subtotal
            FROM ventas_productos d JOIN productos p ON p.id_producto = d.id_producto WHERE d.id_venta = ? ORDER BY d.id_detalle", [$id]);
    }
}
