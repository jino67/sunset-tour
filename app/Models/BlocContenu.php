<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BlocContenu extends Model
{
    protected $fillable = [
        'section',
        'icone',
        'titre',
        'texte',
        'items',
        'ordre',
        'actif',
    ];

    protected $casts = [
        'items' => 'array',
        'actif' => 'boolean',
    ];

    /**
     * Sections éditables + libellé et description des champs utilisés.
     */
    public const SECTIONS = [
        'services' => 'Services entreprise (Nos Offres)',
        'prestations' => 'Prestations privatisation',
        'occasions' => 'Occasions (Accueil & Privatisation)',
        'chiffres' => 'Chiffres clés (Privatisation)',
    ];

    /**
     * Blocs actifs d'une section, dans l'ordre d'affichage choisi.
     */
    public function scopeSection($query, string $section)
    {
        return $query->where('section', $section)
            ->where('actif', true)
            ->orderBy('ordre')
            ->orderBy('id');
    }
}
