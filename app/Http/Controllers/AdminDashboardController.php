<?php

namespace App\Http\Controllers;

use App\Models\Usuario;
use App\Models\Producto;
use App\Models\Distribuidor;
use App\Models\TipoProd;

class AdminDashboardController extends Controller
{
    public function index()
    {
        return view('admin.index', [
            'totalUsuarios' => Usuario::count(),
            'totalClientes' => Usuario::where('id_rolFK', 3)->count(),
            'totalEmpleados' => Usuario::where('id_rolFK', 2)->count(),
            'usuarios' => Usuario::all(),
            'totalProductos' => Producto::count(),
            'totalDistribuidores' => Distribuidor::count(),
            'totalTipos' => TipoProd::count(),
            'productos' => Producto::with(['tipo', 'distribuidor'])->get(),
            'distribuidores' => Distribuidor::all(),
            'tipos' => TipoProd::all(),
        ]);
    }
}
