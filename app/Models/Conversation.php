<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Un fil d'echange entre l'assistant et un visiteur, sur le webchat ou sur
 * WhatsApp.
 */
class Conversation extends Model
{
    protected $fillable = [
        'canal',
        'identifiant',
        'nom',
        'nombre_messages',
        'dernier_message_le',
        'lu',
        'relais_demande_le',
        'bot_en_pause_jusqu_au',
        'relais_par',
    ];

    protected $casts = [
        'nombre_messages' => 'integer',
        'dernier_message_le' => 'datetime',
        'lu' => 'boolean',
        'relais_demande_le' => 'datetime',
        'bot_en_pause_jusqu_au' => 'datetime',
    ];

    /**
     * WhatsApp n'autorise un message libre que dans les 24 heures qui suivent
     * le dernier message du client ; au-delà, seul un modèle approuvé passe.
     */
    public const FENETRE_REPONSE_HEURES = 24;

    public const CANAUX = [
        'webchat' => 'Webchat',
        'whatsapp' => 'WhatsApp',
    ];

    public function messages()
    {
        return $this->hasMany(MessageConversation::class)->orderBy('id');
    }

    /** Un conseiller a la main : l'assistant ne répond pas sur ce fil. */
    public function botEnPause(): bool
    {
        return $this->bot_en_pause_jusqu_au !== null && $this->bot_en_pause_jusqu_au->isFuture();
    }

    /** Le client a demandé un conseiller et personne ne lui a encore répondu. */
    public function attendUnConseiller(): bool
    {
        return $this->relais_demande_le !== null && $this->botEnPause();
    }

    public function dernierMessageVisiteurLe(): ?\Illuminate\Support\Carbon
    {
        // `reorder()` : la relation impose déjà un tri croissant (voir apercu()).
        $date = $this->messages()->reorder()->where('role', 'visiteur')->latest('id')->value('created_at');

        return $date ? \Illuminate\Support\Carbon::parse($date) : null;
    }

    /**
     * Un conseiller peut-il encore écrire librement à ce client depuis le
     * back-office ? Toujours sur le webchat : la réponse attend au fil que le
     * visiteur revienne. Sur WhatsApp, pas au-delà de 24 heures.
     */
    public function peutRecevoirUneReponse(): bool
    {
        if ($this->canal === 'webchat') {
            return true;
        }

        $dernier = $this->dernierMessageVisiteurLe();

        return $this->canal === 'whatsapp'
            && $dernier !== null
            && $dernier->gt(now()->subHours(self::FENETRE_REPONSE_HEURES));
    }

    public function scopeAttendentUnConseiller($query)
    {
        return $query->whereNotNull('relais_demande_le')->where('bot_en_pause_jusqu_au', '>', now());
    }

    public function canalLibelle(): string
    {
        return self::CANAUX[$this->canal] ?? $this->canal;
    }

    /** Classes de badge ecrites en litteral, pour que Tailwind les genere. */
    public function canalBadge(): string
    {
        return $this->canal === 'whatsapp'
            ? 'bg-lagoongreen-600/15 text-lagoongreen-700'
            : 'bg-sunset-amber/25 text-lagoon-900';
    }

    /**
     * Comment nommer ce visiteur dans une liste.
     *
     * Sur WhatsApp l'identifiant est un numero, donc parlant. Sur le webchat
     * c'est une suite de caracteres tiree du navigateur : l'afficher n'aurait
     * aucun sens, on montre un numero d'ordre a la place.
     */
    public function titre(): string
    {
        if ($this->nom) {
            return $this->nom;
        }

        return $this->canal === 'whatsapp'
            ? $this->telephoneLisible()
            : 'Visiteur #'.$this->id;
    }

    public function telephoneLisible(): string
    {
        $n = preg_replace('/[^0-9]/', '', (string) $this->identifiant);

        return $n ? '+'.$n : $this->identifiant;
    }

    /**
     * Lien WhatsApp pour reprendre la main sur un echange.
     *
     * Le bot repond tout seul, mais certaines demandes meritent un humain :
     * c'est le bouton qui permet de prendre le relais sans recopier le numero.
     */
    public function lienWhatsApp(): ?string
    {
        if ($this->canal !== 'whatsapp') {
            return null;
        }

        $numero = preg_replace('/[^0-9]/', '', (string) $this->identifiant);

        return $numero ? 'https://wa.me/'.$numero : null;
    }

    /** Debut du dernier message, pour l'apercu en liste. */
    public function apercu(int $longueur = 80): string
    {
        // `reorder()` est indispensable : la relation impose deja un tri
        // croissant, et un `latest()` ajoute par-dessus ne l'annule pas. Sans
        // lui, l'apercu montrait le PREMIER message du fil au lieu du dernier.
        $dernier = $this->messages()->reorder()->latest('id')->first();

        if (! $dernier) {
            return '';
        }

        $texte = preg_replace('/\s+/u', ' ', trim($dernier->contenu));

        return mb_strlen($texte) > $longueur ? mb_substr($texte, 0, $longueur).'…' : $texte;
    }

    public function scopeRecentes($query)
    {
        return $query->orderByDesc('dernier_message_le');
    }

    public function scopeParCanal($query, ?string $canal)
    {
        return $query->when($canal, fn ($q) => $q->where('canal', $canal));
    }
}
