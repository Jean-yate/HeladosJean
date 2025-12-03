<?php

namespace App\Http\Controllers;

class EmpleadoProductoController extends ProductoController{
    public function destroy($id)
    {
        abort(403, 'No tienes permiso para eliminar productos');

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
