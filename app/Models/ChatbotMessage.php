<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ChatbotMessage extends Model
{
    /**
     * Un échange visiteur génère plusieurs messages facturés chez Twilio : celui
     * qu'il envoie, la réponse du bot, et le menu à boutons qui la suit. On ne
     * journalise qu'une ligne par échange, ce facteur ramène donc le compteur au
     * volume réellement consommé, à comparer au forfait de 1 000 messages.
     */
    public const FACTEUR_FACTURATION = 3;

    public const UPDATED_AT = null;

    protected $fillable = ['canal'];

    /** Enregistre un échange sans jamais faire échouer la réponse au visiteur. */
    public static function journaliser(string $canal): void
    {
        try {
            static::create(['canal' => $canal]);
        } catch (\Throwable) {
            // Un compteur n'a pas à casser une conversation : on l'ignore en silence.
        }
    }

    /** Volume facturé, tous canaux confondus ou pour un canal donné. */
    public static function volume(?string $canal = null): int
    {
        return static::when($canal, fn ($q) => $q->where('canal', $canal))->count()
            * self::FACTEUR_FACTURATION;
    }
}
