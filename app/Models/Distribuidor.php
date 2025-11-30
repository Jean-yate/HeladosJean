<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Distribuidor extends Model
{
    use HasFactory;

    protected $table = 'distribuidor';
    protected $primaryKey = 'id_disPK';
    public $timestamps = false;

    protected $fillable = ['nom_dis'];

    // Relación: un distribuidor tiene muchos productos
    public function productos() {
        return $this->hasMany(Producto::class, 'id_disFK', 'id_disPK');
    }
}
