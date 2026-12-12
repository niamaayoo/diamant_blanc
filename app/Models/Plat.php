<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Plat extends Model
{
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

    public function categorie()
    {
        return $this->belongsTo(Categorie::class, 'categorie_id');
    }

    public function getPrixFormatAttribute(): string
    {
        $prix = (float) $this->prix;

        if ($prix == floor($prix)) {
            return number_format($prix, 0, ',', ' ') . ' DH';
        }

        return number_format($prix, 2, ',', ' ') . ' DH';
    }

    public function getPrixInputAttribute(): string
    {
        return rtrim(
            rtrim(number_format((float) $this->prix, 2, '.', ''), '0'),
            '.'
        );
    }
}