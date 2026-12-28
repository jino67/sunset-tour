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
        'croisiere_id',
        'prenom',
        'nom',
        'email',
        'telephone',
        'date_naissance',
        'organisation',
        'fonction',
        'interet',
        'pass',
        'nombre_enfants',
        'enfants',
        'paiement_statut',
        'present_le',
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
        'enfants' => 'array',
        'nombre_enfants' => 'integer',
        'present_le' => 'datetime',
    ];

    /**
     * Pass proposés dans le formulaire. Le Pass Enfant n'y figure pas : il se
     * déduit des enfants déclarés (cahier des charges du 9 décembre 2026).
     */
    public const PASS = [
        'vip' => 'Pass VIP',
        'standard' => 'Pass Standard',
    ];

    /** Réglement saisi à la main pour une inscription prise par téléphone. */
    public const PAIEMENT_STATUTS = [
        'non_paye' => 'Non payé',
        'acompte' => 'Acompte payé',
        'solde' => 'Soldé',
    ];

    public function croisiere()
    {
        return $this->belongsTo(Croisiere::class);
    }

    public function passLibelle(): ?string
    {
        return self::PASS[$this->pass] ?? null;
    }

    /** @return list<string> */
    public function nomsEnfants(): array
    {
        return array_values(array_filter(array_map('trim', (array) $this->enfants), 'strlen'));
    }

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
