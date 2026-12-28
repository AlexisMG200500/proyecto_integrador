<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cliente;
use App\Models\Empleado;
use App\Models\Reparacion;
use App\Exports\ReparacionesExport;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Maatwebsite\Excel\Excel;
use PDF;
use Session;

class ReparacionesController extends Controller
{
  private $excel;

  public function __construct(Excel $excel){
    $this->excel = $excel;
  }

  public function reparaciones(){
    $sessionid = session('sessionid');
    $sessionnombre = session('sessionnombre');
    if($sessionnombre<>"" && $sessionid<>"" && $this->cuentaExiste()){
      $reparaciones = Reparacion::with(['cliente','empleado'])->get();
      return view('reparaciones.reparaciones')->with('reparaciones',$reparaciones);
    }else{
      Session::flash('error','Debes iniciar sesión');
      return redirect()->route('login');
    }
  }

  public function alta_reparacion(){
    $sessionid = session('sessionid');
    $sessionnombre = session('sessionnombre');
    if($sessionnombre<>"" && $sessionid<>"" && $this->cuentaExiste()){
      // Si el usuario es un empleado, se elige solo en el formulario
      $empleado_actual = Empleado::where('usuario_id',$sessionid)->value('id');
      return view('reparaciones.nuevo',$this->listas())->with('empleado_actual',$empleado_actual);
    }else{
      Session::flash('error','Debes iniciar sesión');
      return redirect()->route('login');
    }
  }

  public function guardar_reparacion(Request $request){
    $sessionid = session('sessionid');
    $sessionnombre = session('sessionnombre');
    if($sessionnombre<>"" && $sessionid<>"" && $this->cuentaExiste()){
      $this->validarReparacion($request);

      // Desde aquí nada queda guardado hasta llegar a DB::commit()
      DB::beginTransaction();
      $reparacion = new Reparacion();
      $reparacion->folio = uniqid(); // temporal, porque el id se conoce hasta guardar
      $reparacion->cliente_id = $request->cliente_id;
      $reparacion->empleado_id = $request->empleado_id;
      $reparacion->equipo = $request->equipo;
      $reparacion->serie = $request->serie;
      $reparacion->falla = $request->falla;
      $reparacion->estado = $request->estado;
      $reparacion->costo = $request->costo;
      $reparacion->save();

      // Folio con el id de la reparación: 41 => R-0041
      $reparacion->folio = 'R-'.str_pad($reparacion->id, 4, '0', STR_PAD_LEFT);
      $reparacion->save();
      DB::commit();

      Session::flash('exito','Reparación guardada correctamente');
      return redirect()->route('reparaciones');
    }else{
      Session::flash('error','Debes iniciar sesión');
      return redirect()->route('login');
    }
  }

  public function detalle_reparacion($id){
    $sessionid = session('sessionid');
    $sessionnombre = session('sessionnombre');
    if($sessionnombre<>"" && $sessionid<>"" && $this->cuentaExiste()){
      $reparacion = Reparacion::findOrFail($id);
      return view('reparaciones.detalle')->with('reparacion',$reparacion);
    }else{
      Session::flash('error','Debes iniciar sesión');
      return redirect()->route('login');
    }
  }

  public function editar_reparacion($id){
    $sessionid = session('sessionid');
    $sessionnombre = session('sessionnombre');
    if($sessionnombre<>"" && $sessionid<>"" && $this->cuentaExiste()){
      $reparacion = Reparacion::findOrFail($id);
      return view('reparaciones.editar',$this->listas())->with('reparacion',$reparacion);
    }else{
      Session::flash('error','Debes iniciar sesión');
      return redirect()->route('login');
    }
  }

  public function reparacion_editada(Request $request){
    $sessionid = session('sessionid');
    $sessionnombre = session('sessionnombre');
    if($sessionnombre<>"" && $sessionid<>"" && $this->cuentaExiste()){
      $request->validate(['id' => 'required|integer']);
      $reparacion = Reparacion::findOrFail($request->id);
      $this->validarReparacion($request);

      $reparacion->cliente_id = $request->cliente_id;
      $reparacion->empleado_id = $request->empleado_id;
      $reparacion->equipo = $request->equipo;
      $reparacion->serie = $request->serie;
      $reparacion->falla = $request->falla;
      $reparacion->estado = $request->estado;
      $reparacion->costo = $request->costo;
      $reparacion->save();
      Session::flash('exito','Reparación modificada correctamente');
      return redirect()->route('reparaciones');
    }else{
      Session::flash('error','Debes iniciar sesión');
      return redirect()->route('login');
    }
  }

  public function eliminar_reparacion($id){
    $sessionid = session('sessionid');
    $sessionnombre = session('sessionnombre');
    if($sessionnombre<>"" && $sessionid<>"" && $this->cuentaExiste()){
      $reparacion = Reparacion::findOrFail($id);
      $reparacion->delete();
      Session::flash('exito','Reparación eliminada correctamente');
      return redirect()->route('reparaciones');
    }else{
      Session::flash('error','Debes iniciar sesión');
      return redirect()->route('login');
    }
  }

  public function reparaciones_pdf(){
    $sessionid = session('sessionid');
    $sessionnombre = session('sessionnombre');
    if($sessionnombre<>"" && $sessionid<>"" && $this->cuentaExiste()){
      $reparaciones = Reparacion::with(['cliente','empleado'])->get();
      $pdf = PDF::loadView('reparaciones.pdf',compact('reparaciones'))->setPaper('a4','landscape');
      return $pdf->stream('reparaciones');
    }else{
      Session::flash('error','Debes iniciar sesión');
      return redirect()->route('login');
    }
  }

  public function reparaciones_export(){
    $sessionid = session('sessionid');
    $sessionnombre = session('sessionnombre');
    if($sessionnombre<>"" && $sessionid<>"" && $this->cuentaExiste()){
      return $this->excel->download(new ReparacionesExport,'reparaciones.xlsx');
    }else{
      Session::flash('error','Debes iniciar sesión');
      return redirect()->route('login');
    }
  }

  // Listas para los select del formulario
  private function listas(){
    return [
      'clientes' => Cliente::orderBy('nombre')->get(),
      'empleados' => Empleado::orderBy('nombre')->get(),
      'estados' => Reparacion::ESTADOS,
    ];
  }

  private function validarReparacion(Request $request){
    $request->validate([
      'cliente_id' => 'required|integer|exists:clientes,id',
      'empleado_id' => 'required|integer|exists:empleados,id',
      'equipo' => 'required|string|max:255',
      'serie' => 'nullable|string|max:255',
      'falla' => 'required|string|max:255',
      'estado' => ['required', Rule::in(Reparacion::ESTADOS)],
      'costo' => 'required|numeric|min:0|max:99999999',
    ]);
  }
}
