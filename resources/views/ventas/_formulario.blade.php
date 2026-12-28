{{-- Campos que comparten alta.blade.php y modificar.blade.php --}}
@php
    // Productos que ya tiene la venta (al modificar)
    $guardados = [];
    if (isset($venta)) {
        foreach ($venta->detalles as $detalle) {
            $guardados[] = ['producto_id' => $detalle->producto_id, 'cantidad' => $detalle->cantidad];
        }
    }

    // Si hubo un error al guardar, old() trae lo que se había escrito
    $filas = old('productos', $guardados);

    // Si llega algo raro o vacío, se muestra una fila vacía
    $filas = is_array($filas) ? array_values($filas) : [];
    if (!$filas) {
        $filas = [['producto_id' => '', 'cantidad' => 1]];
    }
    $cliente_id = old('cliente_id', $venta->cliente_id ?? '');
    $empleado_id = old('empleado_id', $venta->empleado_id ?? $empleado_actual ?? '');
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
    <label class="col-12 col-sm-3 col-form-label text-sm-right">Descripción (opcional)</label>
    <div class="col-12 col-sm-8 col-lg-6">
        <input type="text" name="descripcion" maxlength="255" class="form-control" value="{{ old('descripcion', $venta->descripcion ?? '') }}">
    </div>
</div>
<div class="form-group row">
    <label class="col-12 col-sm-3 col-form-label text-sm-right">Productos</label>
    <div class="col-12 col-sm-8 col-lg-6">
        <div id="filas">
            @foreach ($filas as $i => $fila)
                <div class="d-flex mb-2 fila">
                    <select name="productos[{{ $i }}][producto_id]" class="form-control mr-2" aria-label="Producto" required>
                        <option value="">Selecciona un producto</option>
                        @foreach ($productos as $producto)
                            @php
                                // Al modificar, lo que ya lleva esta venta también está disponible
                                $disponible = $producto->cantidad;
                                foreach ($guardados as $guardado) {
                                    if ($guardado['producto_id'] == $producto->id) {
                                        $disponible = $disponible + $guardado['cantidad'];
                                    }
                                }
                            @endphp
                            <option value="{{ $producto->id }}" @selected(($fila['producto_id'] ?? '') == $producto->id)>{{ $producto->producto }} ({{ $producto->serie }}) - ${{ number_format($producto->precio, 2) }} - hay {{ $disponible }}</option>
                        @endforeach
                    </select>
                    <input type="number" name="productos[{{ $i }}][cantidad]" class="form-control mr-2" style="max-width:90px" min="1" step="1" aria-label="Cantidad" required value="{{ $fila['cantidad'] ?? 1 }}">
                    <button type="button" class="btn btn-danger quitar" aria-label="Quitar producto">X</button>
                </div>
            @endforeach
        </div>
        <button type="button" id="agregar" class="btn btn-success btn-sm">+ Agregar producto</button>
    </div>
</div>

<script>
    // Agregar y quitar productos de la venta
    const filas = document.getElementById('filas');
    let siguiente = {{ count($filas) }};

    document.getElementById('agregar').addEventListener('click', function () {
        const fila = filas.querySelector('.fila').cloneNode(true);
        const producto = fila.querySelector('select');
        const cantidad = fila.querySelector('input');
        producto.name = 'productos[' + siguiente + '][producto_id]';
        producto.value = '';
        cantidad.name = 'productos[' + siguiente + '][cantidad]';
        cantidad.value = 1;
        filas.appendChild(fila);
        siguiente++;
    });

    filas.addEventListener('click', function (e) {
        // Siempre queda al menos una fila
        if (e.target.classList.contains('quitar') && filas.querySelectorAll('.fila').length > 1) {
            e.target.closest('.fila').remove();
        }
    });
</script>
