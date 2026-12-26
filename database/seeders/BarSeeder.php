<?php

namespace Database\Seeders;

use App\Models\Categoria;
use App\Models\Coctel;
use App\Models\Producto;
use Illuminate\Database\Seeder;

class BarSeeder extends Seeder
{
    public function run(): void
    {
        $categorias = [
            'Ginebras' => 'Ginebras para gin tonic y combinados',
            'Rones' => 'Rones blancos y añejos',
            'Vodkas' => null,
            'Whiskies' => 'Whisky escocés, bourbon y Tennessee',
            'Tequilas' => null,
            'Licores' => 'Licores y cremas',
            'Refrescos y tónicas' => 'Mezcladores: tónicas, colas, ginger beer, soda',
            'Cervezas' => 'Botellines y tercios',
            'Zumos y siropes' => 'Ingredientes para coctelería',
        ];

        foreach ($categorias as $nombre => $descripcion) {
            Categoria::create(['nombre' => $nombre, 'descripcion' => $descripcion]);
        }

        $idCategoria = Categoria::pluck('id', 'nombre');

        // [nombre, categoría, precio de compra, stock, stock mínimo]
        $productos = [
            ['Tanqueray London Dry', 'Ginebras', 18.50, 6, 3],
            ['Hendrick\'s', 'Ginebras', 29.90, 2, 2],
            ['Bombay Sapphire', 'Ginebras', 19.75, 5, 3],
            ['Puerto de Indias Fresa', 'Ginebras', 16.40, 4, 2],
            ['Seagram\'s', 'Ginebras', 15.20, 8, 4],
            ['Barceló Añejo', 'Rones', 14.90, 7, 3],
            ['Brugal Añejo', 'Rones', 15.50, 1, 3],
            ['Bacardí Carta Blanca', 'Rones', 13.80, 6, 3],
            ['Havana Club 7 años', 'Rones', 21.00, 3, 2],
            ['Absolut', 'Vodkas', 15.90, 5, 2],
            ['Smirnoff', 'Vodkas', 13.50, 4, 2],
            ['Grey Goose', 'Vodkas', 34.00, 1, 1],
            ['J&B', 'Whiskies', 14.20, 6, 3],
            ['Ballantine\'s', 'Whiskies', 14.60, 5, 3],
            ['Jack Daniel\'s', 'Whiskies', 22.90, 2, 2],
            ['José Cuervo Especial', 'Tequilas', 17.30, 3, 2],
            ['Cointreau', 'Licores', 19.90, 2, 1],
            ['Licor 43', 'Licores', 16.80, 3, 2],
            ['Baileys', 'Licores', 14.50, 0, 2],
            ['Jägermeister', 'Licores', 17.60, 4, 2],
            ['Tónica Schweppes', 'Refrescos y tónicas', 0.65, 96, 48],
            ['Tónica Fever-Tree', 'Refrescos y tónicas', 1.10, 40, 24],
            ['Coca-Cola', 'Refrescos y tónicas', 0.70, 72, 48],
            ['Coca-Cola Zero', 'Refrescos y tónicas', 0.70, 30, 24],
            ['Ginger beer', 'Refrescos y tónicas', 1.05, 12, 12],
            ['Agua con gas', 'Refrescos y tónicas', 0.45, 24, 12],
            ['Mahou 5 Estrellas (tercio)', 'Cervezas', 0.80, 120, 48],
            ['Estrella Galicia (tercio)', 'Cervezas', 0.85, 60, 48],
            ['Zumo de lima (1 L)', 'Zumos y siropes', 4.20, 6, 2],
            ['Zumo de naranja (1 L)', 'Zumos y siropes', 2.10, 4, 3],
            ['Sirope de azúcar (70 cl)', 'Zumos y siropes', 5.50, 3, 1],
        ];

        foreach ($productos as [$nombre, $categoria, $precio, $stock, $stockMinimo]) {
            Producto::create([
                'nombre' => $nombre,
                'categoria_id' => $idCategoria[$categoria],
                'precio' => $precio,
                'stock' => $stock,
                'stock_minimo' => $stockMinimo,
            ]);
        }

        $idProducto = Producto::pluck('id', 'nombre');

        // nombre => [precio de venta, [producto => ml]]
        $cocteles = [
            'Gin tonic' => [9.00, ['Tanqueray London Dry' => 50, 'Tónica Schweppes' => 200]],
            'Cuba libre' => [8.00, ['Barceló Añejo' => 50, 'Coca-Cola' => 200]],
            'Mojito' => [9.50, ['Bacardí Carta Blanca' => 50, 'Zumo de lima (1 L)' => 30, 'Sirope de azúcar (70 cl)' => 20, 'Agua con gas' => 60]],
            'Margarita' => [10.00, ['José Cuervo Especial' => 50, 'Cointreau' => 25, 'Zumo de lima (1 L)' => 25]],
            'Moscow mule' => [9.50, ['Absolut' => 50, 'Ginger beer' => 150, 'Zumo de lima (1 L)' => 10]],
            'Destornillador' => [8.00, ['Smirnoff' => 50, 'Zumo de naranja (1 L)' => 150]],
        ];

        foreach ($cocteles as $nombre => [$precio, $ingredientes]) {
            $coctel = Coctel::create(['nombre' => $nombre, 'precio' => $precio]);

            foreach ($ingredientes as $producto => $ml) {
                $coctel->productos()->attach($idProducto[$producto], ['cantidad_ml' => $ml]);
            }
        }
    }
}
