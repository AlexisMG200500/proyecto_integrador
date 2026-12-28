@extends('../layouts/app')
@section('contenido')
    <div class="container-fluid  dashboard-content">
        <div class="page-header">
            <h2 class="pageheader-title">Nueva Reparación</h2>
        </div>
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <h5 class="card-header">Nueva Reparación</h5>
                    <div class="card-body">
                        <form action="{{ route('guardar_reparacion') }}" method="post">
                            @csrf
                            @include('reparaciones._formulario')
                            <div class="form-group row text-right">
                                <div class="col col-sm-10 col-lg-9 offset-sm-1 offset-lg-0">
                                    <button type="submit" class="btn btn-space btn-primary">Guardar</button>
                                </div>
                            </div>
                        </form>
                        <a href="{{ route('reparaciones') }}" class="btn btn-space btn-secondary">Cancelar</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
