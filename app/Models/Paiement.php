<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Un versement sur une reservation.
 *
 * Il y en a au moins deux des qu'un acompte est verse, et le solde se regle
 * souvent en especes a l'embarcadere. Chaque ligne porte donc son moyen et son
 * encaisseur, qu'il vienne de la passerelle ou d'un agent sur le quai.
 */
class Paiement extends Model
{
    protected $table = 'paiements';

    protected $fillable = [
        'reservation_id',
        'type',
        'montant',
        'moyen',
        'statut',
        'reference',
        'encaisse_le',
        'encaisse_par',
        'notes',
    ];

    protected $casts = [
        'montant' => 'integer',
        'encaisse_le' => 'datetime',
    ];

    public const TYPES = [
        'acompte' => 'Acompte',
        'solde' => 'Solde',
        'total' => 'Paiement complet',
    ];

    public const MOYENS = [
        'especes' => 'Especes',
        'virement' => 'Virement',
        'orange' => 'Orange Money',
        'mtn' => 'MTN MoMo',
        'wave' => 'Wave',
        'moov' => 'Moov Money',
    ];

    public function reservation()
    {
        return $this->belongsTo(Reservation::class);
    }

    public function typeLibelle(): string
    {
        return self::TYPES[$this->type] ?? $this->type;
    }

    public function moyenLibelle(): string
    {
        return self::MOYENS[$this->moyen] ?? ($this->moyen ?: 'Non precise');
    }

    /** Classes de badge ecrites en litteral, pour que Tailwind les genere. */
    public function statutBadge(): string
    {
        return match ($this->statut) {
            'reussi' => 'bg-lagoongreen-600/15 text-lagoongreen-700',
            'echoue' => 'bg-red-500/10 text-red-600',
            default => 'bg-sunset-amber/20 text-lagoon-900',
        };
    }

    public function statutLibelle(): string
    {
        return match ($this->statut) {
            'reussi' => 'Encaisse',
            'echoue' => 'Echoue',
            default => 'En attente',
        };
    }

    public function scopeReussis($query)
    {
        return $query->where('statut', 'reussi');
    }
}
