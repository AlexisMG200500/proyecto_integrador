<?php

namespace Database\Seeders;

use App\Models\Cliente;
use App\Models\Empleado;
use App\Models\Producto;
use App\Models\Venta;
use Illuminate\Database\Seeder;

class VentaSeeder extends Seeder
{
    /**
     * Crea 100 ventas usando clientes, empleados y productos que ya existen.
     */
    public function run(): void
    {
        $clientes = Cliente::orderBy('id')->get();
        $empleados = Empleado::orderBy('id')->get();
        $productos = Producto::orderBy('id')->get();

        for ($i = 1; $i <= 100; $i++) {
            $venta = Venta::create([
                'folio' => 'V-'.str_pad($i, 4, '0', STR_PAD_LEFT),
                'cliente_id' => $clientes[($i * 3) % $clientes->count()]->id,
                'empleado_id' => $empleados[$i % 10]->id, // solo 10 empleados venden
                'descripcion' => 'Venta de mostrador',
            ]);

            // Cada venta lleva de 1 a 3 productos distintos
            $numeroProductos = $i % 3 + 1;

            for ($j = 0; $j < $numeroProductos; $j++) {
                $producto = $productos[($i + $j * 7) % $productos->count()];

                $venta->detalles()->create([
                    'producto_id' => $producto->id,
                    'cantidad' => ($i + $j) % 4 + 1,
                    'precio_unitario' => $producto->precio,
                ]);
            }
        }
    }
}
