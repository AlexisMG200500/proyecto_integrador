@extends('../layouts/app')
@section('contenido')
    <div class="container-fluid  dashboard-content">
        <div class="page-header">
            <h2 class="pageheader-title">Modifica Categoría</h2>
        </div>
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <h5 class="card-header">Modifica Categoría</h5>
                    <div class="card-body">
                        <form action="{{ route('categoria_editada') }}" method="post">
                            @csrf
                            @method('PUT')
                            <input type="hidden" name="id" value="{{ $categoria->id }}">
                            <div class="form-group row">
                                <label class="col-12 col-sm-3 col-form-label text-sm-right">Nombre</label>
                                <div class="col-12 col-sm-8 col-lg-6">
                                    <input type="text" name="nombre" required maxlength="255" placeholder="Por ejemplo: Laptops" class="form-control" value="{{ old('nombre', $categoria->nombre) }}">
                                </div>
                            </div>
                            <div class="form-group row text-right">
                                <div class="col col-sm-10 col-lg-9 offset-sm-1 offset-lg-0">
                                    <button type="submit" class="btn btn-space btn-primary">Guardar</button>
                                </div>
                            </div>
                        </form>
                        <a href="{{ route('categorias') }}" class="btn btn-space btn-secondary">Cancelar</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
