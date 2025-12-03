<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;



class TipoProd extends Model
{
    use HasFactory;
    protected $table = 'tipo_prod';
    protected $primaryKey = 'id_tipoprodPK';
    public $timestamps = false;

    protected $fillable = ['nom_tipoprod'];

    public function getRouteKeyName()
    {
        return 'id_tipoprodPK';
    }

    // Relación: un tipo de producto tiene muchos productos
    public function productos() {
        return $this->hasMany(Producto::class, 'id_tipoprodFK', 'id_tipoprodPK');
    }
}
