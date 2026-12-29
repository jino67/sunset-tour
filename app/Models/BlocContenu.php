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
        'image',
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
        'raisons' => 'Trois raisons (Accueil)',
    ];

    /**
     * Sections dont chaque bloc porte une photo (formulaire avec envoi de
     * fichier, vignette dans la liste).
     */
    public const SECTIONS_AVEC_IMAGE = ['raisons'];

    /**
     * Dossier des photos déposées depuis le back-office, sous `media/images/`.
     * Seules ces photos-là sont effacées quand on les remplace : les photos
     * d'origine (flotte/, croisieres/...) servent aussi ailleurs sur le site.
     */
    public const DOSSIER_IMAGES = 'contenus';

    public function imageDeposee(): bool
    {
        return is_string($this->image) && str_starts_with($this->image, self::DOSSIER_IMAGES.'/');
    }

    public function supprimerImageDeposee(): void
    {
        if ($this->imageDeposee()) {
            @unlink(public_path('media/images/'.$this->image));
        }
    }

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
