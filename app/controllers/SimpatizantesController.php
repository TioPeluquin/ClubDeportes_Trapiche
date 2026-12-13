<?php
declare(strict_types=1);

final class SimpatizantesController extends CrudController
{
    protected string $modulo = 'simpatizantes';

    protected function definicion(): array
    {
        return [
            'tabla' => 'simpatizantes', 'pk' => 'id_simpatizante',
            'base' => "SELECT s.*, CONCAT(nombre_simpatizante, ' ', apellido_simpatizante) AS nombre_completo FROM simpatizantes s",
            'singular' => 'simpatizante', 'plural' => 'Simpatizantes', 'genero' => 'o',
            'orden' => 'nombre_completo',
            'buscar' => ['nombre_completo', 'correo', 'n_telefono'],
            'titulo' => 'nombre_completo',
            'columnas' => [
                ['nombre_completo', 'Nombre'], ['correo', 'Correo'], ['n_telefono', 'Teléfono'],
                ['fecha_creacion', 'Registrado', 'fecha'], ['cant_donaciones', 'Donaciones', 'num'],
            ],
            'campos' => [
                'nombre_simpatizante'   => ['label' => 'Nombre', 'tipo' => 'texto', 'min' => 2, 'max' => 40],
                'apellido_simpatizante' => ['label' => 'Apellido', 'tipo' => 'texto', 'min' => 2, 'max' => 30],
                'correo'                => ['label' => 'Correo', 'tipo' => 'email', 'max' => 50, 'opcional' => true],
                'n_telefono'            => ['label' => 'Teléfono', 'tipo' => 'telefono', 'ejemplo' => '+56912345678'],
            ],
        ];
    }
}
