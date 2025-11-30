<?php

namespace App\Http\Controllers;
use App\Models\Producto;
use App\Http\Controllers\AuthController;


class ClienteDashboardController extends Controller
{
    // dashboard simple
    public function index()
    {
        $productos = Producto::all();
        return view('cliente.index', compact('productos'));
    }

    protected function viewPath($view)
    {
        return "cliente.$view";
    }

    protected function routeName($route)
    {
        return "cliente.$route";
    }
}