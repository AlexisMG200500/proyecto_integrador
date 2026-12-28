<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Producto extends Model
{
  protected $table = 'productos';
  protected $primaryKey = 'id';
  protected $fillable = ['id','categoria_id','producto','serie','caracteristicas','cantidad','precio'];

  // Un producto aparece en muchos detalles de venta
  public function detalles(){
    return $this->hasMany(DetalleVenta::class);
  }

  // Un producto es de una categoría
  public function categoria(){
    return $this->belongsTo(Categoria::class);
  }
}
