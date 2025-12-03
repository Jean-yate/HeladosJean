<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Rol extends Model
{
    protected $table = 'rol';
    protected $primaryKey = 'id_rolPK';
    public $timestamps = false;

    protected $fillable = ['nom_rol'];

    // Relación: un rol tiene muchos usuarios
    public function usuarios() {
        return $this->hasMany(Usuario::class, 'id_rolFK', 'id_rolPK');
    }
}
