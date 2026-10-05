<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;

/**
 * Crée dans Twilio les modèles à boutons utilisés par le chatbot WhatsApp, puis
 * les soumet à l'approbation de Meta. Évite de remplir le Content Template
 * Builder à la main, et garde la définition des menus dans le dépôt plutôt que
 * dans une console web.
 */
class CreerModelesWhatsApp extends Command
{
    protected $signature = 'whatsapp:modeles
                            {--soumettre : soumet aussi chaque modèle à l\'approbation WhatsApp}
                            {--statut : affiche seulement où en est l\'approbation de chaque modèle}
                            {--recreer : supprime puis recrée les modèles existants (corps figé après création)}';

    protected $description = 'Crée les modèles à boutons du chatbot WhatsApp dans Twilio';

    private const API = 'https://content.twilio.com/v1/Content';

    /**
     * Les trois menus du chatbot. La clé correspond au marqueur [[MENU:clé]] que
     * le modèle de langage peut poser, et à l'entrée de config/services.php.
     */
    private const MODELES = [
        'accueil' => [
            'nom' => 'sunset_menu_accueil',
            'invite' => 'Que souhaitez-vous découvrir ?',
            'boutons' => ['Nos formules', 'Privatiser', 'Réserver'],
            'env' => 'WHATSAPP_MENU_ACCUEIL',
        ],
        'formules' => [
            'nom' => 'sunset_menu_formules',
            'invite' => 'Quelle formule vous intéresse ?',
            'boutons' => ['Pass VIP', 'Pass Standard', 'Pass Enfant'],
            'env' => 'WHATSAPP_MENU_FORMULES',
        ],
        'reserver' => [
            'nom' => 'sunset_menu_reserver',
            'invite' => 'Comment souhaitez-vous poursuivre ?',
            'boutons' => ['Réserver en ligne', 'Parler à un conseiller'],
            'env' => 'WHATSAPP_MENU_RESERVER',
        ],
    ];

    public function handle(): int
    {
        $sid = (string) config('services.twilio.sid');
        $token = (string) config('services.twilio.token');

        if ($sid === '' || $token === '') {
            $this->error('TWILIO_ACCOUNT_SID ou TWILIO_AUTH_TOKEN absent du .env.');

            return self::FAILURE;
        }

        if ($this->option('statut')) {
            return $this->afficherStatuts($sid, $token);
        }

        $existants = $this->modelesExistants($sid, $token);

        if ($existants === null) {
            return self::FAILURE;
        }

        $lignesEnv = [];

        foreach (self::MODELES as $cle => $modele) {
            $nom = $modele['nom'];

            // Twilio ne déduplique pas sur le nom : sans ce garde-fou, relancer la
            // commande créerait des modèles en double, tous à faire approuver.
            if (isset($existants[$nom])) {
                if (! $this->option('recreer')) {
                    $this->line("↷ {$nom} existe déjà · {$existants[$nom]}");
                    $lignesEnv[] = $modele['env'].'='.$existants[$nom];

                    continue;
                }

                if (! $this->supprimer($sid, $token, $existants[$nom], $nom)) {
                    continue;
                }
            }

            $reponse = Http::withBasicAuth($sid, $token)
                ->asJson()
                ->timeout(30)
                ->post(self::API, [
                    'friendly_name' => $nom,
                    'language' => 'fr',
                    'types' => [
                        'twilio/quick-reply' => [
                            // AUCUNE variable : Meta refuse un corps réduit à un
                            // paramètre, et refuse aussi qu'un paramètre ouvre ou
                            // ferme le corps. Le modèle se limite donc à la phrase
                            // d'invitation ; la réponse du bot part dans un message
                            // texte séparé, juste avant.
                            'body' => $modele['invite'],
                            'actions' => $this->actions($modele['boutons']),
                        ],
                    ],
                ]);

            if ($reponse->failed()) {
                $this->error("✗ {$nom} : ".$reponse->status().' '.$reponse->body());

                continue;
            }

            $contentSid = (string) $reponse->json('sid');
            $this->info("✓ {$nom} créé · {$contentSid}");
            $lignesEnv[] = $modele['env'].'='.$contentSid;

            if ($this->option('soumettre')) {
                $this->soumettre($sid, $token, $contentSid, $nom);
            }
        }

        $this->newLine();
        $this->line('À coller dans le .env, puis `php artisan config:cache` :');
        $this->newLine();
        $this->line(implode(PHP_EOL, $lignesEnv));

        return self::SUCCESS;
    }

    /** Un modèle refusé ne se corrige pas : son corps est immuable, il faut le remplacer. */
    private function supprimer(string $sid, string $token, string $contentSid, string $nom): bool
    {
        $reponse = Http::withBasicAuth($sid, $token)->timeout(30)->delete(self::API."/{$contentSid}");

        if ($reponse->failed()) {
            $this->error("✗ suppression de {$nom} impossible : ".$reponse->status().' '.$reponse->body());

            return false;
        }

        $this->line("  supprimé {$nom} · {$contentSid}");

        return true;
    }

    /**
     * État d'approbation de chaque modèle configuré. Tant qu'un modèle n'est pas
     * « approved », l'envoi échoue et le chatbot répond en texte simple.
     */
    private function afficherStatuts(string $sid, string $token): int
    {
        foreach (self::MODELES as $cle => $modele) {
            $contentSid = (string) config('services.whatsapp.menus.'.$cle);

            if ($contentSid === '') {
                $this->warn(sprintf('%-22s non configuré (%s absent du .env)', $modele['nom'], $modele['env']));

                continue;
            }

            $reponse = Http::withBasicAuth($sid, $token)
                ->timeout(30)
                ->get(self::API."/{$contentSid}/ApprovalRequests");

            if ($reponse->failed()) {
                $this->error(sprintf('%-22s erreur %s', $modele['nom'], $reponse->status()));

                continue;
            }

            $statut = (string) $reponse->json('whatsapp.status', 'inconnu');
            $motif = (string) $reponse->json('whatsapp.rejection_reason', '');

            $ligne = sprintf('%-22s %s', $modele['nom'], $statut);

            match ($statut) {
                'approved' => $this->info('✓ '.$ligne),
                'rejected' => $this->error('✗ '.$ligne.($motif ? ' · '.$motif : '')),
                default => $this->line('… '.$ligne),
            };
        }

        return self::SUCCESS;
    }

    /**
     * @param  array<int, string>  $boutons
     * @return array<int, array{title: string, id: string}>
     */
    private function actions(array $boutons): array
    {
        return array_map(fn (string $titre, int $index) => [
            'title' => $titre,
            'id' => 'btn_'.($index + 1),
        ], $boutons, array_keys($boutons));
    }

    /**
     * Modèles déjà présents sur le compte, indexés par nom.
     *
     * @return array<string, string>|null  null si l'appel échoue
     */
    private function modelesExistants(string $sid, string $token): ?array
    {
        $reponse = Http::withBasicAuth($sid, $token)->timeout(30)->get(self::API, ['PageSize' => 100]);

        if ($reponse->failed()) {
            $this->error('Impossible de lister les modèles existants : '.$reponse->status().' '.$reponse->body());

            return null;
        }

        return collect($reponse->json('contents', []))
            ->pluck('sid', 'friendly_name')
            ->all();
    }

    private function soumettre(string $sid, string $token, string $contentSid, string $nom): void
    {
        $reponse = Http::withBasicAuth($sid, $token)
            ->asJson()
            ->timeout(30)
            ->post(self::API."/{$contentSid}/ApprovalRequests/whatsapp", [
                'name' => $nom,
                // Le menu répond à une sollicitation du visiteur : ce n'est pas de
                // la prospection, donc UTILITY et non MARKETING.
                'category' => 'UTILITY',
            ]);

        $reponse->failed()
            ? $this->warn("  ⚠ soumission refusée : ".$reponse->status().' '.$reponse->body())
            : $this->line('  → soumis à l\'approbation WhatsApp');
    }
}
