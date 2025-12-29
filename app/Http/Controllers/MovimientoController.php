<?php

namespace App\Http\Controllers;

use App\Models\Movimiento;
use Illuminate\Http\Request;

class MovimientoController extends Controller
{
    public function index()
    {
        $movimientos = Movimiento::with(['documento', 'deDepartamento', 'aDepartamento'])->latest()->get();
        return view('movimientos.index', compact('movimientos'));
    }
}
