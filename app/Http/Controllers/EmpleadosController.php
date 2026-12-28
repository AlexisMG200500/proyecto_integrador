<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Empleado;
use PDF;
use Maatwebsite\Excel\Excel;
use App\Exports\EmpleadosExport;
use Session;
use App\Models\Usuario;
use Illuminate\Validation\Rule;

class EmpleadosController extends Controller
{
  public function empleados(){
    $sessionid = session('sessionid');
    $sessionnombre = session('sessionnombre');
    if($sessionnombre<>"" && $sessionid<>"" && $this->cuentaExiste()){
      $empleados = Empleado::all();
      return view('empleados.empleados')->with('empleados',$empleados);
    }else{
      Session::flash('error','Debes iniciar sesión');
      return redirect()->route('login'); 
    }
  }

  public function alta_empleado(){
    $sessionid = session('sessionid');
    $sessionnombre = session('sessionnombre');
    if($sessionnombre<>"" && $sessionid<>"" && $this->cuentaExiste()){
      return view('empleados.nuevo')->with('usuarios',Usuario::orderBy('nombre')->get());
    }else{
      Session::flash('error','Debes iniciar sesión');
      return redirect()->route('login'); 
    }
  }

  public function guardar_empleado(Request $request){
    $sessionid = session('sessionid');
    $sessionnombre = session('sessionnombre');
    if($sessionnombre<>"" && $sessionid<>"" && $this->cuentaExiste()){
      $request->validate([
        'nombre' => 'required|string|max:255',
        'apellido_paterno' => 'required|string|max:255',
        'apellido_materno' => 'required|string|max:255',
        'telefono' => 'required|string|max:20',
        'direccion' => 'required|string|max:255',
        'usuario_id' => ['nullable', 'integer', 'exists:usuarios,id', Rule::unique('empleados')],
      ]);

      $empleado = new Empleado();
      $empleado->nombre = $request->nombre;
      $empleado->apellido_paterno = $request->apellido_paterno;
      $empleado->apellido_materno = $request->apellido_materno;
      $empleado->telefono = $request->telefono;
      $empleado->direccion = $request->direccion;
      $empleado->usuario_id = $request->usuario_id;
      $empleado->save();
      Session::flash('exito','Registro guardado correctamente');
      return redirect()->route('empleados');
    }else{
      Session::flash('error','Debes iniciar sesión');
      return redirect()->route('login'); 
    }
  }

  public function detalle_empleado($id){
    $sessionid = session('sessionid');
    $sessionnombre = session('sessionnombre');
    if($sessionnombre<>"" && $sessionid<>"" && $this->cuentaExiste()){
      $empleado = Empleado::findOrFail($id);
      return view('empleados.detalle')->with('empleado',$empleado);
    }else{
      Session::flash('error','Debes iniciar sesión');
      return redirect()->route('login'); 
    }
  }

  public function editar_empleado($id){
    $sessionid = session('sessionid');
    $sessionnombre = session('sessionnombre');
    if($sessionnombre<>"" && $sessionid<>"" && $this->cuentaExiste()){
      $empleado = Empleado::findOrFail($id);
      return view('empleados.modificar')->with('empleado',$empleado)->with('usuarios',Usuario::orderBy('nombre')->get());
    }else{
      Session::flash('error','Debes iniciar sesión');
      return redirect()->route('login'); 
    }
  }

  public function empleado_editado(Request $request){
    $sessionid = session('sessionid');
    $sessionnombre = session('sessionnombre');
    if($sessionnombre<>"" && $sessionid<>"" && $this->cuentaExiste()){
      $request->validate(['id' => 'required|integer']);
      $empleado = Empleado::findOrFail($request->id);

      $request->validate([
        'nombre' => 'required|string|max:255',
        'apellido_paterno' => 'required|string|max:255',
        'apellido_materno' => 'required|string|max:255',
        'telefono' => 'required|string|max:20',
        'direccion' => 'required|string|max:255',
        'usuario_id' => ['nullable', 'integer', 'exists:usuarios,id', Rule::unique('empleados')->ignore($empleado->id)],
      ]);

      $empleado->nombre = $request->nombre;
      $empleado->apellido_paterno = $request->apellido_paterno;
      $empleado->apellido_materno = $request->apellido_materno;
      $empleado->telefono = $request->telefono;
      $empleado->direccion = $request->direccion;
      $empleado->usuario_id = $request->usuario_id;
      $empleado->save();
      Session::flash('exito','Registro modificado correctamente');
      return redirect()->route('empleados');
    }else{
      Session::flash('error','Debes iniciar sesión');
      return redirect()->route('login'); 
    }
  }

  public function eliminar_empleado($id){
    $sessionid = session('sessionid');
    $sessionnombre = session('sessionnombre');
    if($sessionnombre<>"" && $sessionid<>"" && $this->cuentaExiste()){
      $empleado = Empleado::findOrFail($id);
      if ($empleado->ventas()->exists() || $empleado->reparaciones()->exists()) {
        Session::flash('error','No se puede eliminar: el empleado tiene ventas o reparaciones registradas');
        return redirect()->route('empleados');
      }
      $empleado->delete();
      Session::flash('exito','Registro eliminado correctamente');
      return redirect()->route('empleados');
    }else{
      Session::flash('error','Debes iniciar sesión');
      return redirect()->route('login'); 
    }
  }

  public function empleados_pdf(){
    $sessionid = session('sessionid');
    $sessionnombre = session('sessionnombre');
    if($sessionnombre<>"" && $sessionid<>"" && $this->cuentaExiste()){
      $empleados = Empleado::all();
      $pdf = PDF::loadView('empleados.pdf',compact('empleados'))->setPaper('a4','landscape');
      return $pdf->stream('empleados');
    }else{
      Session::flash('error','Debes iniciar sesión');
      return redirect()->route('login'); 
    }
  }

  private $excel;

  public function __construct(Excel $excel){
    $this->excel = $excel;
  }

  public function empleados_export(){
    $sessionid = session('sessionid');
    $sessionnombre = session('sessionnombre');
    if($sessionnombre<>"" && $sessionid<>"" && $this->cuentaExiste()){
      return $this->excel->download(new EmpleadosExport,'empleados.xlsx');
    }else{
      Session::flash('error','Debes iniciar sesión');
      return redirect()->route('login'); 
    }
  }



  


}
