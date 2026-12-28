<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Venta;
use PDF;
use Maatwebsite\Excel\Excel;
use App\Exports\VentasExport;
use Session;
use App\Models\Cliente;
use App\Models\DetalleVenta;
use App\Models\Empleado;
use App\Models\Producto;
use Illuminate\Support\Facades\DB;

class VentasController extends Controller
{
  public function ventas(){
    $sessionid = session('sessionid');
    $sessionnombre = session('sessionnombre');
    if($sessionnombre<>"" && $sessionid<>"" && $this->cuentaExiste()){
      $ventas = Venta::with(['cliente','empleado','detalles.producto'])->get();
      return view('ventas.ventas')->with('ventas',$ventas);
    }else{
      Session::flash('error','Debes iniciar sesión');
      return redirect()->route('login'); 
    }
  }

  public function alta_venta(){
    $sessionid = session('sessionid');
    $sessionnombre = session('sessionnombre');
    if($sessionnombre<>"" && $sessionid<>"" && $this->cuentaExiste()){
      // Si el usuario es un empleado, se elige solo en el formulario
      $empleado_actual = Empleado::where('usuario_id',$sessionid)->value('id');
      return view('ventas.alta',$this->listas())->with('empleado_actual',$empleado_actual);
    }else{
      Session::flash('error','Debes iniciar sesión');
      return redirect()->route('login'); 
    }
  }

  public function guardar_venta(Request $request){    
    $sessionid = session('sessionid');
    $sessionnombre = session('sessionnombre');
    if($sessionnombre<>"" && $sessionid<>"" && $this->cuentaExiste()){
      $datos = $this->validarVenta($request);

      // Desde aquí nada queda guardado hasta llegar a DB::commit()
      DB::beginTransaction();

      $error = $this->revisarExistencias($datos['productos']);
      if($error<>""){
        DB::rollBack(); // cancela todo
        return back()->withInput()->withErrors(['productos' => $error]);
      }

      $venta = new Venta();
      $venta->folio = uniqid(); // temporal, porque el id se conoce hasta guardar
      $venta->cliente_id = $request->cliente_id;
      $venta->empleado_id = $request->empleado_id;
      $venta->descripcion = $request->descripcion;
      $venta->save();

      // Folio con el id de la venta: 101 => V-0101
      $venta->folio = 'V-'.str_pad($venta->id, 4, '0', STR_PAD_LEFT);
      $venta->save();

      $this->guardarDetalles($venta, $datos['productos'], []);

      DB::commit(); // ahora sí se guarda todo

      Session::flash('exito','Venta guardada correctamente');
      return redirect()->route('ventas');     
    }else{
      Session::flash('error','Debes iniciar sesión');
      return redirect()->route('login'); 
    }
  }

  public function detalle_venta($id){
    $sessionid = session('sessionid');
    $sessionnombre = session('sessionnombre');
    if($sessionnombre<>"" && $sessionid<>"" && $this->cuentaExiste()){
      $venta = Venta::findOrFail($id);
      return view('ventas.detalle',compact('venta'));
    }else{
      Session::flash('error','Debes iniciar sesión');
      return redirect()->route('login'); 
    }
  }
  
  public function modificar_venta($id){
    $sessionid = session('sessionid');
    $sessionnombre = session('sessionnombre');
    if($sessionnombre<>"" && $sessionid<>"" && $this->cuentaExiste()){
      $venta = Venta::findOrFail($id);
      return view('ventas.modificar',$this->listas())->with('venta',$venta);
    }else{
      Session::flash('error','Debes iniciar sesión');
      return redirect()->route('login'); 
    }
  }

  public function venta_modificada(Request $request){
    $sessionid = session('sessionid');
    $sessionnombre = session('sessionnombre');
    if($sessionnombre<>"" && $sessionid<>"" && $this->cuentaExiste()){
      $request->validate(['id' => 'required|integer']);
      $datos = $this->validarVenta($request);

      DB::beginTransaction();
      // lockForUpdate: nadie más puede cambiar esta venta hasta terminar
      $venta = Venta::lockForUpdate()->findOrFail($request->id);

      // Se guarda el precio al que ya se vendió cada producto: [producto_id => precio]
      $precios = [];
      foreach ($venta->detalles as $detalle) {
        $precios[$detalle->producto_id] = $detalle->precio_unitario;
      }

      // Se regresan los productos de antes y luego se guardan los nuevos
      $this->devolverExistencias($venta);
      $venta->detalles()->delete();

      $error = $this->revisarExistencias($datos['productos']);
      if($error<>""){
        DB::rollBack(); // cancela todo, la venta queda como estaba
        return back()->withInput()->withErrors(['productos' => $error]);
      }

      $venta->cliente_id = $request->cliente_id;
      $venta->empleado_id = $request->empleado_id;
      $venta->descripcion = $request->descripcion;
      $venta->save();
      $this->guardarDetalles($venta, $datos['productos'], $precios);

      DB::commit();

      Session::flash('exito','Venta modificada correctamente');
      return redirect()->route('ventas');
    }else{
      Session::flash('error','Debes iniciar sesión');
      return redirect()->route('login'); 
    }
  }

  public function venta_eliminada($id){
    $sessionid = session('sessionid');
    $sessionnombre = session('sessionnombre');
    if($sessionnombre<>"" && $sessionid<>"" && $this->cuentaExiste()){
      DB::beginTransaction();
      $venta = Venta::lockForUpdate()->findOrFail($id);
      $this->devolverExistencias($venta);
      $venta->delete(); // sus detalles se borran solos (cascadeOnDelete en la migración)
      DB::commit();

      Session::flash('exito','Venta eliminada correctamente');
      return redirect()->route('ventas');
    }else{
      Session::flash('error','Debes iniciar sesión');
      return redirect()->route('login'); 
    }
  }

  public function ventas_pdf(){
    $sessionid = session('sessionid');
    $sessionnombre = session('sessionnombre');
    if($sessionnombre<>"" && $sessionid<>"" && $this->cuentaExiste()){
      $ventas = Venta::with(['cliente','empleado','detalles.producto'])->get();
      $pdf = PDF::loadView('ventas.pdf',compact('ventas'))->setPaper('a4','landscape');
      return $pdf->stream('ventas');  
    }else{
      Session::flash('error','Debes iniciar sesión');
      return redirect()->route('login'); 
    }
  }

  private $excel;

  public function __construct(Excel $excel){
    $this->excel = $excel;
  }

  public function ventas_export(){
    $sessionid = session('sessionid');
    $sessionnombre = session('sessionnombre');
    if($sessionnombre<>"" && $sessionid<>"" && $this->cuentaExiste()){
      return $this->excel->download(new VentasExport,'ventas.xlsx');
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
      'productos' => Producto::orderBy('producto')->get(),
    ];
  }

  private function validarVenta(Request $request){
    return $request->validate([
      'cliente_id' => 'required|integer|exists:clientes,id',
      'empleado_id' => 'required|integer|exists:empleados,id',
      'descripcion' => 'nullable|string|max:255',
      'productos' => 'required|array|min:1',
      'productos.*.producto_id' => 'required|integer|distinct|exists:productos,id',
      'productos.*.cantidad' => 'required|integer|min:1',
    ]);
  }

  // Regresa un mensaje si no alcanza algún producto, o "" si todo está bien
  private function revisarExistencias($productos){
    foreach ($productos as $fila) {
      // lockForUpdate: nadie más puede vender este producto hasta terminar
      $producto = Producto::lockForUpdate()->findOrFail($fila['producto_id']);
      if ($fila['cantidad'] > $producto->cantidad) {
        return 'Solo hay '.$producto->cantidad.' en existencia de '.$producto->producto.' ('.$producto->serie.')';
      }
    }
    return "";
  }

  // Guarda cada producto de la venta y lo descuenta de las existencias
  private function guardarDetalles($venta, $productos, $precios){
    foreach ($productos as $fila) {
      $producto = Producto::lockForUpdate()->findOrFail($fila['producto_id']);

      $detalle = new DetalleVenta();
      $detalle->venta_id = $venta->id;
      $detalle->producto_id = $producto->id;
      $detalle->cantidad = $fila['cantidad'];
      if (isset($precios[$producto->id])) {
        $detalle->precio_unitario = $precios[$producto->id]; // ya estaba en la venta
      } else {
        $detalle->precio_unitario = $producto->precio;
      }
      $detalle->save();

      $producto->cantidad = $producto->cantidad - $fila['cantidad'];
      $producto->save();
    }
  }

  // Regresa a las existencias los productos de una venta
  private function devolverExistencias($venta){
    foreach ($venta->detalles as $detalle) {
      $producto = Producto::lockForUpdate()->findOrFail($detalle->producto_id);
      $producto->cantidad = $producto->cantidad + $detalle->cantidad;
      $producto->save();
    }
  }
}
