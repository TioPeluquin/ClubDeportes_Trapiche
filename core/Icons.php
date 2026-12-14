<?php
/** Íconos de contorno (estilo línea) en SVG inline; heredan el color del texto. */
final class Icons
{
    private const P = [
        'dashboard'    => '<path d="M3 11l9-8 9 8"/><path d="M5 10v10h14V10"/><path d="M10 20v-6h4v6"/>',
        'jugadores'    => '<circle cx="12" cy="12" r="9"/><path d="M12 8l3.5 2.5-1.3 4.1H9.8l-1.3-4.1z"/><path d="M12 3v5M15.5 10.5L20 9M14.2 14.6l2.8 3.8M9.8 14.6l-2.8 3.8M8.5 10.5L4 9"/>',
        'trabajadores' => '<path d="M5 15a7 7 0 0 1 14 0"/><path d="M3 15h18v3H3z"/><path d="M12 6v4M9 8h6"/>',
        'directiva'    => '<path d="M3 9l9-5 9 5"/><path d="M5 9v9M9.5 9v9M14.5 9v9M19 9v9"/><path d="M3 20h18"/>',
        'asociaciones' => '<path d="M3 12l5-4 4 2 4-2 5 4"/><path d="M8 8l-2 7 3 2 3-3M16 8l2 7-3 2-3-3"/>',
        'calendario'   => '<rect x="3.5" y="5" width="17" height="15" rx="2"/><path d="M8 3v4M16 3v4M3.5 10h17"/><path d="M8 14h2M14 14h2M8 17h2"/>',
        'planilla'     => '<rect x="4" y="3.5" width="16" height="17" rx="2"/><path d="M8 9l1.5 1.5L12 8M8 15l1.5 1.5L12 14M14.5 9.5H17M14.5 15.5H17"/>',
        'usuarios'     => '<circle cx="8.5" cy="14" r="4"/><path d="M11.5 11l8-8M16 6.5l2.5 2.5M14 8.5l2 2"/>',
        'asistencias'  => '<rect x="5" y="4" width="14" height="17" rx="2"/><path d="M9 4h6v3H9z"/><path d="M8.5 13l2 2 4-4"/>',
        'simpatizantes'=> '<path d="M12 20s-7-4.4-7-10a4 4 0 0 1 7-2.5A4 4 0 0 1 19 10c0 5.6-7 10-7 10z"/>',
        'clientes'     => '<circle cx="9" cy="8" r="3.2"/><path d="M3 20a6 6 0 0 1 12 0"/><circle cx="17" cy="9" r="2.4"/><path d="M17 14a5 5 0 0 1 4 5"/>',
        'productos'    => '<path d="M12 3l8 4v10l-8 4-8-4V7z"/><path d="M4 7l8 4 8-4M12 11v10"/>',
        'ventas'       => '<path d="M6 3h12v18l-3-2-3 2-3-2-3 2z"/><path d="M9 8h6M9 12h6"/>',
        'donaciones'   => '<rect x="3.5" y="9" width="17" height="4" rx="1"/><path d="M5 13v7h14v-7M12 9v11"/><path d="M12 9c-2-4-6-3-5 0M12 9c2-4 6-3 5 0"/>',
        'pagos'        => '<rect x="3" y="6" width="18" height="12" rx="2"/><circle cx="12" cy="12" r="2.6"/><path d="M6.5 9v.01M17.5 15v.01"/>',
        'tesoreria'    => '<ellipse cx="12" cy="6" rx="7" ry="3"/><path d="M5 6v6c0 1.7 3.1 3 7 3s7-1.3 7-3V6"/><path d="M5 12v6c0 1.7 3.1 3 7 3s7-1.3 7-3v-6"/>',
        'informes'     => '<path d="M4 4v16h16"/><path d="M8 16v-5M12.5 16V8M17 16v-3"/>',
        'auditoria'    => '<circle cx="11" cy="11" r="6.5"/><path d="M20 20l-4.3-4.3"/><path d="M8.5 11l1.8 1.8 3-3.3"/>',
    ];
    public static function svg(string $mod, int $size = 20): string
    {
        $p = self::P[$mod] ?? '<circle cx="12" cy="12" r="8"/>';
        return '<svg class="ico" width="' . $size . '" height="' . $size . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" '
             . 'stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">' . $p . '</svg>';
    }
}
