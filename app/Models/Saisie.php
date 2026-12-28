<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Une saisie d'un commercial dans un formulaire de suivi : brouillon tant
 * qu'elle n'est pas envoyée, et toujours modifiable par son auteur.
 */
class Saisie extends Model
{
    public const STATUTS = ['brouillon' => 'Brouillon', 'envoyee' => 'Envoyée'];

    protected $fillable = ['formulaire_id', 'commercial_id', 'statut', 'valeurs', 'envoyee_le'];

    protected function casts(): array
    {
        return [
            'valeurs' => 'array',
            'envoyee_le' => 'datetime',
        ];
    }

    public function formulaire()
    {
        return $this->belongsTo(Formulaire::class);
    }

    public function commercial()
    {
        return $this->belongsTo(Commercial::class);
    }

    public function valeur(string $cle): mixed
    {
        return $this->valeurs[$cle] ?? null;
    }

    public function estBrouillon(): bool
    {
        return $this->statut === 'brouillon';
    }

    /** Les trois premières réponses non vides : l'aperçu d'une ligne de liste. */
    public function apercu($champs, int $nombre = 3): string
    {
        return collect($champs)
            ->reject(fn (FormulaireChamp $c) => $c->estSection())
            ->map(fn (FormulaireChamp $c) => $c->lisible($this->valeur($c->cle)))
            ->filter()
            ->take($nombre)
            ->implode(' · ');
    }
}
