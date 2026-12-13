<?php
/**
 * Conexión única a MySQL/MariaDB con PDO.
 * - Consultas preparadas reales (sin emulación): protege contra inyección SQL.
 * - Modo SQL estricto: el motor no "arregla" datos inválidos, los rechaza.
 * - @app_usuario: le dice a la bitácora de auditoría quién hizo cada cambio.
 */
declare(strict_types=1);

final class Database
{
    private static ?PDO $pdo = null;

    public static function pdo(): PDO
    {
        if (self::$pdo === null) {
            $c = $GLOBALS['CFG']['db'];
            $dsn = "mysql:host={$c['host']};dbname={$c['name']};charset={$c['charset']}";
            self::$pdo = new PDO($dsn, $c['user'], $c['pass'], [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ]);
            self::$pdo->exec("SET SESSION sql_mode='STRICT_TRANS_TABLES,ERROR_FOR_DIVISION_BY_ZERO,NO_ZERO_DATE,NO_ZERO_IN_DATE,NO_ENGINE_SUBSTITUTION'");
            if (!empty($_SESSION['user']['username'])) {
                self::setAppUser($_SESSION['user']['username']);
            }
        }
        return self::$pdo;
    }

    public static function setAppUser(string $username): void
    {
        $st = self::pdo()->prepare('SET @app_usuario = ?');
        $st->execute([$username]);
    }

    /** SELECT que devuelve todas las filas. */
    public static function all(string $sql, array $params = []): array
    {
        $st = self::pdo()->prepare($sql);
        $st->execute($params);
        return $st->fetchAll();
    }

    /** SELECT que devuelve una fila (o null). */
    public static function one(string $sql, array $params = []): ?array
    {
        $st = self::pdo()->prepare($sql);
        $st->execute($params);
        $r = $st->fetch();
        return $r === false ? null : $r;
    }

    /** SELECT que devuelve un solo valor. */
    public static function value(string $sql, array $params = [])
    {
        $st = self::pdo()->prepare($sql);
        $st->execute($params);
        return $st->fetchColumn();
    }

    /** INSERT / UPDATE / DELETE. Devuelve filas afectadas. */
    public static function exec(string $sql, array $params = []): int
    {
        $st = self::pdo()->prepare($sql);
        $st->execute($params);
        return $st->rowCount();
    }
}
