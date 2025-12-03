<?php

namespace App\Http\Controllers;
class AdminProductoController extends ProductoController
{

    protected function viewPath($view)
    {
        return "admin.$view";
    }

    protected function routeName($route)
    {
        return "admin.$route";
    }
}