<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cliente extends Model
{
  protected $table = 'clientes';
  protected $primaryKey = 'id';
  protected $fillable = ['id','nombre','apellido_paterno','apellido_materno','email','telefono','direccion'];

  // Un cliente tiene muchas ventas
  public function ventas(){
    return $this->hasMany(Venta::class);
  }

  // Tiene muchas reparaciones
  public function reparaciones(){
    return $this->hasMany(Reparacion::class);
  }
}
