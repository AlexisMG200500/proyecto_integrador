<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Productos que lleva cada venta (tabla intermedia entre ventas y productos).
     */
    public function up(): void
    {
        Schema::create('detalle_ventas', function (Blueprint $table) {
            $table->id();
            // Si se borra la venta, se borran sus detalles
            $table->foreignId('venta_id')->constrained('ventas')->cascadeOnDelete();
            $table->foreignId('producto_id')->constrained('productos')->restrictOnDelete();
            $table->unsignedInteger('cantidad');
            // Precio al momento de vender, aunque después cambie el del producto
            $table->decimal('precio_unitario', 10, 2);
            $table->timestamps();

            // Un producto aparece una sola vez por venta
            $table->unique(['venta_id', 'producto_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('detalle_ventas');
    }
};
