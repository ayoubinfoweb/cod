<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Produit extends Model
{
    protected $table = 'produits';
    protected $primaryKey = 'idp';

    protected $fillable = [
        'idc',
        'nomp',
        'description',
        'prix',
        'stock',
        'image',
        'image1',
        'image2',
    ];

    public function categories()
    {
        return $this->belongsTo(Categorie::class, 'idc', 'idc');
    }

    public function lignes()
    {
        return $this->hasMany(Linge::class, 'idp', 'idp');
    }
}
