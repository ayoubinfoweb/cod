<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Demande extends Model
{
    protected $table = 'demandes';

    protected $primaryKey = 'idd';

    protected $fillable = [
        'nomc',
        'adresse',
        'tele',
        'dated',
        'statut',
        'mtotal',
    ];

    public function lignes()
    {
        return $this->hasMany(Linge::class, 'idd', 'idd');
    }
}
