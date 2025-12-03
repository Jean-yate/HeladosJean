<?php
namespace App\Http\Controllers;

use App\Models\Usuario;
use App\Models\Producto;
use App\Models\Distribuidor;
use App\Models\TipoProd;

class EmpleadoDashboardController extends Controller
{
    public function index()
    {
        return view('empleado.index', [
            'totalClientes' => Usuario::where('id_rolFK', 3)->count(),
            'totalProductos' => Producto::count(),
            'totalDistribuidores' => Distribuidor::count(),
            'totalTipos' => TipoProd::count(),
            'productos' => Producto::with(['tipo', 'distribuidor'])->get(),
            'distribuidores' => Distribuidor::all(),
            'tipos' => TipoProd::all(),
        ]);
    }
}

