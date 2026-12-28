<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Empleado extends Model
{
  protected $table = 'empleados';
  protected $primaryKey = 'id';
  protected $fillable = ['id','usuario_id','nombre','apellido_paterno','apellido_materno','telefono','direccion'];

  // Cuenta con la que entra el empleado
  public function usuario(){
    return $this->belongsTo(Usuario::class);
  }

  // Un empleado atiende muchas ventas
  public function ventas(){
    return $this->hasMany(Venta::class);
  }

  // Tiene muchas reparaciones
  public function reparaciones(){
    return $this->hasMany(Reparacion::class);
  }
}
