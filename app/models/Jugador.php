<?php
declare(strict_types=1);

final class Jugador
{
    /** Lista paginada con búsqueda y filtros. */
    public static function paginar(string $q, string $contrato, string $posicion, int $pagina, int $porPagina): array
    {
        $where = []; $params = [];
        if ($q !== '') {
            $where[] = '(rut_jugador LIKE ? OR nombre_jugador LIKE ? OR localidad LIKE ?)';
            $like = '%' . addcslashes($q, '%_\\') . '%';
            array_push($params, $like, $like, $like);
        }
        if (in_array($contrato, JugadorValidator::CONTRATOS, true)) { $where[] = 'contrato = ?'; $params[] = $contrato; }
        if (in_array($posicion, JugadorValidator::POSICIONES, true)) { $where[] = 'posicion = ?'; $params[] = $posicion; }
        $w = $where ? 'WHERE ' . implode(' AND ', $where) : '';

        $total = (int)Database::value("SELECT COUNT(*) FROM jugadores $w", $params);
        $paginas = max(1, (int)ceil($total / $porPagina));
        $pagina = min(max(1, $pagina), $paginas);

        $st = Database::pdo()->prepare("SELECT * FROM jugadores $w ORDER BY nombre_jugador LIMIT ? OFFSET ?");
        $i = 1;
        foreach ($params as $p) { $st->bindValue($i++, $p); }
        $st->bindValue($i++, $porPagina, PDO::PARAM_INT);
        $st->bindValue($i, ($pagina - 1) * $porPagina, PDO::PARAM_INT);
        $st->execute();

        return ['filas' => $st->fetchAll(), 'total' => $total, 'pagina' => $pagina, 'paginas' => $paginas];
    }

    public static function buscar(string $rut): ?array
    {
        return Database::one('SELECT * FROM jugadores WHERE rut_jugador = ?', [$rut]);
    }

    public static function crear(array $d): void
    {
        Database::exec(
            'INSERT INTO jugadores (rut_jugador, nombre_jugador, fecha_nacimiento, contrato, posicion, localidad, altura, peso, n_telefono)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)',
            [$d['rut_jugador'], $d['nombre_jugador'], $d['fecha_nacimiento'], $d['contrato'], $d['posicion'],
             $d['localidad'], $d['altura'], $d['peso'], $d['n_telefono']]);
    }

    /** El RUT es la clave primaria: no se modifica. */
    public static function actualizar(string $rut, array $d): void
    {
        Database::exec(
            'UPDATE jugadores SET nombre_jugador = ?, fecha_nacimiento = ?, contrato = ?, posicion = ?,
                    localidad = ?, altura = ?, peso = ?, n_telefono = ? WHERE rut_jugador = ?',
            [$d['nombre_jugador'], $d['fecha_nacimiento'], $d['contrato'], $d['posicion'],
             $d['localidad'], $d['altura'], $d['peso'], $d['n_telefono'], $rut]);
    }

    public static function eliminar(string $rut): bool
    {
        return Database::exec('DELETE FROM jugadores WHERE rut_jugador = ?', [$rut]) > 0;
    }

    /** Asistencia (vista de la Fase 1) de un jugador. */
    public static function asistencia(string $rut): ?array
    {
        return Database::one('SELECT * FROM v_asistencia_jugadores WHERE rut_jugador = ?', [$rut]);
    }

    public static function pagos(string $rut): array
    {
        return Database::all('SELECT * FROM v_nomina WHERE rut_beneficiario = ? ORDER BY fecha DESC, id_pago DESC', [$rut]);
    }
}
