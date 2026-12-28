<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Categoria;
use Illuminate\Validation\Rule;
use Session;

class CategoriasController extends Controller
{
  public function categorias(){
    $sessionid = session('sessionid');
    $sessionnombre = session('sessionnombre');
    if($sessionnombre<>"" && $sessionid<>"" && $this->cuentaExiste()){
      // withCount agrega productos_count: cuántos productos tiene cada una
      $categorias = Categoria::withCount('productos')->get();
      return view('categorias.categorias')->with('categorias',$categorias);
    }else{
      Session::flash('error','Debes iniciar sesión');
      return redirect()->route('login');
    }
  }

  public function alta_categoria(){
    $sessionid = session('sessionid');
    $sessionnombre = session('sessionnombre');
    if($sessionnombre<>"" && $sessionid<>"" && $this->cuentaExiste()){
      return view('categorias.nuevo');
    }else{
      Session::flash('error','Debes iniciar sesión');
      return redirect()->route('login');
    }
  }

  public function guardar_categoria(Request $request){
    $sessionid = session('sessionid');
    $sessionnombre = session('sessionnombre');
    if($sessionnombre<>"" && $sessionid<>"" && $this->cuentaExiste()){
      $request->validate([
        'nombre' => ['required', 'string', 'max:255', Rule::unique('categorias')],
      ]);

      $categoria = new Categoria();
      $categoria->nombre = $request->nombre;
      $categoria->save();
      Session::flash('exito','Registro guardado correctamente');
      return redirect()->route('categorias');
    }else{
      Session::flash('error','Debes iniciar sesión');
      return redirect()->route('login');
    }
  }

  public function editar_categoria($id){
    $sessionid = session('sessionid');
    $sessionnombre = session('sessionnombre');
    if($sessionnombre<>"" && $sessionid<>"" && $this->cuentaExiste()){
      $categoria = Categoria::findOrFail($id);
      return view('categorias.editar')->with('categoria',$categoria);
    }else{
      Session::flash('error','Debes iniciar sesión');
      return redirect()->route('login');
    }
  }

  public function categoria_editada(Request $request){
    $sessionid = session('sessionid');
    $sessionnombre = session('sessionnombre');
    if($sessionnombre<>"" && $sessionid<>"" && $this->cuentaExiste()){
      $request->validate(['id' => 'required|integer']);
      $categoria = Categoria::findOrFail($request->id);

      $request->validate([
        'nombre' => ['required', 'string', 'max:255', Rule::unique('categorias')->ignore($categoria->id)],
      ]);

      $categoria->nombre = $request->nombre;
      $categoria->save();
      Session::flash('exito','Registro modificado correctamente');
      return redirect()->route('categorias');
    }else{
      Session::flash('error','Debes iniciar sesión');
      return redirect()->route('login');
    }
  }

  public function eliminar_categoria($id){
    $sessionid = session('sessionid');
    $sessionnombre = session('sessionnombre');
    if($sessionnombre<>"" && $sessionid<>"" && $this->cuentaExiste()){
      $categoria = Categoria::findOrFail($id);
      if ($categoria->productos()->exists()) {
        Session::flash('error','No se puede eliminar: la categoría tiene productos');
        return redirect()->route('categorias');
      }
      $categoria->delete();
      Session::flash('exito','Registro eliminado correctamente');
      return redirect()->route('categorias');
    }else{
      Session::flash('error','Debes iniciar sesión');
      return redirect()->route('login');
    }
  }
}
