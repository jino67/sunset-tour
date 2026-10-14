<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Contact collecté par la page de découverte, celle que vise le QR code
 * partagé sur les flyers, les affiches et les réseaux.
 *
 * Distinct d'une réservation : ici personne ne s'engage sur une date, on
 * recueille seulement de quoi rappeler la personne.
 */
class Prospect extends Model
{
    protected $fillable = [
        'prenom',
        'nom',
        'email',
        'telephone',
        'date_naissance',
        'organisation',
        'fonction',
        'interet',
        'message',
        'consentement_offres',
        'source',
        'campagne',
        'lu',
    ];

    protected $casts = [
        'date_naissance' => 'date',
        'consentement_offres' => 'boolean',
        'lu' => 'boolean',
    ];

    public function nomComplet(): string
    {
        return trim($this->prenom.' '.$this->nom);
    }

    public function scopeNonLus($query)
    {
        return $query->where('lu', false);
    }

    public function scopeRecents($query)
    {
        return $query->orderByDesc('created_at');
    }

    /**
     * Un même visiteur peut remplir le formulaire deux fois (flyer puis
     * affiche). On s'appuie sur l'email pour ne compter qu'un contact.
     */
    public function scopeRecherche($query, ?string $terme)
    {
        if (blank($terme)) {
            return $query;
        }

        $motif = '%'.$terme.'%';

        return $query->where(fn ($q) => $q
            ->where('nom', 'like', $motif)
            ->orWhere('prenom', 'like', $motif)
            ->orWhere('email', 'like', $motif)
            ->orWhere('organisation', 'like', $motif)
            ->orWhere('telephone', 'like', $motif));
    }
}
