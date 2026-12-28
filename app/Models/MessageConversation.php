<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MessageConversation extends Model
{
    protected $table = 'messages_conversation';

    protected $fillable = [
        'conversation_id',
        'role',
        'contenu',
    ];

    public function conversation()
    {
        return $this->belongsTo(Conversation::class);
    }

    public function estVisiteur(): bool
    {
        return $this->role === 'visiteur';
    }
}
