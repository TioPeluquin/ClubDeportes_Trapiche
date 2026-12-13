<?php
/**
 * Traduce los errores de la base de datos a mensajes entendibles.
 * Las reglas viven en la base (Fase 1); aquí solo se muestran con buen texto.
 */
declare(strict_types=1);

final class DbError
{
    private const CHECKS = [
        'ck_jug_altura'   => 'La altura debe estar entre 1.00 y 2.50 m.',
        'ck_jug_peso'     => 'El peso debe estar entre 30 y 200 kg.',
        'ck_jug_posicion' => 'La posición debe ser Arquero, Defensa, Mediocampista o Delantero.',
        'ck_jug_contrato' => 'El tipo de contrato debe ser Pagado, No pagado o Invitado.',
        'ck_jug_tel'      => 'El teléfono no es válido (solo números, con + opcional, entre 8 y 14 dígitos).',
        'ck_jug_rut'      => 'El RUT no tiene un formato válido.',
        'ck_usr_hash'     => 'La clave debe guardarse cifrada.',
    ];

    private const UNICOS = [
        'PRIMARY' => 'Ya existe un registro con esa clave (por ejemplo, ese RUT).',
    ];

    public static function mensaje(PDOException $e): string
    {
        $info   = $e->errorInfo ?? [];
        $sqlst  = $info[0] ?? '';
        $codigo = (int)($info[1] ?? 0);
        $texto  = (string)($info[2] ?? $e->getMessage());

        if ($sqlst === '45000') {                 // regla de negocio (trigger)
            return $texto;
        }
        if ($codigo === 4025 || $codigo === 4022) { // CHECK
            if (preg_match('/`(ck_[a-z0-9_]+)`/i', $texto, $m) && isset(self::CHECKS[$m[1]])) {
                return self::CHECKS[$m[1]];
            }
            return 'Un dato no cumple las reglas de la base de datos.';
        }
        if ($codigo === 1062) {                   // duplicado
            if (preg_match("/for key '([^']+)'/", $texto, $m) && isset(self::UNICOS[$m[1]])) {
                return self::UNICOS[$m[1]];
            }
            return 'Ya existe un registro con ese valor.';
        }
        if ($codigo === 1451) {                   // FK: tiene hijos
            return 'No se puede eliminar: el registro está siendo usado por otros datos (asistencias, pagos, ventas…).';
        }
        if ($codigo === 1452) {                   // FK: padre inexistente
            return 'Se hace referencia a un registro que no existe.';
        }
        error_log('[CD Trapiche] ' . $e->getMessage());
        return cfg('app', 'debug') ? $texto : 'Ocurrió un error en la base de datos. Revisa los datos e inténtalo de nuevo.';
    }
}
