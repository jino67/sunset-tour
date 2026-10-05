<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MessageContact extends Model
{
    protected $fillable = [
        'nom',
        'email',
        'sujet',
        'message',
        'lu',
    ];

    protected $casts = [
        'lu' => 'boolean',
    ];

    public function scopeNonLus($query)
    {
        return $query->where('lu', false);
    }
}
