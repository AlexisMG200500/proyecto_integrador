<!DOCTYPE html>
<html>
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>SIPRO | Recuperar contraseña</title>
    <link rel="stylesheet" href="{{ asset('css/master1.css') }}">
    <link rel="stylesheet" href="{{ asset('css/responsive.css') }}">
  </head>
  <body>

    <div class="login-box">
      <img src="{{ asset('img/logo.png') }}" class="avatar" alt="Avatar Image">
      <h1>Recuperar Contraseña</h1>
      <br><br>

      @if (Session::has('no'))
      <div>{{ Session::get('no') }}</div> <br>
      @endif
      
      <form action="{{route('restaurar')}}" method="POST" enctype="multipart/form-data">
        {{ csrf_field() }}
        <!-- USERNAME INPUT -->
        <label>Correo Electronico</label>
        <input type="text" name="email">
        <input type="submit" value="Enviar enlace">
                @foreach ($errors->all() as $mensaje)
                    <div>{{ $mensaje }}</div><br>
                @endforeach
        <a href="{{ route('login') }}">Volver al login</a>
      </form>
    </div>
  </body>
</html>