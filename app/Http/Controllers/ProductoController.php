<?php

namespace App\Http\Controllers;

use App\Models\Producto;
use App\Models\Distribuidor;
use App\Models\TipoProd;
use Illuminate\Http\Request;

abstract class ProductoController extends Controller
{
    public function index()
    {
        $productos = Producto::with(['distribuidor', 'tipo'])->get();
        return view($this->viewPath('productos.index'), compact('productos'));
    }

    public function create()
    {
        return view($this->viewPath('productos.create'), [
            'distribuidores' => Distribuidor::all(),
            'tipos' => TipoProd::all()
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'nom_prod' => 'required|string|max:50',
            'pre_prod' => 'required|numeric',
            'id_disFK' => 'required|exists:distribuidor,id_disPK',
            'id_tipoprodFK' => 'required|exists:tipo_prod,id_tipoprodPK',
        ]);

        Producto::create($request->all());

        return redirect()->route($this->routeName('productos.index'))
            ->with('success', 'Producto creado correctamente');
    }

    public function edit($id)
    {
        return view($this->viewPath('productos.edit'), [
            'producto' => Producto::findOrFail($id),
            'distribuidores' => Distribuidor::all(),
            'tipos' => TipoProd::all()
        ]);
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nom_prod' => 'required|string|max:50',
            'pre_prod' => 'required|numeric',
            'id_disFK' => 'required|exists:distribuidor,id_disPK',
            'id_tipoprodFK' => 'required|exists:tipo_prod,id_tipoprodPK',
        ]);

        Producto::findOrFail($id)->update($request->all());

        return redirect()->route($this->routeName('productos.index'))
            ->with('success', 'Producto actualizado correctamente');
    }

    public function destroy($id)
    {
        Producto::findOrFail($id)->delete();

        return redirect()->route($this->routeName('productos.index'))
            ->with('success', 'Producto eliminado correctamente');
    }

    protected abstract function viewPath($view);
    protected abstract function routeName($route);
}
