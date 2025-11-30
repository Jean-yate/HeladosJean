<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Usuario;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    // Mostrar formulario de login
    public function showLogin()
    {
        return view('auth.login');
    }

    // Procesar login
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'corr_us' => 'required|email',
            'contrasena_us' => 'required',
        ]);

        $user = Usuario::where('corr_us', $credentials['corr_us'])->first();

        if ($user && Hash::check($credentials['contrasena_us'], $user->contrasena_us)) {
            Auth::login($user);
            $request->session()->regenerate();
            return redirect()->route('home');
        


            // Redirigir según rol
            if ($user->id_rolFK == 1) {
                return redirect()->route('admin.index');
            } elseif ($user->id_rolFK == 2) {
                return redirect()->route('empleado.index');
            } elseif ($user->id_rolFK == 3) {
                return redirect()->route('cliente.index');
            } else {
                Auth::logout();
                return redirect()->route('login')->withErrors(['corr_us' => 'Rol no válido.']);
            }
        }

        return back()->withErrors(['corr_us' => 'Credenciales incorrectas.']);
    }

    // Mostrar registro
    public function showRegister()
    {
        return view('auth.register');
    }

    // Procesar registro
    public function register(Request $request)
    {
        $validated = $request->validate([
            'nom_us' => 'required|string|max:50',
            'ape_us' => 'required|string|max:50',
            'corr_us' => 'required|email|unique:usuario,corr_us',
            'contrasena_us' => 'required|string|min:6|confirmed',
            'tel_us' => 'required|numeric',
            'id_rolFK' => 'required|integer',
        ]);

        $user = Usuario::create([
            'nom_us' => $validated['nom_us'],
            'ape_us' => $validated['ape_us'],
            'corr_us' => $validated['corr_us'],
            'contrasena_us' => Hash::make($validated['contrasena_us']),
            'tel_us' => $validated['tel_us'],
            'id_rolFK' => $validated['id_rolFK'],
        ]);

        Auth::login($user);

        // Redirigir según rol
        if ($user->id_rolFK == 1) {
            return redirect()->route('admin.index');
        } elseif ($user->id_rolFK == 2) {
            return redirect()->route('empleado.index');
        } elseif ($user->id_rolFK == 3) {
            return redirect()->route('cliente.index');
        }
    }

    // Logout
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }
}
