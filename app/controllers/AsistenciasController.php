<?php
/** Asistencia de trabajadores a actividades del calendario (la fecha y el tipo los copia un trigger). */
declare(strict_types=1);

final class AsistenciasController extends CrudController
{
    protected string $modulo = 'asistencias';
    private const SQL_ACT  = "SELECT c.id_actividad AS id, CONCAT(DATE_FORMAT(c.fecha, '%d-%m-%Y'), ' · ', c.tipo_actividad, ' · ', a.siglas) AS etiqueta
                                FROM calendario_actividades c JOIN asociacion_deportiva a ON a.id_asociacion = c.id_asociacion ORDER BY c.fecha DESC";
    private const SQL_TRAB = 'SELECT rut_trabajador AS id, nombre_trabajador AS etiqueta FROM trabajadores ORDER BY nombre_trabajador';

    protected function definicion(): array
    {
        return [
            'tabla' => 'asistencia_trabajadores', 'pk' => 'id_trabajador_asist',
            'base' => "SELECT s.*, t.nombre_trabajador AS trabajador, CONCAT(t.nombre_trabajador, ' el ', DATE_FORMAT(s.fecha, '%d-%m-%Y')) AS descripcion
                         FROM asistencia_trabajadores s JOIN trabajadores t ON t.rut_trabajador = s.rut_trabajador",
            'singular' => 'asistencia', 'plural' => 'Asistencia de trabajadores', 'genero' => 'a',
            'orden' => 'fecha DESC, id_trabajador_asist DESC',
            'buscar' => ['trabajador'],
            'filtros' => ['tipo_actividad' => ['label' => 'Tipos', 'opciones' => ['Partido' => 'Partido', 'Venta' => 'Venta', 'Rifa' => 'Rifa']]],
            'titulo' => 'trabajador', 'badge' => 'tipo_actividad', 'etiqueta' => 'descripcion',
            'columnas' => [['trabajador', 'Trabajador'], ['fecha', 'Fecha', 'fecha'], ['tipo_actividad', 'Actividad']],
            'campos' => [
                'rut_trabajador' => ['label' => 'Trabajador', 'tipo' => 'select', 'sql' => self::SQL_TRAB, 'opciones' => [], 'col' => 12],
                'id_actividad'   => ['label' => 'Actividad del calendario', 'tipo' => 'select', 'sql' => self::SQL_ACT, 'opciones' => [], 'col' => 12,
                                     'ayuda' => 'Para poder vender, el vendedor debe tener asistencia en una actividad de tipo «Venta» ese día.'],
            ],
        ];
    }
}
