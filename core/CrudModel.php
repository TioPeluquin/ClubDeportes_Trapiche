<?php
/** Acceso a datos genérico para los módulos CRUD (consultas siempre preparadas). */
declare(strict_types=1);

final class CrudModel
{
    private static function base(array $d): string
    {
        return $d['base'] ?? "SELECT * FROM {$d['tabla']}";
    }

    /** Lista paginada con búsqueda de texto y filtros por columna. */
    public static function paginar(array $d, string $q, array $filtros, int $pagina, int $porPagina): array
    {
        $where = []; $params = [];
        if ($q !== '' && !empty($d['buscar'])) {
            $like = '%' . addcslashes($q, '%_\\') . '%';
            $or = [];
            foreach ($d['buscar'] as $col) { $or[] = "$col LIKE ?"; $params[] = $like; }
            $where[] = '(' . implode(' OR ', $or) . ')';
        }
        foreach ($filtros as $col => $val) {
            if ($val !== '' && isset($d['filtros'][$col]) && array_key_exists($val, $d['filtros'][$col]['opciones'])) {
                $where[] = "$col = ?"; $params[] = $val;
            }
        }
        $w = $where ? 'WHERE ' . implode(' AND ', $where) : '';
        $base = self::base($d);

        $total = (int)Database::value("SELECT COUNT(*) FROM ($base) t $w", $params);
        $paginas = max(1, (int)ceil($total / $porPagina));
        $pagina = min(max(1, $pagina), $paginas);

        $st = Database::pdo()->prepare("SELECT * FROM ($base) t $w ORDER BY {$d['orden']} LIMIT ? OFFSET ?");
        $i = 1;
        foreach ($params as $p) { $st->bindValue($i++, $p); }
        $st->bindValue($i++, $porPagina, PDO::PARAM_INT);
        $st->bindValue($i, ($pagina - 1) * $porPagina, PDO::PARAM_INT);
        $st->execute();
        return ['filas' => $st->fetchAll(), 'total' => $total, 'pagina' => $pagina, 'paginas' => $paginas];
    }

    public static function buscar(array $d, string $id): ?array
    {
        return Database::one("SELECT * FROM {$d['tabla']} WHERE {$d['pk']} = ?", [$id]);
    }

    public static function insertar(array $d, array $datos): void
    {
        $cols = array_keys($datos);
        $sql = "INSERT INTO {$d['tabla']} (" . implode(', ', $cols) . ') VALUES (' . implode(', ', array_fill(0, count($cols), '?')) . ')';
        Database::exec($sql, array_values($datos));
    }

    public static function actualizar(array $d, string $id, array $datos): void
    {
        unset($datos[$d['pk']]);
        $set = implode(', ', array_map(fn($c) => "$c = ?", array_keys($datos)));
        Database::exec("UPDATE {$d['tabla']} SET $set WHERE {$d['pk']} = ?", [...array_values($datos), $id]);
    }

    public static function eliminar(array $d, string $id): bool
    {
        return Database::exec("DELETE FROM {$d['tabla']} WHERE {$d['pk']} = ?", [$id]) > 0;
    }

    /** Opciones de un campo select cuyo origen es una consulta (claves foráneas). */
    public static function opcionesSql(string $sql): array
    {
        $out = [];
        foreach (Database::all($sql) as $r) { $out[(string)$r['id']] = (string)$r['etiqueta']; }
        return $out;
    }
}
