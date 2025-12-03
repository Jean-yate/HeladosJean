<?php

namespace App\Http\Controllers;

use App\Models\TipoProd;
use Illuminate\Http\Request;

abstract class TipoprodController extends Controller
{
    public function index()
    {
        $tipos = TipoProd::all();
        return view($this->viewPath('tipoprod.index'), compact('tipos'));
    }

    public function create()
    {
        return view($this->viewPath('tipoprod.create'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nom_tipoprod' => 'required|max:255',
        ]);

        TipoProd::create($request->only('nom_tipoprod'));

        return redirect()
            ->route($this->routeName('tipoprod.index'))
            ->with('success', 'Tipo de producto creado correctamente');
    }

    public function edit(TipoProd $tipoprod)
    {
        return view($this->viewPath('tipoprod.edit'), [
            'tipo' => $tipoprod
        ]);
    }

    public function update(Request $request, TipoProd $tipoprod)
    {
        $request->validate([
            'nom_tipoprod' => 'required|max:255',
        ]);

        $tipoprod->update($request->only('nom_tipoprod'));

        return redirect()
            ->route($this->routeName('tipoprod.index'))
            ->with('success', 'Tipo de producto actualizado correctamente');
    }

    public function destroy(TipoProd $tipoprod)
    {
        $tipoprod->delete();

        return redirect()
            ->route($this->routeName('tipoprod.index'))
            ->with('success', 'Tipo de producto eliminado');
    }
    protected abstract function viewPath($view);
    protected abstract function routeName($route);
}
