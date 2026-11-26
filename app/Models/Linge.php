<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Linge extends Model
{
    protected $table = 'linges';

    protected $primaryKey = 'idl';

    protected $fillable = [
        'idd',
        'idp',
        'taille',
        'quantite',
        'prixu',
    ];

    public function demandes()
    {
        return $this->belongsTo(Demande::class, 'idd', 'idd');
    }

    public function produits()
    {
        return $this->belongsTo(Produit::class, 'idp', 'idp');
    }
}
