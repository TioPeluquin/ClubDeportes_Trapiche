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
        'ck_cli_rut' => 'El RUT del cliente no tiene un formato válido.',
        'ck_cli_tel' => 'El teléfono no es válido (8 a 14 dígitos, con + opcional).',
        'ck_trab_rut' => 'El RUT del trabajador no tiene un formato válido.',
        'ck_trab_contrato' => 'El contrato debe ser Indefinido, Plazo fijo u Honorarios.',
        'ck_trab_correo' => 'El correo del trabajador no es válido.',
        'ck_aso_correo' => 'El correo de la asociación no es válido.',
        'ck_aso_tel' => 'El teléfono no es válido (8 a 14 dígitos, con + opcional).',
        'ck_aso_malla' => 'El estado de la malla debe ser Sí o No.',
        'ck_cal_tipo' => 'El tipo de actividad debe ser Partido, Venta o Rifa.',
        'ck_dir_rut' => 'El RUT del integrante no tiene un formato válido.',
        'ck_dir_cargo' => 'El cargo debe ser Presidente, Vicepresidente, Tesorero, Secretaria o Director.',
        'ck_dir_estado' => 'El estado debe ser Activo o Inactivo.',
        'ck_dir_correo' => 'El correo del integrante no es válido.',
        'ck_simp_correo' => 'El correo del simpatizante no es válido.',
        'ck_simp_tel' => 'El teléfono no es válido (8 a 14 dígitos, con + opcional).',
        'ck_pago_monto' => 'El monto del pago debe ser mayor que cero.',
        'ck_pago_benef' => 'El pago debe ser para un jugador o un trabajador, no ambos.',
        'ck_prod_stock' => 'El stock no puede ser negativo.',
        'ck_prod_precio' => 'El precio debe ser mayor que cero.',
    ];

    private const UNICOS = [
        'PRIMARY' => 'Ya existe un registro con esa clave (por ejemplo, ese RUT).',
        'uq_trabajadores_correo' => 'Ya existe un trabajador con ese correo.',
        'uq_directiva_correo' => 'Ya existe un integrante de la directiva con ese correo.',
        'uq_asociacion_correo' => 'Ya existe una asociación con ese correo.',
        'uq_asociacion_siglas' => 'Ya existe una asociación con esas siglas.',
        'uq_simpatizantes_correo' => 'Ya existe un simpatizante con ese correo.',
        'uq_productos_nombre' => 'Ya existe un producto con ese nombre.',
        'uq_calendario_actividad' => 'Esa actividad ya está registrada para esa fecha y asociación.',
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
