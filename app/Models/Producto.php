<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Producto extends Model
{
    use HasFactory;

    protected $table = 'producto';
    protected $primaryKey = 'id_prodPK';
    public $timestamps = false;

    protected $fillable = [
        'nom_prod', 'pre_prod', 'id_disFK', 'id_tipoprodFK'
    ];

    // Relación: un producto pertenece a un distribuidor
    public function distribuidor() {
        return $this->belongsTo(Distribuidor::class, 'id_disFK', 'id_disPK');
    }

    // Relación: un producto pertenece a un tipo de producto
    public function tipo() {
        return $this->belongsTo(TipoProd::class, 'id_tipoprodFK', 'id_tipoprodPK');
    }
}
