@extends('../layouts/app')
@section('contenido')
    <div class="container-fluid  dashboard-content">
        <div class="row">
            <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                <div class="page-header">
                    <h2 class="pageheader-title">Usuarios</h2>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                <div class="card">
                    <div class="card-header">
                        <h2><a href="{{ route('alta_usuario') }}"><button type="button" class="btn btn-success float-right">+ Registrar Usuario</button></a></h2>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table id="" class="table table-striped table-bordered" style="width:100%">
                                <thead>
                                    <tr>
                                        <th>Nombre</th>
                                        <th>Usuario</th>
                                        <th>Email</th>
                                        <th>Rol</th>
                                        <th>Operaciones</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <th>{{$usuario->nombre}}</th>
                                        <th>{{$usuario->usuario}}</th>
                                        <td>{{$usuario->email}}</td>
                                        <td>{{ ucfirst($usuario->rol) }}</td>
                                        <td>
                                            <a href="{{route('editar_usuario', $usuario->id)}}"><button type="button" class="btn btn-primary">Modificar</button></a>
                                            <form action="{{route('eliminar_usuario',$usuario->id)}}" method="POST" onsubmit="return confirm('¿Seguro que quieres eliminar este registro?')">
                                                {{ csrf_field() }}
                                                {{ method_field('DELETE') }}
                                                <button type="submit" class="btn btn-danger">Eliminar</button>
                                            </form>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                            <div class="card-header">
                                <h2><a href="{{ route('usuarios') }}"><button type="button" class="btn btn-danger float-right">Regresar</button></a></h2>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection