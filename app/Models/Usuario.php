<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Usuario extends Authenticatable
{
    use Notifiable;

    protected $table = 'usuario'; 
    protected $primaryKey = 'id_usPK';
    public $timestamps = false;

    protected $fillable = [
        'nom_us',
        'ape_us',
        'corr_us',
        'contrasena_us',
        'tel_us',
        'id_rolFK',
    ];

    protected $hidden = [
        'contrasena_us', 'remember_token',
    ];

    public function getAuthPassword()
    {
        return $this->contrasena_us;  // ← Laravel usará este campo para verificar contraseñas
    }
}

