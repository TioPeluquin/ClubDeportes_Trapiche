<?php
declare(strict_types=1);

final class DonacionesController extends CrudController
{
    protected string $modulo = 'donaciones';
    private const SQL_SIMP = "SELECT id_simpatizante AS id, CONCAT(nombre_simpatizante, ' ', apellido_simpatizante) AS etiqueta FROM simpatizantes ORDER BY etiqueta";
    private const SQL_ACT  = "SELECT c.id_actividad AS id, CONCAT(DATE_FORMAT(c.fecha, '%d-%m-%Y'), ' · ', c.tipo_actividad, ' · ', a.siglas) AS etiqueta
                                FROM calendario_actividades c JOIN asociacion_deportiva a ON a.id_asociacion = c.id_asociacion ORDER BY c.fecha DESC";

    protected function definicion(): array
    {
        return [
            'tabla' => 'donaciones', 'pk' => 'id_donacion',
            'base' => "SELECT d.*, CONCAT(s.nombre_simpatizante, ' ', s.apellido_simpatizante) AS simpatizante,
                              CONCAT('Donación #', d.id_donacion, ' de ', s.nombre_simpatizante) AS descripcion
                         FROM donaciones d JOIN simpatizantes s ON s.id_simpatizante = d.id_simpatizante",
            'singular' => 'donación', 'plural' => 'Donaciones', 'genero' => 'a',
            'orden' => 'fecha DESC, id_donacion DESC',
            'buscar' => ['simpatizante'],
            'filtros' => ['id_simpatizante' => ['label' => 'Simpatizantes', 'sql' => self::SQL_SIMP, 'opciones' => []]],
            'titulo' => 'simpatizante', 'etiqueta' => 'descripcion',
            'columnas' => [['simpatizante', 'Simpatizante'], ['monto', 'Monto', 'clp'], ['fecha', 'Fecha', 'fecha']],
            'campos' => [
                'id_simpatizante' => ['label' => 'Simpatizante', 'tipo' => 'select', 'sql' => self::SQL_SIMP, 'opciones' => [], 'col' => 12],
                'monto'           => ['label' => 'Monto (CLP)', 'tipo' => 'entero', 'min' => 1, 'max' => 50000000],
                'fecha'           => ['label' => 'Fecha', 'tipo' => 'fecha', 'min' => '2020-01-01'],
                'id_actividad'    => ['label' => 'Actividad (opcional)', 'tipo' => 'select', 'sql' => self::SQL_ACT, 'opciones' => [], 'opcional' => true, 'col' => 12,
                                      'ayuda' => 'Si la donación se recibió en una actividad del calendario.'],
            ],
        ];
    }
}
