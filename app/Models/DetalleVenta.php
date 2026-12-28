<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetalleVenta extends Model
{
  protected $table = 'detalle_ventas';
  protected $primaryKey = 'id';
  protected $fillable = ['id','venta_id','producto_id','cantidad','precio_unitario'];

  // El detalle pertenece a una venta
  public function venta(){
    return $this->belongsTo(Venta::class);
  }

  // El detalle es de un producto
  public function producto(){
    return $this->belongsTo(Producto::class);
  }
}
