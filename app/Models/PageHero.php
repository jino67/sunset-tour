<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PageHero extends Model
{
    protected $fillable = [
        'page',
        'eyebrow',
        'titre',
        'titre_accent',
        'sous_titre',
        'image',
        'video',
    ];

    /**
     * Libellés lisibles des pages éditables (jeu fixe).
     */
    public const PAGES = [
        'accueil' => 'Accueil',
        'presentation' => 'Présentation',
        'privatisation' => 'Privatisation',
    ];

    /**
     * Récupère (ou instancie à vide) le hero d'une page · jamais de null côté vue.
     */
    public static function pour(string $page): self
    {
        return static::firstOrNew(['page' => $page]);
    }
}
