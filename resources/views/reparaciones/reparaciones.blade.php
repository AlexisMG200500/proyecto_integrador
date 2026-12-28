@extends('../layouts/app')
@section('contenido')
    <div class="container-fluid  dashboard-content">
        <div class="page-header">
            <h2 class="pageheader-title">Reparaciones</h2>
        </div>
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <a href="{{ route('alta_reparacion') }}" class="btn btn-success float-right">+ Registrar Reparación</a>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table id="example3" class="table table-striped table-bordered" style="width:100%">
                                <thead>
                                    <tr>
                                        <th>Folio</th>
                                        <th>Fecha</th>
                                        <th>Cliente</th>
                                        <th>Equipo</th>
                                        <th>Falla</th>
                                        <th>Estado</th>
                                        <th>Costo</th>
                                        <th>Operaciones</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($reparaciones as $reparacion)
                                    <tr>
                                        <td>{{ $reparacion->folio }}</td>
                                        <td>{{ $reparacion->created_at->format('d/m/Y') }}</td>
                                        <td>{{ $reparacion->cliente->nombre }} {{ $reparacion->cliente->apellido_paterno }}</td>
                                        <td>{{ $reparacion->equipo }}</td>
                                        <td>{{ $reparacion->falla }}</td>
                                        <td>{{ $reparacion->estado }}</td>
                                        <td>${{ number_format($reparacion->costo, 2) }}</td>
                                        <td>
                                            <a href="{{ route('detalle_reparacion', $reparacion->id) }}" class="btn btn-secondary">Ver</a>
                                            <a href="{{ route('editar_reparacion', $reparacion->id) }}" class="btn btn-primary">Modificar</a>
                                            <form action="{{ route('eliminar_reparacion', $reparacion->id) }}" method="post" style="display:inline;" onsubmit="return confirm('¿Seguro que quieres eliminar este registro?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger">Eliminar</button>
                                            </form>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        <br>
                        <a href="{{ route('reparaciones_pdf') }}" class="btn btn-primary">Generar reporte PDF</a>
                        <a href="{{ route('reparaciones_export') }}" class="btn btn-warning">Generar reporte EXCEL</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
