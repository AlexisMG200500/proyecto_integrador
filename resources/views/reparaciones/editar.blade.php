@extends('../layouts/app')
@section('contenido')
    <div class="container-fluid  dashboard-content">
        <div class="page-header">
            <h2 class="pageheader-title">Modifica Reparación</h2>
        </div>
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <h5 class="card-header">Modifica Reparación {{ $reparacion->folio }}</h5>
                    <div class="card-body">
                        <form action="{{ route('reparacion_editada') }}" method="post">
                            @csrf
                            @method('PUT')
                            <input type="hidden" name="id" value="{{ $reparacion->id }}">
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
