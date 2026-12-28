<table>
    <thead>
        <tr>
            <th colspan="9" style="background-color: #0f172a; color: #ffffff; font-size: 14px; font-weight: bold;">REPORTE DE REPARACIONES</th>
        </tr>
        <tr>
            <th colspan="5">Fecha de emisión: {{ now()->format('d/m/Y H:i') }}</th>
            <th colspan="4">Total de registros: {{ count($reparaciones) }}</th>
        </tr>
        <tr>
            <th style="background-color: #1e293b; color: #ffffff; font-weight: bold; border: 1px solid #0f172a;">Folio</th>
            <th style="background-color: #1e293b; color: #ffffff; font-weight: bold; border: 1px solid #0f172a;">Fecha</th>
            <th style="background-color: #1e293b; color: #ffffff; font-weight: bold; border: 1px solid #0f172a;">Cliente</th>
            <th style="background-color: #1e293b; color: #ffffff; font-weight: bold; border: 1px solid #0f172a;">Atiende</th>
            <th style="background-color: #1e293b; color: #ffffff; font-weight: bold; border: 1px solid #0f172a;">Equipo</th>
            <th style="background-color: #1e293b; color: #ffffff; font-weight: bold; border: 1px solid #0f172a;">Serie</th>
            <th style="background-color: #1e293b; color: #ffffff; font-weight: bold; border: 1px solid #0f172a;">Falla</th>
            <th style="background-color: #1e293b; color: #ffffff; font-weight: bold; border: 1px solid #0f172a;">Estado</th>
            <th style="background-color: #1e293b; color: #ffffff; font-weight: bold; border: 1px solid #0f172a;">Costo</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($reparaciones as $reparacion)
            <tr>
                <td data-type="s" style="border: 1px solid #cbd5e1;">{{ $reparacion->folio }}</td>
                <td data-type="s" style="border: 1px solid #cbd5e1;">{{ $reparacion->created_at->format('d/m/Y') }}</td>
                <td data-type="s" style="border: 1px solid #cbd5e1;">{{ $reparacion->cliente->nombre }} {{ $reparacion->cliente->apellido_paterno }}</td>
                <td data-type="s" style="border: 1px solid #cbd5e1;">{{ $reparacion->empleado->nombre }} {{ $reparacion->empleado->apellido_paterno }}</td>
                <td data-type="s" style="border: 1px solid #cbd5e1;">{{ $reparacion->equipo }}</td>
                <td data-type="s" style="border: 1px solid #cbd5e1;">{{ $reparacion->serie ?? 'Sin serie' }}</td>
                <td data-type="s" style="border: 1px solid #cbd5e1;">{{ $reparacion->falla }}</td>
                <td data-type="s" style="border: 1px solid #cbd5e1;">{{ $reparacion->estado }}</td>
                <td style="border: 1px solid #cbd5e1;">{{ $reparacion->costo }}</td>
            </tr>
        @endforeach
    </tbody>
</table>
