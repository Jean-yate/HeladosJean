<?php 

namespace App\Http\Controllers;

use App\Models\Usuario;
use App\Models\Rol;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

abstract class UserController extends Controller
{
    public function index()
    {
        $usuarios = Usuario::all();
        return view($this->viewPath('usuarios.index'), compact('usuarios'));
    }

    public function show($id)
    {
        $usuario = Usuario::findOrFail($id);
        return view($this->viewPath('usuarios.show'), compact('usuario'));
    }

    public function create()
    {
        $roles = Rol::all();
        return view($this->viewPath('usuarios.create'), compact('roles'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nom_us' => 'required|string|max:50',
            'ape_us' => 'required|string|max:50',
            'corr_us' => 'required|email|unique:usuario,corr_us',
            'contrasena_us' => 'required|string|min:6',
            'tel_us' => 'required|numeric',
            'id_rolFK' => 'required|exists:rol,id_rolPK',
        ]);

        Usuario::create([
            'nom_us' => $request->nom_us,
            'ape_us' => $request->ape_us,
            'corr_us' => $request->corr_us,
            'contrasena_us' => Hash::make($request->contrasena_us),
            'tel_us' => $request->tel_us,
            'id_rolFK' => $request->id_rolFK,
        ]);

        return redirect()->route($this->routeName('usuarios.index'))
            ->with('success', 'Usuario creado correctamente');
    }

    public function edit($id)
    {
        $usuario = Usuario::findOrFail($id);
        $roles = Rol::all();

        return view($this->viewPath('usuarios.edit'), compact('usuario', 'roles'));
    }

    public function update(Request $request, $id)
    {
        $usuario = Usuario::findOrFail($id);

        $request->validate([
            'nom_us' => 'required|string|max:50',
            'ape_us' => 'required|string|max:50',
            'corr_us' => 'required|email|unique:usuario,corr_us,' . $usuario->id_usPK . ',id_usPK',
            'contrasena_us' => 'nullable|string|min:6',
            'tel_us' => 'required|numeric',
            'id_rolFK' => 'required|exists:rol,id_rolPK',
        ]);

        $usuario->update([
            'nom_us' => $request->nom_us,
            'ape_us' => $request->ape_us,
            'corr_us' => $request->corr_us,
            'tel_us' => $request->tel_us,
            'id_rolFK' => $request->id_rolFK,
        ]);

        if ($request->filled('contrasena_us')) {
            $usuario->contrasena_us = Hash::make($request->contrasena_us);
            $usuario->save();
        }

        return redirect()->route($this->routeName('usuarios.index'))
            ->with('success', 'Usuario actualizado correctamente');
    }

    public function destroy($id)
    {
        Usuario::findOrFail($id)->delete();

        return redirect()->route($this->routeName('usuarios.index'))
            ->with('success', 'Usuario eliminado correctamente');
    }

    // ABSTRACT PARA POLIMORFISMO
    protected abstract function viewPath($view);
    protected abstract function routeName($route);
}
