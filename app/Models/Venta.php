<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Venta extends Model
{
  protected $table = 'ventas';
  protected $primaryKey = 'id';
  protected $fillable = ['id','folio','cliente_id','empleado_id','descripcion'];

  // La venta es de un cliente
  public function cliente(){
    return $this->belongsTo(Cliente::class);
  }

  // La venta la atiende un empleado
  public function empleado(){
    return $this->belongsTo(Empleado::class);
  }

  // Productos que lleva la venta
  public function detalles(){
    return $this->hasMany(DetalleVenta::class);
  }

  // El total no se guarda en la BD, se calcula: suma de cantidad x precio_unitario
  public function total(){
    $total = 0;
    foreach ($this->detalles as $detalle) {
      $total = $total + ($detalle->cantidad * $detalle->precio_unitario);
    }
    return $total;
  }
}
