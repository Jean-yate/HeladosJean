<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
    public function index()
    {
        return view('pages.index'); // Tu página pública
    }

    public function home()
    {
        $user = Auth::user();

        if (!$user) {
            return redirect()->route('login');
}

        if ($user->id_rolFK == 1) {
            return redirect()->route('admin.index');
        } elseif ($user->id_rolFK == 2) {
            return redirect()->route('empleado.index');
        } elseif ($user->id_rolFK == 3) {
            return redirect()->route('cliente.index');
        } else {
            Auth::logout();
            return redirect()->route('login');
}
    }
}
