<?php
declare(strict_types=1);

final class AsociacionesController extends CrudController
{
    protected string $modulo = 'asociaciones';
    private const MALLA = ['1' => 'Malla enviada', '0' => 'Malla pendiente'];

    protected function definicion(): array
    {
        return [
            'tabla' => 'asociacion_deportiva', 'pk' => 'id_asociacion',
            'singular' => 'asociación', 'plural' => 'Asociaciones', 'genero' => 'a',
            'orden' => 'siglas',
            'buscar' => ['siglas', 'correo', 'n_telefono'],
            'filtros' => ['malla_enviada' => ['label' => 'Malla', 'opciones' => self::MALLA]],
            'titulo' => 'siglas', 'badge' => 'malla_enviada',
            'columnas' => [
                ['siglas', 'Siglas'], ['correo', 'Correo'], ['n_telefono', 'Teléfono'],
                ['fecha_inicio', 'Inicio', 'fecha'], ['malla_enviada', 'Malla', 'mapa', 'mapa' => self::MALLA],
            ],
            'campos' => [
                'siglas'        => ['label' => 'Siglas', 'tipo' => 'texto', 'min' => 2, 'max' => 7, 'mayus' => true, 'ejemplo' => 'ANFA'],
                'correo'        => ['label' => 'Correo', 'tipo' => 'email', 'max' => 50],
                'n_telefono'    => ['label' => 'Teléfono', 'tipo' => 'telefono', 'ejemplo' => '+56222345678'],
                'fecha_inicio'  => ['label' => 'Fecha de inicio', 'tipo' => 'fecha', 'opcional' => true, 'max' => '2100-12-31'],
                'malla_enviada' => ['label' => '¿Malla enviada?', 'tipo' => 'bool', 'ayuda' => 'La malla de partidos que la asociación debe recibir.'],
            ],
        ];
    }
}
