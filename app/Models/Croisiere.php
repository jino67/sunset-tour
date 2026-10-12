<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Croisiere extends Model
{
    protected $fillable = [
        'titre',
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
        return route('reservation', ['croisiere' => $this->id]);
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
        return $query->whereNull('archivee_le')
            ->where('date_heure', '>=', now())
            ->orderBy('date_heure');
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
        return $query->whereNull('archivee_le');
    }
}
