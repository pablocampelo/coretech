<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Categoria;

class CategoriaSeeder extends Seeder
{
    public function run(): void
    {
        $categorias = [
            [
                'nombre' => 'Procesadores',
                'descripcion' => 'Procesadores Intel y AMD.'
            ],
            [
                'nombre' => 'Tarjetas gráficas',
                'descripcion' => 'GPU y componentes gráficos.'
            ],
            [
                'nombre' => 'Placas base',
                'descripcion' => 'Placas base para diferentes plataformas.'
            ],
            [
                'nombre' => 'Memorias RAM',
                'descripcion' => 'Módulos de memoria DDR4 y DDR5.'
            ],
            [
                'nombre' => 'Almacenamiento',
                'descripcion' => 'Unidades SSD y discos duros.'
            ],
            [
                'nombre' => 'Fuentes de alimentación',
                'descripcion' => 'Fuentes de alimentación para PC.'
            ],
            [
                'nombre' => 'Periféricos',
                'descripcion' => 'Teclados, ratones y accesorios.'
            ]
        ];

        foreach ($categorias as $categoria) {
            Categoria::firstOrCreate(
                ['nombre' => $categoria['nombre']],
                ['descripcion' => $categoria['descripcion']]
            );
        }
    }
}
