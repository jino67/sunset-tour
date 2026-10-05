<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Reservation extends Model
{
    protected $fillable = [
        'reference',
        'croisiere_id',
        'croisiere_libelle',
        'nom',
        'telephone',
        'email',
        'nombre_personnes',
        'moyen_paiement',
        'montant',
        'statut',
        'paiement_statut',
        'paiement_reference',
        'source',
        'notes',
        'qr_token',
        'embarque_le',
        'embarque_par',
        'recap_envoye_le',
    ];

    protected $casts = [
        'nombre_personnes' => 'integer',
        'montant' => 'integer',
        'embarque_le' => 'datetime',
        'recap_envoye_le' => 'datetime',
    ];

    public const STATUTS = [
        'en_attente' => 'En attente',
        'confirmee' => 'Confirmée',
        'annulee' => 'Annulée',
    ];

    public function croisiere()
    {
        return $this->belongsTo(Croisiere::class);
    }

    /**
     * Référence lisible et unique, façon ST-8F3K2 : sert de numéro de dossier
     * et de futur numéro de facture.
     */
    public static function genererReference(): string
    {
        do {
            $reference = 'ST-'.strtoupper(Str::random(5));
        } while (static::where('reference', $reference)->exists());

        return $reference;
    }

    public function statutLibelle(): string
    {
        return self::STATUTS[$this->statut] ?? $this->statut;
    }

    /**
     * Classes de badge (littérales pour que Tailwind les génère).
     */
    public function statutBadge(): string
    {
        return match ($this->statut) {
            'confirmee' => 'bg-lagoongreen-600/15 text-lagoongreen-700',
            'annulee' => 'bg-red-500/10 text-red-600',
            default => 'bg-sunset-amber/15 text-sunset-amber',
        };
    }

    /**
     * Jeton du QR code d'embarquement, créé à la demande.
     *
     * Il n'est pas généré dans `create()` : les réservations déjà en base avant
     * cette fonctionnalité doivent pouvoir obtenir leur billet, et une référence
     * sans jeton ne doit jamais faire échouer un envoi de récapitulatif.
     */
    public function qrToken(): string
    {
        if (blank($this->qr_token)) {
            do {
                $jeton = bin2hex(random_bytes(20));
            } while (static::where('qr_token', $jeton)->exists());

            $this->forceFill(['qr_token' => $jeton])->save();
        }

        return $this->qr_token;
    }

    /** URL encodée dans le QR code : la page publique du billet. */
    public function urlBillet(): string
    {
        return route('billet', $this->qrToken());
    }

    public function estEmbarque(): bool
    {
        return $this->embarque_le !== null;
    }

    /**
     * Valide l'embarquement. Renvoie false si le billet avait déjà été scanné.
     *
     * L'écriture est conditionnée en base (`whereNull`) plutôt que testée en PHP :
     * à l'embarquement deux agents peuvent scanner le même billet dans la même
     * seconde, et seul le premier doit passer.
     */
    public function marquerEmbarque(?string $par = null): bool
    {
        $lignes = static::whereKey($this->getKey())
            ->whereNull('embarque_le')
            ->update(['embarque_le' => now(), 'embarque_par' => $par, 'updated_at' => now()]);

        $this->refresh();

        return $lignes === 1;
    }

    public function annulerEmbarquement(): void
    {
        $this->forceFill(['embarque_le' => null, 'embarque_par' => null])->save();
    }

    /** Un billet ne vaut droit d'embarquement que si la réservation est confirmée. */
    public function billetValide(): bool
    {
        return $this->statut === 'confirmee' && ! $this->estEmbarque();
    }

    public function scopeAvecCoordonnees($query)
    {
        return $query->where(fn ($q) => $q->whereNotNull('email')->orWhereNotNull('telephone'));
    }

    public function scopeRecentes($query)
    {
        return $query->orderByDesc('created_at');
    }

    public function scopeParStatut($query, ?string $statut)
    {
        return $query->when($statut, fn ($q) => $q->where('statut', $statut));
    }
}
