<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class Photo extends Model
{
    protected $fillable = [
        'album_id',
        'galerie',
        'image',
        'legende',
        'format',
        'ordre',
        'actif',
    ];

    protected $casts = [
        'actif' => 'boolean',
    ];

    public function album(): BelongsTo
    {
        return $this->belongsTo(Album::class);
    }

    /**
     * Chemin (relatif à media/images/) de la vignette : pour une photo de
     * souvenirs, la variante '-thumb.jpg' générée à l'upload ; sinon l'image.
     */
    public function vignette(): string
    {
        return $this->album_id
            ? Str::replaceLast('.jpg', '-thumb.jpg', $this->image)
            : $this->image;
    }

    /**
     * Photos actives d'une galerie donnée ('vie-a-bord', 'privatisation'),
     * dans l'ordre d'affichage choisi en back-office.
     */
    public function scopeGalerie($query, string $galerie)
    {
        return $query->where('galerie', $galerie)
            ->where('actif', true)
            ->orderBy('ordre')
            ->orderBy('id');
    }
}
