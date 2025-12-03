<?php

namespace App\Http\Controllers;
class AdminTipoprodController extends TipoprodController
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