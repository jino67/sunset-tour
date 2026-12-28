<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Espace commerciaux (cahier des charges « Codes promo et Espace
 * commerciaux », module 4) : les comptes, les formulaires configurables et
 * leurs champs, et les saisies.
 *
 * Les deux formulaires de départ sont posés ici, pour que la mise en ligne
 * (`php artisan migrate`) les crée sans autre manipulation. Le suivi
 * commercial reprend les colonnes de l'onglet SAISIE du classeur
 * « Sunset_Tour_Suivi_Commercial » et ses listes de l'onglet PARAMETRES.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('commerciaux', function (Blueprint $table) {
            $table->id();
            $table->string('nom', 120);
            $table->string('identifiant', 60)->unique();
            $table->string('code_acces')->nullable();
            $table->boolean('actif')->default(true);
            $table->string('telephone', 40)->nullable();
            $table->string('email', 150)->nullable();
            $table->foreignId('code_promo_id')->nullable()->constrained('codes_promo')->nullOnDelete();
            $table->timestamp('derniere_connexion_le')->nullable();
            $table->timestamps();
        });

        Schema::create('formulaires', function (Blueprint $table) {
            $table->id();
            $table->string('cle', 60)->unique();
            $table->string('titre', 120);
            $table->text('description')->nullable();
            $table->boolean('actif')->default(true);
            $table->unsignedInteger('ordre')->default(0);
            $table->timestamps();
        });

        Schema::create('formulaire_champs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('formulaire_id')->constrained()->cascadeOnDelete();
            // Clé fixée à la création : renommer un libellé ne perd aucune donnée.
            $table->string('cle', 60);
            $table->string('libelle', 150);
            $table->string('type', 20);
            $table->json('options')->nullable();
            $table->boolean('obligatoire')->default(false);
            $table->string('aide', 255)->nullable();
            $table->unsignedInteger('ordre')->default(0);
            $table->boolean('actif')->default(true);
            $table->timestamps();

            $table->unique(['formulaire_id', 'cle']);
        });

        Schema::create('saisies', function (Blueprint $table) {
            $table->id();
            $table->foreignId('formulaire_id')->constrained()->cascadeOnDelete();
            $table->foreignId('commercial_id')->constrained('commerciaux')->cascadeOnDelete();
            $table->string('statut', 12)->default('brouillon');
            $table->json('valeurs')->nullable();
            $table->timestamp('envoyee_le')->nullable();
            $table->timestamps();

            $table->index(['commercial_id', 'formulaire_id', 'statut']);
        });

        $this->formulairesDeDepart();
    }

    public function down(): void
    {
        Schema::dropIfExists('saisies');
        Schema::dropIfExists('formulaire_champs');
        Schema::dropIfExists('formulaires');
        Schema::dropIfExists('commerciaux');
    }

    private function formulairesDeDepart(): void
    {
        $maintenant = now();

        $formulaires = [
            [
                'cle' => 'suivi-commercial',
                'titre' => 'Suivi commercial',
                'description' => "Une saisie par échange avec un client (appel, message, relance, devis…). Au premier contact, remplissez aussi la partie Réservation. Pour un client déjà suivi, la date, le téléphone, l'action, le statut, le compte rendu et la prochaine relance suffisent.",
                'champs' => [
                    ['section', 'À chaque échange'],
                    ['date', "Date de l'échange", true],
                    ['telephone', 'Téléphone du client', true, null, 'Écrivez-le toujours de la même façon : il relie tous les échanges avec ce client.'],
                    ['texte', 'Nom du client'],
                    ['liste', 'Action réalisée', true, ['Premier contact', 'Appel', 'Message WhatsApp / SMS', 'Relance', 'Envoi devis / proposition', 'Rencontre', 'Confirmation', 'Reprise ancien fichier', 'Autre']],
                    ['liste', "Statut après l'échange", true, ['Nouveau', 'Contacté', 'Intéressé', 'Proposition envoyée', 'En négociation', 'Paiement annoncé', 'Réservation confirmée', 'Abandonné']],
                    ['texte_long', 'Compte rendu'],
                    ['date', 'Prochaine relance', false, null, 'Aucun échange sans date de relance, sauf client abandonné ou réservation confirmée.'],
                    ['texte', 'Prochaine action'],
                    ['section', 'Réservation, au premier contact (ou si elle change)'],
                    ['liste', 'Origine', false, ['WhatsApp', 'Facebook', 'Instagram', 'TikTok', 'Appel entrant', 'Site web', 'Recommandation', 'Partenaire', 'Prospection directe', 'Autre']],
                    ['liste', 'Type de demande', false, ['Billetterie', 'Groupe', 'Salon']],
                    ['date', 'Date de croisière'],
                    ['liste', 'Formule', false, ['Standard', 'VIP', 'Enfant', 'Mixte', 'À définir']],
                    ['nombre', 'Nombre de personnes'],
                    ['montant', 'Montant prévu (FCFA)'],
                ],
            ],
            [
                'cle' => 'suivi-communication',
                'titre' => 'Suivi communication',
                'description' => 'Une saisie par action de communication : publication, story, vidéo, affichage, salon… Indiquez ce que vous avez publié, où, et ce que cela a rapporté.',
                'champs' => [
                    ['section', "L'action"],
                    ['date', 'Date de publication', true],
                    ['liste', 'Canal', true, ['Statut WhatsApp', 'Groupe WhatsApp', 'Facebook', 'Instagram', 'TikTok', 'Flyers / affichage', 'Salon / événement', 'E-mail', 'Autre']],
                    ['liste', 'Type de contenu', true, ['Publication', 'Story', 'Vidéo / Reel', 'Live', 'Affiche', 'Message groupé', 'Autre']],
                    ['texte', 'Sujet ou croisière mise en avant'],
                    ['texte', 'Lien ou référence de la publication'],
                    ['section', 'Les résultats'],
                    ['nombre', 'Vues ou personnes touchées'],
                    ['nombre', 'Réactions (j\'aime, commentaires, partages)'],
                    ['nombre', 'Contacts ou prospects obtenus'],
                    ['montant', 'Coût (FCFA)', false, null, 'Sponsorisation, impression… Laissez vide si gratuit.'],
                    ['texte_long', 'Commentaire'],
                ],
            ],
        ];

        foreach ($formulaires as $i => $f) {
            $id = DB::table('formulaires')->insertGetId([
                'cle' => $f['cle'], 'titre' => $f['titre'], 'description' => $f['description'],
                'actif' => true, 'ordre' => $i + 1, 'created_at' => $maintenant, 'updated_at' => $maintenant,
            ]);

            $cles = [];
            foreach ($f['champs'] as $ordre => $c) {
                [$type, $libelle] = $c;
                $base = \Illuminate\Support\Str::slug(\Illuminate\Support\Str::limit($libelle, 40, ''), '_') ?: 'champ';
                $cle = $base;
                $n = 2;
                while (in_array($cle, $cles, true)) {
                    $cle = $base.'_'.$n++;
                }
                $cles[] = $cle;

                DB::table('formulaire_champs')->insert([
                    'formulaire_id' => $id,
                    'cle' => $cle,
                    'libelle' => $libelle,
                    'type' => $type,
                    'options' => isset($c[3]) ? json_encode($c[3], JSON_UNESCAPED_UNICODE) : null,
                    'obligatoire' => (bool) ($c[2] ?? false),
                    'aide' => $c[4] ?? null,
                    'ordre' => $ordre + 1,
                    'actif' => true,
                    'created_at' => $maintenant,
                    'updated_at' => $maintenant,
                ]);
            }
        }
    }
};
