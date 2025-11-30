<?php

namespace App\Http\Controllers;
class AdminUserController extends UserController{
    protected function viewPath($view)
    {
        return "admin.$view";
    }

    protected function routeName($route)
    {
        return "admin.$route";
    }
}