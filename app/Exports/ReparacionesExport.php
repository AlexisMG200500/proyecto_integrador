<?php

namespace App\Exports;

use App\Models\Reparacion;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;

class ReparacionesExport implements FromView, ShouldAutoSize
{
    public function view(): View{
        return view('reparaciones.export',[
            'reparaciones'=>Reparacion::with(['cliente','empleado'])->get()
        ]);
    }
}
