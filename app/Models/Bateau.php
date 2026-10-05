<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Bateau extends Model
{
    protected $fillable = [
        'nom',
        'description',
        'capacite',
        'image',
        'ordre',
        'actif',
    ];

    protected $casts = [
        'capacite' => 'integer',
        'actif' => 'boolean',
    ];

    /**
     * Embarcations visibles sur le site, dans l'ordre d'affichage choisi en back-office.
     */
    public function scopeActifs($query)
    {
        return $query->where('actif', true)->orderBy('ordre')->orderBy('id');
    }
}
