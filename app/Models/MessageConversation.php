<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MessageConversation extends Model
{
    protected $table = 'messages_conversation';

    protected $fillable = [
        'conversation_id',
        'role',
        'auteur',
        'contenu',
    ];

    /** visiteur · agent (l'assistant) · conseiller (une personne, depuis le back-office) */
    public const ROLE_CONSEILLER = 'conseiller';

    public function conversation()
    {
        return $this->belongsTo(Conversation::class);
    }

    public function estVisiteur(): bool
    {
        return $this->role === 'visiteur';
    }

    public function estConseiller(): bool
    {
        return $this->role === self::ROLE_CONSEILLER;
    }
}
