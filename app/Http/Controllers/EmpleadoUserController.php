<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EmpleadoUserController extends UserController
{
    public function dashboard()
    {
        $usuario = Auth::user(); 
        return view('empleado.dashboard', compact('usuario'));
    }

    public function edit($id)
    {
        if ($id != Auth::id()) { 
            abort(403, 'Solo puedes editar tu propio usuario');
        }

        return parent::edit($id);
    }

    public function update(Request $request, $id)
    {
        if ($id != Auth::id()) {
            abort(403, 'Solo puedes actualizar tu propio usuario');
        }

        return parent::update($request, $id);
    }

    public function destroy($id)
    {
        abort(403, 'No tienes permiso para eliminar usuarios');
    }

    protected function viewPath($view)
    {
        return "empleado.$view";
    }

    protected function routeName($route)
    {
        return "empleado.$route";
    }
}