<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Croisiere extends Model
{
    protected $fillable = [
        'titre',
        'type',
        'theme',
        'date_heure',
        'lieu_depart',
        'capacite_totale',
        'places_reservees',
        'statut',
        'recurrence',
        'image',
        'affichage_places_restantes',
        'archivee_le',
    ];

    protected $casts = [
        'date_heure' => 'datetime',
        'archivee_le' => 'datetime',
        'affichage_places_restantes' => 'boolean',
    ];

    /**
     * Types d'événement. Seule la billetterie se vend sur le site ; les autres
     * sont des sorties privées dont les invités s'enregistrent sur la page
     * Découvrir, et qui ont leur espace participants en back-office.
     */
    public const TYPE_BILLETTERIE = 'billetterie';

    public const TYPES = [
        'billetterie' => 'Croisière en billetterie',
        'privatisation' => 'Privatisation',
        'team_building' => 'Team building',
        'excursion' => "Excursion d'entreprise",
        'anniversaire' => 'Anniversaire ou célébration',
    ];

    public const STATUTS = [
        'ouverte' => 'Ouvert aux inscriptions',
        'complete' => 'Complet',
        'terminee' => 'Terminé',
        'annulee' => 'Annulé',
    ];

    public function participants()
    {
        return $this->hasMany(Prospect::class);
    }

    public function reservations()
    {
        return $this->hasMany(Reservation::class);
    }

    public function typeLibelle(): string
    {
        return self::TYPES[$this->type] ?? self::TYPES[self::TYPE_BILLETTERIE];
    }

    public function statutLibelle(): string
    {
        return self::STATUTS[$this->statut] ?? ucfirst((string) $this->statut);
    }

    public function estEnBilletterie(): bool
    {
        return $this->typeCle() === self::TYPE_BILLETTERIE;
    }

    /** Clé du type, une date antérieure à la colonne comptant comme billetterie. */
    public function typeCle(): string
    {
        return $this->type ?: self::TYPE_BILLETTERIE;
    }

    /** Libellé de sortie lisible dans un menu : « Samedi 13 décembre 2026 - 15h00 ». */
    public function libelleSortie(): string
    {
        $date = $this->date_heure
            ? ucfirst($this->date_heure->translatedFormat('l j F Y')).' - '.$this->date_heure->format('H\hi')
            : '';

        return trim($this->titre.($date ? ' · '.$date : ''));
    }

    /** Un événement accepte encore des inscriptions sur la page Découvrir. */
    public function accepteInscriptions(): bool
    {
        return $this->statut === 'ouverte'
            && ! $this->estArchivee()
            && ! $this->estPassee()
            && ! $this->estComplete();
    }

    public function placesRestantes(): int
    {
        return max(0, $this->capacite_totale - $this->places_reservees);
    }

    public function estComplete(): bool
    {
        return $this->statut === 'complete' || $this->placesRestantes() === 0;
    }

    /**
     * Lien de partage d'une croisiere.
     *
     * Pointe sur le formulaire de reservation deja pre-rempli avec cette date,
     * et non sur le calendrier : une personne qui recoit ce lien par message
     * veut s'inscrire a CETTE sortie, pas chercher laquelle c'etait.
     */
    public function lienPartage(): string
    {
        // Une sortie privée ne se réserve pas : ses invités s'enregistrent sur
        // la page Découvrir, la sortie déjà choisie dans le formulaire.
        return $this->estEnBilletterie()
            ? route('reservation', ['croisiere' => $this->id])
            : route('decouvrir', ['sortie' => $this->id]).'#rester-informe';
    }

    /**
     * Proportion reelle de l'affiche (largeur / hauteur), lue sur le fichier.
     *
     * Les affiches arrivent dans des formats varies : carre, portrait, parfois
     * paysage. Plutot que d'imposer une case et de recadrer, ou de laisser des
     * bandes vides, chaque carte prend la forme de son affiche. Il n'y a alors
     * ni rognage ni remplissage, quel que soit le format depose.
     *
     * Rend null si le fichier manque : la vue retombe alors sur une case carree.
     * Le resultat est garde en memoire pour la duree de la requete, une page
     * affichant plusieurs fois la meme image.
     */
    public function ratioImage(): ?float
    {
        static $connus = [];

        if (blank($this->image)) {
            return null;
        }

        if (array_key_exists($this->image, $connus)) {
            return $connus[$this->image];
        }

        $fichier = public_path('media/images/'.$this->image);
        $ratio = null;

        if (is_file($fichier)) {
            $taille = @getimagesize($fichier);
            if ($taille && $taille[0] > 0 && $taille[1] > 0) {
                $ratio = round($taille[0] / $taille[1], 4);
            }
        }

        return $connus[$this->image] = $ratio;
    }

    /** Valeur prete pour `style="aspect-ratio: ..."`, carre par defaut. */
    public function ratioCss(): string
    {
        return (string) ($this->ratioImage() ?? 1);
    }

    /** La date de depart est encore devant nous. */
    public function estPassee(): bool
    {
        return $this->date_heure !== null && $this->date_heure->isPast();
    }

    public function estArchivee(): bool
    {
        return $this->archivee_le !== null;
    }

    /**
     * Croisieres a venir : ce qui est encore vendable. Sert au compte a
     * rebours, au selecteur du formulaire, aux statistiques et au chatbot,
     * c'est-a-dire partout ou proposer une date passee serait une erreur.
     */
    public function scopeAVenir($query)
    {
        return $query->billetterie()
            ->whereNull('archivee_le')
            ->where('statut', '!=', 'terminee')
            ->where('date_heure', '>=', now())
            ->orderBy('date_heure');
    }

    /** Croisières vendues au public. Les sorties privées n'y figurent jamais. */
    public function scopeBilletterie($query)
    {
        return $query->where('type', self::TYPE_BILLETTERIE);
    }

    /** Tous les événements à venir, privés compris : pour le back-office. */
    public function scopeProchains($query)
    {
        return $query->whereNull('archivee_le')
            ->where('statut', '!=', 'terminee')
            ->where('date_heure', '>=', now())
            ->orderBy('date_heure');
    }

    /**
     * Événements proposés sur la page Découvrir (« Prochaines sorties » et menu
     * « Sortie concernée ») : à venir, ouverts, et pas encore pleins. Un
     * événement Complet ou Terminé n'est plus proposé.
     */
    public function scopeOuvertsAuxInscriptions($query)
    {
        return $query->prochains()
            ->where('statut', 'ouverte')
            ->whereColumn('places_reservees', '<', 'capacite_totale');
    }

    /**
     * Croisieres visibles sur le site, passees comprises.
     *
     * Une date passee ne quitte le site que lorsqu'on l'archive : c'est un
     * geste volontaire, jamais un effet du calendrier. Elle s'affiche alors
     * dans un bloc « Dates passees », sans compte a rebours ni bouton de
     * reservation, parce qu'on ne monte pas a bord d'une croisiere d'hier.
     */
    public function scopeEnLigne($query)
    {
        return $query->billetterie()->whereNull('archivee_le');
    }
}
