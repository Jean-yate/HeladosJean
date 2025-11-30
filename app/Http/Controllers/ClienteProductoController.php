<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ClienteProductoController extends ProductoController
{

    // ❌ Cliente NO crea
    public function create()
    {
        abort(403);
    }

    public function store(Request $request)
    {
        abort(403);
    }

    // ❌ Cliente NO edita
    public function edit($id)
    {
        abort(403);
    }

    public function update(Request $request, $id)
    {
        abort(403);
    }

    // ❌ Cliente NO elimina
    public function destroy($id)
    {
        abort(403);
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