<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Producto;
use App\Models\Categoria;

class ProductoSeeder extends Seeder
{
    public function run(): void
    {
        $productos = [
            [
                'categoria' => 'Procesadores',
                'nombre' => 'AMD Ryzen 7 9800X3D',
                'marca' => 'AMD',
                'descripcion' => 'Procesador de alto rendimiento para gaming.',
                'precio' => 479.99,
                'stock' => 12,
                'imagen' => 'ryzen-7-9800x3d.webp'
            ],
            [
                'categoria' => 'Procesadores',
                'nombre' => 'Intel Core i5-14600K',
                'marca' => 'Intel',
                'descripcion' => 'Procesador para gaming y productividad.',
                'precio' => 259.99,
                'stock' => 18,
                'imagen' => 'intel-i5-14600k.webp'
            ],
            [
                'categoria' => 'Tarjetas gráficas',
                'nombre' => 'NVIDIA GeForce RTX 5070',
                'marca' => 'NVIDIA',
                'descripcion' => 'Tarjeta gráfica de alto rendimiento.',
                'precio' => 649.99,
                'stock' => 8,
                'imagen' => 'rtx-5070.webp'
            ],
            [
                'categoria' => 'Tarjetas gráficas',
                'nombre' => 'AMD Radeon RX 9070 XT',
                'marca' => 'AMD',
                'descripcion' => 'Tarjeta gráfica orientada a gaming.',
                'precio' => 699.99,
                'stock' => 6,
                'imagen' => 'rx-9070-xt.webp'
            ],
            [
                'categoria' => 'Placas base',
                'nombre' => 'ASUS TUF Gaming B650-PLUS',
                'marca' => 'ASUS',
                'descripcion' => 'Placa base para procesadores AMD AM5.',
                'precio' => 199.99,
                'stock' => 15,
                'imagen' => 'asus-b650-plus.webp'
            ],
            [
                'categoria' => 'Placas base',
                'nombre' => 'MSI MAG B760 Tomahawk WiFi',
                'marca' => 'MSI',
                'descripcion' => 'Placa base Intel con conectividad WiFi.',
                'precio' => 189.99,
                'stock' => 10,
                'imagen' => 'msi-b760-tomahawk.webp'
            ],
            [
                'categoria' => 'Memorias RAM',
                'nombre' => 'Corsair Vengeance DDR5 32GB',
                'marca' => 'Corsair',
                'descripcion' => 'Kit de memoria RAM DDR5 de 32 GB.',
                'precio' => 109.99,
                'stock' => 25,
                'imagen' => 'corsair-vengeance.webp'
            ],
            [
                'categoria' => 'Memorias RAM',
                'nombre' => 'Kingston Fury Beast DDR5 32GB',
                'marca' => 'Kingston',
                'descripcion' => 'Memoria DDR5 de alto rendimiento.',
                'precio' => 99.99,
                'stock' => 20,
                'imagen' => 'kingston-fury.webp'
            ],
            [
                'categoria' => 'Almacenamiento',
                'nombre' => 'Samsung 990 PRO 1TB',
                'marca' => 'Samsung',
                'descripcion' => 'Unidad SSD NVMe de 1 TB.',
                'precio' => 119.99,
                'stock' => 30,
                'imagen' => 'samsung-990-pro.webp'
            ],
            [
                'categoria' => 'Almacenamiento',
                'nombre' => 'WD Black SN850X 2TB',
                'marca' => 'Western Digital',
                'descripcion' => 'Unidad SSD NVMe de 2 TB.',
                'precio' => 159.99,
                'stock' => 14,
                'imagen' => 'wd-sn850x.webp'
            ],
            [
                'categoria' => 'Fuentes de alimentación',
                'nombre' => 'Corsair RM850x',
                'marca' => 'Corsair',
                'descripcion' => 'Fuente de alimentación de 850 W.',
                'precio' => 139.99,
                'stock' => 12,
                'imagen' => 'corsair-rm850x.webp'
            ],
            [
                'categoria' => 'Fuentes de alimentación',
                'nombre' => 'Seasonic Focus GX-750',
                'marca' => 'Seasonic',
                'descripcion' => 'Fuente de alimentación de 750 W.',
                'precio' => 119.99,
                'stock' => 10,
                'imagen' => 'seasonic-gx750.webp'
            ],
            [
                'categoria' => 'Periféricos',
                'nombre' => 'Logitech G502 HERO',
                'marca' => 'Logitech',
                'descripcion' => 'Ratón gaming de alta precisión.',
                'precio' => 49.99,
                'stock' => 35,
                'imagen' => 'logitech-g502.webp'
            ],
            [
                'categoria' => 'Periféricos',
                'nombre' => 'Razer BlackWidow V4',
                'marca' => 'Razer',
                'descripcion' => 'Teclado mecánico gaming.',
                'precio' => 169.99,
                'stock' => 0,
                'imagen' => 'razer-blackwidow.webp'
            ]
        ];

        foreach ($productos as $producto) {

            $categoria = Categoria::where(
                'nombre',
                $producto['categoria']
            )->firstOrFail();

            Producto::firstOrCreate(
                ['nombre' => $producto['nombre']],
                [
                    'categoria_id' => $categoria->id,
                    'marca' => $producto['marca'],
                    'descripcion' => $producto['descripcion'],
                    'precio' => $producto['precio'],
                    'stock' => $producto['stock'],
                    'imagen' => $producto['imagen']
                ]
            );
        }
    }
}
