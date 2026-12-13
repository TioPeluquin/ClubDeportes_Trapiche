<?php
declare(strict_types=1);

final class TrabajadoresController extends CrudController
{
    protected string $modulo = 'trabajadores';
    private const DEPTOS = ['Administración' => 'Administración', 'Ventas' => 'Ventas', 'Utilería' => 'Utilería', 'Kinesiología' => 'Kinesiología'];

    protected function definicion(): array
    {
        return [
            'tabla' => 'trabajadores', 'pk' => 'rut_trabajador', 'pk_rut' => true,
            'singular' => 'trabajador', 'plural' => 'Trabajadores', 'genero' => 'o',
            'orden' => 'nombre_trabajador',
            'buscar' => ['rut_trabajador', 'nombre_trabajador', 'correo'],
            'filtros' => ['departamento' => ['label' => 'Departamentos', 'opciones' => self::DEPTOS]],
            'titulo' => 'nombre_trabajador', 'badge' => 'departamento',
            'columnas' => [
                ['rut_trabajador', 'RUT'], ['nombre_trabajador', 'Nombre'], ['departamento', 'Departamento'],
                ['tipo_contrato', 'Contrato'], ['correo', 'Correo'], ['fecha_nacimiento', 'Nacimiento', 'fecha'],
            ],
            'campos' => [
                'rut_trabajador'    => ['label' => 'RUT', 'tipo' => 'rut', 'solo_crear' => true, 'ejemplo' => '12345678-5'],
                'nombre_trabajador' => ['label' => 'Nombre completo', 'tipo' => 'texto', 'min' => 3, 'max' => 50],
                'tipo_contrato'     => ['label' => 'Tipo de contrato', 'tipo' => 'select', 'opciones' => ['Indefinido' => 'Indefinido', 'Plazo fijo' => 'Plazo fijo', 'Honorarios' => 'Honorarios']],
                'departamento'      => ['label' => 'Departamento', 'tipo' => 'select', 'opciones' => self::DEPTOS],
                'correo'            => ['label' => 'Correo', 'tipo' => 'email', 'max' => 50, 'ejemplo' => 'nombre@cdtrapiche.cl'],
                'fecha_nacimiento'  => ['label' => 'Fecha de nacimiento', 'tipo' => 'fecha', 'edad_min' => 18],
            ],
        ];
    }
}
