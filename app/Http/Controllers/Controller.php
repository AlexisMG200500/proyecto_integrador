<?php

namespace App\Http\Controllers;

use App\Models\Usuario;

abstract class Controller
{
  // Revisa que la cuenta siga en la BD, por si la eliminaron con la sesión abierta
  protected function cuentaExiste(){
    return Usuario::where('id',session('sessionid'))->exists();
  }

  // Se consulta en la BD para que un cambio de rol aplique al momento
  protected function esAdmin(){
    return Usuario::where('id',session('sessionid'))->value('rol') === 'administrador';
  }
}
