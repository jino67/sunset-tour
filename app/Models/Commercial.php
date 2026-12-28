<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * Compte d'un commercial pour l'espace commercial (cahier des charges,
 * module 4). Distinct des comptes du back-office : un commercial ne voit
 * que ses saisies et les résultats de son code promo.
 *
 * Le code d'accès est haché, jamais stocké en clair : l'administrateur le
 * voit une seule fois, à la création ou à la réinitialisation.
 */
class Commercial extends Model
{
    protected $table = 'commerciaux';

    protected $fillable = ['nom', 'identifiant', 'actif', 'telephone', 'email', 'code_promo_id'];

    protected $hidden = ['code_acces'];

    protected function casts(): array
    {
        return [
            'actif' => 'boolean',
            'derniere_connexion_le' => 'datetime',
        ];
    }

    public function codePromo()
    {
        return $this->belongsTo(CodePromo::class);
    }

    public function saisies()
    {
        return $this->hasMany(Saisie::class);
    }

    public static function normaliserIdentifiant(?string $saisie): string
    {
        return mb_strtolower(trim((string) $saisie));
    }

    /** Code facile à dicter : 8 caractères sans 0/O ni 1/I/L. */
    public static function genererCode(): string
    {
        $alphabet = 'ABCDEFGHJKMNPQRSTUVWXYZ23456789';
        $code = '';
        for ($i = 0; $i < 8; $i++) {
            $code .= $alphabet[random_int(0, strlen($alphabet) - 1)];
        }

        return $code;
    }

    public function definirCode(string $code): void
    {
        // Casse et espaces ignorés : un code dicté au téléphone doit passer.
        $this->forceFill(['code_acces' => Hash::make(self::normaliserCode($code))])->save();
    }

    public function verifierCode(string $code): bool
    {
        return Hash::check(self::normaliserCode($code), $this->code_acces);
    }

    public static function normaliserCode(string $code): string
    {
        return strtoupper(preg_replace('/\s+/', '', $code) ?? '');
    }

    /**
     * Empreinte du code d'accès, gardée en session : un code réinitialisé
     * ferme les sessions ouvertes avec l'ancien.
     */
    public function empreinte(): string
    {
        return substr(hash('sha256', (string) $this->code_acces), 0, 32);
    }

    public static function identifiantDepuis(string $nom): string
    {
        $base = Str::slug($nom, '.') ?: 'commercial';
        $identifiant = $base;
        $n = 2;
        while (static::where('identifiant', $identifiant)->exists()) {
            $identifiant = $base.$n++;
        }

        return $identifiant;
    }
}
