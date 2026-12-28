<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

/**
 * Un champ d'un formulaire de suivi. La clé est fixée à la création et sert
 * à ranger les réponses : renommer le libellé ne perd rien.
 */
class FormulaireChamp extends Model
{
    public const TYPES = [
        'section' => 'Titre de partie (sans réponse)',
        'texte' => 'Texte court',
        'texte_long' => 'Texte long',
        'nombre' => 'Nombre',
        'montant' => 'Montant (FCFA)',
        'date' => 'Date',
        'telephone' => 'Téléphone',
        'email' => 'E-mail',
        'liste' => 'Liste de choix',
        'oui_non' => 'Oui / Non',
    ];

    protected $fillable = ['cle', 'libelle', 'type', 'options', 'obligatoire', 'aide', 'ordre', 'actif'];

    protected function casts(): array
    {
        return [
            'options' => 'array',
            'obligatoire' => 'boolean',
            'actif' => 'boolean',
        ];
    }

    public function formulaire()
    {
        return $this->belongsTo(Formulaire::class);
    }

    public function estSection(): bool
    {
        return $this->type === 'section';
    }

    public static function cleDepuis(string $libelle, Formulaire $formulaire): string
    {
        $base = Str::slug(Str::limit($libelle, 40, ''), '_') ?: 'champ';
        $cle = $base;
        $n = 2;
        while ($formulaire->champs()->where('cle', $cle)->exists()) {
            $cle = $base.'_'.$n++;
        }

        return $cle;
    }

    /** Règles de validation de la réponse ; `$strict` = envoi définitif (obligatoires exigés). */
    public function regles(bool $strict): array
    {
        $regles = [$strict && $this->obligatoire ? 'required' : 'nullable'];

        return array_merge($regles, match ($this->type) {
            'texte', 'telephone' => ['string', 'max:500'],
            'texte_long' => ['string', 'max:5000'],
            'nombre', 'montant' => ['integer', 'min:0', 'max:1000000000'],
            'date' => ['date'],
            'email' => ['email', 'max:150'],
            'liste' => [Rule::in($this->options ?? [])],
            'oui_non' => [Rule::in(['oui', 'non'])],
            default => [],
        });
    }

    /** Réponse lisible, pour les listes et les exports. */
    public function lisible(mixed $valeur): string
    {
        if ($valeur === null || $valeur === '') {
            return '';
        }

        return match ($this->type) {
            'date' => rescue(fn () => \Carbon\Carbon::parse($valeur)->format('d/m/Y'), (string) $valeur, false),
            'montant' => number_format((int) $valeur, 0, ',', ' ').' FCFA',
            'oui_non' => $valeur === 'oui' ? 'Oui' : 'Non',
            default => (string) $valeur,
        };
    }
}
