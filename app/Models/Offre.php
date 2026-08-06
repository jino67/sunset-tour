<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Offre extends Model
{
    protected $fillable = [
        'titre',
        'accroche',
        'description',
        'prix_a_partir_de',
        'inclus',
        'image',
        'ordre',
        'actif',
    ];

    protected $casts = [
        'inclus' => 'array',
        'actif' => 'boolean',
    ];

    public function scopeActives($query)
    {
        return $query->where('actif', true)->orderBy('ordre');
    }
}
