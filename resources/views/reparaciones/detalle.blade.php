@extends('../layouts/app')
@section('contenido')
    <div class="container-fluid  dashboard-content">
        <div class="page-header">
            <h2 class="pageheader-title">Reparación {{ $reparacion->folio }}</h2>
        </div>
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <a href="{{ route('alta_reparacion') }}" class="btn btn-success float-right">+ Registrar Reparación</a>
                    </div>
                    <div class="card-body">
                        <p>
                            <strong>Fecha:</strong> {{ $reparacion->created_at->format('d/m/Y H:i') }}<br>
                            <strong>Cliente:</strong> {{ $reparacion->cliente->nombre }} {{ $reparacion->cliente->apellido_paterno }}<br>
                            <strong>Teléfono:</strong> {{ $reparacion->cliente->telefono }}<br>
                            <strong>Atiende:</strong> {{ $reparacion->empleado->nombre }} {{ $reparacion->empleado->apellido_paterno }}<br>
                            <strong>Equipo:</strong> {{ $reparacion->equipo }}<br>
                            <strong>Serie:</strong> {{ $reparacion->serie ?? 'Sin serie' }}<br>
                            <strong>Falla:</strong> {{ $reparacion->falla }}<br>
                            <strong>Estado:</strong> {{ $reparacion->estado }}<br>
                            <strong>Costo:</strong> ${{ number_format($reparacion->costo, 2) }}
                        </p>
                        <a href="{{ route('editar_reparacion', $reparacion->id) }}" class="btn btn-primary">Modificar</a>
                        <form action="{{ route('eliminar_reparacion', $reparacion->id) }}" method="post" style="display:inline;" onsubmit="return confirm('¿Seguro que quieres eliminar este registro?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger">Eliminar</button>
                        </form>
                        <a href="{{ route('reparaciones') }}" class="btn btn-secondary">Regresar</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
