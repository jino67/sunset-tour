<?php

namespace App\Services;

use App\Mail\AlerteConseiller;
use App\Models\Conversation;
use App\Models\Reglage;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;

/**
 * Passage d'une conversation WhatsApp de l'assistant à un conseiller
 * (demande du client, 2026-12-29).
 *
 *   1. Le client touche « Parler à un conseiller », ou le demande par écrit
 *      (l'assistant pose alors le marqueur [[HUMAIN]]), ou l'assistant est en
 *      panne : le fil passe en relais.
 *   2. L'équipe reçoit un e-mail, l'assistant se tait sur ce fil.
 *   3. Un conseiller répond depuis le back-office, avec le numéro officiel.
 *   4. Il rend la main à l'assistant, ou la pause expire d'elle-même.
 *
 * Chaque nouvelle conversation, sur WhatsApp comme sur le webchat, est aussi
 * signalée par e-mail (demande du client, 2026-12-29) : l'équipe peut prendre
 * la main sans attendre que le visiteur la réclame. Sur le webchat, la réponse
 * du conseiller s'affiche dans la fenêtre du visiteur (WebchatController).
 *
 * La pause dure 24 heures, renouvelées à chaque réponse du conseiller : c'est
 * aussi la durée pendant laquelle WhatsApp autorise une réponse libre. Une
 * demande restée sans réponse ne laisse donc pas le client face à un silence
 * définitif : passé ce délai, l'assistant reprend.
 */
class RelaisHumain
{
    public const PAUSE_HEURES = 24;

    /**
     * Relances : un e-mail au plus toutes les 5 minutes par fil. La première
     * alerte, elle, part toujours sur-le-champ. Sur WhatsApp on écrit par
     * rafales (« allô ? », « vous êtes là ? ») : sans ce délai, chaque petit
     * message ferait un e-mail, et une boîte inondée finit ignorée.
     */
    private const INTERVALLE_RAPPEL_SECONDES = 300;

    /**
     * Un visiteur qui revient après ce silence est un nouveau contact : son
     * premier message refait partir l'e-mail « nouvelle conversation ».
     */
    public const NOUVEAU_CONTACT_APRES_HEURES = 24;

    /**
     * Plafond d'e-mails « nouvelle conversation » par heure, tous fils
     * confondus. Le webchat est public : un robot qui ouvrirait des centaines
     * de fils ne doit pas noyer la boîte de l'équipe. Les fils restent visibles
     * dans le back-office.
     */
    private const PLAFOND_NOUVEAUX_CONTACTS_PAR_HEURE = 30;

    /** Réponse envoyée au client quand il touche le bouton, sans passer par le modèle de langage. */
    public const MESSAGE_PRISE_EN_CHARGE = "C'est noté : je transmets votre demande à un conseiller Sunset Tour. "
        ."Il vous répond ici même, dans cette conversation, dès que possible (du lundi au vendredi, de 8h à 17h30).";

    /** Libellés des boutons et formules qui valent demande d'un humain, sans ambiguïté. */
    private const DEMANDES_EXPLICITES = [
        'parler a un conseiller',
        'parler a un humain',
        'parler a une personne',
        'un conseiller',
        'conseiller',
        'humain',
    ];

    /**
     * Le message est-il, à lui seul, une demande de conseiller ? Sert au bouton
     * du menu et aux messages d'un mot : inutile d'interroger l'assistant.
     * Une phrase plus longue passe par l'assistant, qui pose [[HUMAIN]].
     */
    public static function estDemandeDirecte(string $message): bool
    {
        $normalise = trim((string) preg_replace('/[^a-z ]+/', '', Str::lower(Str::ascii($message))));

        return in_array($normalise, self::DEMANDES_EXPLICITES, true);
    }

    /**
     * Ce message ouvre-t-il une nouvelle conversation ? Oui pour un fil
     * inconnu, ou resté silencieux depuis NOUVEAU_CONTACT_APRES_HEURES. À
     * appeler avec le fil tel qu'il était AVANT d'enregistrer le message.
     */
    public static function estNouveauContact(?Conversation $avant): bool
    {
        return $avant === null
            || $avant->dernier_message_le === null
            || $avant->dernier_message_le->lt(now()->subHours(self::NOUVEAU_CONTACT_APRES_HEURES));
    }

    /**
     * Prévient l'équipe d'une nouvelle conversation. L'e-mail part après la
     * réponse au visiteur : il ne doit pas attendre le serveur de messagerie.
     */
    public function signalerNouveauContact(Conversation $conversation): void
    {
        if (! RateLimiter::attempt('alerte-nouveau-contact', self::PLAFOND_NOUVEAUX_CONTACTS_PAR_HEURE, fn () => true, 3600)) {
            Log::warning('Nouvelle conversation non signalée : plafond horaire atteint', ['conversation' => $conversation->id]);

            return;
        }

        // Une seule fois : l'application peut servir plusieurs requêtes
        // (tests, serveur persistant) et rejoue alors ses rappels de fin.
        $envoye = false;
        app()->terminating(function () use ($conversation, &$envoye) {
            if (! $envoye) {
                $envoye = true;
                $this->alerter($conversation, 'nouveau');
            }
        });
    }

    /** Ouvre le relais : l'assistant se tait et l'équipe est prévenue. */
    public function demarrer(Conversation $conversation, string $motif): void
    {
        $conversation->forceFill([
            'relais_demande_le' => $conversation->relais_demande_le ?? now(),
            'bot_en_pause_jusqu_au' => now()->addHours(self::PAUSE_HEURES),
            'lu' => false,
        ])->save();

        Cache::put($this->cleRappel($conversation), true, self::INTERVALLE_RAPPEL_SECONDES);
        $this->alerter($conversation, $motif);
    }

    /**
     * Le client écrit pendant que l'assistant est en pause. Son message est
     * déjà au fil ; on rappelle l'équipe, sans l'inonder.
     */
    public function signalerMessage(Conversation $conversation): void
    {
        if (Cache::add($this->cleRappel($conversation), true, self::INTERVALLE_RAPPEL_SECONDES)) {
            $this->alerter($conversation, 'message');
        }
    }

    /**
     * Réponse d'un conseiller. Sur WhatsApp elle part du numéro officiel, et
     * une exception remonte si WhatsApp la refuse : le conseiller doit le
     * savoir. Sur le webchat, elle attend au fil que la fenêtre du visiteur
     * vienne la chercher.
     */
    public function repondre(Conversation $conversation, string $texte, string $auteur): void
    {
        if ($conversation->canal === 'whatsapp') {
            app(WhatsAppService::class)->envoyer($conversation->identifiant, $texte);
        }

        app(JournalConversation::class)->enregistrerConseiller($conversation, $texte, $auteur);

        $conversation->forceFill([
            // La demande est prise en charge ; la pause repart pour 24 heures.
            'relais_demande_le' => null,
            'bot_en_pause_jusqu_au' => now()->addHours(self::PAUSE_HEURES),
            'relais_par' => $auteur,
            'lu' => true,
        ])->save();

        // Le conseiller vient d'écrire : la réponse du client doit le prévenir
        // aussitôt, sans attendre la fin du délai entre deux relances.
        Cache::forget($this->cleRappel($conversation));
    }

    /** Le conseiller prend le fil sans écrire tout de suite : l'assistant se tait. */
    public function prendreLaMain(Conversation $conversation, string $auteur): void
    {
        $conversation->forceFill([
            'bot_en_pause_jusqu_au' => now()->addHours(self::PAUSE_HEURES),
            'relais_par' => $auteur,
        ])->save();
    }

    public function rendreLaMain(Conversation $conversation): void
    {
        $conversation->forceFill([
            'relais_demande_le' => null,
            'bot_en_pause_jusqu_au' => null,
        ])->save();
    }

    /** Un seul e-mail pour toutes les adresses internes, comme les réservations. */
    private function alerter(Conversation $conversation, string $motif): void
    {
        $destinataires = Reglage::emailsNotification();

        if ($destinataires === []) {
            Log::warning('Relais humain : aucune adresse de notification configurée', ['conversation' => $conversation->id]);

            return;
        }

        try {
            Mail::to($destinataires)->send(new AlerteConseiller($conversation->fresh(), $motif));
        } catch (\Throwable $e) {
            // Le client a déjà sa réponse ; une alerte perdue reste visible en
            // back-office (pastille « Conseiller demandé »).
            Log::warning('Relais humain : alerte non envoyée', [
                'conversation' => $conversation->id,
                'erreur' => $e->getMessage(),
            ]);
        }
    }

    private function cleRappel(Conversation $conversation): string
    {
        return 'relais-humain-rappel:'.$conversation->id;
    }
}
