<?php

namespace App\Http\Controllers;

abstract class Controller
{
    protected function render($view, $data= []){
        return view($view, $data);
    }
}
