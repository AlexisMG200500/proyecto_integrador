@extends('../layouts/app')
@section('contenido')
    <div class="container-fluid  dashboard-content">
        <div class="row">
            <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                <div class="page-header">
                    <h2 class="pageheader-title"> Modifica Usuario</h2>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                <div class="card">
                    <h5 class="card-header">Modifica Usuario</h5>
                    <div class="card-body">
                        <form action="{{route('usuario_editado')}}" method="post">
                            {{ csrf_field() }}
                            {{ method_field('PUT') }}
                            <input type="hidden" name="id" value="{{ $usuario->id }}">
                            <div class="form-group row">
                                <label class="col-12 col-sm-3 col-form-label text-sm-right">Nombre</label>
                                <div class="col-12 col-sm-8 col-lg-6">
                                    <input type="text" required="" placeholder="Ingresa tu Nombre"  name="nombre" class="form-control" value="{{ old('nombre', $usuario->nombre) }}">
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-12 col-sm-3 col-form-label text-sm-right">Usuario</label>
                                <div class="col-12 col-sm-8 col-lg-6">
                                    <input type="text" required="" placeholder="Ingresa el Nombre de Usuario"  name="usuario" class="form-control" value="{{ old('usuario', $usuario->usuario) }}" >
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-12 col-sm-3 col-form-label text-sm-right">E-Mail</label>
                                <div class="col-12 col-sm-8 col-lg-6">
                                    <input type="email" required="" placeholder="Ingresa tu dirección e-mail" name="email" class="form-control" value="{{ old('email', $usuario->email) }}">
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-12 col-sm-3 col-form-label text-sm-right">Password</label>
                                <div class="col-12 col-sm-8 col-lg-6">
                                    <input type="password" name="password" placeholder="Déjalo vacío para no cambiarla" class="form-control">
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-12 col-sm-3 col-form-label text-sm-right">Rol</label>
                                <div class="col-12 col-sm-8 col-lg-6">
                                    @if ($usuario->id == session('sessionid'))
                                        <input type="hidden" name="rol" value="{{ $usuario->rol }}">
                                        <p class="form-control-plaintext mb-0">{{ ucfirst($usuario->rol) }} (no puedes cambiar tu propio rol)</p>
                                    @else
                                        <select name="rol" class="form-control" required>
                                            @foreach (App\Models\Usuario::ROLES as $rol)
                                                <option value="{{ $rol }}" @selected(old('rol', $usuario->rol) == $rol)>{{ ucfirst($rol) }}</option>
                                            @endforeach
                                        </select>
                                    @endif
                                </div>
                            </div>
                            <div class="form-group row text-right">
                                <div class="col col-sm-10 col-lg-9 offset-sm-1 offset-lg-0">
                                    <button type="submit" class="btn btn-space btn-primary">Guardar</button>
                                </div>
                            </div>
                        </form>
                        <a href="{{ route('usuarios') }}"><button class="btn btn-space btn-secondary">Cancelar</button></a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection