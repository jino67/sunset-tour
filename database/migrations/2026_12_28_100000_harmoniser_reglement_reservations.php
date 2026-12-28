<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Remet d'aplomb deux donnees que l'ancien back-office ecrivait de travers.
 *
 * 1. `paiement_statut` : le formulaire de la fiche ecrivait `paye`, la
 *    passerelle `payee`. Une seule orthographe subsiste, `payee`.
 *
 * 2. `places_decomptees` : la confirmation manuelle retirait bien les places
 *    de la croisiere, mais sans poser le drapeau. Le code tient desormais ce
 *    drapeau pour seule source, il faut donc le poser sur ces reservations,
 *    sans quoi les annuler ne rendrait plus leurs places.
 *
 * Aucune place n'est recomptee : les croisieres portent aussi des ventes
 * saisies a la main hors du site, qu'un recalcul effacerait.
 */
return new class extends Migration
{
    public function up(): void
    {
        DB::table('reservations')
            ->where('paiement_statut', 'paye')
            ->update(['paiement_statut' => 'payee']);

        DB::table('reservations')
            ->where('statut', 'confirmee')
            ->whereNotNull('croisiere_id')
            ->where('places_decomptees', false)
            ->update(['places_decomptees' => true]);
    }

    public function down(): void
    {
        // Rien a defaire : `payee` est la valeur que le code attend, et le
        // drapeau decrit ce qui s'est reellement passe sur les places.
    }
};
