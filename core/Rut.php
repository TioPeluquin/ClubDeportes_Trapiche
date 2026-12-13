<?php
/** Utilidades para RUT chileno (mismo algoritmo que la función fn_rut_valido de la base). */
declare(strict_types=1);

final class Rut
{
    /** Quita puntos y espacios y pone la K en mayúscula: "12.345.678-5" -> "12345678-5". */
    public static function limpiar(string $rut): string
    {
        return strtoupper(str_replace(['.', ' '], '', trim($rut)));
    }

    public static function valido(string $rut): bool
    {
        if (!preg_match('/^\d{7,8}-[\dK]$/', $rut)) { return false; }
        [$num, $dv] = explode('-', $rut);
        $suma = 0; $mult = 2;
        for ($i = strlen($num) - 1; $i >= 0; $i--) {
            $suma += (int)$num[$i] * $mult;
            $mult = $mult === 7 ? 2 : $mult + 1;
        }
        $r = 11 - ($suma % 11);
        $esperado = $r === 11 ? '0' : ($r === 10 ? 'K' : (string)$r);
        return $dv === $esperado;
    }
}
