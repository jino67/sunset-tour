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
    ];

    protected $casts = [
        'date_heure' => 'datetime',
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

    public function scopeAVenir($query)
    {
        return $query->where('date_heure', '>=', now())->orderBy('date_heure');
    }
}
