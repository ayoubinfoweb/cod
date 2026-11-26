<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Categorie extends Model
{
    protected $table = 'categories';

    protected $primaryKey = 'idc';

    protected $fillable = [
        'nomc',
        'image',
    ];

    public function produits()
    {
        return $this->hasMany(Produit::class, 'idc', 'idc');
    }
}

