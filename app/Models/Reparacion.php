<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Reparacion extends Model
{
  // Pasos por los que va una reparación
  const ESTADOS = ['Recibido','En reparación','Terminado','Entregado'];

  protected $table = 'reparaciones';
  protected $primaryKey = 'id';
  protected $fillable = ['id','folio','cliente_id','empleado_id','equipo','serie','falla','estado','costo'];

  // El equipo es de un cliente
  public function cliente(){
    return $this->belongsTo(Cliente::class);
  }

  // Lo atiende un empleado
  public function empleado(){
    return $this->belongsTo(Empleado::class);
  }
}
