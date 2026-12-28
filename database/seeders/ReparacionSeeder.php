<?php

namespace Database\Seeders;

use App\Models\Cliente;
use App\Models\Empleado;
use App\Models\Reparacion;
use Illuminate\Database\Seeder;

class ReparacionSeeder extends Seeder
{
    /**
     * Crea 40 reparaciones usando clientes y empleados que ya existen.
     */
    public function run(): void
    {
        $clientes = Cliente::orderBy('id')->get();
        $empleados = Empleado::orderBy('id')->get();

        // [equipo, falla, costo]
        $casos = [
            ['Laptop HP Pavilion', 'No enciende', 1200],
            ['Laptop Dell Inspiron', 'Pantalla con líneas', 2500],
            ['Impresora Epson L3250', 'Atasco de papel', 350],
            ['Monitor Samsung 24 pulgadas', 'Sin señal', 600],
            ['Laptop Lenovo IdeaPad', 'Se sobrecalienta', 450],
            ['Laptop Acer Aspire', 'Batería no carga', 900],
            ['Computadora de escritorio', 'Pantallazo azul', 500],
        ];

        for ($i = 1; $i <= 40; $i++) {
            [$equipo, $falla, $costo] = $casos[$i % count($casos)];

            Reparacion::create([
                'folio' => 'R-'.str_pad($i, 4, '0', STR_PAD_LEFT),
                'cliente_id' => $clientes[($i * 7) % $clientes->count()]->id,
                'empleado_id' => $empleados[$i % 10]->id,
                'equipo' => $equipo,
                'serie' => 'SN-'.str_pad($i * 37, 6, '0', STR_PAD_LEFT),
                'falla' => $falla,
                'estado' => Reparacion::ESTADOS[$i % 4],
                'costo' => $costo,
            ]);
        }
    }
}
