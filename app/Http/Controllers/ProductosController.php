<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Categoria;
use App\Models\Producto;
use PDF;
use Maatwebsite\Excel\Excel;
use App\Exports\ProductosExport;
use Session;

class ProductosController extends Controller
{
  public function productos(){
    $sessionid = session('sessionid');
    $sessionnombre = session('sessionnombre');
    if($sessionnombre<>"" && $sessionid<>"" && $this->cuentaExiste()){
      $productos = Producto::with('categoria')->get();
      return view('productos.productos')->with('productos',$productos);
    }else{
      Session::flash('error','Debes iniciar sesión');
      return redirect()->route('login'); 
    }
  }

  public function alta_producto(){
    $sessionid = session('sessionid');
    $sessionnombre = session('sessionnombre');
    if($sessionnombre<>"" && $sessionid<>"" && $this->cuentaExiste()){
      return view('productos.nuevo')->with('categorias',Categoria::orderBy('nombre')->get());    
    }else{
      Session::flash('error','Debes iniciar sesión');
      return redirect()->route('login'); 
    }  
  }

  public function guardar_producto(Request $request){
    $sessionid = session('sessionid');
    $sessionnombre = session('sessionnombre');
    if($sessionnombre<>"" && $sessionid<>"" && $this->cuentaExiste()){
      $request->validate([
        'categoria_id' => 'required|integer|exists:categorias,id',
        'producto' => 'required|string|max:255',
        'serie' => 'required|string|max:255',
        'caracteristicas' => 'required|string|max:255',
        'cantidad' => 'required|integer|min:0|max:1000000',
        'precio' => 'required|numeric|min:0|max:99999999',
      ]);

      $producto = new Producto();
      $producto->categoria_id = $request->categoria_id;
      $producto->producto = $request->producto;
      $producto->serie = $request->serie;
      $producto->caracteristicas = $request->caracteristicas;
      $producto->cantidad = $request->cantidad;
      $producto->precio = $request->precio;
      $producto->save();
      Session::flash('exito','Registro guardado correctamente');
      return redirect()->route('productos');
    }else{
      Session::flash('error','Debes iniciar sesión');
      return redirect()->route('login'); 
    }
  }

  public function producto_detalles($id){
    $sessionid = session('sessionid');
    $sessionnombre = session('sessionnombre');
    if($sessionnombre<>"" && $sessionid<>"" && $this->cuentaExiste()){
      $producto = Producto::findOrFail($id);
      return view('productos.detalle',compact('producto'));
    }else{
      Session::flash('error','Debes iniciar sesión');
      return redirect()->route('login'); 
    }
  }

  public function producto_editar($id){
    $sessionid = session('sessionid');
    $sessionnombre = session('sessionnombre');
    if($sessionnombre<>"" && $sessionid<>"" && $this->cuentaExiste()){
      $producto = Producto::findOrFail($id);
      return view('productos.editar',compact('producto'))->with('categorias',Categoria::orderBy('nombre')->get());
    }else{
      Session::flash('error','Debes iniciar sesión');
      return redirect()->route('login'); 
    }
  }

  public function producto_editado(Request $request){
    $sessionid = session('sessionid');
    $sessionnombre = session('sessionnombre');
    if($sessionnombre<>"" && $sessionid<>"" && $this->cuentaExiste()){
      $request->validate(['id' => 'required|integer']);
      $producto = Producto::findOrFail($request->id);

      $request->validate([
        'categoria_id' => 'required|integer|exists:categorias,id',
        'producto' => 'required|string|max:255',
        'serie' => 'required|string|max:255',
        'caracteristicas' => 'required|string|max:255',
        'cantidad' => 'required|integer|min:0|max:1000000',
        'precio' => 'required|numeric|min:0|max:99999999',
      ]);

      // Si alguien vendió mientras se editaba, no se pisan las existencias
      if ($request->cantidad_anterior != $producto->cantidad) {
        Session::flash('error','Las existencias cambiaron mientras editabas, revisa la cantidad');
        // Se conserva lo escrito, menos la cantidad, para que muestre la nueva
        return redirect()->route('producto_editar',$producto->id)->withInput($request->except('cantidad'));
      }

      $producto->categoria_id = $request->categoria_id;
      $producto->producto = $request->producto;
      $producto->serie = $request->serie;
      $producto->caracteristicas = $request->caracteristicas;
      $producto->cantidad = $request->cantidad;
      $producto->precio = $request->precio;
      $producto->save();
      Session::flash('exito','Registro modificado correctamente');
      return redirect()->route('productos');
    }else{
      Session::flash('error','Debes iniciar sesión');
      return redirect()->route('login'); 
    }
  }

  public function producto_eliminar($id){
    $sessionid = session('sessionid');
    $sessionnombre = session('sessionnombre');
    if($sessionnombre<>"" && $sessionid<>"" && $this->cuentaExiste()){
      $producto = Producto::findOrFail($id);
      if ($producto->detalles()->exists()) {
        Session::flash('error','No se puede eliminar: el producto aparece en ventas registradas');
        return redirect()->route('productos');
      }
      $producto->delete();
      Session::flash('exito','Registro eliminado correctamente');
      return redirect()->route('productos');
    }else{
      Session::flash('error','Debes iniciar sesión');
      return redirect()->route('login'); 
    }
  }

  public function productos_pdf(){
    $sessionid = session('sessionid');
    $sessionnombre = session('sessionnombre');
    if($sessionnombre<>"" && $sessionid<>"" && $this->cuentaExiste()){
      $productos = Producto::with('categoria')->get();
      $pdf = PDF::loadView('productos.pdf', compact('productos'))->setPaper('a4','landscape');
      return $pdf->stream('productos');
    }else{
      Session::flash('error','Debes iniciar sesión');
      return redirect()->route('login'); 
    }
  }

  private $excel;

  public function __construct(Excel $excel){
    $this->excel = $excel;      
  }

  public function productos_export(){
    $sessionid = session('sessionid');
    $sessionnombre = session('sessionnombre');
    if($sessionnombre<>"" && $sessionid<>"" && $this->cuentaExiste()){
      return $this->excel->download(new ProductosExport,'productos.xlsx');
    }else{
      Session::flash('error','Debes iniciar sesión');
      return redirect()->route('login'); 
    }
  }  
}
