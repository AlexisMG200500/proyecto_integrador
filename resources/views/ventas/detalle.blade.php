@extends('../layouts/app')
@section('contenido')
    <div class="container-fluid  dashboard-content">
        <div class="row">
            <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                <div class="page-header">
                    <h2 class="pageheader-title">Venta {{ $venta->folio }}</h2>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                <div class="card">
                    <div class="card-header">
                        <h2><a href="{{ route('alta_venta') }}"><button type="button" class="btn btn-success float-right">+ Registrar Venta</button></a></h2>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <p>
                                <strong>Fecha:</strong> {{ $venta->created_at->format('d/m/Y H:i') }}<br>
                                <strong>Cliente:</strong> {{ $venta->cliente->nombre }} {{ $venta->cliente->apellido_paterno }}<br>
                                <strong>Empleado:</strong> {{ $venta->empleado->nombre }} {{ $venta->empleado->apellido_paterno }}<br>
                                <strong>Descripción:</strong> {{ $venta->descripcion ?? 'Sin descripción' }}
                            </p>
                            <table class="table table-striped table-bordered" style="width:100%">
                                <thead>
                                    <tr>
                                        <th>Producto</th>
                                        <th>Características</th>
                                        <th>Cantidad</th>
                                        <th>Precio unitario</th>
                                        <th>Importe</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($venta->detalles as $detalle)
                                    <tr>
                                        <td>{{ $detalle->producto->producto }} ({{ $detalle->producto->serie }})</td>
                                        <td>{{ $detalle->producto->caracteristicas }}</td>
                                        <td>{{ $detalle->cantidad }}</td>
                                        <td>${{ number_format($detalle->precio_unitario, 2) }}</td>
                                        <td>${{ number_format($detalle->cantidad * $detalle->precio_unitario, 2) }}</td>
                                    </tr>
                                    @endforeach
                                    <tr>
                                        <th colspan="4">TOTAL</th>
                                        <th>${{ number_format($venta->total(), 2) }}</th>
                                    </tr>
                                </tbody>
                            </table>
                            <a href="{{route('modificar_venta',$venta->id)}}"><button type="button" class="btn btn-primary">Modificar</button></a>
                            <form action="{{route('venta_eliminada',$venta->id)}}" method="post" onsubmit="return confirm('¿Seguro que quieres eliminar este registro?')">
                                {{csrf_field()}}
                                {{method_field('DELETE')}}
                                <button type="submit" class="btn btn-danger">Eliminar</button>
                            </form>
                            <div class="card-header">
                                <h2><a href="{{ route('ventas') }}"><button type="button" class="btn btn-danger float-right">Regresar</button></a></h2>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection