<?php
/**
 * Validador genérico: lee la definición de campos de un módulo (ver CrudController)
 * y devuelve datos limpios + errores por campo. Replica las reglas de la base de datos
 * (CHECK y triggers de la Fase 1) para mostrar mensajes claros antes de llegar a ella.
 */
declare(strict_types=1);

final class CrudValidator
{
    /** @return array{0: array, 1: array} [datos limpios, errores por campo] */
    public static function validar(array $campos, array $in, bool $esEdicion): array
    {
        $datos = []; $err = [];
        foreach ($campos as $k => $c) {
            if (!empty($c['solo_crear']) && $esEdicion) { continue; }   // la clave no se edita
            if ($c['tipo'] === 'imagen') { continue; }                   // se procesa aparte (Upload)
            $label = $c['label'];
            $raw = $in[$k] ?? '';
            $v = is_string($raw) ? trim($raw) : '';
            $opcional = !empty($c['opcional']);

            if ($v === '' && $c['tipo'] !== 'bool') {
                if ($opcional) { $datos[$k] = null; continue; }
                $err[$k] = "Ingresa $label."; $datos[$k] = ''; continue;
            }

            switch ($c['tipo']) {
                case 'rut':
                    $v = Rut::limpiar($v);
                    if (!Rut::valido($v)) { $err[$k] = 'RUT inválido. Formato 12345678-5 con dígito verificador correcto.'; }
                    break;

                case 'texto':
                    if (!empty($c['mayus'])) { $v = mb_strtoupper($v); }
                    $len = mb_strlen($v);
                    $min = $c['min'] ?? 1; $max = $c['max'] ?? 255;
                    if ($len < $min || $len > $max) { $err[$k] = "$label debe tener entre $min y $max caracteres."; }
                    break;

                case 'email':
                    $v = mb_strtolower($v);
                    if (!preg_match('/^[^@\s]+@[^@\s]+\.[^@\s]+$/', $v) || mb_strlen($v) > ($c['max'] ?? 50)) {
                        $err[$k] = 'Ingresa un correo válido (nombre@dominio.cl).';
                    }
                    break;

                case 'telefono':
                    $v = str_replace([' ', '-'], '', $v);
                    if (!preg_match('/^\+?[0-9]{8,14}$/', $v)) { $err[$k] = 'Teléfono inválido (8 a 14 dígitos, con + opcional).'; }
                    break;

                case 'fecha':
                    $f = DateTime::createFromFormat('Y-m-d', $v);
                    if (!$f || $f->format('Y-m-d') !== $v) { $err[$k] = 'Ingresa una fecha válida.'; break; }
                    $min = $c['min'] ?? '1950-01-01';
                    $max = ($c['max'] ?? 'hoy') === 'hoy' ? date('Y-m-d') : ($c['max'] ?? '2100-12-31');
                    if ($v < $min || $v > $max) {
                        $err[$k] = 'La fecha debe estar entre ' . fdate($min) . ' y ' . fdate($max) . '.';
                    } elseif (!empty($c['edad_min']) && (int)$f->diff(new DateTime('today'))->y < (int)$c['edad_min']) {
                        $err[$k] = 'Debe ser mayor de ' . $c['edad_min'] . ' años.';
                    }
                    break;

                case 'entero':
                    if (!preg_match('/^-?\d+$/', $v)) { $err[$k] = "$label debe ser un número entero."; break; }
                    $n = (int)$v; $min = $c['min'] ?? 0; $max = $c['max'] ?? 2147483647;
                    if ($n < $min || $n > $max) { $err[$k] = "$label debe estar entre $min y $max."; }
                    $v = (string)$n;
                    break;

                case 'select':
                    if (!array_key_exists($v, $c['opciones'] ?? [])) { $err[$k] = "Elige una opción válida para $label."; }
                    break;

                case 'bool':
                    $v = ($raw === '1' || $raw === 1) ? '1' : '0';
                    break;
            }
            $datos[$k] = $v;
        }
        return [$datos, $err];
    }
}
