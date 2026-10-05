<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Categorie extends Model
{
    protected $table = 'categories';

    protected $fillable = [
        'nom',
        'slug',
        'couleur',
        'description',
        'ordre',
    ];

    protected static function booted(): void
    {
        static::saving(function (Categorie $categorie) {
            if (blank($categorie->slug) && filled($categorie->nom)) {
                $categorie->slug = static::slugUnique($categorie->nom, $categorie->id);
            }
        });
    }

    public static function slugUnique(string $nom, ?int $ignoreId = null): string
    {
        $base = Str::slug($nom) ?: 'categorie';
        $slug = $base;
        $i = 2;

        while (static::where('slug', $slug)
            ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
            ->exists()) {
            $slug = $base.'-'.$i++;
        }

        return $slug;
    }

    public function articles(): HasMany
    {
        return $this->hasMany(Article::class);
    }

    public function scopeOrdonnees($query)
    {
        return $query->orderBy('ordre')->orderBy('nom');
    }
}
