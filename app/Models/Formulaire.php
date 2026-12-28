<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Document de suivi que remplissent les commerciaux (suivi commercial,
 * suivi communication…). Ses champs se modifient en back-office, sans
 * développement : c'est le souhait du cahier des charges, partie 6.3.
 */
class Formulaire extends Model
{
    protected $fillable = ['cle', 'titre', 'description', 'actif', 'ordre'];

    protected function casts(): array
    {
        return ['actif' => 'boolean'];
    }

    public function getRouteKeyName(): string
    {
        return 'cle';
    }

    public function champs()
    {
        return $this->hasMany(FormulaireChamp::class)->orderBy('ordre')->orderBy('id');
    }

    /** Champs proposés à la saisie (une rubrique désactivée garde ses données). */
    public function champsActifs()
    {
        return $this->champs()->where('actif', true);
    }

    public function saisies()
    {
        return $this->hasMany(Saisie::class);
    }

    public function scopeActifs($query)
    {
        return $query->where('actif', true)->orderBy('ordre');
    }
}
