<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Usuario;
use Illuminate\Support\Facades\Hash;
use PDF;
use Maatwebsite\Excel\Excel;
use App\Exports\UsuariosExport;
use Session;
use Illuminate\Validation\Rule;

class UsuariosController extends Controller
{
  public function usuarios(Request $request){  
    $sessionid = session('sessionid');
    $sessionnombre = session('sessionnombre');
    if($sessionnombre<>"" && $sessionid<>"" && $this->cuentaExiste()){
      if(!$this->esAdmin()){
        Session::flash('error','Solo el administrador puede entrar a Usuarios');
        return redirect()->route('principal');
      }
      $usuarios = Usuario::all();
      return view('usuarios.usuarios')->with('usuarios',$usuarios);
    }else{
      Session::flash('error','Debes iniciar sesión');
      return redirect()->route('login'); 
    }
  }

  public function alta_usuario(){
    $sessionid = session('sessionid');
    $sessionnombre = session('sessionnombre');
    if($sessionnombre<>"" && $sessionid<>"" && $this->cuentaExiste()){
      if(!$this->esAdmin()){
        Session::flash('error','Solo el administrador puede entrar a Usuarios');
        return redirect()->route('principal');
      }
      return view ('usuarios.nuevo');
    }else{
      Session::flash('error','Debes iniciar sesión');
      return redirect()->route('login'); 
    }
  }

  public function guardar_usuario(Request $request){
    $sessionid = session('sessionid');
    $sessionnombre = session('sessionnombre');
    if($sessionnombre<>"" && $sessionid<>"" && $this->cuentaExiste()){
      if(!$this->esAdmin()){
        Session::flash('error','Solo el administrador puede entrar a Usuarios');
        return redirect()->route('principal');
      }
      $request->validate([
        'nombre' => 'required|string|max:255',
        'usuario' => ['required', 'string', 'max:255', Rule::unique('usuarios')],
        'email' => ['required', 'email', 'max:255', Rule::unique('usuarios')],
        'password' => 'required|string|min:8',
        'rol' => ['required', Rule::in(Usuario::ROLES)],
      ]);

      $usuario = new Usuario();
      $usuario->nombre = $request->nombre;
      $usuario->usuario = $request->usuario;
      $usuario->email = $request->email;
      $usuario->password = Hash::make($request->password);
      $usuario->rol = $request->rol;
      $usuario->save();
      Session::flash('exito','Registro guardado correctamente');
      return redirect()->route('usuarios');
    }else{
      Session::flash('error','Debes iniciar sesión');
      return redirect()->route('login'); 
    }
  }

  public function usuario_detalle($id){
    $sessionid = session('sessionid');
    $sessionnombre = session('sessionnombre');
    if($sessionnombre<>"" && $sessionid<>"" && $this->cuentaExiste()){
      if(!$this->esAdmin()){
        Session::flash('error','Solo el administrador puede entrar a Usuarios');
        return redirect()->route('principal');
      }
      $usuario = Usuario::findOrFail($id);
      return view('usuarios.detalle')->with('usuario',$usuario);    
    }else{
      Session::flash('error','Debes iniciar sesión');
      return redirect()->route('login'); 
    }    
  }

  public function editar_usuario($id){
    $sessionid = session('sessionid');
    $sessionnombre = session('sessionnombre');
    if($sessionnombre<>"" && $sessionid<>"" && $this->cuentaExiste()){
      if(!$this->esAdmin()){
        Session::flash('error','Solo el administrador puede entrar a Usuarios');
        return redirect()->route('principal');
      }
      $usuario = Usuario::findOrFail($id);
      return view('usuarios.editar')->with('usuario',$usuario);
    }else{
      Session::flash('error','Debes iniciar sesión');
      return redirect()->route('login'); 
    }
  }

  public function usuario_editado(Request $request){
    $sessionid = session('sessionid');
    $sessionnombre = session('sessionnombre');
    if($sessionnombre<>"" && $sessionid<>"" && $this->cuentaExiste()){
      if(!$this->esAdmin()){
        Session::flash('error','Solo el administrador puede entrar a Usuarios');
        return redirect()->route('principal');
      }
      $request->validate(['id' => 'required|integer']);
      $usuario=Usuario::findOrFail($request->id);

      $request->validate([
        'nombre' => 'required|string|max:255',
        'usuario' => ['required', 'string', 'max:255', Rule::unique('usuarios')->ignore($usuario->id)],
        'email' => ['required', 'email', 'max:255', Rule::unique('usuarios')->ignore($usuario->id)],
        'password' => 'nullable|string|min:8',
        'rol' => ['required', Rule::in(Usuario::ROLES)],
      ]);

      $usuario->nombre = $request->nombre;
      $usuario->usuario = $request->usuario;
      $usuario->email = $request->email;
      // Nadie cambia su propio rol, así siempre queda un administrador
      if ($usuario->id != $sessionid) {
        $usuario->rol = $request->rol;
      }
      if ($request->filled('password')) {
        $usuario->password = Hash::make($request->password);
      }
      $usuario->save();
      Session::flash('exito','Registro modificado correctamente');
      return redirect()->route('usuarios');
    }else{
      Session::flash('error','Debes iniciar sesión');
      return redirect()->route('login'); 
    }
  }

  public function pdf_usuarios(){
    $sessionid = session('sessionid');
    $sessionnombre = session('sessionnombre');
    if($sessionnombre<>"" && $sessionid<>"" && $this->cuentaExiste()){
      if(!$this->esAdmin()){
        Session::flash('error','Solo el administrador puede entrar a Usuarios');
        return redirect()->route('principal');
      }
      $usuarios = Usuario::all();
      $pdf = PDF::loadView('usuarios.pdf', compact('usuarios'))->setPaper('a4', 'landscape');
      return $pdf -> stream('usuarios');
    }else{
      Session::flash('error','Debes iniciar sesión');
      return redirect()->route('login'); 
    }
  }

  private $excel;
  public function __construct(Excel $excel){
    $this->excel = $excel;
  }

  public function usuarios_export(){
    $sessionid = session('sessionid');
    $sessionnombre = session('sessionnombre');
    if($sessionnombre<>"" && $sessionid<>"" && $this->cuentaExiste()){
      if(!$this->esAdmin()){
        Session::flash('error','Solo el administrador puede entrar a Usuarios');
        return redirect()->route('principal');
      }
      return $this->excel->download(new UsuariosExport,'usuarios.xlsx');
    }else{
      Session::flash('error','Debes iniciar sesión');
      return redirect()->route('login'); 
    }
  }

  public function eliminar_usuario($id){
    $sessionid = session('sessionid');
    $sessionnombre = session('sessionnombre');
    if($sessionnombre<>"" && $sessionid<>"" && $this->cuentaExiste()){
      if(!$this->esAdmin()){
        Session::flash('error','Solo el administrador puede entrar a Usuarios');
        return redirect()->route('principal');
      }
      $usuario = Usuario::findOrFail($id);
      if ($usuario->id == $sessionid) {
        Session::flash('error','No puedes eliminar tu propia cuenta');
        return redirect()->route('usuarios');
      }
      $usuario->delete();
      Session::flash('exito','Registro eliminado correctamente');
      return redirect()->route('usuarios');    
    }else{
      Session::flash('error','Debes iniciar sesión');
      return redirect()->route('login'); 
    }
  }


}
