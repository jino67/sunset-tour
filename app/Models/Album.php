<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Album extends Model
{
    protected $fillable = [
        'titre',
        'slug',
        'partage_token',
        'date_evenement',
        'description',
        'couverture',
        'croisiere_id',
        'publie',
        'ordre',
    ];

    protected $casts = [
        'date_evenement' => 'date',
        'publie' => 'boolean',
    ];

    protected static function booted(): void
    {
        static::saving(function (Album $album) {
            if (blank($album->slug) && filled($album->titre)) {
                $album->slug = static::slugUnique($album->titre, $album->id);
            }
        });
    }

    /**
     * Slug unique (gère les doublons de titres : "sunset-du-dimanche-2", etc.).
     */
    public static function slugUnique(string $titre, ?int $ignoreId = null): string
    {
        $base = Str::slug($titre) ?: 'album';
        $slug = $base;
        $i = 2;

        while (static::where('slug', $slug)
            ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
            ->exists()) {
            $slug = $base.'-'.$i++;
        }

        return $slug;
    }

    public function photos(): HasMany
    {
        return $this->hasMany(Photo::class)->orderBy('ordre')->orderBy('id');
    }

    public function croisiere(): BelongsTo
    {
        return $this->belongsTo(Croisiere::class);
    }

    /**
     * Albums publiés, du plus récent au plus ancien.
     */
    public function scopePublies($query)
    {
        return $query->where('publie', true)
            ->orderByDesc('date_evenement')
            ->orderByDesc('id');
    }

    /**
     * Chemin (relatif à media/images/) de la couverture : celle choisie en
     * back-office, sinon la première photo de l'album.
     */
    public function coverImage(): ?string
    {
        return $this->couverture ?: $this->photos->first()?->image;
    }

    /**
     * URL de partage privé (lien unique) si un jeton a été généré, sinon null.
     */
    public function lienPartage(): ?string
    {
        return $this->partage_token ? route('souvenirs.lien', $this->partage_token) : null;
    }
}
