<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

/**
 * Demande de privatisation, issue du bouton « Demander une proforma ».
 *
 * Volontairement separee de `Reservation` : une privatisation n'a ni pass, ni
 * place a decompter, ni billet d'embarquement, et son prix se negocie au lieu
 * de se calculer. Les faire cohabiter aurait rempli la table des reservations
 * de colonnes vides et fausse le decompte des places a bord.
 */
class DemandePrivatisation extends Model
{
    protected $table = 'demandes_privatisation';

    protected $fillable = [
        'reference',
        'nom',
        'prenom',
        'telephone',
        'email',
        'statut_demandeur',
        'organisation',
        'type_evenement',
        'nombre_personnes',
        'date_souhaitee',
        'commentaire',
        'statut',
        'notes',
        'lu',
    ];

    protected $casts = [
        'date_souhaitee' => 'date',
        'nombre_personnes' => 'integer',
        'lu' => 'boolean',
    ];

    public const STATUTS_DEMANDEUR = [
        'particulier' => 'Particulier',
        'entreprise' => 'Entreprise',
    ];

    public const STATUTS = [
        'nouvelle' => 'Nouvelle',
        'en_cours' => 'En cours',
        'proforma_envoye' => 'Proforma envoyée',
        'gagnee' => 'Confirmee',
        'perdue' => 'Sans suite',
    ];

    /**
     * Types d'evenement proposes par defaut.
     *
     * Le menu deroulant du formulaire est alimente en priorite par les
     * occasions editables en back-office (bloc de contenu « occasions » de la
     * page Privatisation), pour que le client puisse faire evoluer la liste
     * lui-meme. Ce jeu ne sert que de repli si ce bloc est vide, afin que le
     * formulaire ne se retrouve jamais avec un menu sans options.
     */
    public const TYPES_PAR_DEFAUT = [
        'Anniversaire',
        'Mariage ou demande en mariage',
        'EVJF ou EVG',
        'Soiree d\'entreprise',
        'Team building',
        'Reunion ou seminaire',
        'Bapteme ou fete de famille',
        'Autre evenement',
    ];

    /** Reference lisible, distincte de celle des reservations (PRIV-XXXXX). */
    public static function genererReference(): string
    {
        do {
            $reference = 'PRIV-'.strtoupper(Str::random(5));
        } while (static::where('reference', $reference)->exists());

        return $reference;
    }

    public function nomComplet(): string
    {
        return trim($this->prenom.' '.$this->nom);
    }

    public function statutLibelle(): string
    {
        return self::STATUTS[$this->statut] ?? $this->statut;
    }

    public function statutDemandeurLibelle(): string
    {
        return self::STATUTS_DEMANDEUR[$this->statut_demandeur] ?? $this->statut_demandeur;
    }

    /** Classes de badge ecrites en litteral, pour que Tailwind les genere. */
    public function statutBadge(): string
    {
        return match ($this->statut) {
            'gagnee' => 'bg-lagoongreen-600/15 text-lagoongreen-700',
            'perdue' => 'bg-red-500/10 text-red-600',
            'proforma_envoye' => 'bg-lagoon-900/10 text-lagoon-800',
            'en_cours' => 'bg-sunset-amber/20 text-lagoon-900',
            default => 'bg-sunset-coral/20 text-lagoon-900',
        };
    }

    /**
     * Lien WhatsApp pre-rempli pour rappeler le demandeur.
     *
     * Le zero initial d'un numero ivoirien se conserve apres l'indicatif
     * (07 11 11 16 26 donne 2250711111626) : le retirer a l'europeenne
     * produirait un numero que WhatsApp ne trouve pas.
     */
    public function lienWhatsApp(): ?string
    {
        // « +33 6 12… » garde son indicatif ; un numéro sans indicatif
        // (saisi avant la liste des pays) est ivoirien.
        $numero = \App\Support\Telephone::international($this->telephone);

        if ($numero === null) {
            return null;
        }

        $lignes = array_filter([
            'Bonjour '.$this->nomComplet().',',
            'Sunset Tour au sujet de votre demande de privatisation '.$this->reference.'.',
            $this->type_evenement ? 'Evenement : '.$this->type_evenement : null,
            $this->date_souhaitee ? 'Date souhaitee : '.$this->date_souhaitee->translatedFormat('d F Y') : null,
        ]);

        return 'https://wa.me/'.$numero.'?text='.rawurlencode(implode(PHP_EOL, $lignes));
    }

    public function scopeRecentes($query)
    {
        return $query->orderByDesc('created_at');
    }

    public function scopeParStatut($query, ?string $statut)
    {
        return $query->when($statut, fn ($q) => $q->where('statut', $statut));
    }
}
