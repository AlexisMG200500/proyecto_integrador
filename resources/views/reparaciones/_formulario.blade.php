{{-- Campos que comparten nuevo.blade.php y editar.blade.php --}}
@php
    $cliente_id = old('cliente_id', $reparacion->cliente_id ?? '');
    $empleado_id = old('empleado_id', $reparacion->empleado_id ?? $empleado_actual ?? '');
@endphp

<div class="form-group row">
    <label class="col-12 col-sm-3 col-form-label text-sm-right">Cliente</label>
    <div class="col-12 col-sm-8 col-lg-6">
        <select name="cliente_id" class="form-control" required>
            <option value="">Selecciona un cliente</option>
            @foreach ($clientes as $cliente)
                <option value="{{ $cliente->id }}" @selected($cliente_id == $cliente->id)>{{ $cliente->nombre }} {{ $cliente->apellido_paterno }} {{ $cliente->apellido_materno }}</option>
            @endforeach
        </select>
    </div>
</div>
<div class="form-group row">
    <label class="col-12 col-sm-3 col-form-label text-sm-right">Empleado</label>
    <div class="col-12 col-sm-8 col-lg-6">
        <select name="empleado_id" class="form-control" required>
            <option value="">Selecciona quién atiende</option>
            @foreach ($empleados as $empleado)
                <option value="{{ $empleado->id }}" @selected($empleado_id == $empleado->id)>{{ $empleado->nombre }} {{ $empleado->apellido_paterno }} {{ $empleado->apellido_materno }}</option>
            @endforeach
        </select>
    </div>
</div>
<div class="form-group row">
    <label class="col-12 col-sm-3 col-form-label text-sm-right">Equipo</label>
    <div class="col-12 col-sm-8 col-lg-6">
        <input type="text" name="equipo" required maxlength="255" placeholder="Por ejemplo: Laptop HP Pavilion" class="form-control" value="{{ old('equipo', $reparacion->equipo ?? '') }}">
    </div>
</div>
<div class="form-group row">
    <label class="col-12 col-sm-3 col-form-label text-sm-right">Serie (opcional)</label>
    <div class="col-12 col-sm-8 col-lg-6">
        <input type="text" name="serie" maxlength="255" class="form-control" value="{{ old('serie', $reparacion->serie ?? '') }}">
    </div>
</div>
<div class="form-group row">
    <label class="col-12 col-sm-3 col-form-label text-sm-right">Falla</label>
    <div class="col-12 col-sm-8 col-lg-6">
        <input type="text" name="falla" required maxlength="255" placeholder="Por ejemplo: No enciende" class="form-control" value="{{ old('falla', $reparacion->falla ?? '') }}">
    </div>
</div>
<div class="form-group row">
    <label class="col-12 col-sm-3 col-form-label text-sm-right">Estado</label>
    <div class="col-12 col-sm-8 col-lg-6">
        <select name="estado" class="form-control" required>
            @foreach ($estados as $estado)
                <option value="{{ $estado }}" @selected(old('estado', $reparacion->estado ?? 'Recibido') == $estado)>{{ $estado }}</option>
            @endforeach
        </select>
    </div>
</div>
<div class="form-group row">
    <label class="col-12 col-sm-3 col-form-label text-sm-right">Costo</label>
    <div class="col-12 col-sm-8 col-lg-6">
        <input type="number" name="costo" required min="0" step="0.01" class="form-control" value="{{ old('costo', $reparacion->costo ?? 0) }}">
    </div>
</div>
