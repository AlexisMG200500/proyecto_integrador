<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Usuario;
use Illuminate\Support\Facades\Hash;
use Session;
use Mail;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;

class LoginController extends Controller{
  public function login(){
    return view ('login');
  }
  
  public function valida(Request $request){
    $validated = $request->validate([
      'email' => 'required|email',
      'password' => 'required|string',
    ]);

    // Máximo 5 intentos fallidos por minuto
    $intentos = 'login:'.Str::transliterate(Str::lower($validated['email'])).'|'.$request->ip();
    if (RateLimiter::tooManyAttempts($intentos, 5)) {
      Session::flash('error', 'Demasiados intentos, espera un minuto');
      return redirect()->route('login');
    }

    $usuario = Usuario::where('email', $validated['email'])->first();

    if (!$usuario || !Hash::check($validated['password'], $usuario->password)) {
      RateLimiter::hit($intentos, 60);
      Session::flash('error', 'El usuario no existe o la contraseña no es correcta');
      return redirect()->route('login');
    }

    RateLimiter::clear($intentos);
    Session::regenerate(); // nuevo id de sesión al entrar
    Session::put('sessionnombre',$usuario->nombre);
    Session::put('sessionid',$usuario->id);
    return redirect()->route('principal');
  }

  public function cerrarsession(){
    Session::forget('sessionnombre');
    Session::forget('sessionid');
    Session::flush();
    Session::flash('error','Sesión cerrada correctamente');
    return redirect()->route('login');
  }

  public function recuperar(){
    return view ('restaurar_email');    
  }

  // Envía un enlace al correo. La contraseña NO cambia hasta que se abre el enlace.
  public function restaurar(Request $request){
    $validated = $request->validate([
      'email'=>'required|email'
    ]);

    // Máximo 5 solicitudes por minuto
    $intentos = 'restaurar:'.$request->ip();
    if (RateLimiter::tooManyAttempts($intentos, 5)) {
      Session::flash('no','Demasiados intentos, espera un minuto');
      return redirect()->route('recuperar');
    }
    RateLimiter::hit($intentos, 60);

    $usuario = Usuario::where('email',$validated['email'])->first();

    if ($usuario) {
      $token = Str::random(64);
      DB::table('password_reset_tokens')->updateOrInsert(
        ['email' => $usuario->email],
        ['token' => hash('sha256',$token), 'created_at' => now()]
      );

      $datos = [
        'nombre' => $usuario->nombre,
        // Se arma con APP_URL (.env) para que nadie pueda cambiar el dominio del enlace
        'enlace' => rtrim(config('app.url'),'/').route('nueva_password', ['token' => $token, 'email' => $usuario->email], false),
      ];

      try {
        Mail::send('recupero', $datos, function($msj) use($usuario){
          $msj->to($usuario->email);
          $msj->subject('Recupera tu contraseña');
        });
      } catch (\Throwable $e) {
        report($e); // el error queda en storage/logs
        Session::flash('no','No se pudo enviar el correo, inténtalo más tarde');
        return redirect()->route('recuperar');
      }
    }

    // El mismo mensaje exista o no, para no revelar qué correos están registrados
    Session::flash('cambio','Si el correo está registrado, te enviamos un enlace para cambiar tu contraseña');
    return redirect()->route('login');
  }

  public function nueva_password(Request $request, $token){
    return view('nueva_password',['token' => $token, 'email' => $request->query('email')]);
  }

  public function guardar_password(Request $request){
    $validated = $request->validate([
      'token' => 'required|string',
      'email' => 'required|email',
      'password' => 'required|string|min:8|confirmed',
    ]);

    // El enlace dura 60 minutos
    $registro = DB::table('password_reset_tokens')
      ->where('email',$validated['email'])
      ->where('created_at','>=',now()->subMinutes(60))
      ->first();
    $usuario = Usuario::where('email',$validated['email'])->first();

    if (!$registro || !$usuario || !hash_equals($registro->token, hash('sha256',$validated['token']))) {
      Session::flash('no','El enlace no es válido o ya venció, solicita otro');
      return redirect()->route('recuperar');
    }

    $usuario->password = Hash::make($validated['password']);
    $usuario->save();
    DB::table('password_reset_tokens')->where('email',$validated['email'])->delete();

    Session::flash('cambio','Tu contraseña ha sido modificada, ya puedes entrar');
    return redirect()->route('login');
  }

  public function principal(){
    $sessionid = session('sessionid');
    $sessionnombre = session('sessionnombre');
    if($sessionnombre<>"" && $sessionid<>"" && $this->cuentaExiste()){
      return view('inicio');
    }else{
      Session::flash('error','Debes iniciar sesión');
      return redirect()->route('login'); 
    }
  }
}
