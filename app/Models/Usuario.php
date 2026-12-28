<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Usuario extends Model
{
  // El administrador además puede manejar las cuentas de usuario
  const ROLES = ['administrador','vendedor'];

  protected $table = 'usuarios';
  protected $primaryKey = 'id';
  protected $fillable = ['id','nombre','usuario','email','password','rol'];
  protected $hidden = ['password'];

  // Un usuario puede ser la cuenta de un empleado
  public function empleado(){
    return $this->hasOne(Empleado::class);
  }
}
