<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Categoria;
use App\Models\Producto;

class CatalogoSeeder extends Seeder
{
    public function run(): void
    {
        $categorias = [
            'Motor' => 'Repuestos para el motor de la motocicleta.',
            'Frenos' => 'Componentes del sistema de frenado.',
            'Transmision' => 'Kit de arrastre y componentes de clutch.',
            'Lubricantes' => 'Aceites y refrigerantes.',
            'Accesorios' => 'Accesorios y elementos adicionales.',
        ];

        foreach ($categorias as $nombre => $descripcion) {
            Categoria::firstOrCreate(
                ['nombre' => $nombre],
                ['descripcion' => $descripcion, 'estado' => true]
            );
        }

        $productos = [
            [
                'referencia' => 'NS-001',
                'nombre' => 'Filtro de aceite NS 200',
                'categoria' => 'Motor',
                'marca' => 'Bajaj',
                'precio' => 18000,
                'stock' => 20,
            ],
            [
                'referencia' => 'NS-002',
                'nombre' => 'Filtro de aire NS 200',
                'categoria' => 'Motor',
                'marca' => 'Bajaj',
                'precio' => 35000,
                'stock' => 15,
            ],
            [
                'referencia' => 'NS-003',
                'nombre' => 'Bujia NS 200',
                'categoria' => 'Motor',
                'marca' => 'NGK',
                'precio' => 28000,
                'stock' => 20,
            ],
            [
                'referencia' => 'NS-004',
                'nombre' => 'Sensor de oxigeno NS 200',
                'categoria' => 'Motor',
                'marca' => 'Bajaj',
                'precio' => 130000,
                'stock' => 5,
            ],
            [
                'referencia' => 'NS-005',
                'nombre' => 'Pastillas de freno delanteras',
                'categoria' => 'Frenos',
                'marca' => 'Bajaj',
                'precio' => 45000,
                'stock' => 15,
            ],
            [
                'referencia' => 'NS-006',
                'nombre' => 'Pastillas de freno traseras',
                'categoria' => 'Frenos',
                'marca' => 'Bajaj',
                'precio' => 38000,
                'stock' => 15,
            ],
            [
                'referencia' => 'NS-007',
                'nombre' => 'Kit de arrastre NS 200',
                'categoria' => 'Transmision',
                'marca' => 'Racing',
                'precio' => 145000,
                'stock' => 10,
            ],
            [
                'referencia' => 'NS-008',
                'nombre' => 'Discos de clutch NS 200',
                'categoria' => 'Transmision',
                'marca' => 'Bajaj',
                'precio' => 110000,
                'stock' => 8,
            ],
            [
                'referencia' => 'NS-009',
                'nombre' => 'Guaya de clutch',
                'categoria' => 'Transmision',
                'marca' => 'Bajaj',
                'precio' => 25000,
                'stock' => 12,
            ],
            [
                'referencia' => 'NS-010',
                'nombre' => 'Manigueta de clutch',
                'categoria' => 'Transmision',
                'marca' => 'Bajaj',
                'precio' => 22000,
                'stock' => 10,
            ],
            [
                'referencia' => 'NS-011',
                'nombre' => 'Aceite Motul 7100 10W40',
                'categoria' => 'Lubricantes',
                'marca' => 'Motul',
                'precio' => 75000,
                'stock' => 20,
            ],
            [
                'referencia' => 'NS-012',
                'nombre' => 'Refrigerante para NS 200',
                'categoria' => 'Lubricantes',
                'marca' => 'Ipone',
                'precio' => 48000,
                'stock' => 12,
            ],
            [
                'referencia' => 'NS-013',
                'nombre' => 'Espejos deportivos',
                'categoria' => 'Accesorios',
                'marca' => 'Universal',
                'precio' => 55000,
                'stock' => 10,
            ],
            [
                'referencia' => 'NS-014',
                'nombre' => 'Direccionales LED',
                'categoria' => 'Accesorios',
                'marca' => 'Universal',
                'precio' => 40000,
                'stock' => 15,
            ],
            [
                'referencia' => 'NS-015',
                'nombre' => 'Protector de radiador',
                'categoria' => 'Accesorios',
                'marca' => 'Universal',
                'precio' => 65000,
                'stock' => 8,
            ],
        ];

        foreach ($productos as $producto) {
            $categoria = Categoria::where(
                'nombre',
                $producto['categoria']
            )->firstOrFail();

            Producto::updateOrCreate(
                ['referencia' => $producto['referencia']],
                [
                    'categoria_id' => $categoria->id,
                    'nombre' => $producto['nombre'],
                    'descripcion' => 'Repuesto para motocicleta NS 200.',
                    'marca' => $producto['marca'],
                    'modelo_compatible' => 'NS 200',
                    'precio' => $producto['precio'],
                    'stock' => $producto['stock'],
                    'estado' => true,
                ]
            );
        }
    }
}
