<?php

namespace Database\Seeders;

use App\Models\Categoria;
use Illuminate\Database\Seeder;

class CategoriaSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['Laptops', 'Impresoras', 'Monitores', 'Periféricos', 'Almacenamiento', 'Componentes', 'Redes', 'Energía'] as $nombre) {
            Categoria::create(['nombre' => $nombre]);
        }
    }
}
