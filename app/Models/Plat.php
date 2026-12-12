<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Plat extends Model
{
    // La table n'a pas de colonnes created_at / updated_at
    public $timestamps = false;

    protected $fillable = [
        'nom',
        'description',
        'prix',
        'photo',
        'disponible',
        'categorie_id',
    ];

    protected function casts(): array
    {
        return [
            'disponible' => 'boolean',
        ];
    }

    // Un plat appartient à une catégorie
    public function categorie()
    {
        return $this->belongsTo(Categorie::class, 'categorie_id');
    }

    // Prix affiché dans le tableau : « 85 DH » ou « 85,50 DH »
    public function getPrixFormateAttribute(): string
    {
        $prix = (float) $this->prix;

        if ($prix === floor($prix)) {
            return number_format($prix, 0, ',', ' ') . ' DH';
        }

        return number_format($prix, 2, ',', ' ') . ' DH';
    }

    // Prix prêt à être mis dans un champ de formulaire : « 85 » ou « 85.5 »
    public function getPrixSaisieAttribute(): string
    {
        $prix = number_format((float) $this->prix, 2, '.', '');

        return rtrim(rtrim($prix, '0'), '.');
    }
}
