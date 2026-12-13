<?php
/**
 * Valida el formulario de jugadores ANTES de llegar a la base, para mostrar
 * un error claro en cada campo. La base de datos vuelve a validar todo
 * (CHECK + triggers de la Fase 1), así que esta es la primera defensa, no la única.
 */
declare(strict_types=1);

final class JugadorValidator
{
    public const POSICIONES = ['Arquero', 'Defensa', 'Mediocampista', 'Delantero'];
    public const CONTRATOS  = ['Pagado', 'No pagado', 'Invitado'];

    /** @return array{0: array, 1: array} [datos limpios, errores por campo] */
    public static function validar(array $in, bool $esEdicion): array
    {
        $d = [
            'rut_jugador'      => Rut::limpiar((string)($in['rut_jugador'] ?? '')),
            'nombre_jugador'   => trim((string)($in['nombre_jugador'] ?? '')),
            'fecha_nacimiento' => trim((string)($in['fecha_nacimiento'] ?? '')),
            'contrato'         => (string)($in['contrato'] ?? ''),
            'posicion'         => (string)($in['posicion'] ?? ''),
            'localidad'        => trim((string)($in['localidad'] ?? '')),
            'altura'           => str_replace(',', '.', trim((string)($in['altura'] ?? ''))),
            'peso'             => str_replace(',', '.', trim((string)($in['peso'] ?? ''))),
            'n_telefono'       => str_replace([' ', '-'], '', trim((string)($in['n_telefono'] ?? ''))),
        ];
        $e = [];

        if (!Rut::valido($d['rut_jugador'])) {
            $e['rut_jugador'] = 'RUT inválido. Formato 12345678-5 con dígito verificador correcto.';
        }
        $len = mb_strlen($d['nombre_jugador']);
        if ($len < 3 || $len > 50) { $e['nombre_jugador'] = 'El nombre debe tener entre 3 y 50 caracteres.'; }

        $f = DateTime::createFromFormat('Y-m-d', $d['fecha_nacimiento']);
        if (!$f || $f->format('Y-m-d') !== $d['fecha_nacimiento']) {
            $e['fecha_nacimiento'] = 'Ingresa una fecha válida.';
        } elseif ($d['fecha_nacimiento'] < '1950-01-01' || $d['fecha_nacimiento'] > date('Y-m-d')) {
            $e['fecha_nacimiento'] = 'La fecha debe estar entre 1950 y hoy.';
        }

        if (!in_array($d['posicion'], self::POSICIONES, true)) { $e['posicion'] = 'Elige una posición de la lista.'; }
        if (!in_array($d['contrato'], self::CONTRATOS, true))  { $e['contrato'] = 'Elige un tipo de contrato.'; }

        $ll = mb_strlen($d['localidad']);
        if ($ll < 2 || $ll > 40) { $e['localidad'] = 'La localidad debe tener entre 2 y 40 caracteres.'; }

        if (!is_numeric($d['altura']) || (float)$d['altura'] < 1.0 || (float)$d['altura'] > 2.5) {
            $e['altura'] = 'La altura debe estar entre 1.00 y 2.50 m.';
        }
        if (!is_numeric($d['peso']) || (float)$d['peso'] < 30 || (float)$d['peso'] > 200) {
            $e['peso'] = 'El peso debe estar entre 30 y 200 kg.';
        }
        if (!preg_match('/^\+?[0-9]{8,14}$/', $d['n_telefono'])) {
            $e['n_telefono'] = 'Teléfono inválido (8 a 14 dígitos, con + opcional).';
        }
        return [$d, $e];
    }
}
