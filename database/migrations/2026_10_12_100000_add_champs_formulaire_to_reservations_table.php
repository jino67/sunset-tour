<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Champs du formulaire de reservation de croisiere tel que le client l'a
     * specifie : nom, prenoms, numero, e-mail, pass, nombre de personnes,
     * composition (adultes / enfants), commentaire.
     *
     * La composition n'est pas qu'informative : le tarif Enfant (15 000) et le
     * tarif Standard (35 000) sont differents, donc un groupe mixte n'a pas de
     * prix unitaire unique. Les deux compteurs sont la base du calcul du
     * montant, et c'est pour ca qu'ils sont stockes separement de
     * `nombre_personnes` plutot que deduits a l'affichage.
     */
    public function up(): void
    {
        Schema::table('reservations', function (Blueprint $table) {
            $table->string('prenom')->nullable()->after('nom');

            // Le pass retenu. On garde l'id ET le libelle : l'id sert aux
            // jointures et au recalcul, le libelle survit a la suppression
            // d'une offre en back-office, comme `croisiere_libelle`.
            $table->foreignId('offre_id')->nullable()->after('croisiere_libelle')->constrained('offres')->nullOnDelete();
            $table->string('pass_libelle')->nullable()->after('offre_id');

            $table->unsignedSmallInteger('nombre_adultes')->nullable()->after('nombre_personnes');
            $table->unsignedSmallInteger('nombre_enfants')->nullable()->after('nombre_adultes');

            // Message libre du client. Distinct de `notes`, qui est le
            // bloc-notes interne de l'equipe : melanger les deux ferait
            // apparaitre des commentaires internes dans un recapitulatif.
            $table->text('commentaire')->nullable()->after('notes');

            // Paiement Mobile Money sans redirection : le reseau et le numero
            // qui recoit l'invite de paiement. Le numero de paiement peut
            // differer du numero de contact (on paie avec le telephone qui
            // porte le compte Mobile Money).
            $table->string('paiement_reseau')->nullable()->after('paiement_reference');
            $table->string('paiement_telephone')->nullable()->after('paiement_reseau');
        });
    }

    public function down(): void
    {
        Schema::table('reservations', function (Blueprint $table) {
            $table->dropForeign(['offre_id']);
            $table->dropColumn([
                'prenom',
                'offre_id',
                'pass_libelle',
                'nombre_adultes',
                'nombre_enfants',
                'commentaire',
                'paiement_reseau',
                'paiement_telephone',
            ]);
        });
    }
};
