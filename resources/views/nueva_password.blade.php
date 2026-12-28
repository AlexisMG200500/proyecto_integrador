<!DOCTYPE html>
<html>
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>SIPRO | Nueva contraseña</title>
    <link rel="stylesheet" href="{{ asset('css/master1.css') }}">
    <link rel="stylesheet" href="{{ asset('css/responsive.css') }}">
  </head>
  <body>
    <div class="login-box">
      <img src="{{ asset('img/logo.png') }}" class="avatar" alt="Logo">
      <h1>Nueva Contraseña</h1>

      <form action="{{ route('guardar_password') }}" method="POST">
        @csrf
        <input type="hidden" name="token" value="{{ $token }}">
        <input type="hidden" name="email" value="{{ $email }}">
        <label>Contraseña nueva (mínimo 8 caracteres)</label>
        <input type="password" name="password" required minlength="8">
        <label>Repite la contraseña</label>
        <input type="password" name="password_confirmation" required minlength="8">
        <input type="submit" value="Guardar">
        @foreach ($errors->all() as $mensaje)
          <div>{{ $mensaje }}</div>
        @endforeach
      </form>
    </div>
  </body>
</html>
