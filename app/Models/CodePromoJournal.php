<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Journal des actions sur les codes promo : qui a créé, modifié, désactivé ou
 * supprimé quel code, et quand (cahier des charges, partie 7.2).
 */
class CodePromoJournal extends Model
{
    protected $table = 'codes_promo_journal';

    public const UPDATED_AT = null;

    public const ACTIONS = [
        'creation' => 'Création',
        'duplication' => 'Duplication',
        'generation' => 'Génération groupée',
        'modification' => 'Modification',
        'activation' => 'Activation',
        'desactivation' => 'Désactivation',
        'suppression' => 'Suppression',
    ];

    protected $fillable = ['code_promo_id', 'code', 'action', 'details', 'user_id', 'auteur'];

    public function codePromo()
    {
        return $this->belongsTo(CodePromo::class);
    }

    public function actionLibelle(): string
    {
        return self::ACTIONS[$this->action] ?? ucfirst($this->action);
    }

    public static function noter(CodePromo $code, string $action, ?string $details = null): void
    {
        $user = auth()->user();

        static::create([
            'code_promo_id' => $action === 'suppression' ? null : $code->id,
            'code' => $code->code,
            'action' => $action,
            'details' => $details,
            'user_id' => $user?->id,
            'auteur' => $user?->name,
        ]);
    }
}
