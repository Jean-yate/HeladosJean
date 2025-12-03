<?php

namespace App\Http\Controllers;

use App\Models\Producto;

class PageController extends Controller
{
    public function inicio(){
        return view('pages.index');
    }
    public function catalogo() {
    $productos = Producto::with(['distribuidor', 'tipo'])->get();
    return view('pages.catalogo', compact('productos'));
    }


    public function nosotros()
    {
        return view('pages.sobrenosotros');
    }
    
}