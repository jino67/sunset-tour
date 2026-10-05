<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class Article extends Model
{
    protected $fillable = [
        'categorie_id',
        'titre',
        'slug',
        'chapo',
        'contenu',
        'image',
        'temps_lecture',
        'auteur',
        'a_la_une',
        'publie',
        'date_publication',
    ];

    protected $casts = [
        'a_la_une' => 'boolean',
        'publie' => 'boolean',
        'date_publication' => 'datetime',
    ];

    protected static function booted(): void
    {
        static::saving(function (Article $article) {
            if (blank($article->slug) && filled($article->titre)) {
                $article->slug = static::slugUnique($article->titre, $article->id);
            }

            // Temps de lecture recalculé à chaque sauvegarde (≈ 200 mots/min).
            preg_match_all('/\p{L}+/u', strip_tags((string) $article->contenu), $mots);
            $article->temps_lecture = max(1, (int) ceil(count($mots[0]) / 200));

            // Date de publication auto au premier passage en "publié".
            if ($article->publie && blank($article->date_publication)) {
                $article->date_publication = now();
            }
        });
    }

    public static function slugUnique(string $titre, ?int $ignoreId = null): string
    {
        $base = Str::slug($titre) ?: 'article';
        $slug = $base;
        $i = 2;

        while (static::where('slug', $slug)
            ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
            ->exists()) {
            $slug = $base.'-'.$i++;
        }

        return $slug;
    }

    public function categorie(): BelongsTo
    {
        return $this->belongsTo(Categorie::class);
    }

    /**
     * Articles publiés dont la date de publication est passée, du plus récent
     * au plus ancien.
     */
    public function scopePublies($query)
    {
        return $query->where('publie', true)
            ->whereNotNull('date_publication')
            ->where('date_publication', '<=', now())
            ->orderByDesc('date_publication')
            ->orderByDesc('id');
    }

    /**
     * Extrait pour les cartes et la meta description (chapô, sinon début du corps).
     */
    public function extrait(int $longueur = 160): string
    {
        return $this->chapo ?: Str::limit(trim(strip_tags((string) $this->contenu)), $longueur);
    }
}
