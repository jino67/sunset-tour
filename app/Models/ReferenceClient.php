<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Un client ou partenaire affiche dans « Ils nous font confiance ».
 *
 * Le nom de classe porte le suffixe `Client` parce que `Reference` seul est
 * trop proche d'un mot reserve pour se lire clairement dans le code.
 */
class ReferenceClient extends Model
{
    protected $table = 'references_clients';

    protected $fillable = [
        'nom',
        'logo',
        'site_url',
        'mention',
        'ordre',
        'actif',
    ];

    protected $casts = [
        'ordre' => 'integer',
        'actif' => 'boolean',
    ];

    public function scopeActives($query)
    {
        return $query->where('actif', true)->orderBy('ordre')->orderBy('nom');
    }

    /** Initiales, affichees quand aucun logo n'a ete depose. */
    public function initiales(): string
    {
        $mots = preg_split('/\s+/', trim((string) $this->nom)) ?: [];
        $lettres = array_map(fn ($m) => mb_strtoupper(mb_substr($m, 0, 1)), array_slice($mots, 0, 2));

        return implode('', $lettres) ?: '?';
    }
}
