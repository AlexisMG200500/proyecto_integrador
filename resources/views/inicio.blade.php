@extends('../layouts/app')
@section('contenido')
    <div class="container-fluid dashboard-content">
        <div class="page-header">
            <h2 class="pageheader-title">Hola, {{ session('sessionnombre') }}</h2>
        </div>
        <div class="row">
            <div class="col-6 col-md-4 mb-4">
                <a href="{{ route('ventas') }}" class="card card-body text-center h-100 mb-0">
                    <i class="fas fa-table fa-2x mb-2"></i> Ventas
                </a>
            </div>
            <div class="col-6 col-md-4 mb-4">
                <a href="{{ route('reparaciones') }}" class="card card-body text-center h-100 mb-0">
                    <i class="fas fa-wrench fa-2x mb-2"></i> Reparaciones
                </a>
            </div>
            <div class="col-6 col-md-4 mb-4">
                <a href="{{ route('clientes') }}" class="card card-body text-center h-100 mb-0">
                    <i class="fas fa-users fa-2x mb-2"></i> Clientes
                </a>
            </div>
            <div class="col-6 col-md-4 mb-4">
                <a href="{{ route('productos') }}" class="card card-body text-center h-100 mb-0">
                    <i class="fas fa-laptop fa-2x mb-2"></i> Productos
                </a>
            </div>
            <div class="col-6 col-md-4 mb-4">
                <a href="{{ route('categorias') }}" class="card card-body text-center h-100 mb-0">
                    <i class="fas fa-tags fa-2x mb-2"></i> Categorías
                </a>
            </div>
            <div class="col-6 col-md-4 mb-4">
                <a href="{{ route('empleados') }}" class="card card-body text-center h-100 mb-0">
                    <i class="fas fa-id-badge fa-2x mb-2"></i> Empleados
                </a>
            </div>
            @if (App\Models\Usuario::find(session('sessionid'))?->rol == 'administrador')
                <div class="col-6 col-md-4 mb-4">
                    <a href="{{ route('usuarios') }}" class="card card-body text-center h-100 mb-0">
                        <i class="fas fa-user-circle fa-2x mb-2"></i> Usuarios
                    </a>
                </div>
            @endif
        </div>
    </div>
@endsection
