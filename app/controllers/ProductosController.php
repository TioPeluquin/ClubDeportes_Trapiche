<?php
declare(strict_types=1);

final class ProductosController extends CrudController
{
    protected string $modulo = 'productos';

    protected function definicion(): array
    {
        return [
            'tabla' => 'productos', 'pk' => 'id_producto',
            'singular' => 'producto', 'plural' => 'Productos', 'genero' => 'o',
            'orden' => 'nombre',
            'buscar' => ['nombre'],
            'titulo' => 'nombre',
            'columnas' => [['imagen', 'Foto', 'img'], ['nombre', 'Producto'], ['precio', 'Precio', 'clp'], ['stock', 'Stock', 'num']],
            'campos' => [
                'nombre' => ['label' => 'Nombre del producto', 'tipo' => 'texto', 'min' => 2, 'max' => 50, 'col' => 12],
                'precio' => ['label' => 'Precio (CLP)', 'tipo' => 'entero', 'min' => 1, 'max' => 10000000, 'ejemplo' => '1500'],
                'imagen' => ['label' => 'Foto del producto', 'tipo' => 'imagen', 'carpeta' => 'productos', 'opcional' => true, 'col' => 12,
                             'ayuda' => 'JPG, PNG o WEBP de hasta 2 MB. El archivo se guarda en uploads/ y en la base solo su ruta.'],
                'stock'  => ['label' => 'Stock (unidades)', 'tipo' => 'entero', 'min' => 0, 'max' => 1000000, 'defecto' => '0',
                             'ayuda' => 'Baja solo con cada venta y vuelve si se elimina la venta.'],
            ],
        ];
    }
}
