<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Offre extends Model
{
    protected $fillable = [
        'titre',
        'accroche',
        'description',
        'prix_a_partir_de',
        'inclus',
        'image',
        'ordre',
        'actif',
    ];

    protected $casts = [
        'inclus' => 'array',
        'actif' => 'boolean',
    ];

    public function scopeActives($query)
    {
        return $query->where('actif', true)->orderBy('ordre');
    }

    /**
     * Le pass applique aux enfants d'un groupe.
     *
     * Un groupe mixte n'a pas de prix unitaire unique : le client choisit un
     * pass pour les adultes, et chaque enfant est facture a ce tarif-la. On le
     * reconnait a son intitule plutot qu'a un drapeau en base, pour que le
     * client reste libre de renommer ou de recreer ses pass en back-office
     * sans qu'on ait a toucher au code. S'il n'existe pas, les enfants sont
     * simplement comptes au pass choisi.
     */
    public static function passEnfant(): ?self
    {
        return static::actives()->get()->first(
            fn (self $offre) => str_contains(mb_strtolower($offre->titre), 'enfant')
        );
    }

    public function estPassEnfant(): bool
    {
        return str_contains(mb_strtolower($this->titre), 'enfant');
    }

    /** Pass proposables pour des adultes : tout sauf le pass enfant. */
    public static function passAdultes()
    {
        return static::actives()->get()->reject(fn (self $offre) => $offre->estPassEnfant())->values();
    }
}
