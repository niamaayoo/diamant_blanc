<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Categorie extends Model
{
    protected $table = 'categories';

    // La table n'a pas de colonnes created_at / updated_at
    public $timestamps = false;

    protected $fillable = [
        'nom',
        'ordre',
    ];

    // Une catégorie contient plusieurs plats
    public function plats()
    {
        return $this->hasMany(Plat::class, 'categorie_id');
    }
}
