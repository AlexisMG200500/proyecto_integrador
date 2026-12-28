@extends('../layouts/app')
@section('contenido')
    <div class="container-fluid  dashboard-content">
        <div class="row">
            <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                <div class="page-header">
                    <h2 class="pageheader-title">Ventas</h2>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                <div class="card">
                    <div class="card-header">
                        <h2><a href="{{route('alta_venta')}}"><button type="button" class="btn btn-success float-right">+ Registrar Venta</button></a></h2>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table id="example3" class="table table-striped table-bordered" style="width:100%">
                                <thead>
                                    <tr>
                                        <th>Folio</th>
                                        <th>Fecha</th>
                                        <th>Cliente</th>
                                        <th>Empleado</th>
                                        <th>Productos</th>
                                        <th>Total</th>
                                        <th>Operaciones</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($ventas as $venta)
                                    <tr>
                                        <th>{{ $venta->folio }}</th>
                                        <td>{{ $venta->created_at->format('d/m/Y') }}</td>
                                        <td>{{ $venta->cliente->nombre }} {{ $venta->cliente->apellido_paterno }}</td>
                                        <td>{{ $venta->empleado->nombre }} {{ $venta->empleado->apellido_paterno }}</td>
                                        <td>
                                            @foreach ($venta->detalles as $detalle)
                                                <div>{{ $detalle->cantidad }} x {{ $detalle->producto->producto }}</div>
                                            @endforeach
                                        </td>
                                        <td>${{ number_format($venta->total(), 2) }}</td>
                                        <td>
                                            <a href="{{route('detalle_venta',$venta->id)}}"><button type="button" class="btn btn-secondary">Ver</button></a>
                                            <a href="{{route('modificar_venta',$venta->id)}}"><button type="button" class="btn btn-primary">Modificar</button></a>
                                            <form action="{{route('venta_eliminada',$venta->id)}}" method="post" onsubmit="return confirm('¿Seguro que quieres eliminar este registro?')">
                                                {{csrf_field()}}
                                                {{method_field('DELETE')}}
                                                <button type="submit" class="btn btn-danger">Eliminar</button>
                                            </form>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                            <br>
                            <a href="{{route('ventas_pdf')}}"><button type="button" class="btn btn-primary">Generar reporte PDF</button></a>
                            <a href="{{route('ventas_export')}}"><button type="button" class="btn btn-warning">Generar reporte EXCEL</button></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection