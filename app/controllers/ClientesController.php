<?php
declare(strict_types=1);

final class ClientesController extends CrudController
{
    protected string $modulo = 'clientes';

    protected function definicion(): array
    {
        return [
            'tabla' => 'clientes', 'pk' => 'rut_cliente', 'pk_rut' => true,
            'base' => "SELECT c.*, CONCAT(nombre_cliente, ' ', apellido_cliente) AS nombre_completo FROM clientes c",
            'singular' => 'cliente', 'plural' => 'Clientes', 'genero' => 'o',
            'orden' => 'nombre_completo',
            'buscar' => ['rut_cliente', 'nombre_completo', 'direccion', 'n_telefono'],
            'titulo' => 'nombre_completo',
            'columnas' => [
                ['rut_cliente', 'RUT'], ['nombre_completo', 'Nombre'], ['direccion', 'Dirección'],
                ['n_telefono', 'Teléfono'], ['cant_compras', 'Compras', 'num'],
            ],
            'campos' => [
                'rut_cliente'      => ['label' => 'RUT', 'tipo' => 'rut', 'solo_crear' => true, 'ejemplo' => '12345678-5'],
                'nombre_cliente'   => ['label' => 'Nombre', 'tipo' => 'texto', 'min' => 2, 'max' => 40],
                'apellido_cliente' => ['label' => 'Apellido', 'tipo' => 'texto', 'min' => 2, 'max' => 30],
                'n_telefono'       => ['label' => 'Teléfono', 'tipo' => 'telefono', 'ejemplo' => '+56912345678'],
                'direccion'        => ['label' => 'Dirección', 'tipo' => 'texto', 'max' => 50, 'opcional' => true, 'col' => 12],
            ],
        ];
    }
}
