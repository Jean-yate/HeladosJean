<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RoleMiddleware
{
    /**
     * Maneja la petición entrante.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @param  string  $role  Rol esperado (admin, empleado, cliente)
     * @return mixed
     */
    public function handle(Request $request, Closure $next, string $role)
    {
        // Si no está logueado, redirige al login
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $usuario = Auth::user();

        // Verifica si coincide el rol requerido con el del usuario
        if ($usuario->id_rolFK === $this->roleToId($role)) {
            return $next($request);
        }

        // Si no coincide, redirige a home (o podrías lanzar 403)
        return redirect()->route('home')->withErrors([
            'auth' => 'No tienes permisos para acceder a esta sección.',
        ]);
    }

    /**
     * Convierte el nombre de rol (string) en id_rolFK (int).
     */
    private function roleToId(string $role): int
    {
        return match ($role) {
            'admin' => 1,
            'empleado' => 2,
            'cliente' => 3,
            default => 3, // fallback a cliente
        };
    }
}