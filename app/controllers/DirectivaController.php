<?php
declare(strict_types=1);

final class DirectivaController extends CrudController
{
    protected string $modulo = 'directiva';
    private const CARGOS = ['Presidente' => 'Presidente', 'Vicepresidente' => 'Vicepresidente', 'Tesorero' => 'Tesorero', 'Secretaria' => 'Secretaria', 'Director' => 'Director'];
    private const ESTADO = ['1' => 'Activo', '0' => 'Inactivo'];

    protected function definicion(): array
    {
        return [
            'tabla' => 'directiva', 'pk' => 'rut_directiva', 'pk_rut' => true,
            'singular' => 'integrante', 'plural' => 'Directiva', 'genero' => 'o',
            'orden' => 'estado DESC, FIELD(cargo, "Presidente", "Vicepresidente", "Tesorero", "Secretaria", "Director"), nombre_directiva',
            'buscar' => ['rut_directiva', 'nombre_directiva', 'correo'],
            'filtros' => ['cargo' => ['label' => 'Cargos', 'opciones' => self::CARGOS], 'estado' => ['label' => 'Estado', 'opciones' => self::ESTADO]],
            'titulo' => 'nombre_directiva', 'badge' => 'cargo',
            'columnas' => [
                ['rut_directiva', 'RUT'], ['nombre_directiva', 'Nombre'], ['cargo', 'Cargo'],
                ['correo', 'Correo'], ['estado', 'Estado', 'mapa', 'mapa' => self::ESTADO],
            ],
            'campos' => [
                'rut_directiva'    => ['label' => 'RUT', 'tipo' => 'rut', 'solo_crear' => true, 'ejemplo' => '12345678-5'],
                'nombre_directiva' => ['label' => 'Nombre completo', 'tipo' => 'texto', 'min' => 3, 'max' => 50],
                'cargo'            => ['label' => 'Cargo', 'tipo' => 'select', 'opciones' => self::CARGOS,
                                       'ayuda' => 'Solo puede haber un integrante activo por cargo (excepto Director).'],
                'estado'           => ['label' => 'Estado', 'tipo' => 'select', 'opciones' => self::ESTADO, 'defecto' => '1',
                                       'ayuda' => 'Al desactivar a alguien, su usuario de acceso queda bloqueado.'],
                'correo'           => ['label' => 'Correo', 'tipo' => 'email', 'max' => 50, 'col' => 12],
            ],
        ];
    }
}
