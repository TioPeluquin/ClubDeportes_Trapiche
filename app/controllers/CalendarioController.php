<?php
declare(strict_types=1);

final class CalendarioController extends CrudController
{
    protected string $modulo = 'calendario';
    private const TIPOS = ['Partido' => 'Partido', 'Venta' => 'Venta', 'Rifa' => 'Rifa'];
    private const SQL_ASOC = 'SELECT id_asociacion AS id, siglas AS etiqueta FROM asociacion_deportiva ORDER BY siglas';

    protected function definicion(): array
    {
        return [
            'tabla' => 'calendario_actividades', 'pk' => 'id_actividad',
            'base' => "SELECT c.*, a.siglas AS asociacion,
                              CONCAT(DATE_FORMAT(c.fecha, '%d-%m-%Y'), ' · ', c.tipo_actividad, ' · ', a.siglas) AS descripcion
                         FROM calendario_actividades c JOIN asociacion_deportiva a ON a.id_asociacion = c.id_asociacion",
            'singular' => 'actividad', 'plural' => 'Calendario de actividades', 'genero' => 'a',
            'orden' => 'fecha DESC, id_actividad DESC',
            'buscar' => ['descripcion'],
            'filtros' => [
                'tipo_actividad' => ['label' => 'Tipos', 'opciones' => self::TIPOS],
                'id_asociacion'  => ['label' => 'Asociaciones', 'sql' => self::SQL_ASOC, 'opciones' => []],
            ],
            'titulo' => 'fecha', 'badge' => 'tipo_actividad', 'etiqueta' => 'descripcion',
            'columnas' => [['fecha', 'Fecha', 'fecha'], ['tipo_actividad', 'Tipo'], ['asociacion', 'Asociación']],
            'campos' => [
                'fecha'          => ['label' => 'Fecha', 'tipo' => 'fecha', 'min' => '2020-01-01', 'max' => '2100-12-31'],
                'tipo_actividad' => ['label' => 'Tipo de actividad', 'tipo' => 'select', 'opciones' => self::TIPOS],
                'id_asociacion'  => ['label' => 'Asociación', 'tipo' => 'select', 'sql' => self::SQL_ASOC, 'opciones' => [], 'col' => 12],
            ],
        ];
    }
}
